<?php

namespace App\Http\Controllers;

use App\Models\Centro;
use Illuminate\Http\Request;

class CentroController extends Controller
{

    public function index()
    {
        return response()->json(Centro::all());
    }


    public function store(Request $request)
    {
        $centro = Centro::create($request->all());
        return response()->json(['mensaje' => 'se crea corretamente', 'data' => $centro]);
    }


    public function show($id)
    {
        $centro = Centro::find($id);
        if (!$centro) {
            return response()->json(['mensaje' => 'no encuetra el cetro'], 404);
        }
        return response()->json($centro);
    }


    public function update(Request $request, $id)
    {
        $centro = Centro::find($id);
        if (!$centro) {
            return response()->json(['mensaje' => 'no encuetra Centro '], 404);
        }
        $centro->update($request->all());
        return response()->json(['mensaje' => 'actualiza', 'data' => $centro]);
    }


    public function destroy($id)
    {
        $centro = Centro::find($id);
        if (!$centro) {
            return response()->json(['mensaje' => 'no encuetra el centro'], 404);
        }
        $centro->delete();
        return response()->json(['mensaje' => 'elimina centro']);
    }
}
