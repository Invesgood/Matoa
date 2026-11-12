<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Side-by-side comparison of study programmes with no overall ranking or score.
 */
class ComparisonController extends Controller
{
    public function __invoke(Request $request): View
    {
        $validated = $request->validate([
            'karier' => ['nullable', 'array', 'max:3'],
            'karier.*' => ['integer', 'exists:careers,id'],
        ], [
            'karier.max' => 'Pilih paling banyak 3 jurusan untuk dibandingkan.',
        ]);

        $selectedIds = array_values(array_unique(array_map('intval', $validated['karier'] ?? [])));

        $selected = Career::query()
            ->whereIn('id', $selectedIds)
            ->get()
            ->sortBy(fn (Career $career): int => array_search($career->id, $selectedIds, true))
            ->values();

        return view('careers.compare', [
            'careers' => Career::query()->orderBy('name')->get(['id', 'name', 'field']),
            'selected' => $selected,
            'selectedIds' => $selectedIds,
            'studentCodes' => $request->user()->latestAssessment?->top_codes,
        ]);
    }
}
