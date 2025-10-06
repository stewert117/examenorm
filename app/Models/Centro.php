<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Centro extends Model
{
    use HasFactory;

    protected $table = 'centros';
    protected $primaryKey = 'id';
    protected $fillable = ['nombre', 'poblacion', 'direccion', 'empleado_director_id'];


    public function departamentos()
    {
        return $this->hasMany(Departamento::class, 'centro_id');
    }

    public function director()
    {
        return $this->belongsTo(Empleado::class, 'empleado_director_id', 'nif');
    }
}
