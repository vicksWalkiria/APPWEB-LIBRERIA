<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;


class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $showingModal = false;
    public $search = '';
    public $filtroTipo = '';
    public $soloFavoritas = false;
    public $editingPartituraId = null;
    public $userIdFilter;
    public $confirmingDelete = false;
    public $partituraToDelete = null;

    protected $queryString = [
        'userIdFilter' => ['except' => '', 'as' => 'user_id'],
        'search' => ['except' => ''],
        'filtroTipo' => ['except' => ''],
    ];

    public $nombre, $compositor, $estante, $archivo_pdf, $tipo_partitura_id;

    public function mount(): void
    {
        $this->userIdFilter = request()->query('user_id');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFiltroTipo(): void
    {
        $this->resetPage();
    }

    public function updatingSoloFavoritas(): void
    {
        $this->resetPage();
    }

    public function toggleFavorite(int $id): void
    {
        $partitura = Partitura::findOrFail($id);

        if ($partitura->user_id !== auth()->id()) {
            session()->flash('error', 'Solo puedes marcar como favoritas tus propias partituras.');
            return;
        }

        $partitura->update([
            'is_favorite' => !$partitura->is_favorite,
        ]);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        // Cache de tipos para evitar consultas repetidas en cada request
        $tipos = Cache::remember('tipos_partitura_list', 3600, function () {
            return TipoPartitura::select('id', 'nombre')
                ->orderBy('nombre')
                ->get();
        });

        $query = Partitura::query()
            ->select(['id', 'nombre', 'compositor', 'estante', 'archivo_pdf', 'user_id', 'tipo_partitura_id', 'is_favorite'])
            ->with(['tipo:id,nombre']);

        if ($this->userIdFilter) {
            $query->where('user_id', $this->userIdFilter);
        } elseif (!auth()->user()?->is_admin) {
            $query->where('user_id', auth()->id());
        }

        $query
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($q2) use ($term) {
                    $q2->where('nombre', 'like', $term)
                        ->orWhere('compositor', 'like', $term)
                        ->orWhere('estante', 'like', $term);
                });
            })
            ->when($this->filtroTipo, function ($q) {
                $q->whereHas('tipo', function ($subQ) {
                    $subQ->where('nombre', $this->filtroTipo);
                });
            })
            ->when($this->soloFavoritas, function ($q) {
                $q->where('is_favorite', true);
            })
            ->latest();

        return view('livewire.partituras.index', [
            'partituras' => $query->paginate(12),
            'tipos_db' => $tipos,
        ]);
    }

    public function showCreateModal(): void
    {
        $this->showingModal = true;
    }

    public function guardar(): void
    {
        $this->validate([
            'nombre' => 'required|min:3',
            'compositor' => 'required|min:2',
            'tipo_partitura_id' => 'required|exists:tipos_partitura,id',
            'archivo_pdf' => $this->editingPartituraId ? 'nullable|mimes:pdf|max:10240' : 'required|mimes:pdf|max:10240',
        ]);

        if ($this->editingPartituraId) {
            $partitura = Partitura::findOrFail($this->editingPartituraId);

            abort_if($partitura->user_id !== auth()->id() && !auth()->user()?->is_admin, 403);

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
            session()->flash('message', '¡Partitura actualizada con éxito!');
        } else {
            $rutaPdf = $this->archivo_pdf->store('partituras', 'public');

            Partitura::create([
                'nombre' => $this->nombre,
                'compositor' => $this->compositor,
                'estante' => $this->estante,
                'archivo_pdf' => $rutaPdf,
                'user_id' => auth()->id(),
                'tipo_partitura_id' => $this->tipo_partitura_id,
            ]);
            session()->flash('message', '¡Partitura añadida con éxito!');
        }

        $this->cerrarModal();
    }

    public function cerrarModal(): void
    {
        $this->showingModal = false;
        $this->editingPartituraId = null;
        $this->reset(['nombre', 'compositor', 'estante', 'archivo_pdf', 'tipo_partitura_id']);
        $this->dispatch('close-modal', 'create-partitura-modal');
    }

    public function confirmDelete(int $id): void
    {
        $this->partituraToDelete = $id;
        $this->confirmingDelete = true;
    }

    public function deletePartitura(): void
    {
        $partitura = Partitura::where('id', $this->partituraToDelete)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($partitura->archivo_pdf) {
            Storage::disk('public')->delete($partitura->archivo_pdf);
        }

        $partitura->delete();

        $this->confirmingDelete = false;
        $this->partituraToDelete = null;

        session()->flash('message', 'Partitura eliminada correctamente.');
    }

    public function edit(int $id): void
    {
        $partitura = Partitura::findOrFail($id);

        if ($partitura->user_id !== auth()->id() && !auth()->user()?->is_admin) {
            abort(403);
        }

        $this->editingPartituraId = $id;
        $this->nombre = $partitura->nombre;
        $this->compositor = $partitura->compositor;
        $this->estante = $partitura->estante;
        $this->tipo_partitura_id = $partitura->tipo_partitura_id;

        $this->showingModal = true;
    }

    public function delete(int $id): void
    {
        $partitura = Partitura::findOrFail($id);

        if ($partitura->user_id === auth()->id() || auth()->user()?->is_admin) {
            if ($partitura->archivo_pdf) {
                Storage::disk('public')->delete($partitura->archivo_pdf);
            }
            $partitura->delete();
            session()->flash('message', 'Partitura eliminada correctamente.');
        }
    }

}
