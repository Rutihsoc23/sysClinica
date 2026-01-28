<?php

namespace App\Http\Controllers;

use App\Models\cita;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        return cita::with(['paciente', 'doctor', 'estado'])->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_paciente' => 'required',
            'id_doctor' => 'required',
            'fecha_cita' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'required',
            'id_estado_cita' => 'required'
        ]);

        // Validar cruce de horario del doctor
        $existeCruce = cita::where('id_doctor', $request->id_doctor)
            ->where('fecha_cita', $request->fecha_cita)
            ->where(function ($q) use ($request) {
                $q->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
                  ->orWhereBetween('hora_fin', [$request->hora_inicio, $request->hora_fin]);
            })
            ->exists();

        if ($existeCruce) {
            return response()->json([
                'error' => 'El doctor ya tiene una cita en ese horario'
            ], 400);
        }

        return cita::create($request->all());
    }

    public function show($id)
    {
        return cita::with(['paciente', 'doctor', 'estado'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $cita = cita::findOrFail($id);
        $cita->update($request->all());

        return $cita;
    }

    public function destroy($id)
    {
        cita::destroy($id);
        return response()->json(['mensaje' => 'Cita cancelada']);
    }
}
