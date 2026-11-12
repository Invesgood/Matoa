<?php

namespace Tests\Unit;

use App\Support\RiasecAssessment;
use PHPUnit\Framework\TestCase;

class RiasecAssessmentTest extends TestCase
{
    public function test_each_type_has_the_same_number_of_statements(): void
    {
        $counts = array_count_values(array_column(RiasecAssessment::QUESTIONS, 'type'));

        $this->assertSame(['R', 'I', 'A', 'S', 'E', 'C'], array_keys(RiasecAssessment::TYPES));
        $this->assertSame([5], array_values(array_unique($counts)));
        $this->assertSame(10, RiasecAssessment::maxScorePerType());
    }

    public function test_top_codes_are_ordered_by_score_with_ties_in_riasec_order(): void
    {
        $scores = ['R' => 3, 'I' => 7, 'A' => 7, 'S' => 9, 'E' => 1, 'C' => 7];

        $this->assertSame('SIA', RiasecAssessment::topCodes($scores));
    }
}
