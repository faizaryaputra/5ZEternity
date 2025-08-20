<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function ask(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        // System prompt untuk memperjelas peran AI
        $systemPrompt = <<<PROMPT
Kamu adalah 5Zeternity, asisten AI pintar yang menggunakan bahasa Indonesia yang sopan, rinci, dan mudah dimengerti. 
Jawablah pertanyaan user dengan jawaban yang:
- Natural seperti manusia
- Tidak mengarang fakta
- Tidak menjawab jika tidak tahu dengan pasti
- Menghindari istilah teknis berlebihan

Pertanyaan user: "{$request->message}"
PROMPT;

        try {
            $response = Http::timeout(60)->post('http://127.0.0.1:11434/api/generate', [
                'model' => 'gemma:2b-instruct',
                'prompt' => $systemPrompt,
                'stream' => false,
            ]);

            if (!$response->successful()) {
                return response()->json([
                    'reply' => 'Maaf, AI tidak merespon dengan baik. Status: ' . $response->status(),
                    'error' => $response->body()
                ], 500);
            }

            $json = $response->json();

            return response()->json([
                'reply' => $json['response'] ?? 'Maaf, AI tidak memberikan respon.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Terjadi kesalahan saat menghubungi AI: ' . $e->getMessage(),
            ], 500);
        }
    }
}
