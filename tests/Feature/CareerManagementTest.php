<?php

namespace Tests\Feature;

use App\Models\Career;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareerManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function validInput(): array
    {
        return [
            'name' => 'Ilmu Gizi',
            'field' => 'Kesehatan',
            'riasec_codes' => 'isr',
            'summary' => 'Mempelajari makanan, zat gizi, dan pengaruhnya pada kesehatan.',
            'study_topics' => 'Biokimia gizi, dietetika, gizi masyarakat.',
            'supporting_subjects' => 'Biologi, Kimia.',
            'career_prospects' => 'Ahli gizi rumah sakit, konsultan gizi, peneliti pangan.',
            'skills_needed' => 'Ketelitian, komunikasi, empati.',
            'source_name' => 'PDDikti Kemdiktisaintek',
            'source_url' => 'https://pddikti.kemdiktisaintek.go.id/',
            'source_updated_at' => now()->toDateString(),
        ];
    }

    public function test_counselor_can_add_a_career_that_students_then_see(): void
    {
        $counselor = User::factory()->counselor()->create();

        $this->actingAs($counselor)->get('/karier/buat')->assertOk()->assertSee('Tambah jurusan');

        $response = $this->post('/karier', $this->validInput());

        $career = Career::query()->where('name', 'Ilmu Gizi')->sole();
        $response->assertRedirect(route('careers.show', $career));
        $this->assertSame('ilmu-gizi', $career->slug);
        $this->assertSame('ISR', $career->riasec_codes);

        $this->actingAs(User::factory()->create())
            ->get(route('careers.show', $career))
            ->assertOk()
            ->assertSee('Ilmu Gizi')
            ->assertDontSee('Sunting');
    }

    public function test_counselor_can_update_the_source_date_without_changing_the_address(): void
    {
        $career = Career::factory()->create(['name' => 'Farmasi', 'slug' => 'farmasi', 'source_updated_at' => '2025-01-10']);

        $this->actingAs(User::factory()->counselor()->create())
            ->put(route('careers.update', $career), [...$this->validInput(), 'name' => 'Farmasi Klinis', 'source_updated_at' => '2026-11-20'])
            ->assertRedirect('/karier/farmasi');

        $career->refresh();
        $this->assertSame('Farmasi Klinis', $career->name);
        $this->assertSame('2026-11-20', $career->source_updated_at->toDateString());
        $this->assertSame('farmasi', $career->slug);
    }

    public function test_career_input_is_checked(): void
    {
        $this->actingAs(User::factory()->counselor()->create())
            ->post('/karier', [...$this->validInput(), 'riasec_codes' => 'XYZ', 'source_url' => 'bukan-tautan', 'source_updated_at' => now()->addDay()->toDateString()])
            ->assertSessionHasErrors(['riasec_codes', 'source_url', 'source_updated_at']);

        $this->assertDatabaseMissing('careers', ['name' => 'Ilmu Gizi']);
    }

    public function test_counselor_can_delete_a_career(): void
    {
        $career = Career::factory()->create();

        $this->actingAs(User::factory()->counselor()->create())
            ->delete(route('careers.destroy', $career))
            ->assertRedirect(route('careers.index'));

        $this->assertModelMissing($career);
    }

    public function test_students_cannot_manage_careers(): void
    {
        $career = Career::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get('/karier/buat')->assertForbidden();
        $this->post('/karier', $this->validInput())->assertForbidden();
        $this->get(route('careers.edit', $career))->assertForbidden();
        $this->put(route('careers.update', $career), $this->validInput())->assertForbidden();
        $this->delete(route('careers.destroy', $career))->assertForbidden();
    }
}
