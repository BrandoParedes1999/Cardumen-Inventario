<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ArticuloComponente extends Pivot
{
    protected $table = 'articulos_componentes';
    public $timestamps = false;
}