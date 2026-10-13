<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\Alternative;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    public function create()
    {
        $criteria = Criterion::orderBy('id')->get();
        $alternatives = Alternative::orderBy('id')->get();

        return view('ratings.create', compact(
            'criteria',
            'alternatives'
        ));
    }

    public function store(Request $request)
    {
        $criteria = Criterion::orderBy('id')->get();
        $alternatives = Alternative::orderBy('id')->get();

        $walletNames = $alternatives->pluck('name')->all();
        $rules = [
            'gender' => ['required', 'string', Rule::in(['Laki-Laki', 'Perempuan'])],
            'age' => ['required', 'string', 'max:50'],
            'occupation' => ['required', 'string', 'max:100'],
            'preferred_wallet' => ['required', 'array', 'min:1'],
            'preferred_wallet.*' => ['required', 'string', 'distinct', Rule::in($walletNames)],
            'importance' => ['required', 'array'],
            'chosen_best_wallet' => ['required', 'string', Rule::in($walletNames)],
            'selection_reason' => ['nullable', 'string', 'max:1000'],
            'ratings' => ['required', 'array'],
        ];

        foreach ($criteria as $criterion) {
            $rules["importance.{$criterion->id}"] = ['required', 'integer', 'between:1,5'];
        }

        foreach ($alternatives as $alternative) {
            foreach ($criteria as $criterion) {
                $rules[
                    "ratings.{$alternative->id}.{$criterion->id}"
                ] = ['required', 'integer', 'between:1,5'];
            }
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use (
            $validated,
            $alternatives,
            $criteria,
            $request
        ) {
            $now = now();
            $responseId = DB::table('responses')->insertGetId([
                'user_id' => $request->user()?->id,
                'status' => 'completed',
                'created_at' => $now,
                'completed_at' => $now,
                'updated_at' => $now,
                'source' => 'website',
                'is_test' => 0,
                'gender' => $validated['gender'],
                'age' => $validated['age'],
                'occupation' => $validated['occupation'],
                'preferred_wallet' => implode(', ', $validated['preferred_wallet']),
                'selection_reason' => $validated['selection_reason'] ?? null,
                'chosen_best_wallet' => $validated['chosen_best_wallet'],
                'submitted_at' => $now,
            ]);

            $importanceRows = [];
            foreach ($criteria as $criterion) {
                $importanceRows[] = [
                    'response_id' => $responseId,
                    'criterion_id' => $criterion->id,
                    'value' => $validated['importance'][$criterion->id],
                ];
            }
            DB::table('criterion_importances')->insert($importanceRows);

            $ratingRows = [];
            foreach ($alternatives as $alternative) {
                foreach ($criteria as $criterion) {
                    $ratingRows[] = [
                        'response_id' => $responseId,
                        'alternative_id' => $alternative->id,
                        'criterion_id' => $criterion->id,
                        'value' => $validated['ratings']
                            [$alternative->id]
                            [$criterion->id],
                    ];
                }
            }
            DB::table('ratings')->insert($ratingRows);
        });

        return redirect()->route('ratings.thanks');
    }
}
