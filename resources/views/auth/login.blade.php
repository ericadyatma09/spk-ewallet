@extends('layouts.app')

@section('title', 'Login')

@section('body_class', 'auth-page')

@section('content')

<div class="card">

    <h1>SPK Pemilihan E-Wallet</h1>

    <p>Silakan login untuk memberikan penilaian.</p>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">

        @csrf

        <label>Username</label>

        <input
            type="text"
            name="username"
            value="{{ old('username') }}"
            required
            autofocus
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit">
            Login
        </button>

    </form>

    <p>
        Belum punya akun?
        <a href="{{ route('register') }}">
            Daftar sekarang
        </a>
    </p>

</div>

@endsection