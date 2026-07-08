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
        Schema::table('facturas', function (Blueprint $table) {
            if (!Schema::hasColumn('facturas', 'banco')) {
                $table->string('banco', 100)->nullable()->after('metodo_pago');
            }
        });

        Schema::table('detalle_tesoreria', function (Blueprint $table) {
            if (!Schema::hasColumn('detalle_tesoreria', 'banco')) {
                $table->string('banco', 100)->nullable()->after('metodo_pago');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facturas', function (Blueprint $table) {
            if (Schema::hasColumn('facturas', 'banco')) {
                $table->dropColumn('banco');
            }
        });

        Schema::table('detalle_tesoreria', function (Blueprint $table) {
            if (Schema::hasColumn('detalle_tesoreria', 'banco')) {
                $table->dropColumn('banco');
            }
        });
    }
};
