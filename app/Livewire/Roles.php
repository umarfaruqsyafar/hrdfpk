<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Livewire\Attributes\On;

class Roles extends Component
{
    use WithPagination;

    public $name;
    public $roleId;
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

    protected $rules = [
        'name' => 'required|string|max:50'
    ];

    // Reset pagination when search changes
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // Create Role
    public function createRole()
    {
        $this->validate();

        $role = Role::create([
            'name' => strtolower($this->name),
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($this->permissionIds);

        $this->resetInput();
        $this->showModal = null;

        $this->showSuccessToast();
        session()->flash('success', 'Role created successfully');
    }

    // Open modal with role data
    public function editRole($id)
    {
        $role = Role::findOrFail($id);
        $this->permissionIds = $role->permissions->pluck('id')->toArray();

        $this->roleId = $role->id;
        $this->name = $role->name;

        $this->showModal = 'editRole';
    }

    // Update Role
    public function updateRole()
    {
        $this->validate();

        $role = Role::findOrFail($this->roleId);

        $role->update([
            'name' => strtolower($this->name)
        ]);

        $role->syncPermissions($this->permissionIds);

        $this->resetInput();
        $this->showModal = null;

        $this->showSuccessToast();
        session()->flash('success', 'Role updated successfully');
    }

    // Confirm delete
    public function confirmDelete($id)
    {
        $role = Role::findOrFail($id);

        $this->roleId = $role->id;
        $this->name   = $role->name;

        $this->showModal = 'deleteRole';
    }

    // Delete Role
    public function deleteRole()
    {
        Role::findOrFail($this->roleId)->delete();

        $this->resetInput();
        $this->showModal = null;

        $this->showSuccessToast();
        session()->flash('success', 'Role deleted successfully');
    }

    // Reset form fields
    public function resetInput()
    {
        $this->name = null;
        $this->roleId = null;
    }

    // Load roles with search
    public function getRolesProperty()
    {
        return Role::where('name', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // Permission
    public $permissionIds = [];

    public function addPermission($permissionId)
    {
        // Jika sudah ada → hapus
        if (in_array($permissionId, $this->permissionIds)) {
            $this->permissionIds = array_filter(
                $this->permissionIds,
                fn($id) => $id != $permissionId
            );
        }
        // Jika belum ada → tambahkan
        else {
            $this->permissionIds[] = $permissionId;
        }
    }

    public function addAllPermission()
    {
        $totalPermission = Permission::count();
        $selectedCount   = count($this->permissionIds);

        // Jika jumlah yang dipilih tidak sama dengan jumlah permission di database
        if ($selectedCount !== $totalPermission) {
            // kosongkan dulu
            $this->permissionIds = [];

            // lalu ambil semua ID permission
            $this->permissionIds = Permission::pluck('id')->toArray();
        } else {
            // Jika jumlahnya sama → kosongkan semuanya
            $this->permissionIds = [];
        }
    }


    public function render()
    {
        return view('livewire.roles', [
            'roles' => $this->roles,
            'permissions' => Permission::all(),
        ]);
    }
}
