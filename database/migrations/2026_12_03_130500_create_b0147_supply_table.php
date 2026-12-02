<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0147_supply', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('sku_code');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->decimal('last_cost', 12, 2)->default(0);
            $table->unsignedInteger('lead_days')->default(0);
            $table->unsignedInteger('min_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0147_supply');
    }
};
