<?php

namespace App\Livewire\App\Web;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\WithPagination;
use App\Models\Project as ProjectModel;
use App\Models\ProjectFile as ProjectFileModel;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.modernize')]
class ProjectFile extends Component
{
    use WithFileUploads, WithPagination;

    public $slug;
    public $project;

    // Field
    #[Validate('required')]
    public $tgl = null;
    public $ket = null;
    public $file;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->project = ProjectModel::where('slug', $slug)->first();
    }

    public $showModal = null;
    // create
    public function setAddProjectFile()
    {
        $this->resetInput();
        $this->showModal = 'addProjectFile';
    }

    public function downloadFile($file)
    {
        return redirect()->away($file);
    }

    public function store()
    {
        $validated = $this->validate();
        $validatedFile = $this->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10248'
        ]);

        $validated['file'] = $validatedFile['file'];
        // upload image
        if ($this->file) {

            $filename = time() . '.' . $this->file->getClientOriginalExtension();
            $path = 'dataexcel/' . $this->slug . '-' . $filename;

            // Upload file to MinIO bucket
            Storage::disk('s3')->put($path, file_get_contents($this->file->getRealPath()), 'public');

            // Generate public MinIO URL
            $validated['file'] = rtrim(env('AWS_ENDPOINT'), '/')
                . '/' . env('AWS_BUCKET')
                . '/' . $path;
        }

        $validated['user_id'] = Auth::user()->id;
        $validated['project_id'] = $this->project->id;
        $validated['ket'] = $this->ket;
        // create
        ProjectFileModel::create($validated);

        // reset form
        $this->resetInput();

        // toast
        $this->showSuccessToast();
        session()->flash('success', 'File saved successfully');
        $this->showModal = null;
    }

    public $projectFileIdActive = null;
    public function setEditProjectFile($id)
    {
        $projectFile = ProjectFileModel::find($id);
        if (Auth::user()->id !== $projectFile->user_id) {
            // toast
            $this->showSuccessToast();
            session()->flash('danger', 'Tidak dapat mengedit file yang tidak dimiliki');
            return;
        }
        $this->projectFileIdActive = $id;
        $this->tgl = $projectFile->tgl;
        $this->ket = $projectFile->ket;
        $this->showModal = 'editProjectFile';
    }

    public function editProjectFile()
    {
        $validated = $this->validate();

        $projectFile = ProjectFileModel::find($this->projectFileIdActive);
        // 3. Cek apakah ada gambar baru yang diupload
        if ($this->file) {
            // a. Hapus gambar lama jika ada
            $defaultFile = 'http://127.0.0.1:9000/hrdfpk/dataexcel/default.xlsx';
            $baseUrl = rtrim(env('AWS_ENDPOINT'), '/') . '/' . env('AWS_BUCKET') . '/';
            if ($projectFile->file && $projectFile->file !== $defaultFile) {
                // Ambil path relatif dari URL MinIO
                $oldPath = str_replace($baseUrl, '', $projectFile->file);

                if (Storage::disk('s3')->exists($oldPath)) {
                    Storage::disk('s3')->delete($oldPath);
                }
            }

            // b. Upload gambar baru
            $filename = time() . '.' . $this->file->getClientOriginalExtension();
            $path = 'dataexcel/' . $this->slug . '-' . $filename;
            Storage::disk('s3')->put($path, file_get_contents($this->file->getRealPath()), 'public');

            // c. Update field image di validated
            $validated['file'] = $baseUrl . $path;
        } else {
            // Jika tidak ada gambar baru, gunakan gambar lama
            $validated['file'] = $projectFile->file;
        }
        $validated['project_id'] = $this->project->id;
        $validated['ket'] = $this->ket;
        // update
        $projectFile->update($validated);

        // reset form
        $this->resetInput();

        // toast
        $this->showSuccessToast();
        session()->flash('success', 'Data updated successfully');
        $this->showModal = null;
    }

    public function confirmDelete($id)
    {
        $projectFile = ProjectFileModel::find($id);
        if (Auth::user()->id !== $projectFile->user_id) {
            // toast
            $this->showSuccessToast();
            session()->flash('danger', 'Tidak dapat menghapus file yang tidak dimiliki');
            return;
        }
        $this->projectFileIdActive = $id;
        $this->showModal = 'deleteProjectFile';
    }

    public function deleteProjectFile()
    {
        $projectFile = ProjectFileModel::find($this->projectFileIdActive);
        if ($projectFile) {
            $defaultFile = 'http://127.0.0.1:9000/hrdfpk/dataexcel/default.xlsx';
            $baseUrl = rtrim(env('AWS_ENDPOINT'), '/') . '/' . env('AWS_BUCKET') . '/';
            if ($projectFile->file && $projectFile->file !== $defaultFile) {
                $oldPath = str_replace($baseUrl, '', $projectFile->file);
                if (Storage::disk('s3')->exists($oldPath)) {
                    Storage::disk('s3')->delete($oldPath);
                }
            }
            $projectFile->delete();
            $this->projectFileIdActive = null;
            $this->showSuccessToast();

            session()->flash('success', 'Data deleted successfully');
        }
        $this->showModal = null;
    }

    public function resetInput()
    {
        $this->tgl = null;
        $this->ket = null;
        $this->file = null;
    }

    public $perPage = 5;

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function getProjectFilesProperty()
    {
        return $this->project->files()
            ->when($this->search, function ($query) {
                $query->where('tgl', 'like', '%' . $this->search . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.app.web.project-file', [
            'project' => $this->project,
            'projectFiles' => $this->projectFiles
        ]);
    }

    public function goBack()
    {
        return redirect()->route('app.project');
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
