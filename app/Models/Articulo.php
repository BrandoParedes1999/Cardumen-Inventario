<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    protected $table = 'articulos';
    protected $fillable = [
        'empresa_id', 'categoria_id', 'nombre', 'marca', 'modelo',
        'numero_serie', 'factura_pdf', 'imagen', 'fecha_adquisicion', 'estado'
    ];
    public $timestamps = false;
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'updated_at';

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function componentesPadre()
    {
        return $this->belongsToMany(Articulo::class, 'articulos_componentes', 'articulo_hijo_id', 'articulo_padre_id');
    }

    public function componentesHijo()
    {
        return $this->belongsToMany(Articulo::class, 'articulos_componentes', 'articulo_padre_id', 'articulo_hijo_id');
    }

    public function asignaciones()
    {
        return $this->hasMany(Asignacion::class, 'articulo_id');
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoArticulo::class, 'articulo_id');
    }

    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class, 'articulo_id');
    }
}