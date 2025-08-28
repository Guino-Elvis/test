<?php

namespace App\Livewire\Page;

use Livewire\Component;

class Welcome extends Component
{
    public function mount()
    {
        // Emitir evento al cargar
        $this->dispatch('set-navbar-color', color: 'bg-blue-900');
    }

    public function render()
    {
        return view('livewire.page.welcome');
    }
}
