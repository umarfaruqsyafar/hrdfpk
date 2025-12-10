<div class="container-fluid">

    <!-- Toast -->
    <x-toast />

    <!-- main -->
    <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-3">Daftar Proyek</h5>

                    <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
                        <div class="col-md-8 col-12">

                            @hasanyrole('admin|admin-hrd')
                            <button type="button"
                                class="btn btn-primary mb-2"
                                wire:click="$set('showModal', 'addProject')">
                                Tambah
                            </button>
                            @endhasanyrole

                            <!-- Add Role Modal -->
                            <x-modal :show="$showModal == 'addProject'" title="Tambah Permission">
                                <form wire:submit.prevent="createProject">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Proyek</label>
                                            <input type="text" class="form-control" wire:model="name" required>
                                            @error('name')
                                            <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                            @enderror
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
                                        <h6 class="fw-semibold mb-0">Nama Proyek</h6>
                                    </th>
                                    <th class="text-center">
                                        <h6 class="fw-semibold mb-0">File</h6>
                                    </th>
                                    <th class="text-center">
                                        <h6 class="fw-semibold mb-0">Action</h6>
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($projects as $project)
                                <tr>
                                    <td class="text-center">
                                        <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
                                    </td>

                                    <td>
                                        <span>
                                            {{ $project->name }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">{{ $project->files->count() }}</p>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            <button class="btn btn-warning btn-sm"
                                                wire:click="goToDetail('{{ $project->slug }}')">
                                                <i class="ti ti-stack-push"></i>
                                            </button>
                                            @hasanyrole('admin|admin-hrd')
                                            <button class="btn btn-success btn-sm"
                                                wire:click="editProject({{ $project->id }})">
                                                <i class="ti ti-edit"></i>
                                            </button>

                                            <button class="btn btn-danger btn-sm"
                                                wire:click="confirmProject({{ $project->id }})">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                            @endhasanyrole

                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Edit Portfolio Category Modal -->
                        <x-modal :show="$showModal == 'editProject'" title="Edit Portfolio Category">
                            <form wire:submit.prevent="updateProject">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Proyek</label>
                                        <input type="text" class="form-control" wire:model="name" required>
                                        @error('category')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                        @enderror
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
                        <x-modal :show="$showModal == 'deleteProject'" title="Delete Portfolio Category">
                            <form wire:submit.prevent="deleteProject">
                                <div class="modal-body">
                                    @if($projectId)
                                    <p>Are you sure you want to delete <b>{{ $name }}</b>?</p>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        wire:click="$set('showModal', null)">Cancel</button>
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </div>
                            </form>
                        </x-modal>

                        <x-pagination :paginator="$projects" />

                    </div>

                </div>

            </div>
        </div>
    </div>

</div>