<?php

namespace Database\Factories;

use App\Models\ServicePlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServicePlan>
 */
class ServicePlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->counselor(),
            'school_name' => 'SMA Negeri 1 Bandung',
            'topic' => 'Mengenal jurusan kuliah',
            'service_type' => 'informasi',
            'class_level' => 'XII',
            'duration_minutes' => 45,
            'method' => 'Diskusi kelompok',
            'notes' => null,
            'content' => '# RPL',
        ];
    }
}
