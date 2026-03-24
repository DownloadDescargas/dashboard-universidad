<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialMatricula extends Model
{
    use HasFactory;
    protected $fillable = ['nombre_periodo', 'nombre_archivo_original'];

    public function datos()
    {
        return $this->hasMany(DatoMatricula::class);
    }
}