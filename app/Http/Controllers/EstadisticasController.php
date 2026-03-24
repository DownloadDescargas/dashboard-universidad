<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{HistorialArchivo, DatoAdmision};
use App\Imports\DatosAdmisionImport;
use App\Exports\PlantillaAdmisionExport; // <--- Importante para la descarga
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Illuminate\Support\Facades\DB;

class EstadisticasController extends Controller
{
    public function index()
    {
        $ultimoArchivo = HistorialArchivo::with('datos')->latest()->first();
        return view('dashboard', compact('ultimoArchivo'));
    }

    // ESTA ES LA FUNCIÓN QUE TE FALTABA Y CAUSÓ EL ERROR:
    public function descargarPlantilla()
    {
        return Excel::download(new PlantillaAdmisionExport, 'Plantilla_Admision_UPTex.xlsx');
    }

    public function subirDatos(\Illuminate\Http\Request $request) {
        $request->validate(['archivo_excel' => 'required|mimes:xlsx,csv']);
        
        $titulos = (new \Maatwebsite\Excel\HeadingRowImport)->toArray($request->file('archivo_excel'));
        
        // Filtro de seguridad: ¿Es la plantilla correcta?
        if (!isset($titulos[0][0]) || !in_array('examen', $titulos[0][0])) {
            return back()->with('error_general', ' Archivo incorrecto. Descarga la plantilla de Examen Admisión.');
        }

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            // Asumiendo que tu modelo se llama HistorialArchivo (ajusta si se llama distinto)
            $historial = \App\Models\HistorialArchivo::create([
                'nombre_periodo' => 'Carga Admisión ' . now()->format('d/m/Y H:i'),
                'nombre_archivo_original' => $request->file('archivo_excel')->getClientOriginalName(),
            ]);

            $importador = new \App\Imports\DatosAdmisionImport($historial->id);
            \Maatwebsite\Excel\Facades\Excel::import($importador, $request->file('archivo_excel'));

            // --- MAGIA: CAPTURA DE ERRORES ---
            if ($importador->failures()->isNotEmpty()) {
                \Illuminate\Support\Facades\DB::rollBack(); // Deshacemos los cambios
                $errores = [];
                foreach ($importador->failures() as $f) {
                    // Nos dirá exactamente la fila, la columna y el error
                    $errores[] = "Fila " . $f->row() . " (Columna " . $f->attribute() . "): " . $f->errors()[0];
                }
                return back()->with('errores_excel', $errores);
            }

            \Illuminate\Support\Facades\DB::commit();

            // Lógica para mantener solo los últimos 3 archivos (opcional, ajusta si es necesario)
            if (\App\Models\HistorialArchivo::count() > 3) {
                \App\Models\HistorialArchivo::orderBy('created_at', 'asc')->first()->delete();
            }

            return back()->with('success', 'Datos de Admisión procesados.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->with('error_general', 'Error crítico: ' . $e->getMessage());
        }
    }
}