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

    public $nombre, $compositor, $tipo_partitura_id, $estante_o_caja, $archivo;
    #[Layout('layouts.app')]
    protected $rules = [
        'nombre' => 'required|min:3',
        'compositor' => 'required',
        'tipo_partitura_id' => 'required|exists:tipos_partitura,id',
        'archivo' => 'required|mimes:pdf|max:10240',
    ];

    public function save()
    {
        $this->validate();

        $rutaPdf = $this->archivo->store('partituras', 'public');

        Partitura::create([
            'nombre' => $this->nombre,
            'compositor' => $this->compositor,
            'tipo_partitura_id' => $this->tipo_partitura_id,
            'estante_o_caja' => $this->estante_o_caja,
            'archivo_pdf' => $rutaPdf,
            'user_id' => Auth::id(),
        ]);

        session()->flash('message', 'Partitura guardada correctamente.');
        return redirect()->route('partituras.index');
    }

    public function render()
    {
        return view('livewire.partituras.create-partitura', [
            'tipos' => TipoPartitura::all()
        ]);
    }
}
