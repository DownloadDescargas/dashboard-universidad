<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatoMatricula extends Model
{
    use HasFactory;

    // Esta es la lista de permisos. Si una columna no está aquí, Laravel la ignora.
    protected $fillable = [
        'historial_matricula_id',
        'programa',
        'inscritos',
        'dual',
        'bajas_temporales',
        'bajas_definitivas'
    ];

    public function historial()
    {
        return $this->belongsTo(HistorialMatricula::class, 'historial_matricula_id');
    }
}