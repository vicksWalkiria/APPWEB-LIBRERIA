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
    public $filtroTipo = ''; // Nuevo filtro

    public $nombre, $compositor, $estante, $archivo_pdf, $tipo_partitura_id;

    #[Layout('layouts.app')]
    public function render()
    {
        $partituras = Partitura::with('tipo')
            ->where('user_id', auth()->id())
            ->where(function($query) {
                $query->where('nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('compositor', 'like', '%' . $this->search . '%')
                    ->orWhere('estante', 'like', '%' . $this->search . '%');
            })
            // Lógica para filtrar por el nombre del tipo
            ->when($this->filtroTipo, function($query) {
                $query->whereHas('tipo', function($q) {
                    $q->where('nombre', $this->filtroTipo);
                });
            })
            ->latest()
            ->get();

        return view('livewire.partituras.index', [
            'partituras' => $partituras,
            'tipos_db' => TipoPartitura::all() // Para cargar el select del modal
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