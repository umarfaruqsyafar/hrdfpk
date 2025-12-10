<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('A reset link will be sent if the account exists.'));
    }
}; ?>

<div>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <div
            class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-6 col-lg-4 col-xxl-3">
                        <div class="card mb-0">
                            <div class="card-body">
                                <h3 class="text-center mb-3">Forgot password</h3>
                                <p class="text-center">Enter your email to receive a password reset link.</p>

                                @if ($errors->any())
                                <div class="alert alert-danger py-2 d-flex align-items-center" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2 text-danger" style="width: 14px; height: 14px;" viewBox="0 0 16 16" role="img" aria-label="Warning:">
                                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                                    </svg>
                                    <div>{{ $errors->first() }}</div>
                                </div>
                                @endif

                                @if (session()->has('status'))
                                <div class="alert alert-success py-2 d-flex align-items-center" role="alert">
                                    <svg class="bi flex-shrink-0 me-2 text-success" style="width: 14px; height: 14px;" role="img" aria-label="Info:">
                                        <use xlink:href="#info-fill" />
                                    </svg>

                                    <div>{{ session()->get('status') }}</div>
                                </div>
                                @endif

                                <form wire:submit.prevent="sendPasswordResetLink">
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Email</label>
                                        <input wire:model="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" autofocus autocomplete="email" placeholder="email@example.com" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">Email password reset link</button>
                                    <div class="d-flex align-items-center justify-content-center">
                                        Or, return to
                                        <a class="text-primary fw-bold ms-2" href="{{ route('login') }}">log in</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>