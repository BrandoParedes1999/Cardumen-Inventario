<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Empleado extends Authenticatable
{
    use Notifiable;

    protected $table = 'empleados';
    protected $fillable = [
        'empresa_id', 'nombre', 'area', 'puesto', 'email', 'password', 
        'rol', 'estado'
    ];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'email_verified_at' => 'datetime', // si usas verificación de email
    ];
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'updated_at';

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }

    public function asignacionesRecibidas()
    {
        return $this->hasMany(Asignacion::class, 'empleado_id');
    }

    public function asignacionesEntregadas()
    {
        return $this->hasMany(Asignacion::class, 'entregado_por');
    }

    public function isAdmin()
    {
        return $this->rol === 'admin';
    }

    public function isSupervisor()
    {
        return $this->rol === 'supervisor';
    }

    public function isEmpleado()
    {
        return $this->rol === 'empleado';
    }
}