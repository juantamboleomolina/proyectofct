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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            // La fecha y hora de la clase (Ej: 2024-03-10 10:00:00)
            $table->dateTime('start_time');
            // Si está false, está libre. Si está true, está ocupada.
            $table->boolean('is_reserved')->default(false);
            // Guardaremos el teléfono del alumno que reservó (para WhatsApp luego)
            // Lo dejamos nullable porque al principio el hueco está libre (sin dueño)
            $table->string('student_phone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
