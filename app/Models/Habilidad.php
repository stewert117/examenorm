<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habilidad extends Model
{
    use HasFactory;

    protected $table = 'habilidades';
    protected $primaryKey = 'id';
    protected $fillable = ['descripcion'];

    public function empleados()
    {
        return $this->belongsToMany(Empleado::class, 'empleado_habilidades', 'habilidad_id', 'empleado_nif');
    }
}
