<?php
namespace App\Livewire\Partituras;
use App\Notifications\PartituraAsignada;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;

class Index extends Component
{
    use WithFileUploads, WithPagination;

    #[Url(as: 'user_id')]
    public $userIdFilter;

    public $search = '';
    public $filtroTipo = '';
    public $soloFavoritas = false;
    public $showingModal = false;
    public $editingPartituraId = null;
    public $nombre, $compositor, $estante, $archivo_pdf, $tipo_partitura_id;

    protected $queryString = [
        'search' => ['except' => ''],
        'filtroTipo' => ['except' => ''],
    ];

public function mount()
{
    if (auth()->user()->is_admin) {
        // Si no hay usuario en la URL, usamos el del admin
        $this->userIdFilter = $this->userIdFilter ?: auth()->id();
    } else {
        // Usuario normal siempre ve su biblioteca
        $this->userIdFilter = auth()->id();
    }
}

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFiltroTipo() { $this->resetPage(); }
    public function updatingSoloFavoritas() { $this->resetPage(); }

    public function toggleFavorite($id)
    {
        $partitura = Partitura::findOrFail($id);

        if ($partitura->user_id !== auth()->id() && !auth()->user()->is_admin) {
            session()->flash('error', 'No tienes permiso para marcar esta partitura.');
            return;
        }

        $partitura->update([
            'is_favorite' => !$partitura->is_favorite
        ]);
    }

    #[Layout('layouts.app')]
public function render()
{
    // Leer siempre el user_id de la URL si existe
    $idUrl = request()->query('user_id');

    if ($idUrl) {
        $this->userIdFilter = $idUrl;
    }

    $query = Partitura::with('tipo');

    $idAMostrar = $this->userIdFilter ?: auth()->id();
    $query->where('user_id', $idAMostrar);

    // Buscador
    $query->where(function($q) {
        $q->where('nombre', 'like', '%' . $this->search . '%')
          ->orWhere('compositor', 'like', '%' . $this->search . '%')
          ->orWhere('estante', 'like', '%' . $this->search . '%');
    });

    if ($this->filtroTipo) {
        $query->whereHas('tipo', function($q) {
            $q->where('nombre', $this->filtroTipo);
        });
    }

    if ($this->soloFavoritas) {
        $query->where('is_favorite', true);
    }

    return view('livewire.partituras.index', [
        'partituras' => $query->latest()->paginate(12),
        'tipos' => TipoPartitura::all(),
    ]);
}

    public function guardar()
    {
        $this->validate([
            'nombre' => 'required|min:3',
            'compositor'  => 'required|min:2',
            'tipo_partitura_id' => 'required|exists:tipos_partitura,id',
            'archivo_pdf' => $this->editingPartituraId ? 'nullable|mimes:pdf|max:10240' : 'required|mimes:pdf|max:10240',
        ]);

        if ($this->editingPartituraId) {
            $partitura = Partitura::findOrFail($this->editingPartituraId);
            $datos = [
                'nombre' => $this->nombre,
                'compositor' => $this->compositor,
                'estante' => $this->estante,
                'tipo_partitura_id' => $this->tipo_partitura_id,
            ];

            if ($this->archivo_pdf) {
                if ($partitura->archivo_pdf) {
                    Storage::disk('public')->delete($partitura->archivo_pdf);
                }
                $datos['archivo_pdf'] = $this->archivo_pdf->store('partituras', 'public');
            }

            $partitura->update($datos);

            // NOTIFICACIÓN DE ACTUALIZACIÓN
            if ($partitura->user) {
                $partitura->user->notify(new PartituraAsignada($partitura, 'actualizada'));
            }

            session()->flash('message', '¡Partitura actualizada!');
        } else {
            $rutaPdf = $this->archivo_pdf->store('partituras', 'public');
            $partitura = Partitura::create([
                'nombre'    => $this->nombre,
                'compositor' => $this->compositor,
                'estante'   => $this->estante,
                'archivo_pdf' => $rutaPdf,
                'user_id' => $this->userIdFilter ?: auth()->id(),
                'tipo_partitura_id' => $this->tipo_partitura_id,
            ]);

            // NOTIFICACIÓN DE CREACIÓN
            if ($partitura->user) {
                $partitura->user->notify(new PartituraAsignada($partitura, 'creada'));
            }

            session()->flash('message', '¡Partitura añadida!');
        }

        $this->cerrarModal();
    }

    public function cerrarModal()
    {
        $this->showingModal = false;
        $this->editingPartituraId = null;
        $this->reset(['nombre', 'compositor', 'estante', 'archivo_pdf', 'tipo_partitura_id']);
    }

    public function edit($id)
    {
        $partitura = Partitura::findOrFail($id);
        if ($partitura->user_id !== auth()->id() && !auth()->user()->is_admin) return;

        $this->editingPartituraId = $id;
        $this->nombre = $partitura->nombre;
        $this->compositor = $partitura->compositor;
        $this->estante = $partitura->estante;
        $this->tipo_partitura_id = $partitura->tipo_partitura_id;
        $this->showingModal = true;
    }

    public function delete($id)
    {
        $partitura = Partitura::findOrFail($id);

        if ($partitura->user_id === auth()->id() || auth()->user()->is_admin) {

            // NOTIFICACIÓN DE ELIMINACIÓN (Antes de borrarla)
            if ($partitura->user) {
                $partitura->user->notify(new PartituraAsignada($partitura, 'eliminada'));
            }

            if ($partitura->archivo_pdf) {
                Storage::disk('public')->delete($partitura->archivo_pdf);
            }
            $partitura->delete();

            session()->flash('message', '¡Partitura eliminada correctamente!');
        }
    }
}
