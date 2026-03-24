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
                                <a href="/dashboard" class="bg-blue-600 text-white px-3 py-2 rounded-md shadow">Examen Admision</a>
                                <a href="/matricula" class="text-gray-300 hover:bg-slate-700 hover:text-white px-3 py-2 rounded-md transition">Matricula</a>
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
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Gestion de Datos Estadisticos</h3>
                    
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <div class="flex-1 w-full bg-blue-50 p-4 rounded-lg border border-blue-100 flex flex-col items-center text-center">
                            <h4 class="font-bold text-sm text-blue-900 mb-1">Paso 1: Formato</h4>
                            <p class="text-xs text-blue-700 mb-3">Descarga la plantilla estructurada para captura.</p>
                            <a href="{{ route('descargar.plantilla') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-semibold transition shadow-sm w-full block text-center">
                                Descargar Plantilla
                            </a>
                        </div>

                        <div class="flex-1 w-full bg-green-50 p-4 rounded-lg border border-green-100 flex flex-col items-center text-center">
                            <h4 class="font-bold text-sm text-green-900 mb-1">Paso 2: Subir</h4>
                            <p class="text-xs text-green-700 mb-3">Sube el archivo Excel con los datos capturados.</p>

                            <form action="{{ route('subir.datos') }}" method="POST" enctype="multipart/form-data" class="w-full">
                                @csrf
                                <div class="w-full flex items-center border border-green-300 rounded overflow-hidden bg-white mb-2">
                                    <input type="file" name="archivo_excel" accept=".xlsx, .csv" required class="w-full p-1.5 text-xs text-gray-700 cursor-pointer file:mr-2 file:py-1 file:px-2 file:border-0 file:text-xs file:font-semibold file:bg-green-100 file:text-green-800">
                                </div>
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-semibold transition shadow-sm w-full">
                                    Actualizar Graficas
                                </button>
                            </form>

                            @if(session('success'))
                                <div class="mt-3 text-xs font-bold text-green-700 bg-green-100 p-2 rounded text-center w-full">{{ session('success') }}</div>
                            @endif

                            @if($errors->any())
                                <div class="mt-3 text-xs font-bold text-red-700 bg-red-100 p-3 rounded text-left border border-red-300 w-full">
                                    <p class="mb-1 uppercase">Error de validacion:</p>
                                    <ul class="list-disc pl-5 font-normal">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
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
                                <div class="mt-3 text-xs font-bold text-red-700 bg-red-100 p-2 rounded text-center border border-red-300 w-full">{{ session('error_general') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4 px-1">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800">Examen Admision</h1>
                    <p class="text-gray-500 mt-2">Seguimiento de aspirantes por modalidades de ingreso y evaluacion.</p>
                </div>
                
                @if(isset($ultimoArchivo))
                    <div class="flex items-center gap-3">
                        <span data-html2canvas-ignore="true" class="text-sm font-semibold text-gray-500 bg-white border border-gray-200 px-4 py-2 rounded-full shadow-sm">
                            Datos del: {{ $ultimoArchivo->nombre_archivo_original }}
                        </span>
                        
                        @if(auth()->user()->role === 'admin')
                            <button onclick="generarReporteProfesional('Examen Admision', ['graficaBarras', 'graficaLineas', 'graficaPastel'])" data-html2canvas-ignore="true" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm transition flex items-center gap-2">
                                Reporte General PDF
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            @if(isset($ultimoArchivo) && $ultimoArchivo->datos->count() > 0)
                @php
                    $totalExamen = $ultimoArchivo->datos->sum('examen');
                    $totalRenoes = $ultimoArchivo->datos->sum('renoes');
                    $totalUaem = $ultimoArchivo->datos->sum('uaem_gem');
                    $totalPase = $ultimoArchivo->datos->sum('pase_directo');
                @endphp

                <div id="tarjetas-resumen" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Aspirantes por Examen</h4>
                        <span class="text-3xl font-bold text-slate-800">{{ number_format($totalExamen) }}</span>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-amber-500">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total RENOES</h4>
                        <span class="text-3xl font-bold text-slate-800">{{ number_format($totalRenoes) }}</span>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-violet-500">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total UAEM-GEM</h4>
                        <span class="text-3xl font-bold text-slate-800">{{ number_format($totalUaem) }}</span>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-emerald-500">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Pase Directo</h4>
                        <span class="text-3xl font-bold text-slate-800">{{ number_format($totalPase) }}</span>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 mb-8 overflow-hidden">
                    <div class="mb-8 border-b pb-4">
                        <h2 class="text-xl font-bold text-gray-800 text-center">Visualizacion Dinamica de Modalidades</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        
                        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm relative overflow-hidden">
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h3 class="font-bold text-gray-800 flex-1 text-center text-sm">Aspirantes por Examen</h3>
                            </div>
                            <div style="position: relative; height:250px;">
                                <canvas id="graficaBarras"></canvas>
                            </div>
                        </div>
                        
                        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm relative overflow-hidden">
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h3 class="font-bold text-gray-800 flex-1 text-center text-sm">Evolucion de Pase Directo</h3>
                            </div>
                            <div style="position: relative; height:250px;">
                                <canvas id="graficaLineas"></canvas>
                            </div>
                        </div>
                        
                        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm relative overflow-hidden flex flex-col">
                            <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h3 class="font-bold text-gray-800 flex-1 text-center text-sm">Totales por Modalidad</h3>
                            </div>
                            <div style="position: relative; height:250px; display:flex; justify-content:center; flex-grow:1;">
                                <canvas id="graficaPastel"></canvas>
                            </div>
                        </div>

                    </div>
                </div>
            @else
                <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 mb-8 overflow-hidden">
                    <div class="h-64 flex items-center justify-center border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 text-gray-400 font-semibold text-center p-6">
                        No hay datos estadisticos para mostrar.<br>Sube una plantilla de Excel desde el panel superior para generar las graficas.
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
                
                new Chart(document.getElementById('graficaBarras'), {
                    type: 'bar',
                    data: {
                        labels: etiquetas,
                        datasets: [{
                            label: 'Aspirantes por Examen',
                            data: datosDB.map(d => d.examen),
                            backgroundColor: '#3b82f6', 
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });

                new Chart(document.getElementById('graficaLineas'), {
                    type: 'line',
                    data: {
                        labels: etiquetas,
                        datasets: [{
                            label: 'Pase Directo',
                            data: datosDB.map(d => d.pase_directo),
                            borderColor: '#10b981', 
                            tension: 0.3,
                            fill: true,
                            backgroundColor: 'rgba(16, 185, 129, 0.2)'
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });

                const totalExamen = datosDB.reduce((sum, d) => sum + d.examen, 0);
                const totalRenoes = datosDB.reduce((sum, d) => sum + d.renoes, 0);
                const totalUaem = datosDB.reduce((sum, d) => sum + d.uaem_gem, 0);
                const totalPase = datosDB.reduce((sum, d) => sum + d.pase_directo, 0);

                new Chart(document.getElementById('graficaPastel'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Examen', 'RENOES', 'UAEM', 'Pase'],
                        datasets: [{
                            data: [totalExamen, totalRenoes, totalUaem, totalPase],
                            backgroundColor: ['#3b82f6', '#f59e0b', '#8b5cf6', '#10b981'],
                        }]
                    },
                    options: { 
                        responsive: true, 
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { boxWidth: 10, font: { size: 10 } }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>