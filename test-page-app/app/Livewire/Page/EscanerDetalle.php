<?php

namespace App\Livewire\Page;

use App\Models\Proyecto;
use App\Models\Scan;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class EscanerDetalle extends Component
{
    public $proyecto;
    public $scan;

    public function mount($id)
    {
        $this->proyecto = Proyecto::findOrFail($id);

        // Buscar el scan relacionado (último, por si hay varios)
        $this->scan = Scan::where('proyecto_id', $this->proyecto->id)
            ->latest()
            ->first();

        // Si no hay scan o aún no está completado, intentar procesarlo
        if ($this->scan && $this->scan->status === 'processing_fast') {
            $this->analizar($this->scan->id);
        }
    }

    public function analizar($scan_id)
    {
        $scan = Scan::findOrFail($scan_id);
        $proyecto = $scan->proyecto;

        try {
            $scan->update(['status' => 'processing_fast']);

            $file_abs_path = storage_path('app/public/' . $proyecto->file_path);
            $file_content = file_get_contents($file_abs_path);

            $response = Http::timeout(600)
                ->attach('file', $file_content, $proyecto->file_name)
                ->post('http://127.0.0.1:8001/analyze-zip');

            if ($response->successful()) {
                $json = $response->json();

                $scan->update([
                    'status'           => 'completed',
                    'fast_result'      => $json,
                    'stats'            => $json['stats'] ?? null,
                    'files_detected'   => $json['files'] ?? null,
                    'suspicious_files' => $json['suspicious'] ?? null,
                    'file_tree'        => $json['file_tree'] ?? null,
                    'summary'          => [
                        'message' => 'Análisis rápido completado',
                        'files_detected' => is_countable($json['files'] ?? []) ? count($json['files']) : null,
                    ],
                    'fast_finished_at' => now(),
                ]);
            } else {
                $scan->update([
                    'status' => 'error',
                    'error_message' => 'El microservicio Python no respondió correctamente.',
                    'fast_finished_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            $scan->update([
                'status' => 'error',
                'error_message' => $e->getMessage(),
                'fast_finished_at' => now(),
            ]);
        }

        // Refrescar los datos en la vista
        $this->scan->refresh();
    }

    public function render()
    {
        // Actualizar el scan en tiempo real (cada 3 s si usas wire:poll)
        $this->scan = Scan::where('proyecto_id', $this->proyecto->id)->latest()->first();

        return view('livewire.page.escaner-detalle', [
            'scan' => $this->scan,
        ]);
    }
}
