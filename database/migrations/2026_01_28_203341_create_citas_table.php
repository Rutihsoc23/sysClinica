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
        Schema::create('citas', function (Blueprint $table) {
            $table->id('id_cita');

            $table->foreignId('id_paciente')
                ->constrained('pacientes', 'id_paciente');

            $table->foreignId('id_doctor')
                ->constrained('doctores', 'id_doctor');

            $table->date('fecha_cita');
            $table->time('hora_inicio');
            $table->time('hora_fin');

            $table->foreignId('id_estado_cita')
                ->constrained('estados_citas', 'id_estado_cita');

            $table->text('observacion')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
