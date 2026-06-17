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
        Schema::create('alquileres_vehiculos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('vehiculo_id');
            $table->string('nombre_cliente');
            $table->string('apellido_cliente');
            $table->string('cedula_cliente');
            $table->string('telefono_cliente');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->integer('duracion_dias');
            $table->decimal('costo_alquiler', 10, 2)->default(0.00);
            $table->text('descripcion')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();

            $table->foreign('vehiculo_id')->references('id_vehiculo')->on('vehiculos')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alquileres_vehiculos');
    }
};
