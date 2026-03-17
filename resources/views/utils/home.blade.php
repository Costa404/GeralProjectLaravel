@extends('layouts.fe_layout')

@section('content')
    <img width="250px" height="200px" src="{{ asset('images/5ea9a2c7-bd2e-46b0-b858-701f9cfbd7b1.png') }}" alt="">
    <h6>Homepage da {{ $className }}</h6>

    <p>
        O curso tem um total de {{ $courseInfo['hrs'] }} horas,

        divididas por {{ $courseInfo[' classesNr'] }} turmas,
        sob a responsabilidade da {{ $courseInfo['responsable'] }}.
    </p>

    <p>
        Instituição: {{ $morada[' name'] }} <br>
        Morada: {{ $morada['adress'] }} <br>
        Contacto: {{ $morada['email'] }}
    </p>
    <hr>

    @auth
        <p>Bem-vindo, {{ auth()->user()->name }}!</p>

    @endauth
@endsection
