@extends('layouts.fe_layout')

@section('content')
    <div class="container ">
        <h1 class="mb-4 text-center">All Tasks</h1>

        <div class="table-responsive border border-secondary rounded p-3 bg-dark mb-5">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr class="text-info border-bottom border-info">
                        <th scope="col">ID</th>
                        <th scope="col">NOME DA TAREFA</th>
                        <th scope="col">UTILIZADOR</th>
                        <th scope="col">STATUS</th>
                        <th scope="col"></th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr class="border-bottom border-secondary">
                            <th scope="row" class="font-monospace text-secondary">{{ $task->id }}</th>
                            <td class="text-light">{{ $task->name }}</td>
                            <td class="text-info">{{ $task->user_name }}</td>
                            <td>
                                @if ($task->status)
                                    <span class="badge bg-success">Concluído</span>
                                @else
                                    <span class="badge bg-danger">Pendente</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tasks.view', $task->id) }}" class="btn btn-sm btn-info">Ver</a>
                            </td>
                            <td>
                                <a href="{{ route('tasks.delete', $task->id) }}" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-warning p-4">Nenhuma task encontrada na BD.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


    </div>
@endsection
