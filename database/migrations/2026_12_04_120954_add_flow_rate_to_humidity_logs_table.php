<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('humidity_logs', function (Blueprint $table) {
            $table->decimal('flow_rate', 5, 2)->default(0)->after('pump_active');
        });
    }

    public function down(): void
    {
        Schema::table('humidity_logs', function (Blueprint $table) {
            $table->dropColumn('flow_rate');
        });
    }
};
