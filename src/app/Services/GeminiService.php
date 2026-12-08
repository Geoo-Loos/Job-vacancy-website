<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GeminiService
{
    public function generateSatiricalJobBot(): array
    {
        $model = config('services.gemini.model', 'gemini-2.5-flash');
        $apiKey = config('services.gemini.key');

        $prompt = <<<PROMPT
        Crie uma vaga de emprego satírica e engraçada para um portal fictício chamado VagaFantasma, junto com o perfil do recrutador/bot responsável.
        Retorne APENAS um JSON válido com esta estrutura exata:
        {
          "employer": {
            "name": "Nome satírico da empresa",
            "industry": "Setor fictício"
          },
          "bot": {
            "name": "Nome engraçado do recrutador ou top voice",
            "role": "Cargo pomposo no LinkedIn",
            "persona": "recruiter",
            "bio": "Bio curta cheia de clichês corporativos"
          },
          "job": {
            "title": "Título absurdo da vaga",
            "location": "Ex: Híbrido (100% Presencial) ou Remoto (Mora na Empresa)",
            "level": "Ex: Júnior com 10 anos de exp.",
            "salary": "Ex: Salário: A Combinar (Mínimo)",
            "description": "Descrição engraçada e irônica de 2 parágrafos",
            "tags": ["Tag 1", "Tag 2", "Tag 3"],
            "benefits": ["Benefício irônico 1", "Benefício irônico 2"]
          }
        }
        PROMPT;

        $response = Http::timeout(45)
            ->retry(2, 500)
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                        'temperature' => 0.9,
                    ],
                ]
            );

        $response->throw();

        $jsonText = data_get($response->json(), 'candidates.0.content.parts.0.text', '{}');

        return json_decode($jsonText, true, 512, JSON_THROW_ON_ERROR);
    }

    public function generateAndStoreImage(string $prompt, string $folder = 'logos'): ?string
    {
        $model = config('services.gemini.image_model');
        $apiKey = config('services.gemini.key');

        if (! $model || ! $apiKey) {
            return null;
        }

        $response = Http::timeout(60)
            ->retry(2, 1000)
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                    'generationConfig' => [
                        'responseModalities' => ['IMAGE'],
                    ],
                ]
            );

        if ($response->failed()) {
            Log::warning('Falha ao gerar imagem no Gemini', [
                'model' => $model,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        }

        $parts = data_get($response->json(), 'candidates.0.content.parts', []);
        $inlineData = null;

        foreach ($parts as $part) {
            if (! empty($part['inlineData']['data'])) {
                $inlineData = $part['inlineData'];
                break;
            }
        }

        if (! $inlineData) {
            return null;
        }

        $mimeType = $inlineData['mimeType'] ?? 'image/png';
        $extension = match ($mimeType) {
            'image/jpeg', 'image/jpg' => 'jpg',
            'image/webp' => 'webp',
            default => 'png',
        };

        $cleanFolder = trim($folder, '/');
        $path = "{$cleanFolder}/" . Str::ulid() . ".{$extension}";

        Storage::disk('public')->put($path, base64_decode($inlineData['data']));

        return $path;
    }
}
