<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Career;
use App\Support\RiasecAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function index(Request $request): View
    {
        return view('assessments.index', [
            'assessments' => $request->user()->assessments()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('assessments.create', [
            'questions' => RiasecAssessment::QUESTIONS,
            'options' => RiasecAssessment::OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [];
        $messages = [];

        foreach (array_keys(RiasecAssessment::QUESTIONS) as $number) {
            $rules["answers.{$number}"] = ['required', 'integer', Rule::in(array_keys(RiasecAssessment::OPTIONS))];
            $messages["answers.{$number}.required"] = "Pernyataan nomor {$number} belum dijawab.";
        }

        $answers = $request->validate($rules, $messages)['answers'];
        $answers = array_map('intval', $answers);
        $scores = RiasecAssessment::score($answers);

        $assessment = $request->user()->assessments()->create([
            'answers' => $answers,
            'scores' => $scores,
            'top_codes' => RiasecAssessment::topCodes($scores),
        ]);

        return redirect()->route('assessments.show', $assessment)
            ->with('status', 'Asesmen selesai. Berikut gambaran minatmu.');
    }

    public function show(Request $request, Assessment $assessment): View
    {
        abort_unless($assessment->user_id === $request->user()->id, 404);

        $relatedCareers = Career::query()
            ->orderBy('name')
            ->get()
            ->filter(fn (Career $career): bool => $career->sharedCodesWith(substr($assessment->top_codes, 0, 2)) !== [])
            ->sortByDesc(fn (Career $career): int => $career->relevanceTo($assessment->scores))
            ->values();

        return view('assessments.show', [
            'assessment' => $assessment,
            'types' => RiasecAssessment::TYPES,
            'maxScore' => RiasecAssessment::maxScorePerType(),
            'relatedCareers' => $relatedCareers,
        ]);
    }

    public function reflect(Request $request, Assessment $assessment): RedirectResponse
    {
        abort_unless($assessment->user_id === $request->user()->id, 404);

        $assessment->update($request->validate([
            'reflection' => ['required', 'string', 'max:3000'],
        ]));

        return back()->with('status', 'Refleksi tersimpan. Guru BK dapat membahasnya bersamamu.');
    }
}
