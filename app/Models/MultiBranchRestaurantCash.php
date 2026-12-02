<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBranchRestaurantCash extends Model
{
    protected $table = 'b0125_cash';

    protected $fillable = ['money_title', 'net_amount', 'paid_amount', 'money_state', 'receipt_sent', 'currency_code'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
