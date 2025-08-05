@extends('layouts.auth')

@section('style')
<style>
body {
    background: linear-gradient(to right, #6a11cb, #2575fc);
}

.auth-container {
    max-width: 400px;
    margin: auto;
    padding: 2rem;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    margin-top: 100px;
}

.auth-logo {
    width: 60px;
    height: 60px;
    margin-bottom: 20px;
}

.form-control {
    border-radius: 10px;
}

.btn-primary {
    border-radius: 10px;
    font-weight: 600;
}

.form-label {
    font-weight: 500;
}

.text-body-secondary {
    font-size: 0.85rem;
    color: #6c757d !important;
}
</style>
@endsection

@section('content')
<div class="auth-container text-center">
    <img src="{{ asset('image/logo.webp') }}" alt="Logo" class="auth-logo">
    <h2 class="mb-4">Welcome Back</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-floating mb-3 text-start">
            <input type="email" class="form-control" id="floatingInput" name="email" placeholder="name@example.com">
            <label for="floatingInput">Email address</label>
            @Error('email')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-floating mb-3 text-start">
            <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password">
            <label for="floatingPassword">Password</label>
            @Error("password")
            <span class="text-danger"> {{ $message }}</span>
            @enderror
        </div>
        @if(session()->has('success'))
        <div class="alert alert-success">
            {{session()->get('success')}}
        </div>
        @endif
        @if(session('Error'))
        <div class="alert alert-danger">
            {{session('Error')}}
        </div>
        @endif
        <button class="btn btn-primary w-100 py-2" type="submit">Sign In</button>

        <p class="mt-4 text-body-secondary">if you have no register <a href="{{ route('register') }}">Register</a></p>
    </form>
</div>
@endsection