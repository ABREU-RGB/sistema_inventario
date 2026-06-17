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
        Schema::create('tesoreria', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('concepto', 255);
            $table->string('tipo', 100);
            $table->decimal('monto', 10, 2);
            $table->date('fecha');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tesoreria');
    }
};
