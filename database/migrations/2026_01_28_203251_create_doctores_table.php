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
        Schema::create('doctores', function (Blueprint $table) {
            $table->id('id_doctor');
            $table->string('nombres_doctor', 100);
            $table->string('apellidop_doctor', 50);
            $table->string('apellidom_doctor', 50);
            $table->string('dni_doctor', 8)->unique();
            $table->string('telefono_doctor', 15);

            $table->foreignId('id_especialidad')
                ->constrained('especialidades', 'id_especialidad');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctores');
    }
};
