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
        Schema::create('repuesto', function (Blueprint $table) {
            //
            $table->id();
            $table->string('nombre');
            $table->string('detalle');
            $table->unsignedBigInteger('proveedor_id');
            $table->integer('estado');

            $table->foreign('proveedor_id')->references('id')->on('proveedor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('repuesto', function (Blueprint $table) {
            //
        });
    }
};
