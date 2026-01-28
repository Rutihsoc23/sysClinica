<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class paciente extends Model
{
    protected $table = 'pacientes';
    protected $primaryKey = 'id_paciente';

    protected $fillable = [
        'nombres_paciente',
        'apellidop_paciente',
        'apellidom_paciente',
        'dni_paciente',
        'telefono_paciente'
    ];

    public function citas()
    {
        return $this->hasMany(cita::class, 'id_paciente');
    }
}
