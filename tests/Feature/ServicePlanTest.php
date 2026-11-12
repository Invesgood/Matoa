<?php

namespace Tests\Feature;

use App\Exceptions\AssistantUnavailableException;
use App\Models\ServicePlan;
use App\Models\User;
use App\Services\CareerAssistant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class ServicePlanTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validInput(): array
    {
        return [
            'topic' => 'Mengenal jurusan kuliah',
            'service_type' => 'informasi',
            'class_level' => 'Fase F, kelas XII',
            'duration_minutes' => 45,
            'method' => 'Diskusi kelompok',
        ];
    }

    public function test_counselor_can_generate_a_draft_rpl(): void
    {
        $this->mock(CareerAssistant::class, function (MockInterface $mock) {
            $mock->shouldReceive('draftServicePlan')->once()->andReturn("# RPL Bidang Karier\n\n## Tujuan Layanan");
        });

        $counselor = User::factory()->counselor()->create();

        $response = $this->actingAs($counselor)->post('/rpl', $this->validInput());

        $plan = $counselor->servicePlans()->sole();
        $response->assertRedirect(route('service-plans.show', $plan));

        $this->get(route('service-plans.show', $plan))->assertOk()->assertSee('<h2>Tujuan Layanan</h2>', false);
    }

    public function test_ai_failure_keeps_the_form_input(): void
    {
        $this->mock(CareerAssistant::class, function (MockInterface $mock) {
            $mock->shouldReceive('draftServicePlan')->andThrow(new AssistantUnavailableException('Layanan AI sedang sibuk.'));
        });

        $this->actingAs(User::factory()->counselor()->create())
            ->from('/rpl/buat')
            ->post('/rpl', $this->validInput())
            ->assertRedirect('/rpl/buat')
            ->assertSessionHasErrors('ai')
            ->assertSessionHasInput('topic', 'Mengenal jurusan kuliah');

        $this->assertDatabaseCount('service_plans', 0);
    }

    public function test_counselor_can_edit_their_rpl(): void
    {
        $plan = ServicePlan::factory()->create();

        $this->actingAs($plan->user)
            ->put("/rpl/{$plan->id}", ['topic' => 'Topik baru', 'content' => '# Isi baru'])
            ->assertRedirect(route('service-plans.show', $plan));

        $this->assertSame('# Isi baru', $plan->fresh()->content);
    }

    public function test_rpl_is_private_to_its_author_and_closed_to_students(): void
    {
        $plan = ServicePlan::factory()->create();

        $this->actingAs(User::factory()->counselor()->create())->get("/rpl/{$plan->id}")->assertNotFound();
        $this->actingAs(User::factory()->create())->get('/rpl')->assertForbidden();
    }

    public function test_rpl_form_and_editor_render(): void
    {
        $plan = ServicePlan::factory()->create();

        $this->actingAs($plan->user)->get('/rpl/buat')->assertOk()->assertSee('Komponen layanan');
        $this->get("/rpl/{$plan->id}/ubah")->assertOk()->assertSee('Isi RPL');
    }
}
