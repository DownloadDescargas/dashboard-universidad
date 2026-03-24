<?php

namespace App\Imports;

use App\Models\DatoMatricula;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class DatosMatriculaImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure
{
    use SkipsFailures;
    protected $id;

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function model(array $row)
    {
        return new DatoMatricula([
            'historial_matricula_id' => $this->id,
            'programa'           => $row['programa'],
            'inscritos'          => $row['inscritos'] ?? 0, 
            'dual'               => $row['dual'] ?? 0,
            'bajas_temporales'   => $row['bajas_temporales'] ?? 0,
            'bajas_definitivas'  => $row['bajas_definitivas'] ?? 0,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.inscritos'         => 'nullable|numeric|min:0',
            '*.dual'              => 'nullable|numeric|min:0',
            '*.bajas_temporales'  => 'nullable|numeric|min:0',
            '*.bajas_definitivas' => 'nullable|numeric|min:0',
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.numeric' => 'Solo se permiten números enteros.',
            '*.min'     => 'No se permiten números negativos.',
        ];
    }
}