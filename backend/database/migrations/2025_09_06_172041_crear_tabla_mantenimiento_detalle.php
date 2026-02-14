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
        Schema::create('mantenimiento_detalle', function (Blueprint $table) {
            //
            $table->id();
            $table->unsignedBigInteger('mantenimiento_id');
            $table->unsignedBigInteger('repuesto_id');
            $table->float('precio', 2);
            $table->float('factura_numero');
            $table->unsignedBigInteger('proveedor_id');
            $table->string('documento', 20);
            $table->tinyInteger('estado');
            $table->date('fecha_creacion');

            $table->foreign('mantenimiento_id')->references('id')->on('mantenimiento');
            $table->foreign('repuesto_id')->references('id')->on('repuesto');
            $table->foreign('proveedor_id')->references('id')->on('proveedor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mantenimiento_detalle', function (Blueprint $table) {
            //
        });
    }
};
