<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoArticulo extends Model
{
    protected $table = 'movimientos_articulos';
    protected $fillable = ['articulo_id', 'empleado_id', 'tipo_movimiento', 'descripcion', 'realizado_por'];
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

    public function realizadoPor()
    {
        return $this->belongsTo(Empleado::class, 'realizado_por');
    }
}