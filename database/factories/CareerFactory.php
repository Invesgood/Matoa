<?php

namespace Database\Factories;

use App\Models\Career;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Career>
 */
class CareerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'field' => fake()->randomElement(['Sains dan Teknologi', 'Kesehatan', 'Sosial dan Humaniora']),
            'riasec_codes' => fake()->randomElement(['IRC', 'SIA', 'AES', 'ECS']),
            'summary' => fake()->sentence(),
            'study_topics' => fake()->sentence(),
            'supporting_subjects' => 'Matematika, Bahasa Indonesia',
            'career_prospects' => fake()->sentence(),
            'skills_needed' => fake()->sentence(),
            'source_name' => 'PDDikti',
            'source_url' => 'https://pddikti.kemdiktisaintek.go.id/',
            'source_updated_at' => now()->toDateString(),
        ];
    }
}
