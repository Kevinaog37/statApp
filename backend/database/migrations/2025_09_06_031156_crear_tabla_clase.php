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
        Schema::create('clase', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->unsignedBigInteger('conductor_id');
            $table->string('firma_conductor');
            $table->unsignedBigInteger('vehiculo_id');
            $table->integer('cantidad');
            $table->float('km_inicial',2);
            $table->float('km_final',2);
            $table->float('km_recorridos',2);
            $table->float('promedio',2);
            $table->tinyInteger('estado');
            $table->date('fecha_creacion');

            $table->foreign('conductor_id')->references('id')->on('conductor');
            $table->foreign('vehiculo_id')->references('id')->on('conductor');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clase', function (Blueprint $table) {
            //
        });
    }
};
