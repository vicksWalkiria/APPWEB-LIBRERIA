<?php

namespace App\Livewire\Partituras;

use Livewire\Component;

class Index extends Component
{
    public $showingModal = false; 

    public function showCreateModal()
    {
        $this->showingModal = true;
    }

    public function render()
    {
        return view('livewire.partituras.index');
    }
}