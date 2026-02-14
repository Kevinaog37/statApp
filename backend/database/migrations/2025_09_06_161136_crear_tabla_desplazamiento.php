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
        Schema::create('Desplazamiento', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->unsignedBigInteger('conductor_id');
            $table->string('firma_conductor');
            $table->unsignedBigInteger('vehiculo_id');
            $table->float('km_inicial', 2);
            $table->float('km_final', 2);
            $table->float('km_recorridos');
            $table->float('desplazamiento', 2);
            $table->integer('estado');

            $table->foreign('conductor_id')->references('id')->on('conductor');
            $table->foreign('vehiculo_id')->references('id')->on('vehiculo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Desplazamiento', function (Blueprint $table) {
            //
        });
    }
};
