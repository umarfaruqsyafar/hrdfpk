<div class="container-fluid">
    <div class="card shadow-sm col-sm-8 col-12">
        <div class="card-body">

            <h5 class="card-title fw-semibold mb-4">
                <i class="ti ti-upload text-primary"></i> Upload File
            </h5>

            <form wire:submit.prevent="store">

                <!-- Input File -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih File</label>
                    <input class="form-control" type="file" id="fileInput" wire:model="file">

                    <div id="fileName" class="mt-2 text-muted small"></div>
                </div>

                @if ($file)
                <div class="mb-3" style="width: 300px;">
                    <img src="{{ $file->temporaryUrl() }}" alt="Preview" class="img-fluid rounded-3"
                        style="object-fit: cover; width: 100%; height: 100%;">
                </div>
                @endif

                <!-- Upload Button -->
                <button type="submit" class="btn btn-primary w-100" id="uploadButton">
                    <i class="ti ti-upload"></i> Upload
                </button>
            </form>

            <!-- HASIL URL -->
            @if ($url)
            <div class="alert alert-success mt-4">
                <strong>File berhasil diupload!</strong><br>
                <a href="{{ $url }}" target="_blank" class="text-decoration-underline">
                    {{ $url }}
                </a>
            </div>
            @endif

            <button type="button" class="btn btn-danger w-100 mt-4" wire:click="deleteByUrl">
                <i class="ti ti-trash"></i> Hapus
            </button>

        </div>
    </div>
</div>
