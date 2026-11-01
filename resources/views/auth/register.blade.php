@extends('layouts.app')

@section('title', 'Registrasi')

@section('body_class', 'auth-page')

@section('content')

<div class="card">

    <h1>Registrasi</h1>

    <p>Buat akun masyarakat untuk melakukan penilaian.</p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <label>Nama</label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            required
        >

        <label>Username</label>
        <input
            type="text"
            name="username"
            value="{{ old('username') }}"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            required
        >

        <label>Konfirmasi Password</label>
        <input
            type="password"
            name="password_confirmation"
            required
        >

        <button type="submit">
            Daftar
        </button>

    </form>

    <p>
        Sudah punya akun?
        <a href="{{ route('login') }}">Login</a>
    </p>

</div>

@endsection