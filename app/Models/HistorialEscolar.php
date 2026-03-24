<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HistorialEscolar extends Model {
    protected $fillable = ['nombre_periodo', 'nombre_archivo_original'];
    public function datos() {
        return $this->hasMany(DatoEscolar::class, 'historial_escolar_id');
    }
}