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
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->increments('id_vehiculo');
            $table->string('modelo');
            $table->unsignedInteger('marca');
            $table->string('placa')->unique();
            $table->date('año')->nullable();
            $table->integer('kilometraje')->default(0);
            $table->string('color')->nullable();
            $table->string('tipo_combustible');
            $table->string('tipo_motor');
            $table->string('tipo_transmision');
            $table->string('serial')->unique();
            $table->unsignedInteger('tipo_vehiculo');
            $table->string('condicion')->nullable();
            $table->boolean('status')->default(true);
            $table->string('estado')->default('Disponible');
            $table->decimal('precio_por_hora', 8, 2)->default(5.00);
            $table->timestamps();

            $table->foreign('marca')->references('id_marca')->on('marca')->cascadeOnDelete();
            $table->foreign('tipo_vehiculo')->references('id_tipo_vehiculo')->on('tipo_vehiculo')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
