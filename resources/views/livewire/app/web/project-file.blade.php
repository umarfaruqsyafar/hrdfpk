<div class="container-fluid">

    <!-- Toast -->
    <x-toast />

    <!-- Card -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h5 class="card-title fw-semibold mb-3">Data - {{ $project->name }}</h5>
                <div wire:click="goBack()" class="cursor-pointer">
                    <i style="font-size: 1.5rem;" class="ti ti-x"></i>
                </div>
            </div>
            <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
                <div class="col-md-8 col-12">

                    @hasanyrole('admin|admin-hrd|hrd')
                    <button type="button"
                        class="btn btn-primary mb-2"
                        wire:click="setAddProjectFile">
                        Upload
                    </button>
                    @endhasanyrole

                    <!-- Add Role Modal -->
                    <x-modal :show="$showModal == 'addProjectFile'" title="Tambah File">
                        <form wire:submit.prevent="store">
                            <div class="modal-body pt-0">
                                <!-- File -->
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">File (excel)</label>
                                    <input type="file" wire:model="file" class="form-control">

                                    @error('file') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <!-- Tgl -->
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Tanggal file</label>
                                    <input id="tgl" type="date" wire:model.defer="tgl" class="form-control">
                                    @error('tgl') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <!-- Keterangan -->
                                <div class="col-12 mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea wire:model.defer="ket" class="form-control" rows="2"></textarea>
                                    @error('ket') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    wire:click="$set('showModal', null)">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </x-modal>

                </div>

                <div class="col-md-4 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="ti ti-search"></i>
                        </span>
                        <input wire:model.live.debounce.300ms="search"
                            type="search"
                            class="form-control"
                            placeholder="Search">
                    </div>
                </div>
            </div>
            <!-- Table -->
            <div class="table-responsive">
                <table class="table text-nowrap mb-0 align-middle mb-3">
                    <thead class="text-dark fs-4">
                        <tr>
                            <th class="text-center">
                                <h6 class="fw-semibold mb-0">No</h6>
                            </th>
                            <th>
                                <h6 class="fw-semibold mb-0">User</h6>
                            </th>
                            <th>
                                <h6 class="fw-semibold mb-0">Keterangan</h6>
                            </th>
                            <th>
                                <h6 class="fw-semibold mb-0 text-center">Tanggal file</h6>
                            </th>
                            <th class="text-center">
                                <h6 class="fw-semibold mb-0 text-center">Dibuat</h6>
                            </th>
                            <th class="text-center">
                                <h6 class="fw-semibold mb-0 text-center">Diubah</h6>
                            </th>
                            <th class="text-center">
                                <h6 class="fw-semibold mb-0 text-center">Action</h6>
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($projectFiles as $projectFile)
                        <tr>
                            <td class="text-center">
                                <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
                            </td>

                            <td>
                                {{ $projectFile->user->name }}
                            </td>

                            <td>
                                <p class="mb-0 fw-normal">{{ $projectFile->ket }}</p>
                            </td>
                            <td class="text-center">
                                <p class="mb-0 fw-normal">{{ $projectFile->tgl }}</p>
                            </td>
                            <td class="text-center">
                                <p class="mb-0 fw-normal">{{ $projectFile->created_at->diffForHumans() }}</p>
                            </td>

                            <td class="text-center">
                                <p class="mb-0 fw-normal">{{ $projectFile->updated_at->diffForHumans() }}</p>
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <button class="btn btn-info btn-sm"
                                        wire:click="downloadFile('{{ $projectFile->file }}')">
                                        <i class="ti ti-download"></i>
                                    </button>

                                    @hasanyrole('admin|admin-hrd|hrd')
                                    <button class="btn btn-success btn-sm"
                                        wire:click="setEditProjectFile({{ $projectFile->id }})">
                                        <i class="ti ti-edit"></i>
                                    </button>

                                    <button class="btn btn-danger btn-sm"
                                        wire:click="confirmDelete({{ $projectFile->id }})">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                    @endhasanyrole

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Edit Gallery Modal -->
                <x-modal :show="$showModal == 'editProjectFile'" title="Ubah File">
                    <form wire:submit.prevent="editProjectFile">
                        <div class="modal-body pt-0">
                            <!-- File -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">File</label>
                                <input type="file" wire:model="file" class="form-control">

                                @error('file') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- Tgl -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Tanggal file</label>
                                <input id="tgl" type="date" wire:model.defer="tgl" class="form-control">
                                @error('tgl') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- Keterangan -->
                            <div class="col-12 mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea wire:model.defer="ket" class="form-control" rows="2"></textarea>
                                @error('ket') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                wire:click="$set('showModal', null)">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </x-modal>

                <!-- Delete Portfolio Category Modal -->
                <x-modal :show="$showModal == 'deleteProjectFile'" title="Hapus File">
                    <form wire:submit.prevent="deleteProjectFile">
                        <div class="modal-body">
                            <p>Are you sure you want to delete this file ?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                wire:click="$set('showModal', null)">Cancel</button>
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </div>
                    </form>
                </x-modal>

                <x-pagination :paginator="$projectFiles" />

            </div>

        </div>
    </div>
</div>