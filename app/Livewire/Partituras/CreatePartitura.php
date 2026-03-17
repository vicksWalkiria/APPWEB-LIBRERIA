<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use App\Notifications\PartituraAsignada;
use Illuminate\Support\Facades\Auth;

class CreatePartitura extends Component
{
    // Método para compatibilidad con tests y vistas antiguas
    public function guardar()
    {
        return $this->save();
    }
    use WithFileUploads;


    public $nombre, $compositor, $tipo_partitura_id, $estante, $archivo_pdf, $userId;


    public $showingModal = false;

    protected $rules = [
        'nombre' => 'required|min:3',
        'compositor' => 'required',
        'tipo_partitura_id' => 'required|exists:tipos_partitura,id',
        'archivo_pdf' => 'required|mimes:pdf|max:10240',
        'archivo_pdf' => 'required|mimes:pdf|max:10240',
    ];

    public function mount($user = null)
    {
        // Determinamos para quién es la partitura (Lógica para Admin)
        if (is_object($user)) {
            $this->userId = $user->id;
        } elseif ($user) {
            $this->userId = $user;
        } else {
            $this->userId = Auth::id();
        }
    }

    public function save()
{
    $this->validate();



    $idDestino = request('user_id') ?? $this->userId;

    if (!Auth::user()->is_admin || !$idDestino) {
        $idDestino = Auth::id();
    }

    $rutaPdf = $this->archivo_pdf->store('partituras', 'public');


    $partitura = Partitura::create([
        'nombre'            => $this->nombre,
        'compositor'        => $this->compositor,
        'tipo_partitura_id' => $this->tipo_partitura_id,
        'estante'           => $this->estante,
        'archivo_pdf'       => $rutaPdf,
        'user_id'           => $idDestino,
    ]);

    if (Auth::user()->is_admin && $idDestino != Auth::id()) {
        $usuarioDestino = \App\Models\User::find($idDestino);
        if ($usuarioDestino) {
            $usuarioDestino->notify(new PartituraAsignada($partitura, 'creada'));
        }
    }

    $this->reset(['nombre', 'compositor', 'tipo_partitura_id', 'estante', 'archivo_pdf']);
    $this->showingModal = false;

    session()->flash('message', 'Partitura guardada correctamente.');


    return redirect()->to('/biblioteca?user_id=' . $idDestino . '&page=1');
}

    public function render()
    {
        return view('livewire.partituras.create-partitura', [
            'tipos_db' => \App\Models\TipoPartitura::allWithDefaults()
        ]);
    }
}
