@extends('layouts.fe_layout')
@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf


        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input name="email" required type="email" class="form-control" id="exampleInputEmail1"
                aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        @error('email')
            <p>email não válido</p>
        @enderror

        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" name="password" required ="password" class="form-control" id="exampleInputPassword1">
        </div>
        @error('password')
            <p>password não válida</p>
        @enderror
        <button type="submit" class="btn btn-primary">Submit</button>
        <p>esqueceu se da passwors? clique <a href="{{ route('password.request') }}">aqui</a></p>
    </form>
@endsection
