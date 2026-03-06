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
    Schema::create('asignaciones', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('articulo_id');
        $table->unsignedBigInteger('empleado_id');
        $table->unsignedBigInteger('entregado_por');
        $table->date('fecha_asignacion');
        $table->date('fecha_devolucion')->nullable();
        $table->enum('estado', ['activa','devuelta','cancelada'])->default('activa');
        $table->string('ruta_pdf', 255)->nullable();
        $table->text('observaciones')->nullable();
        $table->timestamp('creado_en')->useCurrent();
        $table->timestamp('updated_at')->nullable();

        $table->foreign('articulo_id')->references('id')->on('articulos');
        $table->foreign('empleado_id')->references('id')->on('empleados');
        $table->foreign('entregado_por')->references('id')->on('empleados');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignaciones');
    }
};
