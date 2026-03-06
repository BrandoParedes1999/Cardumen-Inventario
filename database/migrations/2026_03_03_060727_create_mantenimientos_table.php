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
    Schema::create('mantenimientos', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('articulo_id');
        $table->string('tipo', 100)->nullable();
        $table->text('descripcion')->nullable();
        $table->decimal('costo', 10, 2)->nullable();
        $table->date('fecha_inicio')->nullable();
        $table->date('fecha_fin')->nullable();
        $table->string('proveedor', 150)->nullable();
        $table->timestamps(); // created_at, updated_at

        $table->foreign('articulo_id')->references('id')->on('articulos');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
