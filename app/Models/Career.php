<?php

namespace App\Models;

use Database\Factories\CareerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'slug', 'field', 'riasec_codes', 'summary', 'study_topics', 'supporting_subjects',
    'career_prospects', 'skills_needed', 'source_name', 'source_url', 'source_updated_at',
])]
class Career extends Model
{
    /** @use HasFactory<CareerFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source_updated_at' => 'date',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Interest codes shared between this career and the given RIASEC codes, in the career's order.
     *
     * @return list<string>
     */
    public function sharedCodesWith(?string $codes): array
    {
        if ($codes === null || $codes === '') {
            return [];
        }

        return array_values(array_intersect(str_split($this->riasec_codes), str_split($codes)));
    }

    /**
     * How well this career's interest profile matches a student's RIASEC scores.
     *
     * Each of the career's codes contributes the student's score for that code, weighted by its
     * position in the career profile (first code 3x, second 2x, third 1x). Used only to order
     * suggestions; it is not shown as a score or an absolute ranking.
     *
     * @param  array<string, int>  $scores
     */
    public function relevanceTo(array $scores): int
    {
        $relevance = 0;

        foreach (str_split($this->riasec_codes) as $position => $code) {
            $relevance += max(0, 3 - $position) * ($scores[$code] ?? 0);
        }

        return $relevance;
    }
}
