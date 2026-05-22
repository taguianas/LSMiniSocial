<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use GuzzleHttp\Client;
use Throwable;

class AiController extends BaseController
{
    public function improve()
    {
        $text = trim((string) ($this->request->getPost('text') ?? $this->jsonInput('text')));

        if ($text === '') {
            return $this->response->setStatusCode(422)->setJSON(['error' => lang('App.contentRequired')]);
        }

        $improved = $this->requestExternalAi($text) ?? $this->fallbackImprove($text);

        return $this->response->setJSON([
            'original' => $text,
            'improved' => $improved,
        ]);
    }

    private function requestExternalAi(string $text): ?string
    {
        $endpoint = env('AI_API_URL');
        $apiKey = env('AI_API_KEY');

        if ($endpoint === null || $endpoint === '') {
            return null;
        }

        try {
            $client = new Client(['timeout' => 12]);
            $isGemini = str_contains($endpoint, 'generativelanguage.googleapis.com');
            $response = $client->post($endpoint, [
                'headers' => array_filter([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'x-goog-api-key' => $isGemini ? $apiKey : null,
                    'Authorization' => (! $isGemini && $apiKey) ? 'Bearer ' . $apiKey : null,
                ]),
                'json' => $isGemini ? $this->geminiPayload($text) : [
                    'text' => $text,
                    'instruction' => 'Improve this short social post while keeping the author meaning.',
                ],
            ]);

            $body = json_decode((string) $response->getBody(), true);

            if (is_array($body)) {
                return $this->extractGeminiText($body) ?? $body['improved'] ?? $body['text'] ?? $body['content'] ?? null;
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    private function geminiPayload(string $text): array
    {
        return [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => 'Improve this short social post. Keep the author meaning, keep it natural, and return only the improved post text: ' . $text,
                        ],
                    ],
                ],
            ],
        ];
    }

    private function extractGeminiText(array $body): ?string
    {
        return $body['candidates'][0]['content']['parts'][0]['text'] ?? null;
    }

    private function fallbackImprove(string $text): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        $clean = ucfirst($clean);

        return rtrim($clean, '.!?') . '.';
    }

    private function jsonInput(string $key): mixed
    {
        $json = $this->request->getJSON(true);

        return is_array($json) ? ($json[$key] ?? null) : null;
    }
}
