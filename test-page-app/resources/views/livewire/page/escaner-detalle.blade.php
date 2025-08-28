<div>
    <div class="min-h-screen bg-gray-50 flex flex-col">
        <!-- Navbar -->
        <livewire:partial.navigation-menu color="bg-blue-900" />

        <!-- Contenido principal -->
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 mt-20">
            <div class="max-w-3xl w-full bg-white shadow-xl rounded-3xl p-8">
                <!-- Encabezado -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Resultados del Escaneo</h1>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        Hemos analizado tu archivo/URL en busca de virus, malware y amenazas.
                        A continuación, verás el estado detallado del escaneo.
                    </p>
                </div>

                <!-- Estado general -->
                <div class="flex flex-col items-center mb-8">
                    <div class="relative">
                        <div
                            class="w-32 h-32 rounded-full border-8 border-blue-100 flex items-center justify-center animate-spin-slow">
                            <div
                                class="w-24 h-24 rounded-full border-8 border-blue-600 flex items-center justify-center">
                                <span class="text-xl font-bold text-blue-700">95%</span>
                            </div>
                        </div>
                        <p class="mt-4 text-lg font-semibold text-green-600">Nivel Seguro</p>
                    </div>
                </div>

                <!-- Detalles de escaneo -->
                <div class="space-y-4">
                    <!-- Archivo -->
                    <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 shadow-sm">
                        <span class="font-medium text-gray-800">Archivo:</span>
                        <span class="text-gray-600">documento.pdf</span>
                    </div>

                    <!-- Tamaño -->
                    <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 shadow-sm">
                        <span class="font-medium text-gray-800">Tamaño:</span>
                        <span class="text-gray-600">2.4 MB</span>
                    </div>

                    <!-- Estado -->
                    <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 shadow-sm">
                        <span class="font-medium text-gray-800">Estado:</span>
                        <span class="text-green-600 font-semibold">Sin amenazas detectadas</span>
                    </div>
                </div>

                <!-- Amenazas detectadas -->
                <div class="mt-8">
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
                        <li class="flex items-center justify-between bg-yellow-50 rounded-lg p-3">
                            <span class="text-gray-800">PUP (Programas potencialmente no deseados)</span>
                            <span class="text-yellow-600 font-semibold">1 sospechoso</span>
                        </li>
                    </ul>
                </div>

                <!-- Botón -->
                <div class="mt-10 flex justify-center">
                    <button
                        class="bg-blue-600 text-white px-8 py-3 rounded-xl shadow-md hover:bg-blue-700 transition transform hover:scale-105">
                        Escanear otro archivo
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Animación personalizada -->
    <style>
        .animate-spin-slow {
            animation: spin 5s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</div>
