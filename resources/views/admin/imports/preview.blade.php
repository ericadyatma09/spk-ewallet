@extends('layouts.app')

@section('title', 'Pratinjau Impor')

@section('body_class', 'admin-page')

@section('content')
<div class="card">
    <h1>Pratinjau impor</h1>
    <p>Total baris respons: <strong>{{ $total }}</strong></p>
    <p>Responden baru: <strong>{{ $newRows }}</strong></p>
    <p>Baris yang terdeteksi duplikat: <strong>{{ $duplicates }}</strong></p>
    <p>Data yang akan diimpor berstatus selesai dan bersumber dari Google Forms. Nilai pengujian yang sudah ada tidak disentuh.</p>
    <div style="overflow-x:auto">
        <table class="rating-table"><thead><tr><th>Waktu</th><th>Gender</th><th>Usia</th><th>Pekerjaan</th><th>E-wallet pilihan</th><th>Bobot C1–C6</th></tr></thead>
        <tbody>@foreach ($sample as $row)<tr><td>{{ $row[0] }}</td><td>{{ $row[1] }}</td><td>{{ $row[2] }}</td><td>{{ $row[3] }}</td><td>{{ $row[4] }}</td><td>{{ implode(', ', array_slice($row, 5, 6)) }}</td></tr>@endforeach</tbody></table>
    </div>
    <form method="POST" action="{{ route('admin.imports.confirm') }}" onsubmit="return confirm('Simpan responden baru dari workbook ini?')">
        @csrf <input type="hidden" name="token" value="{{ $token }}">
        <button type="submit">Konfirmasi dan impor</button>
    </form>
    <a href="{{ route('admin.imports.index') }}">Batal dan kembali</a>
</div>
@endsection
