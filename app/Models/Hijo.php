<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hijo extends Model
{
    use HasFactory;

    protected $table = 'hijos';
    protected $primaryKey = 'id';
    protected $fillable = ['nombre', 'fecha_nac', 'empleado_id'];
    
    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id', 'nif');
    }
}
