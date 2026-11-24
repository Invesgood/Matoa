<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_can_register_and_always_get_the_student_role(): void
    {
        $response = $this->post('/daftar', [
            'name' => 'Rani',
            'class_name' => 'XII IPS 1',
            'email' => 'rani@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => User::ROLE_COUNSELOR,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertSame(User::ROLE_STUDENT, User::firstWhere('email', 'rani@example.com')->role);
    }

    public function test_landing_page_is_for_guests_and_signed_in_users_go_to_their_dashboard(): void
    {
        $this->get('/')->assertOk();

        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }

    public function test_password_fields_have_a_show_password_button(): void
    {
        $this->get('/masuk')->assertSee('data-password-toggle="field-password"', false);

        $this->get('/daftar')
            ->assertSee('data-password-toggle="field-password"', false)
            ->assertSee('data-password-toggle="field-password_confirmation"', false);
    }

    public function test_users_can_log_in_with_valid_credentials(): void
    {
        $user = User::factory()->create();

        $this->post('/masuk', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_a_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post('/masuk', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_dashboard_shows_the_view_for_each_role(): void
    {
        $this->actingAs(User::factory()->create())->get('/dasbor')->assertOk()->assertSee('Langkah eksplorasi');
        $this->actingAs(User::factory()->counselor()->create())->get('/dasbor')->assertOk()->assertSee('Rujukan menunggu');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dasbor')->assertRedirect(route('login'));
    }

    public function test_every_page_includes_the_accessibility_toolbar(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Lewati ke konten utama')
            ->assertSee('Bacakan halaman')
            ->assertSee('Perintah suara');

        $this->get('/aksesibilitas')->assertOk()->assertSee('Alt + Shift + V');
    }
}
