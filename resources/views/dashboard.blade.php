@extends('layouts.app')

@section('body_class', 'dashboard-page')

@section('content')

<div class="card">

    <h1>Dashboard</h1>

    <p>
        Selamat datang,
        <strong>{{ auth()->user()->name }}</strong>
    </p>

    <p>
        Role:
        <strong>{{ auth()->user()->role }}</strong>
    </p>

    @if(auth()->user()->role === 'masyarakat')

        <hr>

        <h3>Penilaian E-Wallet</h3>

        <p>
            Silakan memberikan penilaian terhadap alternatif E-Wallet.
        </p>

        <a href="{{ route('ratings.create') }}">
            <button type="button">
                Mulai Penilaian
            </button>
        </a>

    @elseif(auth()->user()->role === 'admin')

        <hr>

        <h3>Panel Administrator</h3>

        <p>
            Anda memiliki akses penuh ke sistem SPK.
        </p>

        <a href="/admin">
            <button type="button">
                Panel Admin
            </button>
        </a>
        <a href="{{ route('admin.calculations.index') }}">
        <button type="button">
            Perhitungan SPK
        </button>
        </a>

        <a href="{{ route('admin.imports.index') }}">
            <button type="button">
                Impor Data Responden
            </button>
        </a>
        
    @endif

    <hr>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit">
            Logout
        </button>
    </form>

</div>

@endsection
