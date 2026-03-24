<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HistorialArchivo extends Model {
    protected $fillable = ['nombre_periodo', 'nombre_archivo_original'];
    public function datos() {
        return $this->hasMany(DatoAdmision::class, 'historial_archivo_id');
    }
}