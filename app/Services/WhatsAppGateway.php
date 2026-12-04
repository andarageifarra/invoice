<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppGateway
{
    public function isConfigured(): bool
    {
        return trim((string) config('services.whatsapp.token', '')) !== '';
    }

    public function driver(): string
    {
        return strtolower(trim((string) config('services.whatsapp.driver', 'fonnte')));
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function sendDocument(string $phone, string $caption, string $filename, string $pdfContent): array
    {
        $token = trim((string) config('services.whatsapp.token', ''));

        if ($token === '') {
            return [
                'ok' => false,
                'message' => 'WHATSAPP_TOKEN belum diatur di file .env.',
            ];
        }

        $driver = $this->driver();
        $endpoint = trim((string) config('services.whatsapp.endpoint', ''));

        try {
            if ($driver === 'wablas') {
                $url = $endpoint !== '' ? $endpoint : 'https://pati.wablas.com/api/v2/send-document';
                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])->timeout(30)->attach('file', $pdfContent, $filename)->post($url, [
                    'phone' => $phone,
                    'caption' => $caption,
                ]);
            } else {
                $url = $endpoint !== '' ? $endpoint : 'https://api.fonnte.com/send';
                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])->timeout(30)->attach('file', $pdfContent, $filename)->post($url, [
                    'target' => $phone,
                    'message' => $caption,
                    'filename' => $filename,
                ]);
            }

            if ($response->successful()) {
                $json = $response->json();

                if (is_array($json) && array_key_exists('status', $json) && $json['status'] === false) {
                    return [
                        'ok' => false,
                        'message' => (string) ($json['reason'] ?? $json['message'] ?? 'Gateway menolak pengiriman.'),
                    ];
                }

                return [
                    'ok' => true,
                    'message' => 'Terkirim.',
                ];
            }

            return [
                'ok' => false,
                'message' => "HTTP {$response->status()}: ".substr($response->body(), 0, 150),
            ];
        } catch (\Throwable $exception) {
            return [
                'ok' => false,
                'message' => $exception->getMessage(),
            ];
        }
    }
}
