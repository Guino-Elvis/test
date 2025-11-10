<div wire:poll.3s>
    <div class="min-h-screen bg-gray-50 flex flex-col">
        <!-- Navbar -->
        <livewire:partial.navigation-menu color="bg-blue-900" />

        <!-- Contenido principal -->
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 mt-20">
            <div class="max-w-3xl w-full bg-white shadow-2xl rounded-3xl p-10">
                <!-- Encabezado -->
                <div class="text-center mb-10">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                        Resultados del Escaneo
                    </h1>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Hemos analizado tu archivo o URL en busca de virus, malware y amenazas.
                        Aquí tienes el estado detallado del escaneo.
                    </p>
                </div>

                <!-- Estado general dinámico -->
                <div class="flex flex-col items-center mb-10">
                    @if ($scan && $scan->status === 'processing_fast')
                        <div
                            class="w-32 h-32 border-8 border-blue-100 rounded-full flex items-center justify-center animate-spin-slow">
                            <div
                                class="w-24 h-24 border-8 border-blue-600 rounded-full flex items-center justify-center">
                                <span class="text-lg font-bold text-blue-700">Analizando...</span>
                            </div>
                        </div>
                        <p class="mt-4 text-blue-600 font-semibold">Escaneando archivo...</p>
                    @elseif($scan && $scan->status === 'completed')
                        <div class="w-32 h-32 border-8 border-green-100 rounded-full flex items-center justify-center">
                            <div
                                class="w-24 h-24 border-8 border-green-600 rounded-full flex items-center justify-center">
                                <span class="text-xl font-bold text-green-700">100%</span>
                            </div>
                        </div>
                        <p class="mt-4 text-green-600 font-semibold">Seguro</p>
                    @elseif($scan && $scan->status === 'error')
                        <div class="w-32 h-32 border-8 border-red-100 rounded-full flex items-center justify-center">
                            <div
                                class="w-24 h-24 border-8 border-red-600 rounded-full flex items-center justify-center">
                                <span class="text-xl font-bold text-red-700">!</span>
                            </div>
                        </div>
                        <p class="mt-4 text-red-600 font-semibold">Error en el análisis</p>
                    @endif
                </div>

                <!-- Detalles del proyecto -->
                <div class="space-y-4">
                    @if ($proyecto->resource_type === 'file')
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 shadow-sm">
                            <span class="font-medium text-gray-800">Archivo:</span>
                            <span class="text-gray-600">{{ $proyecto->file_name }}</span>
                        </div>

                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 shadow-sm">
                            <span class="font-medium text-gray-800">Tipo:</span>
                            <span class="text-gray-600">{{ strtoupper($proyecto->file_type) }}</span>
                        </div>

                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 shadow-sm">
                            <span class="font-medium text-gray-800">Tamaño:</span>
                            <span class="text-gray-600">{{ number_format($scan->file_size / 1024, 2) }} KB</span>
                        </div>

                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 shadow-sm">
                            <span class="font-medium text-gray-800">Descargar:</span>
                            <a href="{{ asset('storage/' . $proyecto->file_path) }}" target="_blank"
                                class="text-blue-600 underline">Ver archivo</a>
                        </div>
                    @else
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 shadow-sm">
                            <span class="font-medium text-gray-800">URL:</span>
                            <a href="{{ $proyecto->link }}" target="_blank" class="text-blue-600 underline">
                                {{ $proyecto->link }}
                            </a>
                        </div>
                    @endif

                    <!-- Estado -->
                    <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 shadow-sm">
                        <span class="font-medium text-gray-800">Estado:</span>
                        <span
                            class="{{ $scan->status === 'completed' ? 'text-green-600' : 'text-blue-600' }} font-semibold">
                            {{ ucfirst(str_replace('_', ' ', $scan->status)) }}
                        </span>
                    </div>
                </div>

                <!-- Detalles de amenazas -->
                @if ($scan->status === 'completed')
                    <div class="mt-10">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Detalles de Seguridad</h2>
                        <ul class="space-y-3">
                            <li class="flex items-center justify-between bg-green-50 rounded-lg p-3">
                                <span class="text-gray-800">Malware</span>
                                <span class="text-green-600 font-semibold">No detectado</span>
                            </li>
                            <li class="flex items-center justify-between bg-green-50 rounded-lg p-3">
                                <span class="text-gray-800">Spyware</span>
                                <span class="text-green-600 font-semibold">No detectado</span>
                            </li>
                            <li class="flex items-center justify-between bg-green-50 rounded-lg p-3">
                                <span class="text-gray-800">Phishing</span>
                                <span class="text-green-600 font-semibold">No detectado</span>
                            </li>
                            <li class="flex items-center justify-between bg-green-50 rounded-lg p-3">
                                <span class="text-gray-800">PUP (Programas no deseados)</span>
                                <span class="text-green-600 font-semibold">No detectado</span>
                            </li>
                        </ul>
                    </div>
                @endif

                <!-- Botón volver -->
                <div class="mt-12 flex justify-center">
                    <a href="{{ route('escaner') }}"
                        class="bg-blue-600 text-white px-8 py-3 rounded-xl shadow-md hover:bg-blue-700 transition transform hover:scale-105">
                        Escanear otro archivo / URL
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Animación personalizada -->
    <style>
        .animate-spin-slow {
            animation: spin 3s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</div>
