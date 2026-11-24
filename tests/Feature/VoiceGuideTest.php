<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoiceGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_the_voice_mode_button_and_guide_pop_up(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Aktifkan mode suara')
            ->assertSee('data-voice-guide-dialog', false)
            ->assertSee('data-register-url="'.route('register').'"', false);
    }

    public function test_signed_in_pages_have_no_guide_pop_up_but_number_keys(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dasbor')
            ->assertDontSee('data-voice-guide-dialog', false)
            ->assertSee('data-voice-key="1"', false)
            ->assertSee('Tekan 1 untuk asesmen minat bakat');
    }

    public function test_voice_guided_registration_returns_json_and_remembers_the_student(): void
    {
        $response = $this->postJson('/daftar', [
            'name' => 'Rani',
            'email' => 'rani@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'remember' => '1',
        ]);

        $response->assertOk()
            ->assertJson(['redirect' => route('dashboard'), 'name' => 'Rani', 'role' => User::ROLE_STUDENT]);

        $this->assertAuthenticated();
        $this->assertNotNull(User::firstWhere('email', 'rani@example.com')->remember_token);
    }

    public function test_voice_guided_registration_reports_a_taken_email(): void
    {
        User::factory()->create(['email' => 'rani@example.com']);

        $this->postJson('/daftar', [
            'name' => 'Rani',
            'email' => 'rani@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])
            ->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'Email ini sudah terdaftar. Gunakan email lain atau pilih masuk.');
    }

    public function test_voice_guided_login_returns_json(): void
    {
        $user = User::factory()->counselor()->create(['name' => 'Ibu Rina']);

        $this->postJson('/masuk', ['email' => $user->email, 'password' => 'password', 'remember' => '0'])
            ->assertOk()
            ->assertJson(['redirect' => route('dashboard'), 'name' => 'Ibu Rina', 'role' => User::ROLE_COUNSELOR]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_voice_guided_login_with_wrong_password_returns_a_spoken_error(): void
    {
        $user = User::factory()->create();

        $this->postJson('/masuk', ['email' => $user->email, 'password' => 'salah'])
            ->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'Email atau kata sandi tidak cocok.');

        $this->assertGuest();
    }

    public function test_counselor_dashboard_guide_lists_their_menu(): void
    {
        $this->actingAs(User::factory()->counselor()->create())
            ->get('/dasbor')
            ->assertSee('Tekan 3 untuk penyusunan RPL')
            ->assertSee('data-voice-key="3"', false);
    }

    public function test_landing_page_offers_a_chat_demo_that_leads_guests_to_sign_up(): void
    {
        $this->get('/')
            ->assertSee('data-demo-question', false)
            ->assertSee('Mau tanya sendiri? Daftar gratis');
    }

    public function test_signed_in_pages_include_the_phone_speak_button(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dasbor')
            ->assertSee('data-voice-fab', false);

        auth()->logout();

        $this->get('/')->assertDontSee('data-voice-fab', false);
    }

    public function test_counselor_dashboard_counts_only_their_completed_referrals(): void
    {
        $counselor = User::factory()->counselor()->create();
        Referral::factory()->count(2)->for($counselor, 'counselor')->create(['status' => 'selesai']);
        Referral::factory()->for($counselor, 'counselor')->create(['status' => 'menunggu']);
        Referral::factory()->create(['status' => 'selesai']);

        $this->actingAs($counselor)
            ->get('/dasbor')
            ->assertSee('Rujukan selesai')
            ->assertViewHas('completedCount', 2)
            ->assertSee('2 rujukan sudah selesai');
    }

    public function test_assessment_pages_explain_how_to_start_and_hear_results(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)->get('/asesmen')
            ->assertSee('Tekan Enter untuk mulai asesmen.')
            ->assertSee('data-voice-focus', false);

        $assessment = Assessment::factory()->for($student)->create(['top_codes' => 'SAI']);

        $this->get('/asesmen')
            ->assertSee('tekan 8 untuk membuka hasil terakhir')
            ->assertSee('data-voice-key="8"', false);

        $this->get("/asesmen/{$assessment->id}")
            ->assertSee('Tiga minat terkuatmu adalah Sosial (membantu &amp; mengajar)', false);
    }
}
