<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'admin.access:blogs.manage'])
    ->post('/admin/plugins/ai-writer-gemini/generate', function (Request $request) {
        $data = $request->validate([
            'topic' => ['required', 'string', 'max:200'],
            'tone' => ['nullable', 'string', 'max:60'],
        ]);

        $apiKey = (string) (config_db('gemini_api_key') ?: env('GEMINI_API_KEY', ''));
        $model = (string) plugin_option('ai-writer-gemini', 'model', 'gemini-2.5-flash');
        $tone = $data['tone'] ?: (string) plugin_option('ai-writer-gemini', 'default_tone', 'informatif-profesional');

        if ($apiKey === '') {
            return response()->json([
                'ok' => false,
                'message' => 'API Key Gemini belum diatur. Isi gemini_api_key di Pengaturan Situs terlebih dahulu.',
            ], 422);
        }

        $prompt = "Tuliskan draf artikel blog berbahasa Indonesia dengan gaya {$tone} mengenai topik: \"{$data['topic']}\". "
            ."Balas dalam format JSON murni dengan field: title, preview_content, description, keywords, content (HTML bersih memakai h2, h3, p, ul, li).";

        try {
            $resp = Http::timeout(45)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                [
                    'contents' => [['parts' => [['text' => $prompt]]]],
                    'generationConfig' => ['responseMimeType' => 'application/json'],
                ]
            );

            if (! $resp->successful()) {
                return response()->json(['ok' => false, 'message' => 'Permintaan ke Gemini API gagal (HTTP '.$resp->status().').'], 502);
            }

            $text = (string) data_get($resp->json(), 'candidates.0.content.parts.0.text', '');
            $parsed = json_decode($text, true);

            if (! is_array($parsed)) {
                return response()->json(['ok' => false, 'message' => 'Respons Gemini tidak berbentuk JSON valid.'], 502);
            }

            return response()->json(['ok' => true, 'data' => $parsed]);
        } catch (Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'Gagal menghubungi Gemini API: '.$e->getMessage()], 502);
        }
    })
    ->name('plugin.ai-writer.generate');
