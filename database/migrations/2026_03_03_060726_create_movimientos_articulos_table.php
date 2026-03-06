<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('movimientos_articulos', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('articulo_id');
        $table->unsignedBigInteger('empleado_id')->nullable();
        $table->enum('tipo_movimiento', ['asignacion','devolucion','mantenimiento','perdida','baja']);
        $table->text('descripcion')->nullable();
        $table->unsignedBigInteger('realizado_por');
        $table->timestamp('creado_en')->useCurrent();
        $table->timestamps(); // opcional

        $table->foreign('articulo_id')->references('id')->on('articulos');
        $table->foreign('empleado_id')->references('id')->on('empleados');
        $table->foreign('realizado_por')->references('id')->on('empleados');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_articulos');
    }
};
