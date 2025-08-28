<div class="min-h-screen bg-gray-50 flex flex-col">
    <!-- Navbar -->
    <livewire:partial.navigation-menu color="bg-blue-900" />

    <!-- Contenido principal -->
    <!-- Contenido principal -->
    <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 mt-20" x-data="{ tab: 'file' }">
        <div class="max-w-2xl w-full bg-white shadow-lg rounded-2xl p-8">
            <!-- Encabezado -->
            <div class="text-center mb-8">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Escanea Tus Documentos</h1>
                <p class="mt-4 text-gray-600 leading-relaxed">
                    Escanea documentos recibidos por correo o WhatsApp antes de descargarlos para evitar virus,
                    malware y fraudes. Algunos archivos pueden parecer seguros, pero podrían contener amenazas.
                    Nuestro antivirus en línea te ayuda a protegerte.
                </p>
            </div>

            <!-- Tabs -->
            <div class="flex justify-center space-x-8 border-b border-gray-200 mb-6">
                <button @click="tab = 'file'"
                    :class="tab === 'file' ? 'text-blue-600 font-semibold border-b-2 border-blue-600' :
                        'text-gray-500 hover:text-blue-600'"
                    class="pb-2 transition">
                    ARCHIVO
                </button>
                <button @click="tab = 'url'"
                    :class="tab === 'url' ? 'text-blue-600 font-semibold border-b-2 border-blue-600' :
                        'text-gray-500 hover:text-blue-600'"
                    class="pb-2 transition">
                    URL
                </button>
            </div>

            <!-- Contenido dinámico -->
            <div x-show="tab === 'file'" class="flex flex-col items-center space-y-4">
                <a href="{{ route('escaner-detalle') }}"
                    class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow-md hover:bg-blue-700 transition transform hover:scale-105">
                    Seleccionar archivo
                </a>
            </div>

            <div x-show="tab === 'url'" x-cloak class="flex flex-col items-center space-y-4">
                <input type="text" placeholder="Pega aquí tu URL"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <a href="{{ route('escaner-detalle') }}"
                    class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow-md hover:bg-blue-700 transition transform hover:scale-105">
                    Escanear URL
                </a>
            </div>
        </div>
    </div>

</div>
