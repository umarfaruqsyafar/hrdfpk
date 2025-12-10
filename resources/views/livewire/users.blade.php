<div class="container-fluid">
    <!-- Toast -->
    <x-toast />

    <!-- main -->
    <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">

                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-3">Users List</h5>
                    <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
                        <div class="col-md-8 col-12">
                            <button type="button" class="btn btn-primary mb-2" wire:click="$set('showModal', 'addUser')">Add</button>
                            {{-- di halaman --}}
                            <x-modal :show="$showModal == 'addUser'" title="Tambah User">
                                <form wire:submit.prevent="createUser">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="name" wire:model="name" required>
                                            @error('name')
                                            <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" wire:model="email" required>
                                            @error('email')
                                            <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" class="form-control" wire:model="password" required>
                                            @error('password')
                                            <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="role" class="form-label">Role</label>
                                            <select class="form-select" id="role" wire:model="role" required>
                                                <option value="" disabled>Select Role</option>
                                                @foreach ($roles as $role)
                                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('role')
                                            <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)">Close</button>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                            </x-modal>

                        </div>
                        <div class="col-md-4 col-12">
                            <div class="input-group ">
                                <span class="input-group-text bg-white">
                                    <i class="ti ti-search"></i>
                                </span>
                                <input wire:model.live.debounce.300ms="search" type="search" class="form-control" placeholder="Search">

                            </div>
                        </div>

                    </div>
                    <div class="table-responsive">
                        <table class="table text-nowrap mb-0 align-middle">
                            <thead class="text-dark fs-4">
                                <tr>
                                    <th class="border-bottom-0 text-center">
                                        <h6 class="fw-semibold mb-0">No</h6>
                                    </th>
                                    <th class="border-bottom-0">
                                        <h6 class="fw-semibold mb-0">Name</h6>
                                    </th>
                                    <th class="border-bottom-0 text-center">
                                        <h6 class="fw-semibold mb-0">Join Date</h6>
                                    </th>
                                    <th class="border-bottom-0 text-center">
                                        <h6 class="fw-semibold mb-0">Updated At</h6>
                                    </th>
                                    <th class="border-bottom-0 text-center">
                                        <h6 class="fw-semibold mb-0">Role</h6>
                                    </th>
                                    <th class="border-bottom-0 text-center">
                                        <h6 class="fw-semibold mb-0">Action</h6>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                <tr>
                                    <td class="border-bottom-0 text-center">
                                        <h6 class="fw-semibold mb-0">{{ $loop->iteration }}</h6>
                                    </td>
                                    <td class="border-bottom-0">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('assets/images/default.jpg') }}"
                                                alt=""
                                                width="40"
                                                height="40"
                                                class="rounded-circle"
                                                style="object-fit: cover;">

                                            <div>
                                                <h6 class="fw-semibold mb-0">{{ $user->name }}</h6>
                                                <span class="fw-normal">{{ $user->email }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="border-bottom-0 text-center">
                                        <p class="mb-0 fw-normal">{{ $user->created_at->diffForHumans() }}</p>
                                    </td>
                                    <td class="border-bottom-0 text-center">
                                        <p class="mb-0 fw-normal">{{ $user->updated_at->diffForHumans() }}</p>
                                    </td>
                                    <td class="border-bottom-0 text-center">
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            @php
                                            $role = $user->getRoleNames()->first();
                                            @endphp

                                            <span class="badge rounded-3 fw-semibold
                                                    @if ($role === 'admin') bg-danger 
                                                    @elseif ($role === 'user') bg-primary
                                                    @elseif ($role === 'editor') bg-warning
                                                    @else bg-secondary
                                                    @endif
                                                ">
                                                {{ $role }}
                                            </span>

                                        </div>
                                    </td>
                                    <td class="border-bottom-0 text-center">
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <button wire:click="editUser({{ $user->id }})" type="button" class="btn btn-success btn-sm"><i class="ti ti-edit"></i></button>
                                            <button wire:click="deleteUser({{ $user->id }})" type="button" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Modal -->
                        <x-modal :show="$showModal == 'editUser'" title="Edit User">
                            <form wire:submit.prevent="editUserData">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="name" wire:model="name" required>
                                        @error('name')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" wire:model="email" required>
                                        @error('email')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" wire:model="password">
                                        @error('password')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <select class="form-select" id="role" wire:model="role" required>
                                            <option value="" disabled>Select Role</option>
                                            @foreach ($roles as $role)
                                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('role')
                                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)">Close</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </x-modal>

                        <x-modal :show="$showModal == 'deleteUser'" title="Delete User">
                            <form wire:submit.prevent="removeUserData">
                                <div class="modal-body">
                                    <p>Are you sure you want to delete {{ $name }}?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" wire:click="$set('showModal', null)">Close</button>
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </div>
                            </form>
                        </x-modal>

                        <x-pagination :paginator="$users" />

                    </div>
                </div>
            </div>
        </div>
    </div>


</div>