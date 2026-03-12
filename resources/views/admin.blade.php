<h2>Admin Dashboard</h2>

<h3>Add Shelter</h3>

<form action="/add-shelter" method="POST">

@csrf

<input type="text" name="name" placeholder="Shelter Name">

<input type="text" name="location" placeholder="Location">

<input type="text" name="latitude" placeholder="Latitude">

<input type="text" name="longitude" placeholder="Longitude">

<input type="number" name="capacity" placeholder="Capacity">

<input type="number" name="food_packets" placeholder="Food Packets">

<input type="text" name="food_start_time" placeholder="Food Start">

<input type="text" name="food_end_time" placeholder="Food End">

<button type="submit">Add Shelter</button>

</form>

<hr>

<h3>Send Emergency Alert</h3>

<form action="/send-alert" method="POST">

@csrf

<input type="text" name="message" placeholder="Alert Message">

<button type="submit">Send Alert</button>
<br><br>

<a href="/check-flood">

<button>Check Flood Risk</button>

</a>

</form>