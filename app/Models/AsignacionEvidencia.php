<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsignacionEvidencia extends Model
{
    protected $table = 'asignacion_evidencias';
    protected $fillable = ['asignacion_id', 'ruta_imagen', 'tipo'];
    public $timestamps = false;
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'updated_at';

    public function asignacion()
    {
        return $this->belongsTo(Asignacion::class, 'asignacion_id');
    }
}