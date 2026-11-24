<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeminiAssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.ai.provider' => 'gemini',
            'services.gemini.key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-test-flash',
            'services.gemini.fallback_model' => 'gemini-3.1-flash-lite',
        ]);
    }

    public function test_chat_is_answered_by_gemini_with_history_and_system_prompt(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['role' => 'model', 'parts' => [
                        ['text' => 'menimbang...', 'thought' => true],
                        ['text' => 'Psikologi mempelajari perilaku manusia.'],
                    ]],
                    'finishReason' => 'STOP',
                ]],
            ]),
        ]);

        $student = User::factory()->create();
        ChatMessage::factory()->for($student)->create(['role' => 'user', 'content' => 'Halo']);
        ChatMessage::factory()->for($student)->create(['role' => 'assistant', 'content' => 'Halo juga!']);

        $this->actingAs($student)
            ->postJson('/konsultasi', ['message' => 'Apa itu Psikologi?'])
            ->assertOk()
            ->assertJsonPath('answer', 'Psikologi mempelajari perilaku manusia.');

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://generativelanguage.googleapis.com/v1beta/models/gemini-test-flash:generateContent'
                && $request->hasHeader('x-goog-api-key', 'test-gemini-key')
                && str_contains($request['systemInstruction']['parts'][0]['text'], 'Kamu adalah Nexa')
                && array_column($request['contents'], 'role') === ['user', 'model', 'user']
                && $request['contents'][2]['parts'][0]['text'] === 'Apa itu Psikologi?';
        });
    }

    public function test_rate_limit_from_gemini_is_reported_kindly(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([], 429)]);

        $this->actingAs(User::factory()->create())
            ->postJson('/konsultasi', ['message' => 'Halo'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Layanan AI sedang sibuk atau kuota habis. Coba lagi dalam satu menit.');
    }

    public function test_invalid_key_or_model_points_to_the_env_settings(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['error' => ['message' => 'API key not valid']], 400)]);

        $this->actingAs(User::factory()->create())
            ->postJson('/konsultasi', ['message' => 'Halo'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Layanan AI belum dikonfigurasi dengan benar (periksa GEMINI_API_KEY dan GEMINI_MODEL).');
    }

    public function test_blocked_answers_refer_the_student_to_the_counselor(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['promptFeedback' => ['blockReason' => 'SAFETY']])]);

        $this->actingAs(User::factory()->create())
            ->postJson('/konsultasi', ['message' => 'Halo'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Nexa tidak dapat menjawab pertanyaan ini. Silakan diskusikan langsung dengan guru BK.');
    }

    public function test_missing_gemini_key_is_reported_without_calling_the_api(): void
    {
        Http::fake();
        config(['services.gemini.key' => null]);

        $this->actingAs(User::factory()->create())
            ->postJson('/konsultasi', ['message' => 'Halo'])
            ->assertStatus(503)
            ->assertJsonPath('message', 'Layanan AI belum diaktifkan: isi GEMINI_API_KEY di file .env.');

        Http::assertNothingSent();
    }

    public function test_a_busy_main_model_falls_back_to_the_lighter_model(): void
    {
        Http::fakeSequence('generativelanguage.googleapis.com/*')
            ->push(['error' => ['message' => 'The model is overloaded.']], 503)
            ->push(['candidates' => [['content' => ['parts' => [['text' => 'Halo!']]], 'finishReason' => 'STOP']]]);

        $this->actingAs(User::factory()->create())
            ->postJson('/konsultasi', ['message' => 'Halo'])
            ->assertOk()
            ->assertJsonPath('answer', 'Halo!');

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), '/models/gemini-3.1-flash-lite:generateContent'));
    }
}
