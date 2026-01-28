<?php

namespace App\Http\Controllers;

use App\Models\doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        return doctor::with('especialidad')->get();
    }

    public function store(Request $request)
    {
        return doctor::create($request->all());
    }

    public function show($id)
    {
        return doctor::with(['especialidad', 'disponibilidades'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $doctor = doctor::findOrFail($id);
        $doctor->update($request->all());

        return $doctor;
    }

    public function destroy($id)
    {
        doctor::destroy($id);
        return response()->json(['mensaje' => 'Doctor eliminado']);
    }
}
