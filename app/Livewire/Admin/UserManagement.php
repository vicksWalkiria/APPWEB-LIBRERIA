<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $filterRole = ''; // '' = todos, 1 = admin, 0 = normal

    // VARIABLES PARA EL MODAL
    public $confirmingUserDeletion = false;
    public $userToDeleteId = null;

    // Resetear la paginación
    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterRole() { $this->resetPage(); }

    // Función para abrir el modal y preparar el ID
    public function confirmUserDeletion($userId)
    {
        $this->userToDeleteId = $userId;
        $this->confirmingUserDeletion = true;
    }

    public function toggleAdmin($userId)
    {
        $user = User::findOrFail($userId);

        // Evitar que el admin logueado se quite los permisos a sí mismo por error
        if ($user->id === auth()->id()) {
            session()->flash('error', 'No puedes quitarte los permisos de admin a ti mismo.');
            return;
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        session()->flash('message', 'Rol de usuario actualizado con éxito.');
    }

    public function deleteUser()
    {
        if (!$this->userToDeleteId) return;

        $user = User::findOrFail($this->userToDeleteId);

        if ($user->id === auth()->id()) {
            session()->flash('error', 'No puedes eliminar tu propia cuenta.');
            $this->confirmingUserDeletion = false;
            return;
        }

        $user->delete();

        $this->confirmingUserDeletion = false;
        $this->userToDeleteId = null;

        session()->flash('message', 'Usuario eliminado correctamente.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $users = User::query()
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterRole !== '', function($query) {
                $query->where('is_admin', $this->filterRole);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.user-management', [
            'users' => $users
        ]);
    }

    public function viewUserPartituras($userId)
{
    // redirigir a la pagina principal del user con ese id
    return redirect()->to('/biblioteca?user_id=' . $userId . '&page=1');
}
}
