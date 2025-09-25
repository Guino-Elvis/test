<?php

namespace App\Livewire\Page;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Proyecto;

class Escaner extends Component
{
    use WithFileUploads;

    public $archivo;
    public $url;

    public function render()
    {
        return view('livewire.page.escaner');
    }

    public function subir_archivo()
    {
        $this->validate([
            'archivo' => 'required|file|max:10240|mimes:zip,pdf,doc,docx,txt,png,jpg,jpeg',
        ]);

        $path = $this->archivo->store('proyectos', 'public');

        $proyecto = Proyecto::create([
            'file_name'     => $this->archivo->getClientOriginalName(),
            'file_path'     => $path,
            'file_type'     => $this->archivo->getClientOriginalExtension(),
            'resource_type' => 'file',
        ]);

        return $this->redirectRoute('escaner-detalle', ['id' => $proyecto->id], navigate: true);
    }

    public function subir_link()
    {
        $this->validate([
            'url' => 'required|url',
        ]);

        $proyecto = Proyecto::create([
            'link'          => $this->url,
            'resource_type' => 'link',
        ]);

        return $this->redirectRoute('escaner-detalle', ['id' => $proyecto->id], navigate: true);
    }
}
