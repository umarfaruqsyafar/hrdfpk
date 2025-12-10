<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Livewire\WithPagination;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Url;
use Livewire\Attributes\On;

class Users extends Component
{
    use WithPagination;

    #[Validate('required|min:3')]
    public $name = '';

    #[Validate('required|email:dns')]
    public $email = '';

    #[Validate('nullable|min:3')]
    public $password = '';

    public $idUser = '';

    public $role;

    #[Url]
    public $search = '';

    public $showModal = null;

    public $showToast = false;

    public function showSuccessToast()
    {
        $this->showToast = true;

        // trigger JS
        $this->dispatch('toast-auto-hide');
    }

    #[On('hideToast')]
    public function hideToast()
    {
        $this->showToast = false;
    }


    // ==============================
    // CREATE
    // ==============================
    public function createUser()
    {
        $this->validate();
        $this->validate([
            'password' => 'required|min:3',
            'email' => 'required|email:dns|unique:users,email',
        ]);

        $user = User::create([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => bcrypt($this->password),
        ]);

        if ($this->role) {
            $user->assignRole($this->role);
        }

        $this->resetForm();
        $this->resetPage();

        $this->showSuccessToast();
        session()->flash('success', 'User created successfully');
    }

    // ==============================
    // SET ACTIVE USER FOR EDIT
    // ==============================
    public function editUser($id)
    {
        $user = User::findOrFail($id);

        $this->idUser = $user->id;
        $this->name   = $user->name;
        $this->email  = $user->email;
        $this->role = $user->roles->first()?->name;

        $this->showModal = 'editUser';
    }

    // ==============================
    // UPDATE (RENAMED)
    // ==============================
    public function editUserData()
    {
        $this->validate();

        $user = User::findOrFail($this->idUser);

        $data = [
            'name'  => $this->name,
            'email' => $this->email,
        ];

        if (!empty($this->password)) {
            $data['password'] = bcrypt($this->password);
        }

        $user->update($data);
        $user->syncRoles($this->role);

        $this->resetForm();

        $this->showSuccessToast();
        session()->flash('success', 'User updated successfully');
    }

    // ==============================
    // SET FOR DELETE
    // ==============================
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        $this->idUser = $user->id;
        $this->name   = $user->name;
        $this->email  = $user->email;

        $this->showModal = 'deleteUser';
    }

    // ==============================
    // DELETE (RENAMED)
    // ==============================
    public function removeUserData()
    {
        User::findOrFail($this->idUser)->delete();

        // Prevent pagination error (page tetap valid)
        $this->resetPage();

        $this->resetForm();
        session()->flash('success', 'User deleted successfully');
    }

    // ==============================
    // RESET FORM
    // ==============================
    private function resetForm()
    {
        $this->reset(['name', 'email', 'password', 'role', 'idUser']);
        $this->showModal = null;
    }

    // ==============================
    // RESET PAGE WHEN SEARCH CHANGES
    // ==============================
    public function updatedSearch()
    {
        $this->resetPage();
    }


    public $perPage = 5;

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = User::query()
            ->where('name', 'like', "%{$this->search}%");

        // 🔥 Kalau user login BUKAN admin → sembunyikan user yang punya role admin
        $user = User::find(Auth::user()->id);
        if (!$user->hasRole('admin')) {
            $query->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'admin');
            });
        }

        $roles = Role::where('name', '!=', 'admin')->get();

        return view('livewire.users', [
            'users' => $query->latest()
                ->paginate($this->perPage)
                ->withQueryString(),

            'roles' => $roles,
        ]);
    }
}
