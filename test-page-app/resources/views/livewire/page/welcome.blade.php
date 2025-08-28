  <div>
      <div class="min-h-screen bg-gray-100">
          <livewire:page.banner />
          <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
              <div class=" bg-yellow-100 border-l-4 border-yellow-300 p-6">Mantenga seguros
                  todos sus
                  dispositivos con protección en línea
                  en tiempo real y análisis de virus
                  frecuentes. <a href="#" class="border-b-2">Obtenga mas información</a>
              </div>
              <section class="mx-auto px-6 py-12">
                  <h2 class="text-3xl font-bold text-center mb-6">
                      ¿Cómo analizar mi dispositivo en busca de virus y quitar malware?
                  </h2>
                  <p class="text-center text-gray-600 mb-10">
                      Los virus informáticos son difíciles de detectar sin un software antivirus.
                      Aunque prevenir la infección es la mejor protección, también recomendamos realizar
                      análisis de virus frecuentes para asegurarse de que no hay virus ocultos en su dispositivo.
                      Obtenga más información sobre virus y cómo eliminarlos de su PC y del resto de los dispositivos.
                  </p>

                  <div class="space-y-4">
                      <!-- Pregunta -->
                      <div x-data="{ open: false }" class="border-b border-gray-200 pb-3">
                          <button @click="open = !open" class="w-full flex justify-between items-center text-left">
                              <span class="text-lg font-medium">¿Cómo elimino un virus de mi equipo de forma
                                  gratuita?</span>
                              <span class="text-blue-600 text-2xl" x-text="open ? '-' : '+'"></span>
                          </button>
                          <div x-show="open" x-transition class="mt-3 text-gray-600">
                              Puedes usar herramientas como Windows Defender, Malwarebytes o Avast Free Antivirus
                              para analizar y eliminar amenazas básicas sin costo.
                          </div>
                      </div>

                      <!-- Pregunta -->
                      <div x-data="{ open: false }" class="border-b border-gray-200 pb-3">
                          <button @click="open = !open" class="w-full flex justify-between items-center text-left">
                              <span class="text-lg font-medium">¿Cómo puedo saber si un analizador en línea gratuito es
                                  seguro?</span>
                              <span class="text-blue-600 text-2xl" x-text="open ? '-' : '+'"></span>
                          </button>
                          <div x-show="open" x-transition class="mt-3 text-gray-600">
                              Verifica que sea de un proveedor reconocido, revisa opiniones y asegúrate de que use
                              HTTPS.
                          </div>
                      </div>

                      <!-- Más preguntas -->
                      <div x-data="{ open: false }" class="border-b border-gray-200 pb-3">
                          <button @click="open = !open" class="w-full flex justify-between items-center text-left">
                              <span class="text-lg font-medium">¿Cómo funciona el analizador de virus gratuito de
                                  F-Secure?</span>
                              <span class="text-blue-600 text-2xl" x-text="open ? '-' : '+'"></span>
                          </button>
                          <div x-show="open" x-transition class="mt-3 text-gray-600">
                              Escanea archivos y procesos activos para detectar comportamientos maliciosos
                              y archivos infectados.
                          </div>
                      </div>
                  </div>
              </section>


          </div>
      </div>
  </div>
