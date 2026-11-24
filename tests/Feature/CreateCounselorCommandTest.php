<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateCounselorCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_guru_bk_account(): void
    {
        $this->artisan('nexa:guru-baru', ['--name' => 'Ibu Rina', '--email' => 'rina@sekolah.sch.id'])
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'rahasia123')
            ->expectsQuestion('Ulangi kata sandi', 'rahasia123')
            ->assertSuccessful();

        $counselor = User::query()->where('email', 'rina@sekolah.sch.id')->sole();
        $this->assertTrue($counselor->isCounselor());
        $this->assertTrue(Hash::check('rahasia123', $counselor->password));
    }

    public function test_it_rejects_a_short_or_mismatched_password(): void
    {
        $this->artisan('nexa:guru-baru', ['--name' => 'Ibu Rina', '--email' => 'rina@sekolah.sch.id'])
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'pendek')
            ->expectsQuestion('Ulangi kata sandi', 'beda')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'rina@sekolah.sch.id']);
    }

    public function test_production_seeding_adds_careers_but_no_demo_accounts(): void
    {
        $this->app['env'] = 'production';

        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseHas('careers', ['slug' => 'farmasi']);
    }
}
