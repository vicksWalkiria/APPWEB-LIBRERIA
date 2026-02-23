<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use App\Models\Partitura;
use Livewire\Attributes\Layout; // <--- 1. Importamos el atributo

class Index extends Component
{
    public $search = '';

    // 2. Le decimos qué layout usar aquí arriba
    #[Layout('layouts.app')]
    public function render()
    {
        $partituras = Partitura::where('titulo', 'like', '%' . $this->search . '%')
            ->orWhere('autor', 'like', '%' . $this->search . '%')
            ->get();

        return view('livewire.partituras.index', [
            'partituras' => $partituras
        ]);
    }
}
