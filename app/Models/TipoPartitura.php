<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoPartitura extends Model
{
    use HasFactory;

    protected $table = 'tipos_partitura';

    protected $fillable = ['nombre'];

   

    // funcion que relaciona el tipo de partitura con las partituras que lo usan
    public function partituras()
    {
        return $this->hasMany(Partitura::class, 'tipo_partitura', 'nombre');
    }
}
