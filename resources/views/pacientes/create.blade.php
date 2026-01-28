@extends('layouts.app')

@section('content')
<h3>Registrar Paciente</h3>

<form method="POST" action="{{ route('pacientes.store') }}">
    @csrf

    <input class="form-control mb-2" name="dni_paciente" placeholder="DNI">
    <input class="form-control mb-2" name="nombres_paciente" placeholder="Nombres">
    <input class="form-control mb-2" name="apellidop_paciente" placeholder="Apellido Paterno">
    <input class="form-control mb-2" name="apellidom_paciente" placeholder="Apellido Materno">
    <input class="form-control mb-2" name="telefono_paciente" placeholder="Teléfono">

    <button class="btn btn-success">Guardar</button>
</form>
@endsection
