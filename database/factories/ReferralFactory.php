<?php

namespace Database\Factories;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Referral>
 */
class ReferralFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => User::factory(),
            'counselor_id' => User::factory()->counselor(),
            'source' => 'manual',
            'topic' => 'Bingung memilih jurusan',
            'message' => fake()->sentence(),
            'status' => 'menunggu',
        ];
    }
}
