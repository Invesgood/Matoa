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
}
