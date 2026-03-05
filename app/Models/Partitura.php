<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Partitura extends Model
{
    use HasFactory;

    protected $table = 'partituras';

    protected $fillable = [
        'nombre',
        'compositor',
        'tipo_partitura_id',
        'estante',
        'archivo_pdf',
        'user_id',
        'is_favorite'
    ];


    protected $appends = ['archivo_pdf_url'];


    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoPartitura::class, 'tipo_partitura_id');
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function getArchivoPdfUrlAttribute(): ?string
    {
        if (!$this->archivo_pdf) {
            return null;
        }

        return Storage::disk('public')->url($this->archivo_pdf); //Esto da un error porque detecta el metodo url pero si funciona
    }
}
