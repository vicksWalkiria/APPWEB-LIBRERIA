<?php

namespace App\Livewire\Partituras;

use Livewire\Component;

use Livewire\Attributes\Layout;

class Index extends Component
{
    public $search = '';

    // decimos qué layout usar aquí arriba
    #[Layout('layouts.app')]
    public function render()
{
    $partituras = \App\Models\Partitura::with('tipo')
        ->where(function($query) {
            $query->where('nombre', 'like', '%' . $this->search . '%')
                ->orWhere('compositor', 'like', '%' . $this->search . '%');
        })
        ->get();

    return view('livewire.partituras.index', [
        'partituras' => $partituras
    ]);
}
}
