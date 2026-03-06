<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use App\Models\TipoPartitura;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

class Index extends Component
{
    use WithFileUploads;

    public $showingModal = false;
    public $search = '';
    public $filtroTipo = '';

    public $nombre, $compositor, $estante, $archivo_pdf, $tipo_partitura_id;

    // 🔴 NUEVO PARA EL MODAL DE CONFIRMACIÓN NO LO QUITES MARCOS
    public $confirmingDelete = false;
    public $partituraToDelete = null;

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
            ->when($this->filtroTipo, function($query) {
                $query->whereHas('tipo', function($q) {
                    $q->where('nombre', $this->filtroTipo);
                });
            })
            ->latest()
            ->get();

        return view('livewire.partituras.index', [
            'partituras' => $query->paginate(12),
            'tipos_db' => $tipos,
        ]);
    }

    public function showCreateModal()
    {
        $this->showingModal = true;
    }

    public function guardar()
    {
        $this->validate([
            'nombre' => 'required|min:3',
            'compositor'  => 'required|min:2',
            'tipo_partitura_id' => 'required|exists:tipos_partitura,id',
            'archivo_pdf' => 'required|mimes:pdf|max:10240',
        ]);

        $rutaPdf = $this->archivo_pdf->store('partituras', 'public');

        Partitura::create([
            'nombre'    => $this->nombre,
            'compositor' => $this->compositor,
            'estante'   => $this->estante,
            'archivo_pdf' => $rutaPdf,
            'user_id' => auth()->id(),
            'tipo_partitura_id' => $this->tipo_partitura_id,
        ]);

        $this->showingModal = false;
        $this->dispatch('close-modal', 'create-partitura-modal');
        $this->reset(['nombre', 'compositor', 'estante', 'archivo_pdf', 'tipo_partitura_id']);

        session()->flash('message', '¡Partitura añadida con éxito!');
    }
 
    // 🔴 NUEVO: abre el modal NO LO QUITES MARCOS
    public function confirmDelete($id)
    {
        $this->partituraToDelete = $id;
        $this->confirmingDelete = true;
    }

    // 🔴 NUEVO: elimina realmente NO LO QUITES MARCOS
    public function deletePartitura()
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
}
