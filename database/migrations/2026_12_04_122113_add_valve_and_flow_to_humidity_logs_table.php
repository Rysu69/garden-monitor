<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('humidity_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('humidity_logs', 'valve_number')) {
                $table->unsignedTinyInteger('valve_number')->default(1)->after('id');
            }

            if (! Schema::hasColumn('humidity_logs', 'flow_rate')) {
                $table->decimal('flow_rate', 5, 2)->default(0)->after('pump_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('humidity_logs', function (Blueprint $table) {
            $table->dropColumn(['valve_number', 'flow_rate']);
        });
    }
};
