@extends('layouts.app')

@section('content')
<h3>Registrar Cita</h3>

<form method="POST" action="{{ route('citas.store') }}">
    @csrf

    <select name="id_paciente" class="form-control mb-2">
        @foreach($pacientes as $paciente)
            <option value="{{ $paciente->id_paciente }}">
                {{ $paciente->nombres_paciente }}
            </option>
        @endforeach
    </select>

    <select name="id_doctor" class="form-control mb-2">
        @foreach($doctores as $doctor)
            <option value="{{ $doctor->id_doctor }}">
                {{ $doctor->nombres_doctor }}
            </option>
        @endforeach
    </select>

    <input type="date" name="fecha_cita" class="form-control mb-2">
    <input type="time" name="hora_inicio" class="form-control mb-2">
    <input type="time" name="hora_fin" class="form-control mb-2">

    <button class="btn btn-success">Reservar</button>
</form>
@endsection
