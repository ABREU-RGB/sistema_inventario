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
        Schema::table('detalle_prestamo', function (Blueprint $table) {
            if (!Schema::hasColumn('detalle_prestamo', 'estatus')) {
                $table->integer('estatus')->default(1)->after('cantidad');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detalle_prestamo', function (Blueprint $table) {
            if (Schema::hasColumn('detalle_prestamo', 'estatus')) {
                $table->dropColumn('estatus');
            }
        });
    }
};
