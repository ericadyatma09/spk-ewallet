@extends('layouts.app')

@section('title', 'SPK Pemilihan E-Wallet')

@section('content')
<div class="card">
    <h1>Sistem Pendukung Keputusan E-Wallet</h1>
    <p>Bantu masyarakat melihat rekomendasi e-wallet berdasarkan penilaian responden dengan metode SMART.</p>
    <a href="{{ route('ratings.create') }}"><button type="button">Isi Survei Penilaian</button></a>
    <a href="{{ route('public.results') }}"><button type="button">Lihat Hasil Peringkat</button></a>
</div>
<div class="card">
    <h2>Bagaimana hasil dihitung?</h2>
    <p>Jawaban survei digunakan untuk membentuk Matrix Keputusan dan bobot kriteria. Admin memproses data tersebut menggunakan metode SMART sebelum hasil terbaru ditampilkan di halaman publik.</p>
</div>
@endsection
