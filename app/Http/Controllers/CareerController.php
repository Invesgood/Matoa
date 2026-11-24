<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Support\RiasecAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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

    public function create(): View
    {
        return view('careers.create', [
            'career' => new Career(['source_updated_at' => now()]),
            'fields' => Career::query()->distinct()->orderBy('field')->pluck('field'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCareer($request);

        $career = Career::create([...$validated, 'slug' => $this->uniqueSlug($validated['name'])]);

        return redirect()->route('careers.show', $career)->with('status', 'Jurusan baru berhasil ditambahkan.');
    }

    public function edit(Career $career): View
    {
        return view('careers.edit', [
            'career' => $career,
            'fields' => Career::query()->distinct()->orderBy('field')->pluck('field'),
        ]);
    }

    public function update(Request $request, Career $career): RedirectResponse
    {
        // The slug (web address) stays the same, so links shared earlier keep working.
        $career->update($this->validateCareer($request, $career));

        return redirect()->route('careers.show', $career)->with('status', 'Informasi jurusan berhasil diperbarui.');
    }

    public function destroy(Career $career): RedirectResponse
    {
        $career->delete();

        return redirect()->route('careers.index')->with('status', "Jurusan {$career->name} dihapus.");
    }

    /**
     * @return array<string, string>
     */
    private function validateCareer(Request $request, ?Career $career = null): array
    {
        $request->merge(['riasec_codes' => Str::upper(preg_replace('/[^a-z]/i', '', (string) $request->input('riasec_codes')))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('careers', 'name')->ignore($career)],
            'field' => ['required', 'string', 'max:100'],
            'riasec_codes' => ['required', 'string', 'regex:/^(?!.*(.).*\1)[RIASEC]{1,3}$/'],
            'summary' => ['required', 'string', 'max:500'],
            'study_topics' => ['required', 'string', 'max:1000'],
            'supporting_subjects' => ['required', 'string', 'max:500'],
            'career_prospects' => ['required', 'string', 'max:1000'],
            'skills_needed' => ['required', 'string', 'max:1000'],
            'source_name' => ['required', 'string', 'max:150'],
            'source_url' => ['required', 'url:http,https', 'max:255'],
            'source_updated_at' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'riasec_codes.regex' => 'Kode minat RIASEC berisi 1 sampai 3 huruf berbeda dari R, I, A, S, E, C. Contoh: IRC.',
            'source_updated_at.before_or_equal' => 'Tanggal pembaruan sumber tidak boleh setelah hari ini.',
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $candidate = $slug;

        for ($number = 2; Career::query()->where('slug', $candidate)->exists(); $number++) {
            $candidate = "{$slug}-{$number}";
        }

        return $candidate;
    }
}
