<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresas';
    protected $primaryKey = 'id';
    public $timestamps = false; // porque usamos creado_en y updated_at manual, podemos poner true si agregamos updated_at. Para simplificar, pongamos false y manejamos manual.
    // Pero si quieres usar timestamps automáticos, define $timestamps = true y renombra los campos. Es más fácil usar created_at y updated_at.
    // Recomiendo ajustar las migraciones para usar created_at y updated_at, y dejar de lado creado_en.
    // Pero si prefieres seguir con creado_en, define:
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'updated_at';
    protected $fillable = ['nombre', 'logo'];
    
    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'empresa_id');
    }
    
    public function categorias()
    {
        return $this->hasMany(Categoria::class, 'empresa_id');
    }
    
    public function articulos()
    {
        return $this->hasMany(Articulo::class, 'empresa_id');
    }
}