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
    Schema::create('asignacion_evidencias', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('asignacion_id');
        $table->string('ruta_imagen', 255);
        $table->enum('tipo', ['asignacion','devolucion'])->default('asignacion');
        $table->timestamp('creado_en')->useCurrent();
        $table->timestamps(); // opcional

        $table->foreign('asignacion_id')->references('id')->on('asignaciones')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignacion_evidencias');
    }
};
