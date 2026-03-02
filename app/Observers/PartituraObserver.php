<?php

namespace App\Observers;

use App\Models\Partitura;
use Illuminate\Support\Facades\Storage;

class PartituraObserver
{


    /**
     * Handle the Partitura "deleted" event.
     */
    public function deleted(Partitura $partitura): void
    {
        if ($partitura->archivo_pdf) {
            Storage::disk('public')->delete($partitura->archivo_pdf);
        }
    }


}
