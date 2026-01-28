<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class especialidad extends Model
{
    protected $table = 'especialidades';
    protected $primaryKey = 'id_especialidad';

    protected $fillable = ['nombre_especialidad'];

    public function doctores()
    {
        return $this->hasMany(doctor::class, 'id_especialidad');
    }
}

