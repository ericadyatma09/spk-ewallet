@extends('layouts.app')

@section('title', 'Perhitungan SPK')

@section('body_class', 'admin-page')

@section('content')
<div class="card">
    <h1>Perhitungan SPK E-Wallet</h1>
    <p>Proses ini menghitung rata-rata rating untuk setiap alternatif dan kriteria, lalu menyimpan hasilnya ke matriks perhitungan.</p>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    @if ($errors->has('calculation'))
        <div class="error">{{ $errors->first('calculation') }}</div>
    @endif

    <form method="POST" action="{{ route('calculations.store') }}">
        @csrf
        <button type="submit">Buat Perhitungan dari Rating</button>
    </form>
    <p><a href="{{ route('dashboard') }}">Kembali ke dashboard</a></p>
</div>

<div class="card">
    <h2>Riwayat Perhitungan Anda</h2>
    @if ($calculations->isEmpty())
        <p>Belum ada perhitungan.</p>
    @else
        <table class="rating-table">
            <thead><tr><th>Nama</th><th>Status</th><th>Jumlah nilai matrix</th><th>Dibuat</th></tr></thead>
            <tbody>
            @foreach ($calculations as $calculation)
                <tr>
                    <td>{{ $calculation->name }}</td>
                    <td>{{ $calculation->status }}</td>
                    <td>{{ $calculation->matrix_values_count }}</td>
                    <td>{{ $calculation->created_at?->format('d-m-Y H:i:s') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
