@extends('layouts.fe_layout')

@section('content')
    <div class="container ">
        <h1 class="text-center text-info mb-4">Editar Tarefa</h1>

        @if ($errors->any())
            <div class="alert alert-danger mx-auto" style="max-width: 800px;">
                Existem erros no formulário. Verifica os campos abaixo.
            </div>
        @endif

        <div class="border-secondary rounded p-4  mx-auto" style="max-width: 800px;">
            <form method="POST" action="{{ route('tasks.update') }}">
                @csrf
                @method('PUT')

                {{-- ID Oculto para o Controller saber qual tarefa atualizar --}}
                <input type="hidden" name="id" value="{{ $task->id }}">

                <div class="mb-3">
                    <label for="name" class="form-label text-info">Nome da Tarefa</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $task->name) }}"
                        class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="user_id" class="form-label text-info">Utilizador Responsável</label>
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror"
                        required>
                        @foreach ($usersFromDB as $user)
                            {{-- O 'selected' garante que o utilizador atual da tarefa aparece selecionado --}}
                            <option value="{{ $user->id }}" {{ $task->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label text-info">Status da Tarefa</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="0" {{ $task->status == 0 ? 'selected' : '' }}>Pendente</option>
                        <option value="1" {{ $task->status == 1 ? 'selected' : '' }}>Concluída</option>
                    </select>
                    @error('status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('tasks.all') }}" class="btn btn-outline-info px-4">
                        <i class="bi bi-arrow-left"></i> Voltar à Lista
                    </a>
                    <button type="submit" class="btn btn-success px-4">Atualizar Tarefa</button>
                </div>
            </form>
        </div>
    </div>
@endsection
