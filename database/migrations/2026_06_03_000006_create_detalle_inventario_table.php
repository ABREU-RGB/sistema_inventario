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
        Schema::create('detalle_inventario', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('inventario_id');
            $table->string('tipo_movimiento', 100);
            $table->string('referencia', 255)->nullable();
            $table->text('observacion')->nullable();
            $table->date('fecha');
            $table->integer('cantidad_anterior');
            $table->integer('movimiento');
            $table->integer('cantidad_final');

            $table->foreign('inventario_id')
                  ->references('id')
                  ->on('inventario')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_inventario');
    }
};
