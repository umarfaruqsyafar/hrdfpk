<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Toast extends Component
{
    public $message;
    public $type;

    public function __construct()
    {
        // Ambil session flash otomatis
        $this->message = session('success')
            ?? session('danger')
            ?? session('warning')
            ?? session('info')
            ?? session('secondary')
            ?? null;

        // Tentukan jenis berdasarkan key session yang ada
        if (session('success')) $this->type = 'success';
        elseif (session('danger')) $this->type = 'danger';
        elseif (session('warning')) $this->type = 'warning';
        elseif (session('info')) $this->type = 'info';
        elseif (session('secondary')) $this->type = 'secondary';
        else $this->type = null;
    }

    public function render()
    {
        return view('components.toast');
    }
}
