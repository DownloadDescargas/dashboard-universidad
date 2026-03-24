<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{HistorialEscolar, DatoEscolar};
use App\Imports\DatosEscolarImport;
use App\Exports\PlantillaEscolarExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Illuminate\Support\Facades\DB;

class EscolarController extends Controller {
    public function index() {
        $ultimoArchivo = HistorialEscolar::with('datos')->latest()->first();
        return view('escolar', compact('ultimoArchivo'));
    }

    public function descargarPlantilla() {
        return Excel::download(new PlantillaEscolarExport, 'Plantilla_Escolar_UPTex.xlsx');
    }

    public function subirDatos(Request $request) {
        $request->validate(['archivo_excel' => 'required|mimes:xlsx,csv']);
        $titulos = (new HeadingRowImport)->toArray($request->file('archivo_excel'));
        
        // Filtro de seguridad
        if (!isset($titulos[0][0]) || !in_array('aprobados', $titulos[0][0])) {
            return back()->with('error_general', '❌ Archivo incorrecto. Usa la plantilla de Control Escolar.');
        }

        DB::beginTransaction();
        try {
            $historial = HistorialEscolar::create([
                'nombre_periodo' => 'Carga Escolar ' . now()->format('d/m/Y H:i'),
                'nombre_archivo_original' => $request->file('archivo_excel')->getClientOriginalName(),
            ]);

            $importador = new DatosEscolarImport($historial->id);
            Excel::import($importador, $request->file('archivo_excel'));

            if ($importador->failures()->isNotEmpty()) {
                DB::rollBack();
                $errores = [];
                foreach ($importador->failures() as $f) {
                    $errores[] = "Fila " . $f->row() . ": " . $f->errors()[0];
                }
                return back()->with('errores_excel', $errores);
            }

            DB::commit();

            if (HistorialEscolar::count() > 3) {
                HistorialEscolar::orderBy('created_at', 'asc')->first()->delete();
            }

            return back()->with('success', '✅ Datos de Control Escolar procesados.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error_general', 'Error crítico: ' . $e->getMessage());
        }
    }
}