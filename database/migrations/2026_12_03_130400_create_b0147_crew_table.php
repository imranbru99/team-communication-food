<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0147_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->unsignedInteger('hours_week')->default(0);
            $table->boolean('overtime_ok')->default(false);
            $table->text('crew_note')->nullable();
            $table->string('emergency_name');
            $table->string('language_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0147_crew');
    }
};
