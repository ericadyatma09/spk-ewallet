@extends('layouts.app')

@section('title', 'Survei Penilaian E-Wallet')

@section('body_class', 'rating-page')

@section('content')
<div class="card">
    <p><a href="{{ route('public.home') }}">← Beranda</a></p>
    <h1>Survei Penilaian E-Wallet</h1>
    <p>Survei ini membantu menghitung rekomendasi e-wallet berdasarkan pendapat masyarakat. Isi profil singkat, tingkat kepentingan kriteria, lalu beri nilai 1–5 untuk setiap e-wallet.</p>
    <p>Jawaban disimpan sebagai data penelitian. Anda tidak perlu membuat akun.</p>
</div>

@if ($errors->any())
    <div class="card error">
        <strong>Periksa kembali jawaban Anda:</strong>
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ route('ratings.store') }}">
    @csrf
    <div class="card">
        <h2>Tentang Anda</h2>
        <label for="gender">Jenis kelamin</label>
        <select id="gender" name="gender" required>
            <option value="">Pilih</option>
            <option value="Laki-Laki" @selected(old('gender') === 'Laki-Laki')>Laki-Laki</option>
            <option value="Perempuan" @selected(old('gender') === 'Perempuan')>Perempuan</option>
        </select>

        <label for="age">Usia</label>
        <select id="age" name="age" required>
            <option value="">Pilih rentang usia</option>
            @foreach (['17 - 25 Tahun', '26 - 35 Tahun', '36 - 45 Tahun', '46 - 55 Tahun', 'Di atas 55 Tahun'] as $ageGroup)
                <option value="{{ $ageGroup }}" @selected(old('age') === $ageGroup)>{{ $ageGroup }}</option>
            @endforeach
        </select>

        <label for="occupation">Pekerjaan</label>
        <input id="occupation" name="occupation" type="text" maxlength="100" value="{{ old('occupation') }}" required>

        <fieldset style="border:1px solid #ddd; padding:15px; margin:10px 0 18px">
            <legend>E-wallet yang paling sering digunakan (boleh memilih lebih dari satu)</legend>
            @foreach ($alternatives as $alternative)
                <label style="display:inline-block; margin:6px 14px 6px 0">
                    <input style="width:auto; margin:0" type="checkbox" name="preferred_wallet[]" value="{{ $alternative->name }}" @checked(in_array($alternative->name, (array) old('preferred_wallet', [])))>
                    {{ $alternative->name }}
                </label>
            @endforeach
        </fieldset>

        <label for="chosen_best_wallet">Menurut Anda, e-wallet terbaik saat ini</label>
        <select id="chosen_best_wallet" name="chosen_best_wallet" required>
            <option value="">Pilih e-wallet</option>
            @foreach ($alternatives as $alternative)
                <option value="{{ $alternative->name }}" @selected(old('chosen_best_wallet') === $alternative->name)>{{ $alternative->name }}</option>
            @endforeach
        </select>

        <label for="selection_reason">Alasan utama memilih e-wallet (opsional)</label>
        <textarea id="selection_reason" name="selection_reason" rows="3" maxlength="1000">{{ old('selection_reason') }}</textarea>
    </div>

    <div class="card">
        <h2>Tingkat Kepentingan Kriteria</h2>
        <p>Nilai seberapa penting setiap kriteria saat memilih e-wallet: 1 = tidak penting, 5 = sangat penting.</p>
        @foreach ($criteria as $criterion)
            <label for="importance-{{ $criterion->id }}">{{ $criterion->name }}</label>
            <select id="importance-{{ $criterion->id }}" name="importance[{{ $criterion->id }}]" required>
                <option value="">Pilih nilai</option>
                @for ($value = 1; $value <= 5; $value++)
                    <option value="{{ $value }}" @selected(old("importance.{$criterion->id}") == $value)>{{ $value }}{{ $value === 1 ? ' - Tidak penting' : ($value === 5 ? ' - Sangat penting' : '') }}</option>
                @endfor
            </select>
        @endforeach
    </div>

    <div class="card">
        <h2>Penilaian E-Wallet</h2>
        <p>Gunakan skala 1–5: 1 = sangat buruk, 2 = buruk, 3 = cukup, 4 = baik, 5 = sangat baik.</p>
        <div style="overflow-x:auto">
            <table class="rating-table">
                <thead><tr><th>E-Wallet</th>@foreach ($criteria as $criterion)<th>{{ $criterion->name }}</th>@endforeach</tr></thead>
                <tbody>
                    @foreach ($alternatives as $alternative)
                        <tr>
                            <th>{{ $alternative->name }}</th>
                            @foreach ($criteria as $criterion)
                                <td>
                                    <select name="ratings[{{ $alternative->id }}][{{ $criterion->id }}]" aria-label="{{ $alternative->name }} - {{ $criterion->name }}" required>
                                        <option value="">Pilih</option>
                                        @for ($value = 1; $value <= 5; $value++)
                                            <option value="{{ $value }}" @selected(old("ratings.{$alternative->id}.{$criterion->id}") == $value)>{{ $value }}</option>
                                        @endfor
                                    </select>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card"><button type="submit">Kirim Jawaban</button></div>
</form>
@endsection
