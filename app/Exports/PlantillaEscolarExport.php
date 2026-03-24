<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PlantillaEscolarExport implements FromArray, WithHeadings {
    public function headings(): array {
        return ['programa', 'aprobados', 'reprobados', 'desercion', 'egresados'];
    }
    public function array(): array {
        return [
            ['Ingeniería en Sistemas Computacionales', 0, 0, 0, 0],
            ['Ingeniería en Robótica', 0, 0, 0, 0],
        ];
    }
}