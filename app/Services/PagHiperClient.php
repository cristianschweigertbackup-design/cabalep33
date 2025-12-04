<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PagHiperClient
{
    private string $apiKey;
    private string $token;
    private bool $sandbox;
    private int $timeout;

    private const BASE_URL = 'https://api.paghiper.com';
    private const PIX_BASE_URL = 'https://pix.paghiper.com';

    public function __construct(?string $apiKey = null, ?string $token = null, ?bool $sandbox = null, ?int $timeout = null)
    {
        $this->apiKey = $apiKey ?? (string) config('paghiper.api_key');
        $this->token = $token ?? (string) config('paghiper.token');
        $this->sandbox = $sandbox ?? (bool) config('paghiper.sandbox', false);
        $this->timeout = $timeout ?? (int) config('paghiper.timeout', 15);
    }

    public function createBoleto(array $data): array
    {
        return $this->post(self::BASE_URL . '/transaction/create/', $data);
    }

    public function createPix(array $data): array
    {
        return $this->post(self::PIX_BASE_URL . '/invoice/create/', $data);
    }

    public function notificationDetails(string $notificationId, ?string $transactionId = null, ?string $orderId = null): array
    {
        $payload = [
            'notification_id' => $notificationId,
        ];

        if ($transactionId) {
            $payload['transaction_id'] = $transactionId;
        }

        if ($orderId) {
            $payload['order_id'] = $orderId;
        }

        return $this->post(self::PIX_BASE_URL . '/invoice/notification/', $payload);
    }

    public function transactionDetails(string $transactionId, ?string $orderId = null): array
    {
        $payload = [
            'transaction_id' => $transactionId,
        ];

        if ($orderId) {
            $payload['order_id'] = $orderId;
        }

        return $this->post(self::BASE_URL . '/transaction/status/', $payload);
    }

    private function post(string $url, array $payload): array
    {
        if (empty($this->apiKey) || empty($this->token)) {
            throw new RuntimeException('Credenciais da PagHiper não configuradas.');
        }

        $body = array_merge([
            'apiKey' => $this->apiKey,
            'token' => $this->token,
            'sandbox' => $this->sandbox ? 'true' : 'false',
        ], $payload);

        $response = Http::timeout($this->timeout)
            ->asJson()
            ->post($url, $body);

        if (!$response->successful()) {
            Log::error('PagHiper HTTP error', [
                'url' => $url,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new RuntimeException('Falha ao comunicar com PagHiper.');
        }

        $data = $response->json();

        if (!is_array($data)) {
            throw new RuntimeException('Resposta inesperada da PagHiper.');
        }

        $status = Arr::get($data, 'result') ?: Arr::get($data, 'status');
        if ($status && !in_array(strtolower($status), ['success', 'created', 'completed', 'pending', 'processing'])) {
            Log::warning('PagHiper response flagged', ['response' => $data]);
        }

        return $data;
    }
}
