<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partitura extends Model
{
    protected $fillable = [
        'titulo',
        'autor',
        'instrumento',
        'ubicacion',
        'archivo_path',
        'user_id'
    ];

    // Relación con el usuario que subió la partitura
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
