@extends('layouts.fe_layout')

@section('content')
    <div class="container ">
        <h1 class="text-center text-info mb-4">Editar Utilizador: {{ $user->name }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger mx-auto" style="max-width: 800px;">
                Existem erros no formulário. Verifica os campos abaixo.
            </div>
        @endif

        <div class="border-secondary rounded p-4 mx-auto" style="max-width: 800px;">
            <form method="POST" action="{{ route('users.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- ID Oculto para o Controller saber qual utilizador atualizar --}}
                <input type="hidden" name="id" value="{{ $user->id }}">

                <div class="mb-3">
                    <label for="name" class="form-label text-info">Nome</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                        class="form-control @error('name') is-invalid @enderror" placeholder="Introduza o nome" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label text-info">Email</label>
                    {{-- O campo disabled não envia dados, serve apenas para o utilizador ver qual é o seu email --}}
                    <input type="email" value="{{ $user->email }}" disabled id="email"
                        class="form-control text-secondary ">
                </div>

                <input type="file" name="photo">

                <div class="mb-4">
                    <label for="nif" class="form-label text-info">NIF</label>
                    <input type="text" name="nif" id="nif" value="{{ old('nif', $user->nif) }}"
                        class="form-control @error('nif') is-invalid @enderror" placeholder="Ex: 123456789">
                    @error('nif')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('users.all') }}" class="btn btn-outline-info px-4">
                        <i class="bi bi-arrow-left"></i> Voltar à Lista
                    </a>
                    <button type="submit" class="btn btn-success px-4">Atualizar Utilizador</button>
                </div>
            </form>
        </div>
    </div>
@endsection
