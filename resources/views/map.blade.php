<!DOCTYPE html>
<html>
<head>
    <title>Shelter Map</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>

        body{
            font-family: Arial;
            text-align:center;
        }

        #map{
            height:600px;
            width:90%;
            margin:auto;
            border-radius:10px;
        }

        h1{
            margin:20px;
        }

    </style>

</head>
<body>

<h1>Nearby Emergency Shelters</h1>

<div id="map"></div>


<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>


<script>

var map = L.map('map').setView([26.9124,75.7873], 12); // Jaipur default


L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{

    attribution:'© OpenStreetMap'

}).addTo(map);


var shelters = @json($shelters);

var shelterMarkers = [];


/* ---------- SHELTER MARKERS ---------- */

shelters.forEach(function(shelter){

    var available = shelter.capacity - shelter.current_occupancy;

    var color = "blue";

    if(available <= 0)
    color = "red";

    else if(available < 20)
    color = "orange";

    else
    color = "green";


    var icon = L.icon({

        iconUrl: "https://maps.google.com/mapfiles/ms/icons/"+color+"-dot.png",
        iconSize:[32,32]

    });


    var marker = L.marker([shelter.latitude,shelter.longitude],{icon:icon}).addTo(map);

    marker.bindPopup(

        "<b>"+shelter.name+"</b><br>" +

        "Capacity: "+shelter.capacity+"<br>"+

        "Current Occupancy: "+shelter.current_occupancy+"<br>"+

        "Available Seats: "+available+"<br>"+
"Food Packets: "+shelter.food_packets+"<br>"+
"Food Time: "+shelter.food_start_time+"-"+shelter.food_end_time


    );

    shelterMarkers.push({
        marker:marker,
        data:shelter
    });

});



/* ---------- DISTANCE CALCULATION ---------- */

function getDistance(lat1,lon1,lat2,lon2){

    var R = 6371;

    var dLat = (lat2-lat1)*Math.PI/180;

    var dLon = (lon2-lon1)*Math.PI/180;

    var a =
        Math.sin(dLat/2)*Math.sin(dLat/2) +
        Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180) *
        Math.sin(dLon/2)*Math.sin(dLon/2);

    var c = 2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));

    return R*c;

}



/* ---------- USER LOCATION ---------- */

if(navigator.geolocation){

    navigator.geolocation.getCurrentPosition(function(position){

        var userLat = position.coords.latitude;
        var userLng = position.coords.longitude;


        var userMarker = L.marker([userLat,userLng]).addTo(map);

        userMarker.bindPopup("You are here").openPopup();

        map.setView([userLat,userLng],13);



        /* ---------- FIND NEAREST SHELTER ---------- */

        var nearestShelter = null;

        var nearestDistance = 999999;


        shelters.forEach(function(shelter){

            var distance = getDistance(

                userLat,
                userLng,
                shelter.latitude,
                shelter.longitude
            );

            if(distance < nearestDistance){

                nearestDistance = distance;
                nearestShelter = shelter;

            }

        });


        if(nearestShelter){

            var available = nearestShelter.capacity - nearestShelter.current_occupancy;

            L.marker([nearestShelter.latitude,nearestShelter.longitude])
            .addTo(map)
            .bindPopup(

                "<b>Nearest Shelter</b><br>"+

                nearestShelter.name+"<br>"+

                "Capacity: "+nearestShelter.capacity+"<br>"+

                "Current Occupancy: "+nearestShelter.current_occupancy+"<br>"+

                "Available Seats: "+available+"<br>"+

                "Distance: "+nearestDistance.toFixed(2)+" km"

            ).openPopup();

        }

    });
function refreshShelters(){

fetch('/shelters-data')
.then(response => response.json())
.then(data => {

data.forEach(function(shelter){

var available = shelter.capacity - shelter.current_people;

console.log("Shelter:", shelter.name);
console.log("Available seats:", available);

});
});

}

// update every 5 seconds
setInterval(refreshShelters,5000);

}


</script>

</body>
</html>