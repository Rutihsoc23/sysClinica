<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cita extends Model
{
    protected $table = 'citas';
    protected $primaryKey = 'id_cita';

    protected $fillable = [
        'id_paciente',
        'id_doctor',
        'fecha_cita',
        'hora_inicio',
        'hora_fin',
        'id_estado_cita',
        'observacion'
    ];

    public function paciente()
    {
        return $this->belongsTo(paciente::class, 'id_paciente');
    }

    public function doctor()
    {
        return $this->belongsTo(doctor::class, 'id_doctor');
    }

    public function estado()
    {
        return $this->belongsTo(estado_cita::class, 'id_estado_cita');
    }
}
