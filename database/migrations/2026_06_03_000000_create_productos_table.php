<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->integer('id_producto')->autoIncrement();
            $table->string('codigo_barra', 255)->unique();
            $table->string('nombre', 50);
            $table->string('marca', 50);
            $table->string('categoria', 100);
            $table->string('talla', 10)->nullable();
            $table->string('peso', 20)->nullable();
            $table->string('color', 50)->nullable();
            $table->decimal('precio', 10, 2);
            $table->integer('estatus')->default(1);
            $table->timestamps();
        });

        // Insert initial test data
        DB::table('productos')->insert([
            'id_producto' => 1,
            'codigo_barra' => '750100000001',
            'nombre' => 'zapatillas',
            'marca' => 'nike',
            'categoria' => 'calzado',
            'talla' => '40',
            'color' => 'azules',
            'precio' => 80.90,
            'estatus' => 1,
            'created_at' => '2026-04-01 23:02:05',
            'updated_at' => '2026-04-01 23:02:05'
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
