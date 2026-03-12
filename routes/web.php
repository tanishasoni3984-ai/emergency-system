<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShelterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/* Home Page */

Route::get('/', function () {
    return view('home');
});


/* Shelter Map Page */

Route::get('/map', [ShelterController::class, 'map']);


/* Food Distribution Page */

Route::view('/food','food');


/* Emergency Alerts Page */

Route::view('/alerts','alerts');


/* Admin Dashboard */

Route::get('/admin',[ShelterController::class,'admin']);


/* Add Shelter */

Route::post('/add-shelter',[ShelterController::class,'store']);


 /*Update Shelter Crowd 

Route::post('/update-crowd/{id}',
[ShelterController::class,'updateCrowd']);


/* Send SMS Alert */

Route::post('/send-alert',
[ShelterController::class,'sendAlert']);
Route::get('/shelters-data', [ShelterController::class,'getShelters']);
Route::get('/check-flood',[ShelterController::class,'checkFlood']);
Route::get('/check-flood',[ShelterController::class,'checkFlood']);