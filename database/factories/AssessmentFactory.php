<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assessment>
 */
class AssessmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'answers' => array_fill_keys(range(1, 30), 1),
            'scores' => ['R' => 5, 'I' => 5, 'A' => 5, 'S' => 5, 'E' => 5, 'C' => 5],
            'top_codes' => 'RIA',
        ];
    }
}
