<?php
namespace App\Imports;
use App\Models\DatoEscolar;
use Maatwebsite\Excel\Concerns\{ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure, SkipsFailures};

class DatosEscolarImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure {
    use SkipsFailures;
    protected $id;
    
    public function __construct($id) { $this->id = $id; }

    public function model(array $row) {
        return new DatoEscolar([
            'historial_escolar_id' => $this->id,
            'programa'   => $row['programa'],
            'aprobados'  => $row['aprobados'],
            'reprobados' => $row['reprobados'],
            'desercion'  => $row['desercion'],
            'egresados'  => $row['egresados'],
        ]);
    }

    public function rules(): array {
        return [
            '*.aprobados'  => 'required|integer|min:0',
            '*.reprobados' => 'required|integer|min:0',
            '*.desercion'  => 'required|integer|min:0',
            '*.egresados'  => 'required|integer|min:0',
        ];
    }

    public function customValidationMessages() {
        return [
            '*.integer' => 'No uses letras o decimales.',
            '*.min'     => 'No se permiten números negativos.',
            '*.required'=> 'No dejes celdas vacías, pon un 0.',
        ];
    }
}