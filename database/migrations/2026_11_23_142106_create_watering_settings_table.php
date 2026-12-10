<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('watering_settings', function (Blueprint $table) {
            $table->id();
            $table->string('crop_name')->default('Chili / Houseplants');
            $table->unsignedInteger('watering_interval_hours')->default(12);
            $table->unsignedTinyInteger('min_humidity_threshold')->default(45);
            $table->unsignedInteger('pump_duration_seconds')->default(15);
            $table->boolean('auto_mode')->default(true);
            $table->timestamp('last_watered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watering_settings');
    }
};
