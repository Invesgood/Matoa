<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CareerAssistant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // The messages say how many seconds are left, so keep the clock still.
        $this->freezeTime();
    }

    public function test_login_is_limited_per_email_with_an_indonesian_message(): void
    {
        $user = User::factory()->create(['email' => 'rani@example.com']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/masuk', ['email' => 'rani@example.com', 'password' => 'salah-terus']);
        }

        $this->from('/masuk')
            ->post('/masuk', ['email' => 'rani@example.com', 'password' => 'password'])
            ->assertRedirect('/masuk')
            ->assertSessionHasErrors(['email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam 60 detik.']);

        $this->assertGuest();

        // Another student on the same school network can still sign in.
        $classmate = User::factory()->create();

        $this->post('/masuk', ['email' => $classmate->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($classmate);
        $this->assertNotSame($user->id, $classmate->id);
    }

    public function test_voice_guided_login_gets_a_json_429_with_the_message(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/masuk', ['email' => 'rani@example.com', 'password' => 'salah-terus']);
        }

        $this->postJson('/masuk', ['email' => 'rani@example.com', 'password' => 'salah-terus'])
            ->assertStatus(429)
            ->assertJsonPath('message', 'Terlalu banyak percobaan masuk. Coba lagi dalam 60 detik.');
    }

    public function test_registration_is_limited_per_network(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/daftar', ['name' => 'Siswa', 'email' => "siswa{$attempt}@example.com", 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123']);
            auth()->logout();
        }

        $this->from('/daftar')
            ->post('/daftar', ['name' => 'Siswa', 'email' => 'siswa-baru@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertSessionHasErrors(['email' => 'Terlalu banyak pendaftaran dari jaringan ini. Coba lagi dalam 60 detik.']);

        $this->assertDatabaseMissing('users', ['email' => 'siswa-baru@example.com']);
    }

    public function test_chat_is_limited_per_student_with_a_clear_message(): void
    {
        $this->mock(CareerAssistant::class, function (MockInterface $mock) {
            $mock->shouldReceive('reply')->times(20)->andReturn('Jawaban.');
        });

        $student = User::factory()->create();

        for ($question = 0; $question < 20; $question++) {
            $this->actingAs($student)->postJson('/konsultasi', ['message' => 'Halo'])->assertOk();
        }

        $this->postJson('/konsultasi', ['message' => 'Halo'])
            ->assertStatus(429)
            ->assertJsonPath('message', 'Kamu mengirim terlalu banyak pertanyaan. Tunggu 60 detik, lalu coba lagi.');
    }
}
