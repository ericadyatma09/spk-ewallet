@extends('layouts.app')

@section('title', 'Impor Data Responden')

@section('body_class', 'admin-page')

@section('content')
<div class="card">
    <p><a href="{{ route('admin.calculations.index') }}">← Kembali ke perhitungan</a></p>
    <h1>Impor data responden</h1>
    <p>Unggah workbook Excel hasil Google Forms (.xlsx). Sistem akan memeriksa seluruh jawaban dan menampilkan pratinjau sebelum menyimpan. Responden yang sama akan dilewati saat workbook diunggah kembali.</p>
    @if (session('success')) <p class="success">{{ session('success') }}</p> @endif
    @if ($errors->any()) <div class="error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form method="POST" action="{{ route('admin.imports.preview') }}" enctype="multipart/form-data">
        @csrf
        <label for="file"><strong>Pilih workbook (.xlsx, maks. 10 MB)</strong></label>
        <input id="file" name="file" type="file" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
        <button type="submit">Periksa dan pratinjau</button>
    </form>
    <p>Workbook yang didukung memerlukan sheet respons dengan 43 kolom: identitas responden, enam bobot kriteria (skala 1–5), 30 penilaian e-wallet, alasan, dan pilihan e-wallet terbaik.</p>
</div>

<div class="card">
    <h2>Riwayat impor</h2>
    @forelse ($batches as $batch)
        <p>{{ $batch->original_filename }} — {{ $batch->imported_rows }} responden — {{ $batch->created_at }}</p>
    @empty
        <p>Belum ada impor.</p>
    @endforelse
</div>
@endsection
