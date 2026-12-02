<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0125_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->unsignedInteger('lead_days')->default(0);
            $table->boolean('preferred')->default(false);
            $table->string('contact_name');
            $table->date('contract_until')->nullable();
            $table->string('warehouse_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0125_supply');
    }
};
