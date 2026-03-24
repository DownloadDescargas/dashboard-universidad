<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DatoEscolar extends Model {
    protected $table = 'dato_escolars';
    protected $fillable = ['historial_escolar_id', 'programa', 'aprobados', 'reprobados', 'desercion', 'egresados'];
}