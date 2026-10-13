<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CalculationController extends Controller
{
    public function index()
    {
        $calculations = Calculation::latest()->get();

        $matrixValues = collect();
        $criterionWeights = collect();
        $utilityValues = collect();
        $smartScores = collect();

        $selectedCalculation = null;

        if (request()->filled('calculation_id')) {
            $selectedCalculation = Calculation::findOrFail(
                request('calculation_id')
            );

            $matrixValues = DB::table('matrix_values')
                ->where(
                    'calculation_id',
                    $selectedCalculation->id
                )
                ->orderBy('alternative_id')
                ->orderBy('criterion_id')
                ->get();

            $criterionWeights = DB::table('criterion_weights')
                ->join('criteria', 'criterion_weights.criterion_id', '=', 'criteria.id')
                ->where('criterion_weights.calculation_id', $selectedCalculation->id)
                ->orderBy('criteria.id')
                ->select(
                    'criteria.code',
                    'criteria.name',
                    'criteria.type',
                    'criterion_weights.average_value',
                    'criterion_weights.normalized_weight'
                )
                ->get();

            $utilityValues = DB::table('utility_values')
                ->join('alternatives', 'utility_values.alternative_id', '=', 'alternatives.id')
                ->join('criteria', 'utility_values.criterion_id', '=', 'criteria.id')
                ->where('utility_values.calculation_id', $selectedCalculation->id)
                ->orderBy('alternatives.id')
                ->orderBy('criteria.id')
                ->select(
                    'alternatives.name as alternative_name',
                    'criteria.code',
                    'criteria.name as criterion_name',
                    'utility_values.utility'
                )
                ->get();

            if (Schema::hasTable('smart_scores')) {
                $smartScores = DB::table('smart_scores')
                    ->join('alternatives', 'smart_scores.alternative_id', '=', 'alternatives.id')
                    ->where('smart_scores.calculation_id', $selectedCalculation->id)
                    ->orderBy('smart_scores.rank_position')
                    ->select(
                        'alternatives.name as alternative_name',
                        'smart_scores.score',
                        'smart_scores.rank_position'
                    )
                    ->get();
            }
        }

        return view('admin.calculations.index', compact(
            'calculations',
            'matrixValues',
            'criterionWeights',
            'utilityValues',
            'smartScores',
            'selectedCalculation'
        ));
    }

    public function calculateWeights(Request $request)
    {
        $validated = $request->validate([
            'calculation_id' => ['required', 'integer', 'exists:calculations,id'],
        ]);

        $calculationId = (int) $validated['calculation_id'];
        $calculation = Calculation::findOrFail($calculationId);

        if ($calculation->status !== 'completed') {
            return back()->withErrors([
                'weights' => 'Bobot hanya dapat dihitung setelah Matrix Keputusan selesai diproses.',
            ])->withInput();
        }

        $eligibleResponseIds = DB::table('responses')
            ->where('status', 'completed')
            ->where('is_test', 0)
            ->select('id');

        $invalidValues = DB::table('criterion_importances')
            ->joinSub(clone $eligibleResponseIds, 'eligible_responses', function ($join) {
                $join->on('criterion_importances.response_id', '=', 'eligible_responses.id');
            })
            ->where(function ($query) {
                $query->where('criterion_importances.value', '<', 1)
                    ->orWhere('criterion_importances.value', '>', 5);
            })
            ->exists();

        if ($invalidValues) {
            return back()->withErrors([
                'weights' => 'Terdapat nilai kepentingan kriteria di luar skala 1–5. Periksa data impor terlebih dahulu.',
            ])->withInput();
        }

        $averages = DB::table('criterion_importances')
            ->joinSub($eligibleResponseIds, 'eligible_responses', function ($join) {
                $join->on('criterion_importances.response_id', '=', 'eligible_responses.id');
            })
            ->select(
                'criterion_importances.criterion_id',
                DB::raw('AVG(criterion_importances.value) AS average_value')
            )
            ->groupBy('criterion_importances.criterion_id')
            ->get();

        $criteria = DB::table('criteria')->orderBy('id')->get(['id']);
        if ($criteria->isEmpty() || $averages->count() !== $criteria->count()) {
            return back()->withErrors([
                'weights' => 'Data kepentingan belum lengkap untuk seluruh kriteria. Pastikan responden impor memiliki jawaban untuk setiap kriteria.',
            ])->withInput();
        }

        $averageByCriterion = $averages->keyBy('criterion_id');
        foreach ($criteria as $criterion) {
            if (!isset($averageByCriterion[$criterion->id])) {
                return back()->withErrors([
                    'weights' => 'Tidak ada jawaban kepentingan untuk salah satu kriteria.',
                ])->withInput();
            }
        }

        $totalAverage = (float) $averages->sum('average_value');
        if ($totalAverage <= 0) {
            return back()->withErrors([
                'weights' => 'Total rata-rata kepentingan harus lebih besar dari nol.',
            ])->withInput();
        }

        DB::transaction(function () use ($calculationId, $averages, $totalAverage) {
            // Recalculate only this calculation; other calculations remain intact.
            DB::table('criterion_weights')->where('calculation_id', $calculationId)->delete();

            $rows = [];
            foreach ($averages as $average) {
                $rows[] = [
                    'calculation_id' => $calculationId,
                    'criterion_id' => $average->criterion_id,
                    'average_value' => $average->average_value,
                    'normalized_weight' => (float) $average->average_value / $totalAverage,
                ];
            }

            DB::table('criterion_weights')->insert($rows);
            if (Schema::hasTable('smart_scores')) {
                DB::table('smart_scores')->where('calculation_id', $calculationId)->delete();
            }
        });

        return redirect()
            ->route('admin.calculations.index', ['calculation_id' => $calculationId])
            ->with('success', 'Bobot kriteria berhasil dihitung dan disimpan untuk perhitungan terpilih.');
    }

    public function calculateUtilities(Request $request)
    {
        $validated = $request->validate([
            'calculation_id' => ['required', 'integer', 'exists:calculations,id'],
        ]);

        $calculationId = (int) $validated['calculation_id'];
        $calculation = Calculation::findOrFail($calculationId);
        if ($calculation->status !== 'completed') {
            return back()->withErrors(['utilities' => 'Utilitas hanya dapat dihitung setelah Matrix Keputusan selesai.']);
        }

        $criteria = DB::table('criteria')->orderBy('id')->get(['id', 'type']);
        $alternatives = DB::table('alternatives')->orderBy('id')->get(['id']);
        $matrixRows = DB::table('matrix_values')
            ->where('calculation_id', $calculationId)
            ->get(['alternative_id', 'criterion_id', 'value']);

        if ($criteria->isEmpty() || $alternatives->isEmpty() || $matrixRows->count() !== $criteria->count() * $alternatives->count()) {
            return back()->withErrors(['utilities' => 'Matrix Keputusan belum lengkap untuk seluruh alternatif dan kriteria.']);
        }

        $weights = DB::table('criterion_weights')
            ->where('calculation_id', $calculationId)
            ->get(['criterion_id', 'normalized_weight'])
            ->keyBy('criterion_id');
        if ($weights->count() !== $criteria->count() || $criteria->contains(fn ($criterion) => !isset($weights[$criterion->id]))) {
            return back()->withErrors(['utilities' => 'Hitung bobot kriteria terlebih dahulu sebelum menghitung utilitas.']);
        }

        $seenPairs = [];
        $alternativeIds = $alternatives->pluck('id')->map(fn ($id) => (string) $id)->all();
        $criterionIds = $criteria->pluck('id')->map(fn ($id) => (string) $id)->all();
        foreach ($matrixRows as $row) {
            $pair = $row->alternative_id.':'.$row->criterion_id;
            if (!in_array((string) $row->alternative_id, $alternativeIds, true)
                || !in_array((string) $row->criterion_id, $criterionIds, true)
                || isset($seenPairs[$pair])) {
                return back()->withErrors(['utilities' => 'Matrix Keputusan memiliki kombinasi alternatif-kriteria yang berulang.']);
            }
            $seenPairs[$pair] = true;
        }

        // Use database aggregates over this calculation's matrix as the
        // normalization boundaries, then apply them to each alternative row.
        $ranges = DB::table('matrix_values')
            ->where('calculation_id', $calculationId)
            ->select(
                'criterion_id',
                DB::raw('MIN(value) AS minimum_value'),
                DB::raw('MAX(value) AS maximum_value')
            )
            ->groupBy('criterion_id')
            ->get()
            ->keyBy('criterion_id');

        $typeByCriterion = [];
        foreach ($criteria as $criterion) {
            $type = strtolower(trim($criterion->type));
            if (!in_array($type, ['benefit', 'cost'], true) || !isset($ranges[$criterion->id])) {
                return back()->withErrors(['utilities' => 'Tipe atau nilai Matrix untuk salah satu kriteria tidak valid.']);
            }
            $typeByCriterion[$criterion->id] = $type;
        }

        $rowsToInsert = [];
        foreach ($matrixRows as $row) {
            $bounds = $ranges[$row->criterion_id];
            $minimum = (float) $bounds->minimum_value;
            $maximum = (float) $bounds->maximum_value;
            $range = $maximum - $minimum;

            // If all alternatives tie on a criterion, assign the same full utility.
            $utility = $range == 0.0
                ? 1.0
                : ($typeByCriterion[$row->criterion_id] === 'benefit'
                    ? (((float) $row->value - $minimum) / $range)
                    : (($maximum - (float) $row->value) / $range));

            $rowsToInsert[] = [
                'calculation_id' => $calculationId,
                'alternative_id' => $row->alternative_id,
                'criterion_id' => $row->criterion_id,
                'utility' => max(0.0, min(1.0, $utility)),
            ];
        }

        DB::transaction(function () use ($calculationId, $rowsToInsert) {
            // Recalculate this calculation only; other stored results are preserved.
            DB::table('utility_values')->where('calculation_id', $calculationId)->delete();
            DB::table('utility_values')->insert($rowsToInsert);
            if (Schema::hasTable('smart_scores')) {
                DB::table('smart_scores')->where('calculation_id', $calculationId)->delete();
            }
        });

        return redirect()
            ->route('admin.calculations.index', ['calculation_id' => $calculationId])
            ->with('success', 'Nilai utilitas SMART berhasil dihitung dan disimpan untuk perhitungan terpilih.');
    }

    public function calculateRanking(Request $request)
    {
        $validated = $request->validate([
            'calculation_id' => ['required', 'integer', 'exists:calculations,id'],
        ]);

        $calculationId = (int) $validated['calculation_id'];
        $calculation = Calculation::findOrFail($calculationId);
        if ($calculation->status !== 'completed') {
            return back()->withErrors(['ranking' => 'Peringkat hanya dapat dihitung untuk perhitungan yang selesai.']);
        }

        $criteriaCount = DB::table('criteria')->count();
        $alternatives = DB::table('alternatives')->orderBy('id')->get(['id', 'name']);
        $expectedRows = $criteriaCount * $alternatives->count();
        $weights = DB::table('criterion_weights')->where('calculation_id', $calculationId)->get();
        $utilities = DB::table('utility_values')->where('calculation_id', $calculationId)->get();

        if ($criteriaCount === 0 || $alternatives->isEmpty()
            || $weights->count() !== $criteriaCount
            || $utilities->count() !== $expectedRows) {
            return back()->withErrors(['ranking' => 'Pastikan bobot dan seluruh nilai utilitas sudah tersedia sebelum menghitung peringkat.']);
        }

        $weightsByCriterion = $weights->keyBy('criterion_id');
        $criterionIds = DB::table('criteria')->pluck('id');
        if ($criterionIds->contains(fn ($criterionId) => !isset($weightsByCriterion[$criterionId]))
            || abs((float) $weights->sum('normalized_weight') - 1.0) > 0.000001) {
            return back()->withErrors(['ranking' => 'Bobot kriteria belum lengkap atau total bobotnya tidak sama dengan 1. Hitung ulang bobot terlebih dahulu.']);
        }

        $scores = DB::table('utility_values as uv')
            ->join('criterion_weights as cw', function ($join) {
                $join->on('cw.calculation_id', '=', 'uv.calculation_id')
                    ->on('cw.criterion_id', '=', 'uv.criterion_id');
            })
            ->where('uv.calculation_id', $calculationId)
            ->select(
                'uv.alternative_id',
                DB::raw('SUM(uv.utility * cw.normalized_weight) AS score')
            )
            ->groupBy('uv.alternative_id')
            ->get()
            ->keyBy('alternative_id');

        if ($scores->count() !== $alternatives->count()) {
            return back()->withErrors(['ranking' => 'Skor tidak terbentuk untuk seluruh alternatif. Periksa bobot dan utilitas.']);
        }

        $ordered = $alternatives->map(function ($alternative) use ($scores) {
            return (object) [
                'alternative_id' => $alternative->id,
                'score' => round((float) $scores[$alternative->id]->score, 10),
            ];
        })->sort(function ($left, $right) {
            return $right->score <=> $left->score;
        })->values();

        $rowsToInsert = [];
        $previousScore = null;
        $previousRank = null;
        foreach ($ordered as $index => $result) {
            $rank = $previousScore !== null && abs($result->score - $previousScore) < 0.0000000001
                ? $previousRank
                : $index + 1;
            $rowsToInsert[] = [
                'calculation_id' => $calculationId,
                'alternative_id' => $result->alternative_id,
                'score' => $result->score,
                'rank_position' => $rank,
            ];
            $previousScore = $result->score;
            $previousRank = $rank;
        }

        DB::transaction(function () use ($calculationId, $rowsToInsert) {
            DB::table('smart_scores')->where('calculation_id', $calculationId)->delete();
            DB::table('smart_scores')->insert($rowsToInsert);
        });

        return redirect()
            ->route('admin.calculations.index', ['calculation_id' => $calculationId])
            ->with('success', 'Skor akhir SMART dan peringkat berhasil dihitung untuk perhitungan terpilih.');
    }

    public function process(Request $request)
    {
        $user = $request->user();

        // Ambil hanya penilaian yang sudah selesai.
        $totalRatings = DB::table('ratings')
            ->join(
                'responses',
                'ratings.response_id',
                '=',
                'responses.id'
            )
            ->where('responses.status', 'completed')
            ->where('responses.is_test', 0)
            ->count();

        if ($totalRatings === 0) {
            return back()->withErrors([
                'process' => 'Belum ada penilaian masyarakat yang selesai.',
            ]);
        }

        DB::transaction(function () use ($user) {

            // Buat catatan perhitungan baru.
            $calculation = Calculation::create([
                'user_id' => $user->id,
                'name' => 'Perhitungan SMART - ' . now()->format('d-m-Y H:i:s'),
                'status' => 'draft',
            ]);

            $averages = DB::table('ratings')
                ->join(
                    'responses',
                    'ratings.response_id',
                    '=',
                    'responses.id'
                )
                ->where('responses.status', 'completed')
                ->where('responses.is_test', 0)
                ->select(
                    'ratings.alternative_id',
                    'ratings.criterion_id',
                    DB::raw('AVG(ratings.value) AS average_value'),
                    DB::raw('COUNT(*) AS total_values')
                )
                ->groupBy(
                    'ratings.alternative_id',
                    'ratings.criterion_id'
                )
                ->get();

            if ($averages->isEmpty()) {
                throw new \RuntimeException(
                    'Tidak ditemukan data untuk Matrix Keputusan.'
                );
            }

            // Pastikan setiap kombinasi alternatif-kriteria
            // hanya memiliki satu nilai dalam perhitungan ini.
            $matrixRows = [];

            foreach ($averages as $average) {
                $matrixRows[] = [
                    'calculation_id' => $calculation->id,
                    'alternative_id' => $average->alternative_id,
                    'criterion_id' => $average->criterion_id,
                    'value' => $average->average_value,
                ];
            }

            // Tabel matrix_values tidak memakai timestamps.
            DB::table('matrix_values')->insert($matrixRows);

            // Tandai proses selesai setelah Matrix berhasil dibuat.
            $calculation->update([
                'status' => 'completed',
            ]);
        });

        $calculation = Calculation::latest('id')->firstOrFail();

        return redirect()
            ->route('admin.calculations.index', [
                'calculation_id' => $calculation->id,
            ])
            ->with('success', 'Matrix Keputusan berhasil dibuat.');
    }
}
