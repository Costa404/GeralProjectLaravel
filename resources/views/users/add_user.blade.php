@extends('layouts.fe_layout')

@section('content')
    <h3>Add users</h3>
    <form method="POST" action="{{ route('users.store') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-auto">
            <label for="name" class="form-label">name:</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="name" required>
        </div>

        <div class="col-auto">
            <label for="email" class="form-label">Email:</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="email" required>
        </div>
        <div class="col-auto">
            <label for="password" class="form-label">Password:</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="password" required>
        </div>
        <div class="col-auto">
            <label for="nif" class="form-label">Nif:</label>
            <input type="text" name="nif" id="nif" class="form-control" placeholder="nif" required>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary mb-0">Add user</button>
        </div>
    </form>
@endsection
