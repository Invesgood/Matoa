<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->counselor()->create([
            'name' => 'Ibu Guru BK',
            'email' => 'gurubk@caris.test',
        ]);

        User::factory()->create([
            'name' => 'Siswa Demo',
            'email' => 'siswa@caris.test',
            'class_name' => 'XII IPA 1',
        ]);

        $this->call(CareerSeeder::class);
    }
}
