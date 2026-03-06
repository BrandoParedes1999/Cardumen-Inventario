<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('logo', 255)->nullable();
            $table->timestamp('creado_en')->useCurrent(); // igual a CURRENT_TIMESTAMP
            $table->timestamps(); // agrega created_at y updated_at, puedes omitirlas si prefieres, pero las dejamos para conveniencia
        });
    }

    public function down()
    {
        Schema::dropIfExists('empresas');
    }
};