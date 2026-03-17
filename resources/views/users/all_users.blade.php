@extends('layouts.fe_layout')

@section('content')
    <div class="container">
        <form>
            <input type="text" placeholder="pesquisa" name="search" id="">
            <button class="btn btn-secondary">Procurar</button>
        </form>
        <h1 class="text-center mb-4">All users</h1>


        <div class="table-responsive mb-5">
            <table class="table table-dark table-hover border-secondary text-center">
                <thead>
                    <tr class="text-info">
                        <th scope="col">#ID</th>
                        <th scope="col">NOME</th>
                        <th scope="col">EMAIL</th>
                        <th scope="col">NIF</th>

                        <th scope="col">Photo</th>
                        <th scope="col"></th>
                        <th scope="col"></th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usersFromDB as $user)
                        <tr>
                            <th scope="row" class="text-secondary">{{ $user->id }}</th>
                            <td>{{ $user->name }}</td>
                            <td class="text-info opacity-75">{{ $user->email }}</td>
                            <th scope="col">Foto</th>

                            <td> <img width="30px" height="30px"
                                    src="{{ $user->photo ? asset('storage/' . $user->photo) : asset('images/nophoto.jpg') }}"
                                    alt=""></td>


                            {{-- Mostra o NIF. Se estiver vazio na BD, mostra um traço --}}
                            <td class="text-warning">{{ $user->nif ?? '-' }}</td>

                            @auth
                                @if (auth()->user()->email === 'admin@gmail.com')
                                    <td><a href="{{ route('users.view', $user->id) }}" class="btn btn-info">Ver / editar</a>
                                    </td>
                                    <td><a href="{{ route('users.delete', $user->id) }}" class="btn btn-danger">Apagar</a></td>
                                @endif
                            @endauth
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>




    </div>
@endsection
