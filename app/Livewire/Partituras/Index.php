<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use App\Models\TipoPartitura;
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

    public $nombre, $compositor, $estante, $archivo_pdf, $tipo_partitura_id;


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
    $partitura = Partitura::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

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
        $query = Partitura::with('tipo')
            ->where('user_id', auth()->id())

            ->where(function($q) {
                $q->where('nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('compositor', 'like', '%' . $this->search . '%')
                    ->orWhere('estante', 'like', '%' . $this->search . '%');
            })

            ->when($this->filtroTipo, function($q) {
                $q->whereHas('tipo', function($subQ) {
                    $subQ->where('nombre', $this->filtroTipo);
                });
            })

            ->when($this->soloFavoritas, function($q) {
                $q->where('is_favorite', true);
            })
            ->latest(); // Ordenamos por fecha de creación


        return view('livewire.partituras.index', [
            'partituras' => $query->paginate(12),
            'tipos_db' => TipoPartitura::all()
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

    public function delete($id)
    {
        $partitura = Partitura::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($partitura->archivo_pdf) {
            Storage::disk('public')->delete($partitura->archivo_pdf);
        }

        $partitura->delete();
        session()->flash('message', 'Partitura eliminada correctamente.');
    }
}
