<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PlantillaAdmisionExport implements FromArray, WithHeadings, ShouldAutoSize
{
    // 1. Definimos los títulos de las columnas
    public function headings(): array
    {
        return [
            'Programa',
            'Examen',
            'RENOES',
            'UAEM-GEM',
            'Pase Directo'
        ];
    }

    // 2. Pre-llenamos las filas con las carreras y ceros en los datos
    public function array(): array
    {
        return [
            ['Ingeniería en Sistemas Computacionales', 0, 0, 0, 0],
            ['Ingeniería en Electrónica y Telecomunicaciones', 0, 0, 0, 0],
            ['Ingeniería en Robótica', 0, 0, 0, 0],
            ['Licenciatura en Comercio Internacional y Aduanas', 0, 0, 0, 0],
            ['Ingeniería en Logística y Transporte', 0, 0, 0, 0],
            ['Ingeniería en Sistemas Electrónicos', 0, 0, 0, 0],
            ['Ingeniería en Mecatrónica', 0, 0, 0, 0],
            ['Ingeniería en Tecnologías de la Información e Innovación Digital', 0, 0, 0, 0],
            ['Licenciatura en Administración', 0, 0, 0, 0],
        ];
    }
}