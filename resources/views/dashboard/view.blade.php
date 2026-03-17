@extends('layouts.fe_layout')
@section('content')
    <div class="container">
        <h1>Olá, {{ auth()->user()->name }}</h1>

        @if (auth()->user()->user_type == \App\Models\User::TYPE_ADMIN)
            <div class="alert alert-success mt-4" role="alert">
                Conta de Administrador
            </div>
        @endif
    </div>
@endsection
