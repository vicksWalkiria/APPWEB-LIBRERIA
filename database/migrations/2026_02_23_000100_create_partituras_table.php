<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones.
     */
    public function up(): void
    {
        Schema::create('partituras', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('compositor');
            $table->enum('tipo_partitura', [
                'Concierto',
                'Sonata',
                'Viola y piano',
                'Estudios',
                'Técnica',
                'Iniciación',
            ]);
            $table->string('estante_o_caja');
            $table->string('archivo_pdf');
            $table->timestamps();
        });
    }

    /**
     * Revierte las migraciones.
     */
    public function down(): void
    {
        Schema::dropIfExists('partituras');
    }
};
