@extends('layouts.fe_layout')

@section('content')
    <div class="container  text-center">
        <h1 class="mb-4">Easter Gifts</h1>

        <div class="table-responsive border border-secondary p-3 bg-dark">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr class="text-info border-bottom border-info">
                        <th>ID</th>
                        <th>Prenda</th>
                        <th>Destinatário</th>
                        <th>Valor Previsto</th>
                        <th>Valor Gasto</th>
                        <th>Diferença</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gifts as $gift)
                        <tr>
                            <td>{{ $gift->id }}</td>
                            <td>{{ $gift->nome_da_prenda }}</td>
                            <td>{{ $gift->user_name }}</td>
                            <td>{{ number_format($gift->valor_previsto, 2) }} €</td>
                            <td>{{ $gift->valor_gasto ? number_format($gift->valor_gasto, 2) . ' €' : '-' }}</td>
                            <td>
                                {{ $gift->valor_gasto ? number_format($gift->valor_previsto - $gift->valor_gasto, 2) . ' €' : '-' }}
                            </td>
                            <td>
                                <a href="{{ route('easter_gifts.view', $gift->id) }}" class="btn btn-info">Ver</a>
                            </td>
                            <td>
                                <a href="{{ route('easter_gifts.delete', $gift->id) }}" class="btn btn-danger">Apagar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-warning p-3">Nenhuma prenda registada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
