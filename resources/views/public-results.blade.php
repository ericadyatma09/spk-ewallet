@extends('layouts.app')

@section('title', 'Hasil Peringkat E-Wallet')

@section('body_class', 'results-page')

@section('content')
<div class="card">
    <p><a href="{{ route('public.home') }}">← Beranda</a></p>
    <h1>Hasil Peringkat E-Wallet</h1>
    <p>Peringkat ini berasal dari perhitungan SMART terakhir yang diproses Admin.</p>

    @if ($calculation && $rankings->isNotEmpty())
        <p><strong>{{ $calculation->name }}</strong></p>
        <div style="overflow-x:auto">
            <table class="rating-table">
                <thead><tr><th>Peringkat</th><th>E-Wallet</th><th>Skor SMART</th></tr></thead>
                <tbody>
                    @foreach ($rankings as $ranking)
                        <tr>
                            <td>{{ $ranking->rank_position }}</td>
                            <td>{{ $ranking->alternative_name }}</td>
                            <td>{{ number_format((float) $ranking->score, 8) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>Hasil peringkat belum tersedia. Silakan kembali setelah Admin memproses perhitungan SMART.</p>
    @endif

    <p style="margin-top:20px"><a href="{{ route('ratings.create') }}">Isi survei penilaian</a></p>
</div>
@endsection
