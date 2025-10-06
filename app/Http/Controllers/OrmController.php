<?php

namespace App\Http\Controllers;

use App\Models\Centro;
use App\Models\Departamento;
use App\Models\Empleado;
use App\Models\Hijo;
use App\Models\Habilidad;

class OrmController extends Controller
{

    public function index()
    {

        $centro = Centro::with('departamentos')->first();
        echo "<h2>Centro y sus Departamentos</h2>";
        echo $centro->nombre . "<br>";
        foreach ($centro->departamentos as $dep) {
            echo "- " . $dep->nombre . "<br>";
        }

        $departamento = Departamento::with('empleados')->first();
        echo "<hr><h2>Departamento y sus Empleados</h2>";
        echo $departamento->nombre . "<br>";
        foreach ($departamento->empleados as $emp) {
            echo "- " . $emp->nombre . "<br>";
        }


        $empleado = Empleado::with('hijos')->first();
        echo "<hr><h2>Empleado y sus Hijos</h2>";
        echo $empleado->nombre . "<br>";
        foreach ($empleado->hijos as $hijo) {
            echo "- " . $hijo->nombre . "<br>";
        }

        echo "<hr><h2>Empleado y sus Habilidades</h2>";
        foreach ($empleado->habilidades as $hab) {
            echo "- " . $hab->nombre . "<br>";
        }

        $habilidad = Habilidad::with('empleados')->first();
        echo "<hr><h2>Habilidad y sus Empleados</h2>";
        echo $habilidad->nombre . "<br>";
        foreach ($habilidad->empleados as $emp) {
            echo "- " . $emp->nombre . "<br>";
        }
    }
}
