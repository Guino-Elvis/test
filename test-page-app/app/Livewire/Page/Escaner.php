<?php

namespace App\Livewire\Page;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Proyecto;
use App\Models\Scan;
use Illuminate\Support\Facades\Http;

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
            'archivo' => 'required|file|max:51200|mimes:zip,application/zip,application/x-zip-compressed',
        ]);

        // Guardar ZIP en /storage/app/public/proyectos
        $path = $this->archivo->store('proyectos', 'public');
        $file_abs_path = storage_path('app/public/' . $path);

        // Crear proyecto
        $proyecto = Proyecto::create([
            'file_name'     => $this->archivo->getClientOriginalName(),
            'file_path'     => $path,
            'file_type'     => $this->archivo->getClientOriginalExtension(),
            'resource_type' => 'file',
        ]);

        // Calcular hashes básicos
        $file_content = file_get_contents($file_abs_path);
        $sha256 = hash('sha256', $file_content);
        $sha1   = hash('sha1', $file_content);
        $md5    = hash('md5', $file_content);
        $fileSize = filesize($file_abs_path);

        // Crear registro inicial
        $scan = Scan::create([
            'proyecto_id'   => $proyecto->id,
            'status'        => 'waiting_analysis',
            'file_name'     => $proyecto->file_name,
            'file_path'     => $proyecto->file_path,
            'file_type'     => $proyecto->file_type,
            'file_size'     => $fileSize,
            'sha256'        => $sha256,
            'sha1'          => $sha1,
            'md5'           => $md5,
            'fast_started_at' => now(),
        ]);

        // Mostrar pantalla “procesando…”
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
