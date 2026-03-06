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
    Schema::create('articulos_componentes', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('articulo_padre_id');
        $table->unsignedBigInteger('articulo_hijo_id');
        $table->timestamps(); // solo por si quieres saber cuándo se creó la relación

        $table->foreign('articulo_padre_id')->references('id')->on('articulos')->onDelete('cascade');
        $table->foreign('articulo_hijo_id')->references('id')->on('articulos')->onDelete('cascade');

        // Opcional: evitar duplicados
        $table->unique(['articulo_padre_id', 'articulo_hijo_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articulos_componentes');
    }
};
