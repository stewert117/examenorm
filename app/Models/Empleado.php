<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';
    protected $primaryKey = 'nif';
    public $incrementing = false; // Porque NIF no es numérico autoincremental
    protected $keyType = 'string';
    protected $fillable = ['nif', 'nombre', 'apellidos', 'num_hijos', 'tfno', 'departamento_id'];

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function hijos()
    {
        return $this->hasMany(Hijo::class, 'empleado_id', 'nif');
    }

    public function habilidades()
    {
        return $this->belongsToMany(Habilidad::class, 'empleado_habilidades', 'empleado_nif', 'habilidad_id');
    }
}
