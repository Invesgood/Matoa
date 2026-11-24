<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_pages_show_an_indonesian_error_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Ke halaman utama');
    }

    public function test_pages_for_another_role_show_an_indonesian_error_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/laporan')
            ->assertForbidden()
            ->assertSee('Halaman ini bukan untukmu');
    }

    public function test_validation_messages_are_in_indonesian(): void
    {
        $this->from('/daftar')
            ->post('/daftar', ['name' => '', 'email' => 'bukan-email', 'password' => 'a', 'password_confirmation' => 'b'])
            ->assertSessionHasErrors([
                'name' => 'Nama wajib diisi.',
                'email' => 'Email harus berupa alamat email yang benar, contoh: nama@gmail.com.',
            ]);
    }
}
