<!-- Menú de navegación SIEMPRE visible -->
<div>
    <livewire:partial.navigation-menu />

    <!-- Banner -->
    <div class="relative w-full h-[600px]">
        <!-- Imagen de fondo -->
        <img src="https://themewagon.github.io/startup/img/bg-header-1.jpg" alt="Banner"
            class="w-full h-full object-cover">

        <!-- Capa oscura -->
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Texto y botón -->
        <div class="absolute inset-0 flex flex-col gap-2 justify-center items-center text-center text-white px-4">
            <div class="mb-4">
                <h1 class="text-3xl md:text-5xl font-bold mb-4">
                    <span class="text-blue-900">Analizador de virus</span> en línea gratuito para Documentos
                </h1>
                <h6 class="text-md">Online Scanner encuentra y elimina virus, malware.</h6>
            </div>
            <a href="{{ route('escaner') }}" class="bg-white text-black px-6 py-2 rounded-full text-lg font-semibold hover:bg-gray-200 transition">
                Comenzar ahora
            </a>
        </div>
    </div>
</div>
