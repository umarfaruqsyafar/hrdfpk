<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

class MyAccount extends Component
{
    use WithFileUploads;

    public $user;
    #[Validate('required|min:3')]
    public $name;
    #[Validate('required|email')]
    public $email;
    #[Validate('required|image|max:5048')]
    public $avatar;

    public function mount()
    {
        $this->user = Auth::user(); 
        $this->name = $this->user->name;
        $this->email = $this->user->email;
    }

    public function update()
    {
        $this->validate();
        if ($this->avatar) {
            $this->user->avatar = $this->avatar->store('avatars', 'public');
        }
        $this->user->name = $this->name;
        $this->user->email = $this->email;
        
        $this->user->save();
        session()->flash('success', 'Profile updated successfully');
    }

    public function render()
    {
        return view('livewire.my-account');
    }
}
