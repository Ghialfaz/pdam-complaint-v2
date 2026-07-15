@extends('layouts.auth')

@section('title', 'Registrasi')

@section('auth-content')

<h1>Registrasi Pelanggan</h1>

<form action="{{ route('register.store') }}" method="POST">

    @csrf

    <div class="form-group">
        <label class="form-label">
            Nama Lengkap
        </label>

        <input
            class="form-control"
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama lengkap"
        >

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>


    <div class="form-group">
        <label class="form-label">
            Email
        </label>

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
        <label class="form-label">
            Nomor Telepon
        </label>

        <input
            class="form-control"
            type="text"
            name="no_telp"
            value="{{ old('no_telp') }}"
            placeholder="08xxxxxxxxxx"
        >

        @error('no_telp')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>


    <div class="form-group">
        <label class="form-label">
            Alamat
        </label>

        <textarea
            class="form-control"
            rows="4"
            name="alamat"
            placeholder="Masukkan alamat lengkap"
        >{{ old('alamat') }}</textarea>

        @error('alamat')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>


    <div class="form-group">
        <label class="form-label">
            Nomor Pelanggan PDAM
        </label>

        <input
            class="form-control"
            type="text"
            name="no_pelanggan_pdam"
            value="{{ old('no_pelanggan_pdam') }}"
            placeholder="Contoh : 12000012345"
        >

        @error('no_pelanggan_pdam')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>


    <div class="form-group">
        <label class="form-label">
            Password
        </label>

        <input
            class="form-control"
            type="password"
            name="password"
            placeholder="Minimal 8 karakter"
        >

        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>


    <div class="form-group">
        <label class="form-label">
            Konfirmasi Password
        </label>

        <input
            class="form-control"
            type="password"
            name="password_confirmation"
            placeholder="Ulangi password"
        >
    </div>


    <button
        class="btn btn-primary w-100"
        type="submit">

        Daftar

    </button>

</form>

<p class="mt-3 text-center">

    Sudah punya akun?

    <a href="{{ route('login') }}">
        Login
    </a>

</p>

@endsection