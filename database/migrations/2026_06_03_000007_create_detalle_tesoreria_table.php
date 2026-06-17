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
        Schema::create('detalle_tesoreria', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('tesoreria_id');
            $table->unsignedBigInteger('factura_id')->nullable();
            $table->string('tipo_movimiento', 100);
            $table->string('metodo_pago', 100);
            $table->text('descripcion')->nullable();
            $table->date('fecha');
            $table->decimal('saldo_anterior', 10, 2);
            $table->decimal('movimiento', 10, 2);
            $table->decimal('saldo_final', 10, 2);

            $table->foreign('tesoreria_id')
                  ->references('id')
                  ->on('tesoreria')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('factura_id')
                  ->references('id')
                  ->on('facturas')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_tesoreria');
    }
};
