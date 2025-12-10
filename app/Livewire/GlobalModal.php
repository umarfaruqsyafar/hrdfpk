<?php

namespace App\Livewire;

use Livewire\Component;

class GlobalModal extends Component
{
    public $show = false;

    protected $listeners = [
        'openModal' => 'open',
        'closeModal' => 'close',
        'formSubmitted' => 'close',
    ];

    public function open()
    {
        $this->show = true;
    }
    public function close()
    {
        $this->show = false;
    }

    public function render()
    {
        return view('livewire.global-modal');
    }
}
