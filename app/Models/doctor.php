<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $table = 'doctores';
    protected $primaryKey = 'id_doctor';

    protected $fillable = [
        'nombres_doctor',
        'apellidop_doctor',
        'apellidom_doctor',
        'dni_doctor',
        'telefono_doctor',
        'id_especialidad'
    ];

    public function especialidad()
    {
        return $this->belongsTo(especialidad::class, 'id_especialidad');
    }

    public function citas()
    {
        return $this->hasMany(cita::class, 'id_doctor');
    }

    public function disponibilidades()
    {
        return $this->hasMany(disponibilidad_especialista::class, 'id_doctor');
    }
}
