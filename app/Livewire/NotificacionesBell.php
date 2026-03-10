<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NotificacionesBell extends Component
{
    protected $listeners = ['refreshNotifications' => '$refresh'];

    public function render()
    {
        return view('livewire.notificaciones-bell', [
            'notificaciones' => Auth::user() ? Auth::user()->unreadNotifications : collect()
        ]);
    }

    public function marcarComoLeida($id)
    {
        $notificacion = Auth::user()->notifications()->find($id);
        if ($notificacion) {
            $notificacion->markAsRead();
        }
    }
}
