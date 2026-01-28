<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class estado_cita extends Model
{
    protected $table = 'estados_citas';
    protected $primaryKey = 'id_estado_cita';

    protected $fillable = ['descripcion_estado'];

    public function citas()
    {
        return $this->hasMany(cita::class, 'id_estado_cita');
    }
}
