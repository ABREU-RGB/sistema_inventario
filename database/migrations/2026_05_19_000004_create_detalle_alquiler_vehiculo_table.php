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
        Schema::create('detalle_alquiler_vehiculo', function (Blueprint $table) {
            $table->id('id_detalle_alquiler_vehiculo');
            $table->unsignedBigInteger('id_alquiler_vehiculo');
            $table->unsignedInteger('id_vehiculo');
            $table->decimal('subtotal_vehiculo', 12, 2)->default(0);
            $table->decimal('iva_vehiculo', 12, 2)->default(0);
            $table->decimal('total_vehiculo', 12, 2)->default(0);
            $table->integer('estatus')->default(1);
            $table->timestamps();

            $table->foreign('id_alquiler_vehiculo')
                ->references('id_alquiler_vehiculo')
                ->on('alquiler_vehiculo')
                ->cascadeOnDelete();

            $table->foreign('id_vehiculo')
                ->references('id_vehiculo')
                ->on('vehiculos')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_alquiler_vehiculo');
    }
};
