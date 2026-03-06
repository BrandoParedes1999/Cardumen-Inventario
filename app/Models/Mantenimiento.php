<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mantenimiento extends Model
{
    protected $table = 'mantenimientos';
    protected $fillable = ['articulo_id', 'tipo', 'descripcion', 'costo', 'fecha_inicio', 'fecha_fin', 'proveedor'];
    public $timestamps = true; // usará created_at y updated_at

    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'articulo_id');
    }
}