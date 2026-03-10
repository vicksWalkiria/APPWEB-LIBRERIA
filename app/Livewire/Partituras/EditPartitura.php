<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use App\Models\User;
use App\Notifications\PartituraAsignada;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.app')]
class EditPartitura extends Component
{
    use WithFileUploads;

    public Partitura $partitura;
    public $nombre, $compositor, $tipo_partitura_id, $estante, $archivo_nuevo;

    public function mount(Partitura $partitura)
    {
        // Solo el dueño puede editar su partitura
        if ($partitura->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        $this->partitura = $partitura;
        $this->nombre = $partitura->nombre;
        $this->compositor = $partitura->compositor;
        $this->tipo_partitura_id = $partitura->tipo_partitura_id;
        $this->estante = $partitura->estante;
    }

    public function update()
    {
        if ($this->partitura->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        $this->validate([
            'nombre' => 'required|min:3',
            'compositor' => 'required',
            'tipo_partitura_id' => 'required|exists:tipos_partitura,id',
            'archivo_nuevo' => 'nullable|mimes:pdf|max:10240',
        ]);

        $datos = [
            'nombre' => $this->nombre,
            'compositor' => $this->compositor,
            'tipo_partitura_id' => $this->tipo_partitura_id,
            'estante' => $this->estante,
        ];

        if ($this->archivo_nuevo) {
            if ($this->partitura->archivo_pdf) {
                Storage::disk('public')->delete($this->partitura->archivo_pdf);
            }
            $datos['archivo_pdf'] = $this->archivo_nuevo->store('partituras', 'public');
        }

        // 1. Guardamos los cambios
        $this->partitura->update($datos);


        $usuarioDueño = User::find($this->partitura->user_id);

        if ($usuarioDueño) {

            $usuarioDueño->notify(new PartituraAsignada($this->partitura, 'actualizada'));
        }

        if (Auth::user()->is_admin && $this->partitura->user_id !== Auth::id()) {
            return redirect()->route('partituras.index', ['user_id' => $this->partitura->user_id]);
        }

        return redirect()->route('partituras.index');
    }

    public function render()
    {
        return view('livewire.partituras.edit-partitura', [
            'tipos' => TipoPartitura::all()
        ]);
    }
}
