<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('watering_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('max_humidity_threshold')
                ->default(70)
                ->after('min_humidity_threshold');
        });
    }

    public function down(): void
    {
        Schema::table('watering_settings', function (Blueprint $table) {
            $table->dropColumn('max_humidity_threshold');
        });
    }
};
