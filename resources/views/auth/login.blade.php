@extends('layouts.auth')

@section('title', 'Login')

@section('auth-content')

<h1>Login</h1>

<form action="{{ route('login.process') }}" method="POST">
    @csrf

    <div class="form-group">
        <label class="form-label">Email</label>
        <input
            class="form-control"
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email"
        >
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label">Password</label>
        <input
            class="form-control"
            type="password"
            name="password"
            placeholder="Masukkan password"
        >
        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button class="btn btn-primary w-100" type="submit">
        Masuk
    </button>
</form>

<p>

    Belum punya akun?

    <a href="{{ route('register') }}">
        Daftar
    </a>

</p>

@endsection