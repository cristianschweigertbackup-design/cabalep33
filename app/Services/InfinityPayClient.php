<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class InfinityPayClient
{
    public function __construct(
        private ?string $baseUrl = null,
        private ?string $handle = null,
        private ?int $timeout = null
    ) {
        $config = config('infinitypay');
        $this->baseUrl = rtrim($baseUrl ?? ($config['base_url'] ?? ''), '/');
        $this->handle = $handle ?? $config['handle'] ?? null;
        $this->timeout = $timeout ?? (int) ($config['timeout'] ?? 15);
    }

    public function createCheckoutLink(array $payload): array
    {
        if (empty($this->baseUrl)) {
            throw new RuntimeException('Infinity Pay base URL não configurada.');
        }
        if ($this->handle) {
            $payload['handle'] = $payload['handle'] ?? $this->handle;
        }
        if (empty($payload['handle'])) {
            throw new RuntimeException('Handle (InfiniteTag) não configurado.');
        }

        $url = $this->baseUrl . '/invoices/public/checkout/links';

        $response = Http::timeout($this->timeout)
            ->asJson()
            ->post($url, $payload);

        if (!$response->successful()) {
            Log::error('Infinity Pay link error', [
                'url' => $url,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new RuntimeException('Falha ao gerar link na Infinity Pay.');
        }

        $data = $response->json();
        if (!is_array($data) || empty($data['url'])) {
            throw new RuntimeException('Resposta inválida da Infinity Pay.');
        }

        return $data;
    }

    public function checkPayment(array $payload): array
    {
        if (empty($this->baseUrl)) {
            throw new RuntimeException('Infinity Pay base URL não configurada.');
        }
        if ($this->handle) {
            $payload['handle'] = $payload['handle'] ?? $this->handle;
        }
        foreach (['handle','order_nsu','transaction_nsu','slug'] as $field) {
            if (empty($payload[$field])) {
                throw new RuntimeException(sprintf('Campo %s obrigatório para verificar pagamento.', $field));
            }
        }

        $url = $this->baseUrl . '/invoices/public/checkout/payment_check';

        $response = Http::timeout($this->timeout)
            ->asJson()
            ->post($url, $payload);

        if (!$response->successful()) {
            Log::error('Infinity Pay payment_check error', [
                'url' => $url,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new RuntimeException('Falha ao consultar pagamento na Infinity Pay.');
        }

        $data = $response->json();
        if (!is_array($data)) {
            throw new RuntimeException('Resposta inválida do payment_check.');
        }

        return $data;
    }
}
