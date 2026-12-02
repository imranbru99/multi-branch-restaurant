<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBranchRestaurantCrew extends Model
{
    protected $table = 'b0125_crew';

    protected $fillable = ['crew_name', 'phone_no', 'station_name', 'overtime_ok', 'emergency_name', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
