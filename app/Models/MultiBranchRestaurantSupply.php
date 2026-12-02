<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiBranchRestaurantSupply extends Model
{
    protected $table = 'b0125_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'preferred', 'contact_name', 'contract_until', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
