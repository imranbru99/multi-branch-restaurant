<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBranchRestaurantParty extends Model
{
    protected $table = 'b0125_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'city_name', 'priority_band'];

    protected $casts = [];
}
