<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-4">My Profile</h5>
                    @if (session()->has('success'))
                    <div class="alert alert-success py-3 d-flex align-items-center" role="alert">
                        <i class="ti ti-circle-check me-2" style="font-size: 20px;"></i>
                        <div>{{ session()->get('success') }}</div>
                    </div>
                    @endif

                    <!-- Avatar Preview Or Default Avatar Or Avatar Exists -->
                    <div class="d-flex align-items-center justify-content-sm-start justify-content-center">
                        <div class="mb-3" style="width: 150px; height: 150px;">
                            @if ($avatar)
                            <img src="{{ $avatar->temporaryUrl() }}" alt="Avatar Preview" class="img-fluid rounded-circle" style="object-fit: cover; width: 100%; height: 100%;">
                            @elseif ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="img-fluid rounded-circle" style="object-fit: cover; width: 100%; height: 100%;">
                            @else
                            <img src="{{ asset('assets/images/default.jpg') }}" alt="Default Avatar" class="img-fluid rounded-circle" style="object-fit: cover; width: 100%; height: 100%;">
                            @endif
                        </div>
                    </div>
                    <form wire:submit.prevent="update">
                        <div class="mb-3">
                            <label for="exampleInputtext1" class="form-label">Name</label>
                            <input wire:model="name" type="text" class="form-control" id="exampleInputtext1" aria-describedby="textHelp" required placeholder="Full name" required>
                            @error('name')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email</label>
                            <input wire:model="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" autofocus placeholder="email@example.com">
                            @error('email')
                            <div class="text-danger text-sm">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="formFile" class="form-label">Profile Photo</label>
                            <input wire:model="avatar" class="form-control" type="file" id="formFile">
                            @error('avatar')
                            <div class="text-danger text-sm">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>