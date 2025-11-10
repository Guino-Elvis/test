<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scans', function (Blueprint $table) {
            $table->id();

            // RELACIÓN CON PROYECTO
            $table->unsignedBigInteger('proyecto_id')->nullable()->index();
            $table->foreign('proyecto_id')->references('id')->on('proyectos')->onDelete('cascade');

            // INFORMACIÓN GENERAL DEL ARCHIVO ORIGINAL
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_type')->nullable();      // ej: zip, pdf, docx...
            $table->unsignedBigInteger('file_size')->nullable(); // tamaño del archivo original

            // HASHES
            $table->string('sha256', 64)->nullable();
            $table->string('sha1', 40)->nullable();
            $table->string('md5', 32)->nullable();

            // METADATA PRINCIPAL DEL ANÁLISIS
            $table->enum('status', [
                'queued',
                'processing_fast',
                'processing_deep',
                'completed',
                'error'
            ])->default('queued');

            $table->json('fast_result')->nullable();      // salida del análisis rápido (FastAPI simple)
            $table->json('deep_result')->nullable();      // análisis profundo (sandbox, ML)
            $table->json('stats')->nullable();            // estadísticas del ZIP (total archivos, sospechosos, etc)
            $table->json('file_tree')->nullable();        // estructura del ZIP o doc interno
            $table->json('summary')->nullable();          // resumen final (score, nivel de riesgo, etc)

            // NIVEL DE RIESGO
            $table->enum('risk_level', [
                'clean',
                'low',
                'medium',
                'high',
                'malicious'
            ])->nullable();

            // SCORE DE MODELO (opcional)
            $table->float('risk_score')->nullable();      // 0.0 - 1.0

            // RESULTADOS POR ARCHIVO (OBJETOS INTERNOS)
            $table->json('files_detected')->nullable();   // lista de archivos dentro del zip con sus hashes y flags
            $table->json('suspicious_files')->nullable(); // lista filtrada solo de sospechosos

            // OPCIONAL PARA FUTURO
            $table->json('yara_matches')->nullable();     // coincidencias YARA
            $table->json('ioc_matches')->nullable();      // indicadores de compromiso
            $table->json('ml_features')->nullable();      // features procesadas para ML
            $table->json('ml_explain')->nullable();       // SHAP o explicación del modelo

            // TIEMPOS DE ANALISIS
            $table->timestamp('fast_started_at')->nullable();
            $table->timestamp('fast_finished_at')->nullable();
            $table->timestamp('deep_started_at')->nullable();
            $table->timestamp('deep_finished_at')->nullable();

            // ERRORES DEL SISTEMA
            $table->text('error_message')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scans');
    }
};
