<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shelter extends Model
{
    protected $fillable = [
'name',
'location',
'latitude',
'longitude',
'capacity',
'current_people',
'food_packets',
'food_start_time',
'food_end_time'

];
}
