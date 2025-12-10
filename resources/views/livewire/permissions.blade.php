<div class="container-fluid">

    <!-- Toast -->
    <x-toast />

    <!-- main -->
    <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">

                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-3">Permissions List</h5>

                    <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
                        <div class="col-md-8 col-12">

                            <button type="button"
                                class="btn btn-primary mb-2"
                                wire:click="$set('showModal', 'addPermission')">
                                Add
                            </button>

                            <!-- Add Role Modal -->
                            <x-modal :show="$showModal == 'addPermission'" title="Tambah Permission">
                                <form wire:submit.prevent="createPermission">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Permission Name</label>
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
                        <table class="table text-nowrap mb-0 align-middle">
                            <thead class="text-dark fs-4">
                                <tr>
                                    <th class="text-center">
                                        <h6 class="fw-semibold mb-0">No</h6>
                                    </th>
                                    <th>
                                        <h6 class="fw-semibold mb-0">Permission</h6>
                                    </th>
                                    <th class="text-center">
                                        <h6 class="fw-semibold mb-0">Created</h6>
                                    </th>
                                    <th class="text-center">
                                        <h6 class="fw-semibold mb-0">Updated</h6>
                                    </th>
                                    <th class="text-center">
                                        <h6 class="fw-semibold mb-0">Action</h6>
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($permissions as $permission)
                                <tr>
                                    <td class="text-center">
                                        <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary rounded-3 fw-semibold">
                                            {{ $permission->name }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">{{ $permission->created_at->diffForHumans() }}</p>
                                    </td>

                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">{{ $permission->updated_at->diffForHumans() }}</p>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            <button class="btn btn-success btn-sm"
                                                wire:click="editPermission({{ $permission->id }})">
                                                <i class="ti ti-edit"></i>
                                            </button>

                                            <button class="btn btn-danger btn-sm"
                                                wire:click="confirmDelete({{ $permission->id }})">
                                                <i class="ti ti-trash"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Edit Permission Modal -->
                        <x-modal :show="$showModal == 'editPermission'" title="Edit Permission">
                            <form wire:submit.prevent="updatePermission">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Permission Name</label>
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

                        <!-- Delete Permission Modal -->
                        <x-modal :show="$showModal == 'deletePermission'" title="Delete Permission">
                            <form wire:submit.prevent="deletePermission">
                                <div class="modal-body">
                                    <p>Are you sure you want to delete <b>{{ $name }}</b>?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        wire:click="$set('showModal', null)">Cancel</button>
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </div>
                            </form>
                        </x-modal>

                    </div>

                </div>

            </div>
        </div>
    </div>

</div>