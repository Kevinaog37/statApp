<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conductor extends Model
{
    protected $table = "conductor";
    public $timestamps = false;

    protected $fillable = ['usuario_id','fecha_ingreso','estado'];
}
