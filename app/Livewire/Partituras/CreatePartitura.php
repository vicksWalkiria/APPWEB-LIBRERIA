<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use Illuminate\Support\Facades\Auth;

class CreatePartitura extends Component
{
    use WithFileUploads;


    public $nombre, $compositor, $tipo_partitura_id, $estante, $archivo_pdf, $userId;


    public $showingModal = false;

    protected $rules = [
        'nombre' => 'required|min:3',
        'compositor' => 'required',
        'tipo_partitura_id' => 'required|exists:tipos_partitura,id',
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

    // 1. DETERMINAR EL DUEÑO REAL (Sin errores)
    // Prioridad 1: Si hay un ID en la URL (?user_id=), usamos ese.
    // Prioridad 2: Si no, usamos el ID que se capturó al cargar el componente.
    // Prioridad 3: Si todo falla y no soy admin, soy yo mismo.

    $idDestino = request('user_id') ?? $this->userId;

    if (!Auth::user()->is_admin || !$idDestino) {
        $idDestino = Auth::id();
    }

    $rutaPdf = $this->archivo_pdf->store('partituras', 'public');

    // 2. CREACIÓN ÚNICA
    Partitura::create([
        'nombre'            => $this->nombre,
        'compositor'        => $this->compositor,
        'tipo_partitura_id' => $this->tipo_partitura_id,
        'estante'           => $this->estante,
        'archivo_pdf'       => $rutaPdf,
        'user_id'           => $idDestino, // Usamos la variable local ciega
    ]);

    $this->reset(['nombre', 'compositor', 'tipo_partitura_id', 'estante', 'archivo_pdf']);
    $this->showingModal = false;

    session()->flash('message', 'Partitura guardada correctamente.');

    // 3. RECARGA LIMPIA
    // Esto mantendrá el tema oscuro y la URL con el user_id correcto.
    return $this->js('window.location.reload()');
}

    public function render()
    {
        return view('livewire.partituras.create-partitura', [
            'tipos_db' => \App\Models\TipoPartitura::all()
        ]);
    }
}
