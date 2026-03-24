<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PlantillaMatriculaExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'programa', 
            'inscritos', 
            'dual', 
            'bajas_temporales', 
            'bajas_definitivas'
        ];
    }

    public function array(): array
    {
        return [
            ['Ingeniería en Sistemas Computacionales', '', '', '', ''],
            ['Ingeniería en Electrónica y Telecomunicaciones', '', '', '', ''],
            ['Ingeniería en Robótica', '', '', '', ''],
            ['Licenciatura en Comercio Internacional y Aduanas', '', '', '', ''],
            ['Ingeniería en Logística y Transporte', '', '', '', ''],
            ['Ingeniería en Sistemas Electrónicos', '', '', '', ''],
            ['Ingeniería en Mecatrónica', '', '', '', ''],
            ['Ingeniería en Tecnologías de la Información e Innovación Digital', '', '', '', ''],
            ['Licenciatura en Administración', '', '', '', ''],
        ];
    }
}