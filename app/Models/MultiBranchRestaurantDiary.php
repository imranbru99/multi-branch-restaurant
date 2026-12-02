<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBranchRestaurantDiary extends Model
{
    protected $table = 'b0125_diary';

    protected $fillable = ['entry_title', 'closed_flag', 'entry_body', 'severity', 'minutes_spent', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
