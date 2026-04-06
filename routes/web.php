<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/tutorial', function () {
    return view('tutorial');
})->name('tutorial');

Route::get('/chatbot', function () {
    return view('chatbot');
})->name('chatbot');

Route::get('/chatbot/ask', function (Request $request) {
    $question = trim((string) $request->query('pertanyaan', ''));

    if ($question === '') {
        return response()->json([
            'message' => 'Pertanyaan tidak boleh kosong.',
        ], 422);
    }

    $backendUrl = rtrim((string) config('services.chatbot_backend.url'), '/');
    $endpoint = $backendUrl.'/ask';

    try {
        $response = Http::acceptJson()
            ->timeout(180)
            ->get($endpoint, ['pertanyaan' => $question]);

        if (! $response->ok()) {
            return response()->json([
                'message' => 'Backend chatbot tidak merespons dengan benar.',
                'status' => $response->status(),
            ], 502);
        }

        $data = $response->json();

        return response()->json([
            'pertanyaan' => $data['pertanyaan'] ?? $question,
            'jawaban' => $data['jawaban'] ?? 'Maaf, jawaban tidak tersedia.',
            'sumber' => is_array($data['sumber'] ?? null) ? $data['sumber'] : [],
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'message' => 'Gagal terhubung ke backend chatbot.',
            'error' => config('app.debug') ? $e->getMessage() : null,
        ], 500);
    }
})->name('chatbot.ask');
