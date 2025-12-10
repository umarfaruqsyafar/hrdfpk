<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;

class ChangePassword extends Component
{
    public $user;

    #[Validate('required')]
    public $current_password;

    #[Validate('required|min:6')]
    public $password;

    #[Validate('required|same:password')]
    public $password_confirmation;

    /**
     * Update User Password
     */
    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ]);

        // Cek password lama
        if (! Hash::check($this->current_password, Auth::user()->password)) {
            return $this->addError('current_password', 'Current password is incorrect.');
        }

        // Update password
        $this->user->password = Hash::make($this->password);
        $this->user->save();

        // Reset input
        $this->reset(['current_password', 'password', 'password_confirmation']);

        // Flash success
        session()->flash('success', 'Password updated successfully.');
    }

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function render()
    {
        return view('livewire.change-password');
    }
}
