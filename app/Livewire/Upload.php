<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Storage;

class Upload extends Component
{
    use WithFileUploads;
    #[Validate('required|image|max:5048')]
    public $file;

    public $url;

    public function store()
    {
        $this->validate();

        // Simpan file ke Minio
        $filename = time() . '.' . $this->file->getClientOriginalExtension();
        $path = 'uploads/' . $filename;

        Storage::disk('s3')->put($path, $this->file->get(), 'public');

        // URL manual Minio
        $this->url = rtrim(env('AWS_ENDPOINT'), '/') . '/' . env('AWS_BUCKET') . '/' . $path;

        // Optional: Reset file input
        $this->reset('file');
    }

    public function deleteByUrl()
    {
        // base URL dari .env
        $base = rtrim(config('filesystems.disks.s3.endpoint'), '/');

        // URL dummy
        $url = 'http://127.0.0.1:9000/laravel/uploads/1764397568.jpg';

        // Ambil path relative: uploads/1764397568.jpg
        $path = str_replace($base . '/' . config('filesystems.disks.s3.bucket') . '/', '', $url);

        // Hapus file yang benar
        Storage::disk('s3')->delete($path);

        return "file_deleted";
    }




    public function render()
    {
        return view('livewire.upload');
    }
}
