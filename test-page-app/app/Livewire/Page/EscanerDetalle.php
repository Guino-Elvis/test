<?php

namespace App\Livewire\Page;

use App\Models\Proyecto;
use Livewire\Component;

class EscanerDetalle extends Component
{

   public $proyecto;

    public function mount($id)
    {
        $this->proyecto = Proyecto::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.page.escaner-detalle');
    }
}
