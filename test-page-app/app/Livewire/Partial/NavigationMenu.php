<?php

namespace App\Livewire\Partial;

use Livewire\Component;
use Livewire\Attributes\On;

class NavigationMenu extends Component
{
    public string $color = 'bg-transparent'; // Color por defecto

    #[On('set-navbar-color')]
    public function setColor(string $color): void
    {
        $this->color = $color;
    }

    public function render()
    {
        return view('livewire.partial.navigation-menu');
    }
}
