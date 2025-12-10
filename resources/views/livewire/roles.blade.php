<div class="container-fluid">

    <!-- Toast -->
    <x-toast />

    <!-- main -->
    <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">

                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-3">Roles List</h5>

                    <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
                        <div class="col-md-8 col-12">

                            <button type="button"
                                class="btn btn-primary mb-2"
                                wire:click="$set('showModal', 'addRole')">
                                Add
                            </button>

                            <!-- Add Role Modal -->
                            <x-modal :show="$showModal == 'addRole'" title="Tambah Role">
                                <form wire:submit.prevent="createRole">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Role Name</label>
                                            <input type="text" class="form-control" wire:model="name" required>
                                            @error('name')
                                            <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Permissions</label>
                                            <div style="max-height: 250px; overflow-y: auto;">
                                                <ul class="list-group">
                                                    <li wire:click="addAllPermission()" class="list-group-item d-flex align-items-center" style="cursor: pointer;">
                                                        @if (count($permissionIds) === $permissions->count())
                                                        <i class="ti ti-checkbox text-success me-2" style="font-size: 18px;"></i>
                                                        @else
                                                        <i class="ti ti-square me-2" style="font-size: 18px;"></i>
                                                        @endif
                                                        Select All
                                                    </li>
                                                    @foreach ($permissions as $permission)
                                                    @php
                                                    $isSelected = in_array($permission->id, $permissionIds);
                                                    @endphp

                                                    <li class="list-group-item d-flex align-items-center"
                                                        wire:click="addPermission({{ $permission->id }})"
                                                        style="cursor: pointer;">

                                                        <i class="ti {{ $isSelected ? 'ti-square-check text-success' : 'ti-square' }} me-2"
                                                            style="font-size: 18px;"></i>

                                                        {{ $permission->name }}
                                                    </li>
                                                    @endforeach

                                                </ul>
                                            </div>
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
                                        <h6 class="fw-semibold mb-0">Role</h6>
                                    </th>
                                    <th class="text-center">
                                        <h6 class="fw-semibold mb-0">Permissions</h6>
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
                                @foreach ($roles as $role)
                                <tr>
                                    <td class="text-center">
                                        <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary rounded-3 fw-semibold">
                                            {{ $role->name }}
                                        </span>
                                    </td>

                                    <td class="text-center" data-bs-toggle="modal" data-bs-target="#detailPermission{{ $role->id }}">
                                        <span class="badge bg-info rounded-3 fw-semibold">
                                            {{ $role->permissions->count() }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">{{ $role->created_at->diffForHumans() }}</p>
                                    </td>

                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">{{ $role->updated_at->diffForHumans() }}</p>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            <button class="btn btn-success btn-sm"
                                                wire:click="editRole({{ $role->id }})">
                                                <i class="ti ti-edit"></i>
                                            </button>

                                            <button class="btn btn-danger btn-sm"
                                                wire:click="confirmDelete({{ $role->id }})">
                                                <i class="ti ti-trash"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>
                                <!-- Modal Detail Permission -->
                                <div class="modal fade" id="detailPermission{{ $role->id }}" tabindex="-1" aria-labelledby="detailPermissionLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-sm modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <h5 class="modal-title" id="detailPermissionLabel">Access {{ $role->name }}</h5>
                                                <ul class="list-group my-2">
                                                    @foreach ($role->permissions as $permission)
                                                    <li class="list-group-item">{{ $permission->name }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Edit Role Modal -->
                        <x-modal :show="$showModal == 'editRole'" title="Edit Role">
                            <form wire:submit.prevent="updateRole">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Role Name</label>
                                        <input type="text" class="form-control" wire:model="name" required>
                                        @error('name')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Permissions</label>
                                        <div style="max-height: 250px; overflow-y: auto;">
                                            <ul class="list-group">
                                                <li wire:click="addAllPermission()" class="list-group-item d-flex align-items-center" style="cursor: pointer;">
                                                    @if (count($permissionIds) === $permissions->count())
                                                    <i class="ti ti-checkbox text-success me-2" style="font-size: 18px;"></i>
                                                    @else
                                                    <i class="ti ti-square me-2" style="font-size: 18px;"></i>
                                                    @endif
                                                    Select All
                                                </li>
                                                @foreach ($permissions as $permission)
                                                @php
                                                $isSelected = in_array($permission->id, $permissionIds);
                                                @endphp

                                                <li class="list-group-item d-flex align-items-center"
                                                    wire:click="addPermission({{ $permission->id }})"
                                                    style="cursor: pointer;">

                                                    <i class="ti {{ $isSelected ? 'ti-square-check text-success' : 'ti-square' }} me-2"
                                                        style="font-size: 18px;"></i>

                                                    {{ $permission->name }}
                                                </li>
                                                @endforeach

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        wire:click="$set('showModal', null)">Close</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </x-modal>

                        <!-- Delete Modal -->
                        <x-modal :show="$showModal == 'deleteRole'" title="Delete Role">
                            <form wire:submit.prevent="deleteRole">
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