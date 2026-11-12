<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database. Safe to run more than once.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'gurubk@matoa.test'],
            User::factory()->counselor()->raw(['name' => 'Ibu Guru BK', 'email' => 'gurubk@matoa.test']),
        );

        User::firstOrCreate(
            ['email' => 'gurubk2@matoa.test'],
            User::factory()->counselor()->raw(['name' => 'Bapak Guru BK', 'email' => 'gurubk2@matoa.test']),
        );

        User::firstOrCreate(
            ['email' => 'siswa@matoa.test'],
            User::factory()->raw(['name' => 'Siswa Demo', 'email' => 'siswa@matoa.test', 'class_name' => 'XII IPA 1']),
        );

        $this->call(CareerSeeder::class);
    }
}
