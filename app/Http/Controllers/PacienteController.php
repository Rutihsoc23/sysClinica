<?php

namespace App\Http\Controllers;

use App\Models\paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function index()
    {
        $pacientes = Paciente::all();
        return view('pacientes.index', compact('pacientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dni_paciente' => 'required|size:8|unique:pacientes,dni_paciente',
            'nombres_paciente' => 'required',
            'apellidop_paciente' => 'required',
            'apellidom_paciente' => 'required',
            'telefono_paciente' => 'required'
        ]);

        return paciente::create($request->all());
    }

    public function show($id)
    {
        return paciente::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $paciente = paciente::findOrFail($id);
        $paciente->update($request->all());

        return $paciente;
    }

    public function destroy($id)
    {
        paciente::destroy($id);
        return response()->json(['mensaje' => 'Paciente eliminado']);
    }
}
