<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class dia extends Model
{
    protected $table = 'dias';
    protected $primaryKey = 'id_dia';

    protected $fillable = ['nombre_dia'];

    public function disponibilidades()
    {
        return $this->hasMany(disponibilidad_especialista::class, 'id_dia');
    }
}
