@extends('layouts.auth')

@section('style')
<style>
body {
    background: linear-gradient(to right, #6a11cb, #2575fc);
}

.auth-container {
    max-width: 450px;
    margin: auto;
    padding: 2.5rem;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    margin-top: 80px;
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
<div class="auth-container text-center mb-5">
    <img src="{{ asset('image/logo.webp') }}" alt="Logo" class="auth-logo">
    <h2 class="mb-3">Create Your Account</h2>

    <form method="POST" action="{{ route('register.Post') }}">
        @csrf
        <div class="form-floating mb-3 text-start">
            <input type="text" class="form-control" id="name" name="name" placeholder="John Doe" required>
            <label for="name">Full Name</label>
            @Error('name')
            <span class="text-danger">{{$message }}</span>
            @enderror
        </div>

        <div class="form-floating mb-3 text-start">
            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
            <label for="email">Email address</label>
            @Error('email')
            <span class="text-danger">{{$message }}</span>
            @enderror
        </div>

        <div class="form-floating mb-3 text-start">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            <label for="password">Password</label>
            @Error('password')
            <span class="text-danger">{{$message }}</span>
            @enderror
        </div>

        <div class="form-floating mb-3 text-start">
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                placeholder="Confirm Password" required>
            <label for="password_confirmation">Confirm Password</label>
            @Error('password_confirmation')
            <span class="text-danger">{{$message }}</span>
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
        <button class="btn btn-primary w-100 py-2" type="submit">Register</button>

        <p class="mt-4 text-body-secondary">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
    </form>
</div>
@endsection