@extends('layouts.app')

@section('content')
<h3>Doctores</h3>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Doctor</th>
            <th>Especialidad</th>
        </tr>
    </thead>
    <tbody>
        @foreach($doctores as $doctor)
        <tr>
            <td>{{ $doctor->nombres_doctor }} {{ $doctor->apellidop_doctor }}</td>
            <td>{{ $doctor->especialidad->nombre_especialidad }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
