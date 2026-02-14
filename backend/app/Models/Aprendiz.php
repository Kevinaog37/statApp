<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aprendiz extends Model
{
    protected $table = "aprendiz";
    public $timestamps = false;

    // Campos que se pueden asignar masivamente
    protected $fillable = ['usuario_id', 'fecha_ingreso', 'categoria', 'estado'];
}
