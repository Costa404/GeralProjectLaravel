@extends('layouts.fe_layout')

@section('content')
    <div class="container ">
        <h2>Registar Prenda de Páscoa</h2>
        <hr>

        <form action="{{ route('easter_gifts.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nome da Prenda</label>
                <input type="text" name="nome_da_prenda" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Valor Previsto (€)</label>
                    <input type="number" name="valor_previsto" step="0.01" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Valor Gasto (€)</label>
                    <input type="number" name="valor_gasto" step="0.01" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Dono da Prenda (Utilizador)</label>
                <select name="user_id" class="form-select" required>
                    <option value="" selected disabled>Escolha o utilizador...</option>
                    @foreach ($usersFromDB as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Guardar Prenda</button>
            <a href="{{ route('easter_gifts.all') }}" class="btn btn-secondary">Voltar</a>
        </form>
    </div>
@endsection
