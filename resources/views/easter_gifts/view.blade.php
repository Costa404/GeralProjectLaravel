@extends('layouts.fe_layout')

@section('content')
    <div class="container ">
        <h1 class="text-center text-info mb-4">Editar Prenda de Páscoa</h1>

        @if ($errors->any())
            <div class="alert alert-danger mx-auto" style="max-width: 800px;">
                Existem erros no formulário. Verifica os campos abaixo.
            </div>
        @endif

        <div class=" border-secondary rounded p-4 mx-auto" style="max-width: 800px;">
            <form method="POST" action="{{ route('easter_gifts.update') }}">
                @csrf
                @method('PUT')

                {{-- ID Oculto para o Controller saber qual prenda atualizar --}}
                <input type="hidden" name="id" value="{{ $gift->id }}">

                <div class="mb-3">
                    <label for="nome_da_prenda" class="form-label text-info">Nome da Prenda</label>
                    <input type="text" name="nome_da_prenda" id="nome_da_prenda"
                        value="{{ old('nome_da_prenda', $gift->nome_da_prenda) }}"
                        class="form-control @error('nome_da_prenda') is-invalid @enderror" required>
                    @error('nome_da_prenda')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="user_id" class="form-label text-info">Dono da Prenda (Utilizador)</label>
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror"
                        required>
                        @foreach ($usersFromDB as $user)
                            <option value="{{ $user->id }}" {{ $gift->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="valor_previsto" class="form-label text-info">Valor Previsto (€)</label>
                        <input type="number" step="0.01" name="valor_previsto" id="valor_previsto"
                            value="{{ old('valor_previsto', $gift->valor_previsto) }}"
                            class="form-control @error('valor_previsto') is-invalid @enderror" required>
                        @error('valor_previsto')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="valor_gasto" class="form-label text-info">Valor Gasto (€)</label>
                        <input type="number" step="0.01" name="valor_gasto" id="valor_gasto"
                            value="{{ old('valor_gasto', $gift->valor_gasto) }}"
                            class="form-control @error('valor_gasto') is-invalid @enderror">
                        @error('valor_gasto')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('easter_gifts.all') }}" class="btn btn-outline-info px-4">
                        <i class="bi bi-arrow-left"></i> Voltar à Lista
                    </a>
                    <button type="submit" class="btn btn-success px-4">Atualizar Prenda</button>
                </div>
            </form>
        </div>
    </div>
@endsection
