<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PublicController extends Controller
{
    public function home()
    {
        return view('public-home');
    }

    public function thanks()
    {
        return view('public-thanks');
    }

    public function results()
    {
        $calculation = null;
        $rankings = collect();

        if (Schema::hasTable('smart_scores')) {
            $calculation = DB::table('calculations')
                ->where('status', 'completed')
                ->whereExists(function ($query) {
                    $query->selectRaw('1')
                        ->from('smart_scores')
                        ->whereColumn('smart_scores.calculation_id', 'calculations.id');
                })
                ->orderByDesc('id')
                ->first(['id', 'name', 'created_at']);

            if ($calculation) {
                $rankings = DB::table('smart_scores')
                    ->join('alternatives', 'smart_scores.alternative_id', '=', 'alternatives.id')
                    ->where('smart_scores.calculation_id', $calculation->id)
                    ->orderBy('smart_scores.rank_position')
                    ->orderByDesc('smart_scores.score')
                    ->select(
                        'alternatives.name as alternative_name',
                        'smart_scores.score',
                        'smart_scores.rank_position'
                    )
                    ->get();
            }
        }

        return view('public-results', compact('calculation', 'rankings'));
    }
}
