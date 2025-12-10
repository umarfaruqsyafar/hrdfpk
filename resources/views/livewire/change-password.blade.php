<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-4">Change Password</h5>
                    @if (session()->has('success'))
                    <div class="alert alert-success py-3 d-flex align-items-center" role="alert">
                        <i class="ti ti-circle-check me-2" style="font-size: 20px;"></i>
                        <div>{{ session()->get('success') }}</div>
                    </div>
                    @endif

                    <form wire:submit.prevent="updatePassword">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input wire:model="current_password" type="password" class="form-control" id="current_password" aria-describedby="textHelp" required placeholder="Current Password" required>
                            @error('current_password')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input wire:model="password" type="password" class="form-control" id="password" aria-describedby="textHelp" required placeholder="New Password" required>
                            @error('password')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input wire:model="password_confirmation" type="password" class="form-control" id="password_confirmation" aria-describedby="textHelp" required placeholder="Confirm Password" required>
                            @error('password_confirmation')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>