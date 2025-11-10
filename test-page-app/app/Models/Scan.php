<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Scan extends Model
{
    use HasFactory;

    protected $table = 'scans';

    protected $fillable = [
        'proyecto_id',

        'file_name',
        'file_path',
        'file_type',
        'file_size',

        'sha256',
        'sha1',
        'md5',

        'status',

        'fast_result',
        'deep_result',
        'stats',
        'file_tree',
        'summary',

        'risk_level',
        'risk_score',

        'files_detected',
        'suspicious_files',
        'yara_matches',
        'ioc_matches',
        'ml_features',
        'ml_explain',

        'fast_started_at',
        'fast_finished_at',
        'deep_started_at',
        'deep_finished_at',

        'error_message'
    ];

    // Convertir estos campos a JSON automáticamente
    protected $casts = [
        'fast_result'      => 'array',
        'deep_result'      => 'array',
        'stats'            => 'array',
        'file_tree'        => 'array',
        'summary'          => 'array',
        'files_detected'   => 'array',
        'suspicious_files' => 'array',
        'yara_matches'     => 'array',
        'ioc_matches'      => 'array',
        'ml_features'      => 'array',
        'ml_explain'       => 'array',

        'fast_started_at'  => 'datetime',
        'fast_finished_at' => 'datetime',
        'deep_started_at'  => 'datetime',
        'deep_finished_at' => 'datetime',
    ];

    // Relación con Proyecto
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }

    // Atajo para ver si el scan ya terminó
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isError()
    {
        return $this->status === 'error';
    }

    public function isProcessing()
    {
        return in_array($this->status, ['processing_fast', 'processing_deep']);
    }

    // Texto bonito del riesgo
    public function riskLabel()
    {
        return [
            'clean'     => 'Limpio',
            'low'       => 'Riesgo Bajo',
            'medium'    => 'Riesgo Medio',
            'high'      => 'Riesgo Alto',
            'malicious' => 'Malicioso',
        ][$this->risk_level] ?? 'Desconocido';
    }
}
