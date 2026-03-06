<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

class Index extends Component
{
    use WithFileUploads;

    public $showingModal = false;
    public $search = '';
    public $filtroTipo = '';
    public $soloFavoritas = false;
    public $editingPartituraId = null; // saber si estamos editando o creando
    public $userIdFilter;

    protected $queryString = [
        'userIdFilter' => ['except' => '', 'as' => 'user_id'],
        'search' => ['except' => ''],
        'filtroTipo' => ['except' => ''],
    ];

    public $nombre, $compositor, $estante, $archivo_pdf, $tipo_partitura_id;


    public function mount()
{
    $this->userIdFilter = request()->query('user_id');
}

public function updatingSearch()
{
    $this->resetPage();
}


public function updatingFiltroTipo()
{
    $this->resetPage();
}


public function toggleFavorite($id)
{
    $partitura = Partitura::findOrFail($id);

    if ($partitura->user_id !== auth()->id()) {
        session()->flash('error', 'Solo puedes marcar como favoritas tus propias partituras.');
        return;
    }
    $partitura->update([
        'is_favorite' => !$partitura->is_favorite
    ]);
}

public function updatingSoloFavoritas()
{
    $this->resetPage();
}

    #[Layout('layouts.app')]
    public function render()
{
    $query = Partitura::with('tipo');


    if ($this->userIdFilter) {

        $query->where('user_id', $this->userIdFilter);
    } elseif (!auth()->user()?->is_admin) {

        $query->where('user_id', auth()->id());
    }


    // Buscador global
    $query->where(function($q) {
        $q->where('nombre', 'like', '%' . $this->search . '%')
            ->orWhere('compositor', 'like', '%' . $this->search . '%')
            ->orWhere('estante', 'like', '%' . $this->search . '%');
    })
    // Filtro por tipo de partitura
    ->when($this->filtroTipo, function($q) {
        $q->whereHas('tipo', function($subQ) {
            $subQ->where('nombre', $this->filtroTipo);
        });
    })
    // Filtro de favoritas
    ->when($this->soloFavoritas, function($q) {
        $q->where('is_favorite', true);
    })
    ->latest();

    return view('livewire.partituras.index', [
        'partituras' => $query->paginate(12),
        'tipos_db' => TipoPartitura::all()
    ]);
}

    public function showCreateModal()
    public function showCreateModal()
    {
        $this->showingModal = true;
    }

    public function guardar()
    public function guardar()
    {
        // Si estamos editando, el PDF es opcional. Si es nueva, es obligatorio.
        $this->validate([
            'nombre' => 'required|min:3',
            'compositor'  => 'required|min:2',
            'compositor'  => 'required|min:2',
            'tipo_partitura_id' => 'required|exists:tipos_partitura,id',
            'archivo_pdf' => 'required|mimes:pdf|max:10240',
        ]);

        if ($this->editingPartituraId) {
            // LÓGICA DE ACTUALIZACIÓN
            $partitura = Partitura::findOrFail($this->editingPartituraId);

            $datos = [
                'nombre' => $this->nombre,
                'compositor' => $this->compositor,
                'estante' => $this->estante,
                'tipo_partitura_id' => $this->tipo_partitura_id,
            ];

            // Si subió un PDF nuevo, borramos el viejo y guardamos el nuevo
            if ($this->archivo_pdf) {
                if ($partitura->archivo_pdf) {
                    Storage::disk('public')->delete($partitura->archivo_pdf);
                }
                $datos['archivo_pdf'] = $this->archivo_pdf->store('partituras', 'public');
            }

            $partitura->update($datos);
            session()->flash('message', '¡Partitura actualizada con éxito!');

        } else {
            // LÓGICA DE CREACIÓN (Tu código original)
            $rutaPdf = $this->archivo_pdf->store('partituras', 'public');

            Partitura::create([
                'nombre'    => $this->nombre,
                'compositor' => $this->compositor,
                'estante'   => $this->estante,
                'archivo_pdf' => $rutaPdf,
                'user_id' => auth()->id(),
                'tipo_partitura_id' => $this->tipo_partitura_id,
            ]);
            session()->flash('message', '¡Partitura añadida con éxito!');
        }

        $this->cerrarModal();
    }

    // Función auxiliar para limpiar todo al cerrar
    public function cerrarModal()
    {
        $this->showingModal = false;
        $this->dispatch('close-modal', 'create-partitura-modal');
        $this->reset(['nombre', 'compositor', 'estante', 'archivo_pdf', 'tipo_partitura_id']);

        session()->flash('message', '¡Partitura añadida con éxito!');
    }

    public function edit($id)
{
    $partitura = Partitura::findOrFail($id);

    // Seguridad: O es el dueño o es admin
    if ($partitura->user_id !== auth()->id() && !auth()->user()->is_admin) {
        return;
    }

    $this->editingPartituraId = $id;
    $this->nombre = $partitura->nombre;
    $this->compositor = $partitura->compositor;
    $this->estante = $partitura->estante;
    $this->tipo_partitura_id = $partitura->tipo_partitura_id;
    // No cargamos el PDF aquí por seguridad/rendimiento

    $this->showingModal = true;
}

    public function delete($id)
{
    $partitura = Partitura::findOrFail($id);

    // Seguridad: Solo el dueño o un admin pueden borrar
    if ($partitura->user_id === auth()->id() || auth()->user()->is_admin) {
        if ($partitura->archivo_pdf) {
            Storage::disk('public')->delete($partitura->archivo_pdf);
        }
        $partitura->delete();
        session()->flash('message', 'partitura eliminada correctamente.');
    }
}
}
