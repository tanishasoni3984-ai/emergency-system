<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shelter;
use Twilio\Rest\Client;

class ShelterController extends Controller
{
     public function map()
    {
        $shelters = Shelter::all();

        return view('map', compact('shelters'));
    }
    public function admin()
{
    $shelters = Shelter::all();
    return view('admin', compact('shelters'));
}
public function store(Request $request)
{

Shelter::create([
'name'=>$request->name,
'location'=>$request->location,
'latitude'=>$request->latitude,
'longitude'=>$request->longitude,
'capacity'=>$request->capacity,
'food_packets'=>$request->food_packets,
'food_start_time'=>$request->food_start_time,
'food_end_time'=>$request->food_end_time
]);

return redirect('/admin');

}
//public function updateCrowd(Request $request,$id)
//{

//$shelter = Shelter::find($id);

//$shelter->current_people = $request->current_people;

//$shelter->save();

//return redirect('/admin');

//}


public function sendAlert(Request $request)
{

$message = $request->message;

session(['alert_message'=>$message]);

$shelters = Shelter::all();

$text = $message."\n\nShelters Info:\n";

foreach($shelters as $s){

$available = $s->capacity - $s->current_people;
$text .=
$s->name."\n".
"Capacity: ".$s->capacity."\n".
"Occupied: ".$s->current_people."\n".
"Available: ".$available."\n".
"Food Packets: ".$s->food_packets."\n".
"Food Time: ".$s->food_start_time."-".$s->food_end_time."\n\n";

}

return view('alerts')->with('sms_message',$text);

}

public function getShelters()
{
    return response()->json(\App\Models\Shelter::all());
}
public function checkFlood()
{

$city = "Jaipur";
$apiKey = "120fc17f7c6a91cbd6b256f12c7fbc8d";

$url = "https://api.openweathermap.org/data/2.5/weather?q=".$city."&appid=".$apiKey;

$response = file_get_contents($url);

$data = json_decode($response,true);

$rain = $data['rain']['1h'] ?? 0;
//$rain = 30;
if($rain > 20){

$message = "FLOOD ALERT: Heavy rainfall detected. Move to nearest shelter.";

session(['alert_message'=>$message]);

return view('alerts')->with('sms_message',$message);

}

return "No flood risk currently.";

}



}

