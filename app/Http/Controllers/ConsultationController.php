<?php

namespace App\Http\Controllers;

use App\Exceptions\AssistantUnavailableException;
use App\Models\ChatMessage;
use App\Services\CareerAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    /**
     * How many earlier messages are sent to the model as conversation context.
     */
    private const HISTORY_LIMIT = 30;

    public function index(Request $request): View
    {
        return view('consultation.index', [
            'messages' => $request->user()->chatMessages()->oldest()->oldest('id')->get(),
        ]);
    }

    public function store(Request $request, CareerAssistant $assistant): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'message.required' => 'Tulis atau ucapkan pertanyaanmu terlebih dahulu.',
        ]);

        $user = $request->user();

        $history = $user->chatMessages()
            ->latest('id')
            ->limit(self::HISTORY_LIMIT)
            ->get(['role', 'content'])
            ->reverse()
            ->skipUntil(fn (ChatMessage $message): bool => $message->role === 'user')
            ->map(fn (ChatMessage $message): array => ['role' => $message->role, 'content' => $message->content])
            ->values()
            ->push(['role' => 'user', 'content' => $validated['message']])
            ->all();

        try {
            $answer = $assistant->reply($user, $history);
        } catch (AssistantUnavailableException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        }

        $user->chatMessages()->create(['role' => 'user', 'content' => $validated['message']]);
        $user->chatMessages()->create(['role' => 'assistant', 'content' => $answer]);

        return response()->json([
            'answer' => $answer,
            'html' => (string) Str::markdown($answer, ['html_input' => 'strip', 'allow_unsafe_links' => false]),
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->user()->chatMessages()->delete();

        return redirect()->route('consultation.index')->with('status', 'Riwayat percakapan dihapus.');
    }
}
