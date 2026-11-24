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
     *
     * Careers are always seeded. Demo accounts (password "password") are only created outside
     * production; on a server, create guru BK accounts with `php artisan nexa:guru-baru`.
     * No factories are used here, so seeding also works in the production image (no Faker).
     */
    public function run(): void
    {
        $this->call(CareerSeeder::class);

        if (app()->isProduction()) {
            return;
        }

        foreach ([
            ['name' => 'Ibu Guru BK', 'email' => 'gurubk@matoa.test', 'role' => User::ROLE_COUNSELOR, 'class_name' => null],
            ['name' => 'Bapak Guru BK', 'email' => 'gurubk2@matoa.test', 'role' => User::ROLE_COUNSELOR, 'class_name' => null],
            ['name' => 'Siswa Demo', 'email' => 'siswa@matoa.test', 'role' => User::ROLE_STUDENT, 'class_name' => 'XII IPA 1'],
        ] as $account) {
            User::firstOrCreate(['email' => $account['email']], [...$account, 'password' => 'password']);
        }
    }
}
