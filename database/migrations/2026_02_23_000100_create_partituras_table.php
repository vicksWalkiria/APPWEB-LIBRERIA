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

        // Relación profesional con la tabla de tipos
        $table->foreignId('tipo_partitura_id')->constrained('tipos_partitura');

        $table->string('estante_o_caja')->nullable(); // esto lo pongo como opcional de momento
        $table->string('archivo_pdf');

        // Relación con el usuario que la sube
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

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
