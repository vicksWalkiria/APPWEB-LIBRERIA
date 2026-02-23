<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Partitura extends Model
{
    use HasFactory;

    protected $table = 'partituras';

    protected $fillable = [
        'nombre',
        'compositor',
        'tipo_partitura',
        'estante_o_caja',
        'archivo_pdf',
    ];

    protected $appends = ['archivo_pdf_url'];

   
    // esta funcion define la relacion entre la partitura y su tipo
    public function tipoPartitura()
    {
        return $this->belongsTo(TipoPartitura::class, 'tipo_partitura', 'nombre');
    }


    //esta funcion se encarga de generar la url publica para acceder al archivo pdf almacenado, 
    +
    public function getArchivoPdfUrlAttribute(): ?string
    {
        if (! $this->archivo_pdf) {
            return null;
        }

        return Storage::disk('public')->url($this->archivo_pdf);
    }
}
