<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuario', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->string('apellido', 50);
            $table->string('usuario');
            $table->string('contraseña', 50);
            $table->tinyInteger('tipo_documento');
            $table->string('numero_documento');
            $table->tinyInteger('tipo');
            $table->date('fecha_nacimiento')->nullable();
            $table->tinyInteger('estado');
            $table->dateTime('fecha_creacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
