@extends('layouts.app')

@section('body_class', 'admin-page')

@section('content')

<div class="card">
    <h1>Perhitungan SPK E-Wallet</h1>

    <p>Halaman ini digunakan Admin untuk memproses Matrix Keputusan dan bobot kriteria.</p>
    <p><a href="{{ route('admin.imports.index') }}">Impor data responden dari Excel</a></p>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            <strong>Terdapat kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.calculations.process') }}"
          onsubmit="return confirm('Proses seluruh penilaian masyarakat?')">
        @csrf
        <button type="submit">Proses Perhitungan</button>
    </form>
</div>

<div class="card">
    <h2>Riwayat Perhitungan</h2>

    @forelse ($calculations as $calculation)
        <p>
            <strong>{{ $calculation->name }}</strong>
            — Status: {{ $calculation->status }}
            — <a href="{{ route('admin.calculations.index', ['calculation_id' => $calculation->id]) }}">
                Lihat Matrix dan Bobot
            </a>
        </p>
    @empty
        <p>Belum ada perhitungan.</p>
    @endforelse
</div>

@if ($selectedCalculation)
    <div class="card">
        <h2>Matrix Keputusan</h2>
        <p>ID Perhitungan: {{ $selectedCalculation->id }}</p>
        <p>Total baris: {{ $matrixValues->count() }}</p>

        <div style="overflow-x: auto;">
            <table border="1" cellpadding="8" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>Alternatif ID</th>
                        <th>Kriteria ID</th>
                        <th>Nilai Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($matrixValues as $matrix)
                        <tr>
                            <td>{{ $matrix->alternative_id }}</td>
                            <td>{{ $matrix->criterion_id }}</td>
                            <td>{{ number_format((float) $matrix->value, 4) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Matrix belum memiliki data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Bobot Kriteria</h2>
        <p>Perhitungan terpilih: {{ $selectedCalculation->name }} (ID {{ $selectedCalculation->id }})</p>

        @if ($selectedCalculation->status === 'completed')
            <form method="POST"
                  action="{{ route('admin.calculations.weights') }}"
                  onsubmit="return confirm('Hitung ulang dan ganti bobot hanya untuk perhitungan ini?')">
                @csrf
                <input type="hidden" name="calculation_id" value="{{ $selectedCalculation->id }}">
                <button type="submit">Hitung dan Simpan Bobot</button>
            </form>
        @else
            <p>Bobot tersedia setelah perhitungan berstatus completed.</p>
        @endif

        @if ($criterionWeights->isNotEmpty())
            <p>Total kriteria berbobot: {{ $criterionWeights->count() }}</p>
            <div style="overflow-x: auto;">
                <table border="1" cellpadding="8" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Tipe</th>
                            <th>Rata-rata Kepentingan</th>
                            <th>Bobot Normalisasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($criterionWeights as $weight)
                            <tr>
                                <td>{{ $weight->code }}</td>
                                <td>{{ $weight->name }}</td>
                                <td>{{ $weight->type }}</td>
                                <td>{{ number_format((float) $weight->average_value, 4) }}</td>
                                <td>{{ number_format((float) $weight->normalized_weight, 6) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p>Bobot belum dihitung untuk perhitungan ini.</p>
        @endif
    </div>

    <div class="card">
        <h2>Utilitas SMART</h2>
        <p>Normalisasi Matrix Keputusan memakai tipe benefit atau cost pada setiap kriteria.</p>
        @if ($selectedCalculation->status === 'completed' && $criterionWeights->count() > 0)
            <form method="POST"
                  action="{{ route('admin.calculations.utilities') }}"
                  onsubmit="return confirm('Hitung ulang dan ganti nilai utilitas hanya untuk perhitungan ini?')">
                @csrf
                <input type="hidden" name="calculation_id" value="{{ $selectedCalculation->id }}">
                <button type="submit">Hitung dan Simpan Utilitas</button>
            </form>
        @else
            <p>Hitung bobot kriteria terlebih dahulu untuk mengaktifkan tahap utilitas.</p>
        @endif

        @if ($utilityValues->isNotEmpty())
            <p>Total nilai utilitas: {{ $utilityValues->count() }}</p>
            <div style="overflow-x: auto;">
                <table border="1" cellpadding="8" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <th>Kode Kriteria</th>
                            <th>Nama Kriteria</th>
                            <th>Nilai Utilitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($utilityValues as $utility)
                            <tr>
                                <td>{{ $utility->alternative_name }}</td>
                                <td>{{ $utility->code }}</td>
                                <td>{{ $utility->criterion_name }}</td>
                                <td>{{ number_format((float) $utility->utility, 6) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p>Nilai utilitas belum dihitung untuk perhitungan ini.</p>
        @endif
    </div>

    <div class="card">
        <h2>Skor Akhir dan Peringkat SMART</h2>
        <p>Skor dihitung dengan menjumlahkan nilai utilitas dikalikan bobot normalisasi setiap kriteria.</p>
        @if ($selectedCalculation->status === 'completed' && $criterionWeights->count() > 0 && $utilityValues->count() > 0)
            <form method="POST"
                  action="{{ route('admin.calculations.ranking') }}"
                  onsubmit="return confirm('Hitung ulang skor akhir dan peringkat hanya untuk perhitungan ini?')">
                @csrf
                <input type="hidden" name="calculation_id" value="{{ $selectedCalculation->id }}">
                <button type="submit">Hitung Skor dan Peringkat</button>
            </form>
        @else
            <p>Hitung bobot dan seluruh nilai utilitas terlebih dahulu untuk mengaktifkan tahap ini.</p>
        @endif

        @if ($smartScores->isNotEmpty())
            <div style="overflow-x: auto;">
                <table border="1" cellpadding="8" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Alternatif</th>
                            <th>Skor Akhir SMART</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($smartScores as $score)
                            <tr>
                                <td>{{ $score->rank_position }}</td>
                                <td>{{ $score->alternative_name }}</td>
                                <td>{{ number_format((float) $score->score, 8) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p>Skor dan peringkat belum dihitung untuk perhitungan ini.</p>
        @endif
    </div>
@endif

@endsection
