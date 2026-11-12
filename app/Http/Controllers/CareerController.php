<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Support\RiasecAssessment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'rumpun' => ['nullable', 'string', 'max:100'],
        ]);

        $careers = Career::query()
            ->when($filters['q'] ?? null, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%")
                        ->orWhere('career_prospects', 'like', "%{$search}%");
                });
            })
            ->when($filters['rumpun'] ?? null, fn ($query, string $field) => $query->where('field', $field))
            ->orderBy('name')
            ->get();

        return view('careers.index', [
            'careers' => $careers,
            'fields' => Career::query()->distinct()->orderBy('field')->pluck('field'),
            'filters' => $filters,
            'studentCodes' => $request->user()->latestAssessment?->top_codes,
        ]);
    }

    public function show(Request $request, Career $career): View
    {
        return view('careers.show', [
            'career' => $career,
            'codeLabels' => RiasecAssessment::labelsFor($career->riasec_codes),
            'studentCodes' => $request->user()->latestAssessment?->top_codes,
        ]);
    }
}
