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
        Schema::create('disponibilidad_especialistas', function (Blueprint $table) {
            $table->id('id_disponibilidad');

            $table->foreignId('id_doctor')
                ->constrained('doctores', 'id_doctor');

            $table->foreignId('id_dia')
                ->constrained('dias', 'id_dia');

            $table->time('hora_inicio');
            $table->time('hora_fin');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disponibilidad_especialistas');
    }
};
