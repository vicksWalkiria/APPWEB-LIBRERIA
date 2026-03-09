<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class CreatePartitura extends Component
{
    use WithFileUploads;

    public $nombre, $compositor, $tipo_partitura_id, $estante, $archivo_pdf;
    public bool $showingModal = true; // usado por la vista modal compartida

    #[Layout('layouts.app')]
    protected $rules = [
        'nombre' => 'required|min:3',
        'compositor' => 'required',
        'tipo_partitura_id' => 'required|exists:tipos_partitura,id',
        'archivo_pdf' => 'required|mimes:pdf|max:10240',
    ];

    public function guardar()
    {
        $this->validate();

        $rutaPdf = $this->archivo_pdf->store('partituras', 'public');

        Partitura::create([
            'nombre' => $this->nombre,
            'compositor' => $this->compositor,
            'tipo_partitura_id' => $this->tipo_partitura_id,
            'estante' => $this->estante,
            'archivo_pdf' => $rutaPdf,
            'user_id' => Auth::id(),
        ]);

        session()->flash('message', 'Partitura guardada correctamente.');
        return redirect()->route('partituras.index');
    }

    // Alias por compatibilidad si se usa wire:submit="save" en algún lugar
    public function save()
    {
        return $this->guardar();
    }

    public function render()
    {
        return view('livewire.partituras.create-partitura', [
            'tipos_db' => TipoPartitura::all(),
        ]);
    }
}
