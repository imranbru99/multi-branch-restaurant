<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBranchRestaurantRecord extends Model
{
    protected $table = 'b0125_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'money_amount', 'tax_amount', 'approved_flag'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
