<?php

namespace App\Livewire\App\Web;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use App\Models\Project as ProjectModel;

#[Layout('components.layouts.modernize')]
class Project extends Component
{
    use WithPagination;

    public $name;
    protected $rules = [
        'name' => 'required|string|max:50'
    ];

    public $projectId;
    public $showModal = null;

     // Go To Detail Page
    public function goToDetail($slug)
    {
        return redirect()->route('app.project.file', ['slug' => $slug]);
    }

    // Create Portfolio Category
    public function createProject()
    {
        $this->validate();

        ProjectModel::create([
            'name' => $this->name
        ]);

        $this->resetInput();
        $this->showModal = null;

        $this->showSuccessToast();
        session()->flash('success', 'Project created successfully');
    }

    // Open modal with portfolio category data
    public function editProject($id)
    {
        $project = ProjectModel::findOrFail($id);

        $this->projectId = $project->id;
        $this->name = $project->name;

        $this->showModal = 'editProject';
    }

    // Update Portfolio Category
    public function updateProject()
    {
        $this->validate();

        $project = ProjectModel::findOrFail($this->projectId);

        $project->update([
            'name' => $this->name
        ]);

        $this->resetInput();
        $this->showModal = null;

        $this->showSuccessToast();
        session()->flash('success', 'Project updated successfully');
    }

    // Confirm delete
    public function confirmProject($id)
    {
        $project = ProjectModel::findOrFail($id);

        $this->projectId = $project->id;
        $this->name = $project->name;

        $this->showModal = 'deleteProject';
    }

    // Delete Portfolio Category
    public function deleteProject()
    {
        ProjectModel::findOrFail($this->projectId)->delete();

        $this->resetInput();
        $this->showModal = null;

        $this->showSuccessToast();
        session()->flash('success', 'Project deleted successfully');
    }

    // Reset form fields
    public function resetInput()
    {
        $this->projectId = null;
        $this->name = null;
    }

    public $perPage = 5;

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function getProjectsProperty()
    {
        return ProjectModel::where('name', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage)
            ->withQueryString();
    }

    public function render()
    {
        return view('livewire.app.web.project', [
            'projects' => $this->projects,
        ]);
    }

    // Reset pagination when search changes
    public $search = '';
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // Toast notifications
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
}
