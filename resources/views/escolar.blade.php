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
                                <a href="/matricula" class="text-gray-300 hover:bg-slate-700 hover:text-white px-3 py-2 rounded-md transition">Matricula</a>
                                <a href="/escolar" class="bg-blue-600 text-white px-3 py-2 rounded-md shadow">Escolar</a>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        @if(auth()->user()->role === 'admin')
                            <span class="bg-blue-600 text-white text-xs px-4 py-1.5 rounded-full uppercase font-bold tracking-widest shadow-sm">Modo Administrador</span>
                        @else
                            <span class="bg-red-600 text-white text-xs px-4 py-1.5 rounded-full uppercase font-bold tracking-widest shadow-sm">Modo Usuario</span>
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
                <div data-html2canvas-ignore="true" class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Gestion de Datos de Control Escolar</h3>
                    
                    <div class="flex flex-col md:flex-row items-start gap-6">
                        <div class="flex-1 w-full bg-blue-50 p-4 rounded-lg border border-blue-100 flex flex-col items-center text-center">
                            <h4 class="font-bold text-sm text-blue-900 mb-1">Paso 1: Formato</h4>
                            <p class="text-xs text-blue-700 mb-3">Descarga la plantilla estructurada para captura.</p>
                            <a href="{{ route('escolar.descargar') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-semibold transition shadow-sm w-full block text-center">
                                Descargar Plantilla
                            </a>
                        </div>

                        <div class="flex-[2] w-full bg-green-50 p-4 rounded-lg border border-green-100 flex flex-col items-center text-center">
                            <h4 class="font-bold text-sm text-green-900 mb-1">Paso 2: Subir Estadisticas</h4>
                            <form action="{{ route('escolar.subir') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
                                @csrf
                                <input type="file" name="archivo_excel" accept=".xlsx, .csv" required class="flex-1 p-1.5 text-xs text-gray-700 bg-white border border-green-300 rounded cursor-pointer file:mr-2 file:py-1 file:px-2 file:border-0 file:text-xs file:font-semibold file:bg-green-100 file:text-green-800">
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-semibold transition shadow-sm whitespace-nowrap">
                                    Procesar Datos
                                </button>
                            </form>

                            @if(session('success'))
                                <div class="mt-3 text-xs font-bold text-green-700 bg-green-100 p-2 rounded text-center">{{ session('success') }}</div>
                            @endif
                            @if(session('errores_excel'))
                                <div class="mt-3 text-xs font-bold text-red-700 bg-red-100 p-3 rounded border border-red-300">
                                    <p class="mb-1 uppercase">Error en los datos:</p>
                                    <ul class="list-disc pl-5 font-normal">
                                        @foreach(session('errores_excel') as $error) <li>{{ $error }}</li> @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if(session('error_general'))
                                <div class="mt-3 text-xs font-bold text-red-700 bg-red-100 p-2 rounded text-center border border-red-300">{{ session('error_general') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4 px-1">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800">Control Escolar</h1>
                    <p class="text-gray-500 mt-2">Estadisticas de rendimiento academico y eficiencia terminal.</p>
                </div>
                
                @if(isset($ultimoArchivo))
                    <div class="flex items-center gap-3">
                        <span data-html2canvas-ignore="true" class="text-sm font-semibold text-gray-500 bg-white border border-gray-200 px-4 py-2 rounded-full shadow-sm">
                            Datos del: {{ $ultimoArchivo->nombre_archivo_original }}
                        </span>
                        
                        @if(auth()->user()->role === 'admin')
                            <button onclick="generarReporteProfesional('Control Escolar', ['graficaRendimiento', 'graficaEficiencia'])" data-html2canvas-ignore="true" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Reporte General PDF
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            @php
                $totalAprobados = isset($ultimoArchivo) ? $ultimoArchivo->datos->sum('aprobados') : 0;
                $totalReprobados = isset($ultimoArchivo) ? $ultimoArchivo->datos->sum('reprobados') : 0;
                $totalDesercion = isset($ultimoArchivo) ? $ultimoArchivo->datos->sum('desercion') : 0;
                $totalEgresados = isset($ultimoArchivo) ? $ultimoArchivo->datos->sum('egresados') : 0;
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 flex flex-col items-center text-center">
                    <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total Aprobados</h4>
                    <span class="text-3xl font-bold text-slate-800">{{ number_format($totalAprobados) }}</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500 flex flex-col items-center text-center">
                    <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total Reprobados</h4>
                    <span class="text-3xl font-bold text-slate-800">{{ number_format($totalReprobados) }}</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-orange-500 flex flex-col items-center text-center">
                    <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Desercion Escolar</h4>
                    <span class="text-3xl font-bold text-slate-800">{{ number_format($totalDesercion) }}</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 flex flex-col items-center text-center">
                    <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total Egresados</h4>
                    <span class="text-3xl font-bold text-slate-800">{{ number_format($totalEgresados) }}</span>
                </div>
            </div>

            @if(isset($ultimoArchivo) && $ultimoArchivo->datos->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 relative overflow-hidden flex flex-col items-center text-center">
                        <div class="flex items-center mb-6 border-b pb-2 w-full justify-center">
                            <h3 class="font-bold text-gray-800 flex-1 text-center">Rendimiento: Aprobados vs Reprobados</h3>
                            </div>
                        <div style="position: relative; height:350px; width: 100%;">
                            <canvas id="graficaRendimiento"></canvas>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 relative overflow-hidden flex flex-col items-center text-center">
                        <div class="flex items-center mb-6 border-b pb-2 w-full justify-center">
                            <h3 class="font-bold text-gray-800 flex-1 text-center">Eficiencia: Egresados vs Desercion</h3>
                            </div>
                        <div style="position: relative; height:350px; width: 100%;">
                            <canvas id="graficaEficiencia"></canvas>
                        </div>
                    </div>

                </div>
            @else
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200">
                    <div class="h-64 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 flex flex-col items-center justify-center text-gray-400 font-semibold p-6 text-center">
                        <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        No hay datos de control escolar para mostrar.<br>Descarga la plantilla, llenala y subela en el panel superior.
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
                
                new Chart(document.getElementById('graficaRendimiento'), {
                    type: 'bar',
                    data: {
                        labels: etiquetas,
                        datasets: [
                            {
                                label: 'Aprobados',
                                data: datosDB.map(d => d.aprobados),
                                backgroundColor: '#3b82f6',
                            },
                            {
                                label: 'Reprobados',
                                data: datosDB.map(d => d.reprobados),
                                backgroundColor: '#ef4444',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { 
                            x: { stacked: false }, 
                            y: { stacked: false, beginAtZero: true } 
                        }
                    }
                });

                new Chart(document.getElementById('graficaEficiencia'), {
                    type: 'doughnut',
                    data: {
                        labels: etiquetas,
                        datasets: [
                            {
                                label: 'Egresados',
                                data: datosDB.map(d => d.egresados),
                                backgroundColor: [
                                    '#10b981', '#059669', '#34d399', '#6ee7b7', '#a7f3d0'
                                ],
                            },
                            {
                                label: 'Desercion',
                                data: datosDB.map(d => d.desercion),
                                backgroundColor: [
                                    '#f97316', '#ea580c', '#fb923c', '#fdba74', '#fed7aa'
                                ],
                            }
                        ]
                    },
                    options: { 
                        responsive: true, 
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { boxWidth: 12, font: { size: 10 } }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>