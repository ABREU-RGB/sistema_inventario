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
        Schema::table('detalle_alquiler_vehiculo', function (Blueprint $table) {
            if (!Schema::hasColumn('detalle_alquiler_vehiculo', 'horas')) {
                $table->unsignedInteger('horas')->default(1)->after('id_vehiculo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detalle_alquiler_vehiculo', function (Blueprint $table) {
            if (Schema::hasColumn('detalle_alquiler_vehiculo', 'horas')) {
                $table->dropColumn('horas');
            }
        });
    }
};
