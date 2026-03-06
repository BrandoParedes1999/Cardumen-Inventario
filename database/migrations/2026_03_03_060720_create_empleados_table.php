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
    Schema::create('empleados', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('empresa_id');
        $table->string('nombre', 150);
        $table->string('area', 100)->nullable();
        $table->string('puesto', 100)->nullable();
        $table->string('email', 150)->unique()->nullable();
        $table->string('password');
        $table->enum('rol', ['admin', 'supervisor', 'empleado'])->default('empleado');
        $table->enum('estado', ['activo', 'inactivo'])->default('activo');
        $table->timestamp('creado_en')->useCurrent();
        $table->timestamp('updated_at')->nullable();
        
        $table->foreign('empresa_id')->references('id')->on('empresas')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
