<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'usuario';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'apellido',
        'contraseña',
        'tipo_documento',
        'numero_documento',
        'tipo',
        'fecha_nacimiento',
        'estado',
        'fecha_creacion',
        'correo'
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'fecha_creacion' => 'datetime',
    ];

    public function getAuthPassword()
    {
        return $this->contraseña;
    }
}
