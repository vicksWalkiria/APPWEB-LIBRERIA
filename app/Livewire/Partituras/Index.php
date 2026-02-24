<?php

namespace App\Livewire\Partituras;

use Livewire\Component;

use Livewire\Attributes\Layout;

class Index extends Component
{
    public $search = '';
    // TODO se podria agregar paginación si se prefiere
    // decimos qué layout usar
    #[Layout('layouts.app')]
    public function render() {
    $partituras = \App\Models\Partitura::with('tipo')
        ->where(function($query) {
            $query->where('nombre', 'like', '%' . $this->search . '%')
                ->orWhere('compositor', 'like', '%' . $this->search . '%');
                //->orWhere('estante_o_caja', 'like', '%' . $this->search . '%'); --para buscar también por estante o caja--
        })
        ->get();

    return view('livewire.partituras.index', [
        'partituras' => $partituras
    ]);
}

// funcion delete
public function delete($id) {
    //Buscar la partitura
    $partitura = \App\Models\Partitura::findOrFail($id);

    // el user autentificado tiene que ser dueño de la partitura para borrarla
    if ($partitura->user_id !== auth()->id()) { //esto si va pero da error por el Intelephense
        session()->flash('error', 'No tienes permiso para borrar esta partitura.');
        return;
    }

    $partitura->delete();

    session()->flash('message', 'Partitura eliminada correctamente.');
}
}
