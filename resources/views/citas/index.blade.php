@extends('layouts.app')

@section('content')
<h3>Citas</h3>

<a href="{{ route('citas.create') }}" class="btn btn-primary mb-3">Nueva Cita</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Paciente</th>
            <th>Doctor</th>
            <th>Fecha</th>
            <th>Horario</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach($citas as $cita)
        <tr>
            <td>{{ $cita->paciente->nombres_paciente }}</td>
            <td>{{ $cita->doctor->nombres_doctor }}</td>
            <td>{{ $cita->fecha_cita }}</td>
            <td>{{ $cita->hora_inicio }} - {{ $cita->hora_fin }}</td>
            <td>{{ $cita->estado->descripcion_estado }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
