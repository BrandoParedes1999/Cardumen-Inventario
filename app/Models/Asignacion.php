<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{
    protected $table = 'asignaciones';
    protected $fillable = [
        'articulo_id', 'empleado_id', 'entregado_por', 'fecha_asignacion',
        'fecha_devolucion', 'estado', 'ruta_pdf', 'observaciones'
    ];
    public $timestamps = false;
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'updated_at';

    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'articulo_id');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function entregadoPor()
    {
        return $this->belongsTo(Empleado::class, 'entregado_por');
    }

    public function evidencias()
    {
        return $this->hasMany(AsignacionEvidencia::class, 'asignacion_id');
    }
}