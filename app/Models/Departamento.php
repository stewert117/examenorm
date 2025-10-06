<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;

    protected $table = 'departamentos';
    protected $fillable = ['nombre', 'presupuesto', 'centro_id'];


    public function centro()
    {
        return $this->belongsTo(Centro::class, 'centro_id');
    }

    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'departamento_id');
    }
}
