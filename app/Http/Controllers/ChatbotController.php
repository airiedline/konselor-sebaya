<?php

namespace App\Http\Controllers;

use App\Services\OpenRouterService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function __invoke(Request $request, OpenRouterService $ai)
    {
        $data = $request->validate([
            'messages' => 'required|array|min:1|max:12',
            'messages.*.role' => 'required|in:user,assistant',
            'messages.*.content' => 'required|string|max:1000',
        ]);

        $messages = array_values(array_map(
            fn ($m) => ['role' => $m['role'], 'content' => $m['content']],
            $data['messages']
        ));

        if (end($messages)['role'] !== 'user') {
            return response()->json(['message' => 'Pesan terakhir harus dari pengguna.'], 422);
        }

        $urgent = $this->detectCrisis($messages);
        $reply = $ai->chat($messages);   // null jika AI gagal / kuota habis

        return response()->json([
            'reply' => Str::limit($reply ?? config('counseling.chatbot_fallback'), 1500, '…'),
            'fallback' => $reply === null,
            'urgent' => $urgent,
            'emergency' => $urgent ? config('counseling.emergency_text') : null,
        ]);
    }

    private function detectCrisis(array $messages): bool
    {
        $recent = collect($messages)->where('role', 'user')->take(-3)->pluck('content')->implode(' ');
        $text = Str::lower($recent);

        foreach (config('counseling.chatbot_crisis_keywords', []) as $kw) {
            if (str_contains($text, Str::lower($kw))) {
                return true;
            }
        }
        return false;
    }
}