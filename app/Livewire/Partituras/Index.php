<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

class Index extends Component
{
    use WithFileUploads;


    public $showingModal = false;
    public $search = '';


    public $nombre, $compositor, $estante, $archivo_pdf;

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
            ->latest()
            ->get();

        return view('livewire.partituras.index', [
            'partituras' => $partituras
        ]);
    }

    public function showCreateModal()
    {
        $this->showingModal = true;
    }

    // Mantenemos la función de guardar que trae el front
    public function guardar()
    {
        $this->validate([
            'nombre' => 'required|min:3',
            'compositor'  => 'required|min:2',
            'estante'=> 'nullable',
            'archivo_pdf' => 'required|mimes:pdf|max:10240',
        ]);

        $rutaPdf = $this->archivo_pdf->store('partituras', 'public');

        Partitura::create([
            'nombre'   => $this->nombre,
            'compositor' => $this->compositor,
            'estante'  => $this->estante,
            'archivo_pdf' => $rutaPdf,
            'user_id' => auth()->id(),
            'tipo_partitura_id' => 1, // Valor por defecto
        ]);

        $this->showingModal = false;
        // creamos el modal via alpine
        $this->dispatch('close-modal', 'create-partitura-modal');

        $this->reset(['nombre', 'compositor', 'estante', 'archivo_pdf']);
        session()->flash('message', '¡Partitura añadida con éxito!');
    }

    public function delete($id)
    {
        // Buscamos la partitura
        $partitura = Partitura::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Borramos el archivo del storage antes de borrar el registro
        if ($partitura->archivo_pdf) {
            Storage::disk('public')->delete($partitura->archivo_pdf);
        }

        $partitura->delete();
        session()->flash('message', 'Partitura eliminada correctamente.');
    }
}
