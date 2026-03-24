<?php

namespace App\Imports;
use App\Models\DatoAdmision;
use Maatwebsite\Excel\Concerns\{ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure, SkipsFailures};

class DatosAdmisionImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure {
    use SkipsFailures;
    protected $id;
    public function __construct($id) { $this->id = $id; }

    public function model(array $row) {
        return new DatoAdmision([
            'historial_archivo_id' => $this->id,
            'programa'     => $row['programa'],
            'examen'       => $row['examen'],
            'renoes'       => $row['renoes'],
            'uaem_gem'     => $row['uaem_gem'],
            'pase_directo' => $row['pase_directo'],
        ]);
    }

    public function rules(): array {
        return [
            '*.examen'       => 'required|integer|min:0',
            '*.renoes'       => 'required|integer|min:0',
            '*.uaem_gem'     => 'required|integer|min:0',
            '*.pase_directo' => 'required|integer|min:0',
        ];
    }

    // --- NUEVO: TRADUCCIÓN DE ERRORES ---
    public function customValidationMessages() {
        return [
            '*.integer'  => 'No uses letras o decimales.',
            '*.min'      => 'No se permiten números negativos.',
            '*.required' => 'No dejes celdas vacías, pon un 0.',
        ];
    }
}