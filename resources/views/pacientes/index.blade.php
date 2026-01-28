@extends('layouts.app')

@section('content')
<h3>Pacientes</h3>

<a href="{{ route('pacientes.create') }}" class="btn btn-primary mb-3">Nuevo Paciente</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>DNI</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pacientes as $paciente)
        <tr>
            <td>{{ $paciente->dni_paciente }}</td>
            <td>{{ $paciente->nombres_paciente }} {{ $paciente->apellidop_paciente }}</td>
            <td>{{ $paciente->telefono_paciente }}</td>
            <td>
                <a href="{{ route('pacientes.edit', $paciente->id_paciente) }}" class="btn btn-warning btn-sm">Editar</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
