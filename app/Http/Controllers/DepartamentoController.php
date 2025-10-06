<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{

    public function index()
    {
        return response()->json(Departamento::with('centro')->get());
    }



    public function store(Request $request)
    {
        $departamento = Departamento::create($request->all());
        return response()->json(['mensaje' => 'Departamento creado correctamente', 'data' => $departamento]);
    }



    public function show($id)
    {
        $departamento = Departamento::with('centro')->find($id);
        if (!$departamento) {
            return response()->json(['mensaje' => 'Departamento no encontrado'], 404);
        }
        return response()->json($departamento);
    }



    public function update(Request $request, $id)
    {
        $departamento = Departamento::find($id);
        if (!$departamento) {
            return response()->json(['mensaje' => 'no encuetra departamento'], 404);
        }
        $departamento->update($request->all());
        return response()->json(['mensaje' => 'actualiza departamento', 'data' => $departamento]);
    }




    public function destroy($id)
    {
        $departamento = Departamento::find($id);
        if (!$departamento) {
            return response()->json(['mensaje' => 'no encuetra departamento'], 404);
        }
        $departamento->delete();
        return response()->json(['mensaje' => ' elimina el departamento ']);
    }
}
