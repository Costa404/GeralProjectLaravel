@extends('layouts.fe_layout')
@section('content')
    <div class="container ">
        <h2>Registar Nova Tarefa</h2>
        <hr>

        @if (session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf {{-- Obrigatório para segurança no Laravel --}}

            <div class="mb-3">
                <label for="name" class="form-label">Nome da Tarefa</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Descrição</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                    rows="3">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="due_at" class="form-label">Data de Conclusão</label>
                <input type="datetime-local" class="form-control @error('due_at') is-invalid @enderror" id="due_at"
                    name="due_at" value="{{ old('due_at') }}">
                @error('due_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="user_id" class="form-label">Responsável (Utilizador)</label>
                <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                    <option value="" selected disabled>Selecione um utilizador...</option>
                    @foreach ($usersFromDB as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="status" name="status" value="1"
                    {{ old('status') ? 'checked' : '' }}>
                <label class="form-check-label" for="status">Tarefa Concluída?</label>
            </div>

            <button type="submit" class="btn btn-primary">Guardar Tarefa</button>
            <a href="{{ route('tasks.all') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection
