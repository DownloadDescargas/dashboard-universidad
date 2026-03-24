<x-app-layout>
    <div class="min-h-screen bg-gray-100 pb-12">
        
        <nav class="bg-slate-800 text-white shadow-md relative z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    
                    <div class="flex items-center">
                        <a href="{{ route('dashboard') }}" class="flex-shrink-0 font-extrabold text-2xl tracking-wider hover:scale-105 transition-transform cursor-pointer" title="Volver a la pagina principal">
                            <span class="text-green-500">UP</span><span class="text-red-500">Tex</span>
                        </a>
                        
                        <div class="hidden md:block ml-10">
                            <div class="flex items-baseline space-x-2 text-sm font-medium">
                                <a href="/dashboard" class="text-gray-300 hover:bg-slate-700 hover:text-white px-3 py-2 rounded-md transition">Examen Admision</a>
                                <a href="/matricula" class="bg-blue-600 text-white px-3 py-2 rounded-md shadow">Matricula</a>
                                <a href="/escolar" class="text-gray-300 hover:bg-slate-700 hover:text-white px-3 py-2 rounded-md transition">Escolar</a>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        @if(auth()->user()->role === 'admin')
                            <span class="bg-blue-600 text-white text-xs px-4 py-1.5 rounded-full uppercase font-bold tracking-widest shadow-sm hidden sm:block">Modo Administrador</span>
                        @else
                            <span class="bg-red-600 text-white text-xs px-4 py-1.5 rounded-full uppercase font-bold tracking-widest shadow-sm hidden sm:block">Modo Usuario</span>
                        @endif

                        <div class="hidden sm:flex sm:items-center border-l border-slate-600 pl-4 ml-2">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-300 hover:text-white focus:outline-none transition ease-in-out duration-150">
                                        <div>{{ Auth::user()->name }}</div>
                                        <div class="ml-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link :href="route('profile.edit')" class="text-gray-800 font-medium">
                                        Mi Perfil
                                    </x-dropdown-link>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 font-medium">
                                            Cerrar Sesion
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>

                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-8">
            
            @if(auth()->user()->role === 'admin')
                <div data-html2canvas-ignore="true" class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8 overflow-hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Gestion de Datos de Matricula</h3>
                    
                    <div class="flex flex-col md:flex-row items-start gap-6">
                        
                        <div class="flex-1 w-full bg-blue-50 p-4 rounded-lg border border-blue-100 flex flex-col items-center text-center">
                            <h4 class="font-bold text-sm text-blue-900 mb-2">Paso 1: Plantilla</h4>
                            <p class="text-xs text-blue-700 mb-3">Formato de alumnos inscritos, dual y bajas separadas.</p>
                            <a href="{{ route('matricula.descargar') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-semibold transition shadow-sm text-center">
                                Descargar Plantilla
                            </a>
                        </div>

                        <div class="flex-[2] w-full bg-green-50 p-4 rounded-lg border border-green-100 flex flex-col items-center text-center">
                            <h4 class="font-bold text-sm text-green-900 mb-2">Paso 2: Subir Estadisticas</h4>
                            <form action="{{ route('matricula.subir') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
                                @csrf
                                <input type="file" name="archivo_excel" accept=".xlsx, .csv" required class="flex-1 p-1.5 text-xs text-gray-700 bg-white border border-green-300 rounded cursor-pointer file:mr-2 file:py-1 file:px-2 file:border-0 file:text-xs file:font-semibold file:bg-green-100 file:text-green-800">
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-semibold transition shadow-sm whitespace-nowrap">
                                    Procesar Datos
                                </button>
                            </form>

                            @if(session('success'))
                                <div class="mt-3 text-xs font-bold text-green-700 bg-green-100 p-2 rounded text-center w-full">{{ session('success') }}</div>
                            @endif
                            @if(session('errores_excel'))
                                <div class="mt-3 text-xs font-bold text-red-700 bg-red-100 p-3 rounded text-left border border-red-300 w-full">
                                    <p class="mb-1 uppercase">Error en los datos del archivo:</p>
                                    <ul class="list-disc pl-5 font-normal">
                                        @foreach(session('errores_excel') as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if(session('error_general'))
                                <div class="mt-3 text-xs font-bold text-red-700 bg-red-100 p-2 rounded text-center border border-red-300 w-full">
                                    {{ session('error_general') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4 px-1">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800">Control de Matricula</h1>
                    <p class="text-gray-500 mt-2">Estadisticas de alumnos inscritos y modalidad dual.</p>
                </div>
                
                @if(isset($ultimoArchivo))
                    <div class="flex items-center gap-3">
                        <span data-html2canvas-ignore="true" class="text-sm font-semibold text-gray-500 bg-white border border-gray-200 px-4 py-2 rounded-full shadow-sm">
                            Datos del: {{ $ultimoArchivo->nombre_archivo_original }}
                        </span>
                        
                        @if(auth()->user()->role === 'admin')
                            <button onclick="generarReporteProfesional('Matricula', ['graficaMatricula', 'graficaBajas'])" data-html2canvas-ignore="true" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg text-sm font-bold shadow-sm transition flex items-center gap-2">
                                Reporte General PDF
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            @if(isset($ultimoArchivo) && $ultimoArchivo->datos->count() > 0)
                @php
                    $totalInscritos = $ultimoArchivo->datos->sum('inscritos');
                    $totalDual = $ultimoArchivo->datos->sum('dual');
                    $totalBajasTemporales = $ultimoArchivo->datos->sum('bajas_temporales');
                    $totalBajasDefinitivas = $ultimoArchivo->datos->sum('bajas_definitivas');
                @endphp

                <div id="tarjetas-resumen" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 flex flex-col items-center">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Inscritos Total</h4>
                        <span class="text-3xl font-bold text-slate-800">{{ number_format($totalInscritos) }}</span>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 flex flex-col items-center">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Programa Dual</h4>
                        <span class="text-3xl font-bold text-slate-800">{{ number_format($totalDual) }}</span>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500 flex flex-col items-center">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Bajas Temporales</h4>
                        <span class="text-3xl font-bold text-slate-800">{{ number_format($totalBajasTemporales) }}</span>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-orange-500 flex flex-col items-center">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Bajas Definitivas</h4>
                        <span class="text-3xl font-bold text-slate-800">{{ number_format($totalBajasDefinitivas) }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8 overflow-hidden">
                    
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 relative overflow-hidden flex flex-col items-center text-center">
                        <div class="flex items-center mb-6 border-b pb-2 w-full justify-center">
                            <h3 class="font-bold text-gray-800 flex-1 text-center">Comparativa: Inscritos vs Programa Dual</h3>
                        </div>
                        <div style="position: relative; height:350px; width: 100%;">
                            <canvas id="graficaMatricula"></canvas>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 relative overflow-hidden flex flex-col items-center text-center">
                        <div class="flex items-center mb-6 border-b pb-2 w-full justify-center">
                            <h3 class="font-bold text-gray-800 flex-1 text-center">Indice de Bajas por Carrera</h3>
                        </div>
                        <div style="position: relative; height:350px; width: 100%;">
                            <canvas id="graficaBajas"></canvas>
                        </div>
                    </div>

                </div>
            @else
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 mb-8 overflow-hidden">
                    <div class="h-64 flex items-center justify-center border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 text-gray-400 font-semibold text-center p-6">
                        No hay datos de matricula para mostrar.<br>Descarga la plantilla, llenala y subela en el panel superior.
                    </div>
                </div>
            @endif

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const datosDB = @json(isset($ultimoArchivo) ? $ultimoArchivo->datos : []);

            if(datosDB.length > 0) {
                const etiquetas = datosDB.map(d => d.programa.substring(0, 15) + '...');
                
                // GRAFICA 1: Inscritos Regulares vs Dual (lado a lado, no apiladas)
                new Chart(document.getElementById('graficaMatricula'), {
                    type: 'bar',
                    data: {
                        labels: etiquetas,
                        datasets: [
                            {
                                label: 'Alumnos Regulares (Sin Dual)',
                                // Calculamos los regulares restando el dual al total
                                data: datosDB.map(d => d.inscritos - d.dual),
                                backgroundColor: '#3b82f6',
                            },
                            {
                                label: 'Programa Dual',
                                data: datosDB.map(d => d.dual),
                                backgroundColor: '#10b981',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        // Configurado en false para que las barras se vean lado a lado
                        scales: { x: { stacked: false }, y: { stacked: false, beginAtZero: true } }
                    }
                });

                new Chart(document.getElementById('graficaBajas'), {
                    type: 'bar',
                    data: {
                        labels: etiquetas,
                        datasets: [
                            {
                                label: 'Bajas Temporales',
                                data: datosDB.map(d => d.bajas_temporales),
                                backgroundColor: '#a855f7',
                            },
                            {
                                label: 'Bajas Definitivas',
                                data: datosDB.map(d => d.bajas_definitivas),
                                backgroundColor: '#f97316',
                            }
                        ]
                    },
                    options: { 
                        responsive: true, 
                        maintainAspectRatio: false,
                        scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } }
                    }
                });
            }
        });
    </script>
</x-app-layout>