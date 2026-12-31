<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('watering_settings', function (Blueprint $table) {
            $table->string('watering_mode')->default('manual')->after('auto_mode');
            $table->json('watering_schedules')->nullable()->after('watering_mode');
        });

        DB::table('watering_settings')
            ->where('auto_mode', true)
            ->update(['watering_mode' => 'otomatis']);
    }

    public function down(): void
    {
        Schema::table('watering_settings', function (Blueprint $table) {
            $table->dropColumn(['watering_mode', 'watering_schedules']);
        });
    }
};
