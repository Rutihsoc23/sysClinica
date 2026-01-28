<?php

namespace App\Http\Controllers;

use App\Models\especialidad;
use Illuminate\Http\Request;

class EspecialidadController extends Controller
{
    public function index()
    {
        $especialidades = especialidad::all();
        return view('especialidades.index', compact('pacientes'));
    }

    public function store(Request $request)
    {
        return especialidad::create($request->all());
    }

    public function show($id)
    {
        return especialidad::with('doctores')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $especialidad = especialidad::findOrFail($id);
        $especialidad->update($request->all());

        return $especialidad;
    }

    public function destroy($id)
    {
        especialidad::destroy($id);
        return response()->json(['mensaje' => 'Especialidad eliminada']);
    }
}
