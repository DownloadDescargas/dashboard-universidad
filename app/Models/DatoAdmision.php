<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DatoAdmision extends Model {
    protected $fillable = ['historial_archivo_id', 'programa', 'examen', 'renoes', 'uaem_gem', 'pase_directo'];
    protected $table = 'dato_admisions';
}