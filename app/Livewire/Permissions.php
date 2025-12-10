<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Livewire\Attributes\On;

class Permissions extends Component
{
    use WithPagination;

    public $name;
    public $permissionId;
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

    // Create Permission
    public function createPermission()
    {
        $this->validate();

        Permission::create([
            'name' => strtolower($this->name),
            'guard_name' => 'web',
        ]);

        $this->resetInput();
        $this->showModal = null;

        $this->showSuccessToast();
        session()->flash('success', 'Permission created successfully');
    }

    // Open modal with permission data
    public function editPermission($id)
    {
        $permission = Permission::findOrFail($id);

        $this->permissionId = $permission->id;
        $this->name = $permission->name;

        $this->showModal = 'editPermission';
    }

    // Update Permission
    public function updatePermission()
    {
        $this->validate();

        $permission = Permission::findOrFail($this->permissionId);

        $permission->update([
            'name' => strtolower($this->name)
        ]);

        $this->resetInput();
        $this->showModal = null;

        $this->showSuccessToast();
        session()->flash('success', 'Permission updated successfully');
    }

    // Confirm delete
    public function confirmDelete($id)
    {
        $permission = Permission::findOrFail($id);

        $this->permissionId = $permission->id;
        $this->name   = $permission->name;

        $this->showModal = 'deletePermission';
    }

    // Delete Permission
    public function deletePermission()
    {
        Permission::findOrFail($this->permissionId)->delete();

        $this->resetInput();
        $this->showModal = null;

        $this->showSuccessToast();
        session()->flash('success', 'Permission deleted successfully');
    }

    // Reset form fields
    public function resetInput()
    {
        $this->name = null;
        $this->permissionId = null;
    }

    // Load permissions with search
    public function getPermissionsProperty()
    {
        return Permission::where('name', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.permissions', [
            'permissions' => $this->permissions, // from getPermissionsProperty()
        ]);
    }
}
