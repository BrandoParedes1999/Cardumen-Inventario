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
    Schema::create('articulos', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('empresa_id');
        $table->unsignedBigInteger('categoria_id');
        $table->string('nombre', 150);
        $table->string('marca', 100)->nullable();
        $table->string('modelo', 100)->nullable();
        $table->string('numero_serie', 150)->unique()->nullable();
        $table->string('factura_pdf', 255)->nullable();
        $table->string('imagen', 255)->nullable();
        $table->date('fecha_adquisicion')->nullable();
        $table->enum('estado', ['disponible','asignado','mantenimiento','perdido','dado_de_baja'])->default('disponible');
        $table->timestamp('creado_en')->useCurrent();
        $table->timestamp('updated_at')->nullable();

        $table->foreign('empresa_id')->references('id')->on('empresas')->onDelete('cascade');
        $table->foreign('categoria_id')->references('id')->on('categorias');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articulos');
    }
};
