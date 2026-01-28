<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class disponibilidad_especialista extends Model
{
    protected $table = 'disponibilidad_especialistas';
    protected $primaryKey = 'id_disponibilidad';

    protected $fillable = [
        'id_doctor',
        'id_dia',
        'hora_inicio',
        'hora_fin'
    ];

    public function doctor()
    {
        return $this->belongsTo(doctor::class, 'id_doctor');
    }

    public function dia()
    {
        return $this->belongsTo(dia::class, 'id_dia');
    }
}
