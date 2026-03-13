<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoPartitura extends Model
{
    use HasFactory;

    protected $table = 'tipos_partitura';

    protected $fillable = ['nombre'];

    public const DEFAULTS = [
        'Concierto',
        'Sonata',
        'Viola y piano',
        'Estudios',
        'Tecnica',
        'Iniciacion',
    ];

    public static function allWithDefaults()
    {
        if (!static::query()->exists()) {
            foreach (self::DEFAULTS as $nombre) {
                static::firstOrCreate(['nombre' => $nombre]);
            }
        }

        return static::all();
    }


    // funcion que relaciona el tipo de partitura con las partituras que lo usan
    public function partituras()
    {
        return $this->hasMany(Partitura::class, 'tipo_partitura_id', 'id');
    }
}
