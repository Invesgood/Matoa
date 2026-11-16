<?php

namespace Tests\Feature;

use App\Exceptions\AssistantUnavailableException;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\CareerAssistant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class ConsultationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_receives_an_ai_answer_and_the_exchange_is_saved(): void
    {
        $student = User::factory()->create();
        ChatMessage::factory()->for($student)->create(['role' => 'user', 'content' => 'Halo']);
        ChatMessage::factory()->for($student)->create(['role' => 'assistant', 'content' => 'Halo juga!']);

        $this->mock(CareerAssistant::class, function (MockInterface $mock) use ($student) {
            $mock->shouldReceive('reply')
                ->once()
                ->withArgs(function (User $user, array $history) use ($student): bool {
                    return $user->is($student)
                        && count($history) === 3
                        && $history[2] === ['role' => 'user', 'content' => 'Apa itu jurusan Psikologi?'];
                })
                ->andReturn('Psikologi mempelajari **perilaku** manusia.');
        });

        $this->actingAs($student)
            ->postJson('/konsultasi', ['message' => 'Apa itu jurusan Psikologi?'])
            ->assertOk()
            ->assertJsonPath('answer', 'Psikologi mempelajari **perilaku** manusia.')
            ->assertJsonPath('html', "<p>Psikologi mempelajari <strong>perilaku</strong> manusia.</p>\n");

        $this->assertSame(4, $student->chatMessages()->count());
    }

    public function test_unavailable_ai_returns_a_friendly_error_and_saves_nothing(): void
    {
        $this->mock(CareerAssistant::class, function (MockInterface $mock) {
            $mock->shouldReceive('reply')->andThrow(new AssistantUnavailableException('Layanan AI sedang sibuk.'));
        });

        $student = User::factory()->create();

        $this->actingAs($student)
            ->postJson('/konsultasi', ['message' => 'Halo'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Layanan AI sedang sibuk.');

        $this->assertSame(0, $student->chatMessages()->count());
    }

    public function test_missing_api_key_is_reported_without_calling_the_api(): void
    {
        config(['services.ai.provider' => 'anthropic', 'services.anthropic.key' => null]);

        $this->actingAs(User::factory()->create())
            ->postJson('/konsultasi', ['message' => 'Halo'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Layanan AI belum diaktifkan: isi ANTHROPIC_API_KEY di file .env.');
    }

    public function test_ai_markdown_is_rendered_without_raw_html(): void
    {
        $student = User::factory()->create();
        ChatMessage::factory()->for($student)->create(['role' => 'assistant', 'content' => 'Coba <script>alert(1)</script> ini']);

        $this->actingAs($student)
            ->get('/konsultasi')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Bicara');
    }

    public function test_student_can_clear_the_conversation(): void
    {
        $student = User::factory()->create();
        ChatMessage::factory()->for($student)->count(2)->create();

        $this->actingAs($student)->delete('/konsultasi')->assertRedirect('/konsultasi');

        $this->assertSame(0, $student->chatMessages()->count());
    }
}
