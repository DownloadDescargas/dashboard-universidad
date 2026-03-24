<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Exports\PlantillaMatriculaExport;
use App\Imports\DatosMatriculaImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\HistorialMatricula;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\HeadingRowImport;

class MatriculaController extends Controller
{
    public function index()
    {
        $ultimoArchivo = HistorialMatricula::with('datos')->latest()->first();
        return view('matricula', compact('ultimoArchivo'));
    }

    public function descargarPlantilla()
    {
        return Excel::download(new PlantillaMatriculaExport, 'Plantilla_Matricula_UPTex.xlsx');
    }

    public function subirDatos(Request $request)
    {
        $request->validate([
            'archivo_excel' => 'required|mimes:xlsx,csv',
        ]);

        $titulos = (new HeadingRowImport)->toArray($request->file('archivo_excel'));
        
        // --- FILTRO DE SEGURIDAD PROFESIONAL (NUEVO) ---
        // Comprobamos si el Excel subido tiene la columna 'bajas_temporales'.
        // Si no la tiene, es el Excel antiguo o el equivocado.
        if (!isset($titulos[0][0]) || !in_array('bajas_temporales', $titulos[0][0])) {
            return back()->with('error_general', ' Archivo incorrecto. Descarga la plantilla más reciente de Matrícula.');
        }

        DB::beginTransaction();
        try {
            $historial = HistorialMatricula::create([
                'nombre_periodo' => 'Carga de Matrícula ' . now()->format('d/m/Y H:i'),
                'nombre_archivo_original' => $request->file('archivo_excel')->getClientOriginalName(),
            ]);

            // IMPORTAMOS USANDO EL IMPORTADOR BLINDADO
            $importador = new DatosMatriculaImport($historial->id);
            Excel::import($importador, $request->file('archivo_excel'));

            // ---feedback DE ERRORES (NUEVO) ---
            // Si el importador capturó fallos, cancelamos el guardado de la base de datos y devolvemos los errores.
            if ($importador->failures()->isNotEmpty()) {
                DB::rollBack();
                $errores = [];
                foreach ($importador->failures() as $failure) {
                    $errores[] = "Fila " . $failure->row() . ": " . $failure->errors()[0];
                }
                // Guardamos los errores detallados en una sesión especial
                return back()->with('errores_excel', $errores);
            }

            DB::commit();

            // Mantenemos solo los últimos 3 archivos
            if (HistorialMatricula::count() > 3) {
                HistorialMatricula::orderBy('created_at', 'asc')->first()->delete();
            }

            return back()->with('success', ' Datos de Matrícula actualizados.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error_general', 'Error crítico al procesar el archivo: ' . $e->getMessage());
        }
    }
}