<?php

namespace App\Livewire\Partituras;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Partitura;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithFileUploads; 

    public $showingModal = false;
    public $titulo, $autor, $estante, $caja, $archivo_pdf;

    public function showCreateModal()
    {
        $this->showingModal = true;
    }

    public function guardar()
    {
        //Validación de requisitos
        $this->validate([
            'titulo' => 'required|min:3',
            'autor'  => 'required|min:2',
            'estante'=> 'nullable',
            'caja'   => 'nullable',
            'archivo_pdf' => 'required|mimes:pdf|max:10240',
        ]);

        // Guardado del archivo en storage/app/public/partituras
        // La ruta se guarda para que puedas gestionar el borrado, marquiñus
        $rutaPdf = $this->archivo_pdf->store('partituras', 'public');

        // Creación del registro en la base de datos
        Partitura::create([
            'titulo'   => $this->titulo,
            'autor'    => $this->autor,
            'estante'  => $this->estante,
            'caja'     => $this->caja,
            'pdf_path' => $rutaPdf, 
        ]);

        // Limpieza y feedback
        $this->showingModal = false;
        $this->reset(['titulo', 'autor', 'estante', 'caja', 'archivo_pdf']);
        session()->flash('status', '¡Partitura añadida con éxito!');
    }

    public function render()
    {
        return view('livewire.partituras.index', [
            'partituras' => Partitura::latest()->get()
        ]);
    }
}