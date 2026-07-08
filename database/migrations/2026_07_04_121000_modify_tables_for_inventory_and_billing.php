<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('apellido', 255)->nullable();
            $table->string('cedula', 255)->nullable();
            $table->string('telefono', 255)->nullable();
            $table->text('direccion')->nullable();
            $table->string('status', 50)->default('activo');
        });

        // Copy data from clientes to users if they exist
        if (Schema::hasTable('clientes')) {
            $clientes = DB::table('clientes')->get();
            foreach ($clientes as $cliente) {
                $userId = DB::table('users')->where('email', $cliente->email)->value('id');
                if (!$userId) {
                    $userId = DB::table('users')->insertGetId([
                        'name' => $cliente->nombre,
                        'apellido' => $cliente->apellido,
                        'email' => $cliente->email,
                        'password' => Hash::make(Str::random(12)),
                        'cedula' => $cliente->cedula,
                        'telefono' => $cliente->telefono,
                        'direccion' => $cliente->direccion,
                        'status' => $cliente->status,
                        'created_at' => $cliente->created_at,
                        'updated_at' => $cliente->updated_at,
                    ]);
                } else {
                    DB::table('users')->where('id', $userId)->update([
                        'apellido' => $cliente->apellido,
                        'cedula' => $cliente->cedula,
                        'telefono' => $cliente->telefono,
                        'direccion' => $cliente->direccion,
                        'status' => $cliente->status,
                    ]);
                }
                // Update facturas pointing to the new user id
                DB::table('facturas')->where('cliente_id', $cliente->id)->update(['cliente_id' => $userId]);
            }

            // Now modify facturas table foreign key
            Schema::table('facturas', function (Blueprint $table) {
                try {
                    $table->dropForeign(['cliente_id']);
                } catch (\Exception $e) {}
                
                $table->foreign('cliente_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('restrict')
                      ->onUpdate('cascade');
            });

            // Drop clientes table
            Schema::dropIfExists('clientes');
        }

        // Add columns to productos
        Schema::table('productos', function (Blueprint $table) {
            $table->decimal('alto', 10, 2)->nullable();
            $table->decimal('ancho', 10, 2)->nullable();
            $table->decimal('descuento', 10, 2)->default(0.00);
        });

        // Remove columns from inventario
        Schema::table('inventario', function (Blueprint $table) {
            $table->dropColumn(['stock_minimo', 'ubicacion']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No strict rollback required for this custom structural changes
    }
};
