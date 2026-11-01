@extends('layouts.app')

@section('title', 'Terima Kasih')

@section('body_class', 'thanks-page')

@section('content')
<div class="card">
    <h1>Terima kasih atas partisipasi Anda</h1>
    <p>Jawaban survei berhasil disimpan dan akan digunakan dalam pengolahan data berikutnya.</p>
    <p>Hasil peringkat mengikuti perhitungan terakhir yang diproses Admin, sehingga jawaban yang baru dikirim mungkin belum tercermin sampai perhitungan diperbarui.</p>
    <a href="{{ route('public.results') }}"><button type="button">Lihat Hasil Peringkat</button></a>
    <a href="{{ route('public.home') }}">Kembali ke beranda</a>
</div>
@endsection
