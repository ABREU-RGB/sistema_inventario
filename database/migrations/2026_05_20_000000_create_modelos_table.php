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
        Schema::create('modelos', function (Blueprint $table) {
            $table->increments('id_modelo');
            $table->string('nombre', 100);
            $table->unsignedInteger('id_marca')->nullable();
            $table->unsignedInteger('id_tipo_vehiculo')->nullable();
            $table->timestamps();

            // Relaciones: apuntan a tablas existentes
            $table->foreign('id_marca')->references('id_marca')->on('marca')->nullOnDelete();
            $table->foreign('id_tipo_vehiculo')->references('id_tipo_vehiculo')->on('tipo_vehiculo')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modelos');
    }
};
