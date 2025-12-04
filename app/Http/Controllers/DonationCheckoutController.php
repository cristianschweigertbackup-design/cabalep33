<?php

namespace App\Http\Controllers;

use App\Models\DonationOrder;
use App\Models\DonationPackage;
use App\Services\PagHiperClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use RuntimeException;

class DonationCheckoutController extends Controller
{
    public function show(string $slug)
    {
        $player = session('player');
        if (!$player) {
            return redirect()->route('player.login')->with('info', 'Faça login para concluir sua doação.');
        }

        $package = DonationPackage::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('donations.checkout', [
            'package' => $package,
            'player' => $player,
        ]);
    }

    public function store(Request $request, string $slug, PagHiperClient $client)
    {
        $player = session('player');
        if (!$player) {
            return redirect()->route('player.login')->with('info', 'Faça login para concluir sua doação.');
        }

        $package = DonationPackage::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $data = $request->validate([
            'payer_name' => ['required', 'string', 'max:120'],
            'payer_document' => ['required', 'string', 'max:25'],
            'payer_phone' => ['nullable', 'string', 'max:20'],
            'payer_email' => ['nullable', 'email', 'max:150'],
            'payment_method' => ['required', Rule::in(['boleto', 'pix'])],
        ]);

        $payerEmail = $data['payer_email'] ?? $player['email'] ?? null;
        if (!$payerEmail) {
            return back()->withErrors(['payer_email' => 'Informe um e-mail para envio do comprovante.'])->withInput();
        }

        $order = null;
        DB::transaction(function () use (&$order, $player, $package, $data, $payerEmail) {
            $order = DonationOrder::create([
                'donation_package_id' => $package->id,
                'provider' => 'paghiper',
                'status' => DonationOrder::STATUS_PENDING,
                'amount' => $package->price,
                'ecoin' => $package->ecoin,
                'currency' => $package->currency,
                'player_id' => $player['ID'],
                'player_user_num' => $player['UserNum'],
                'player_email' => $payerEmail,
                'player_name' => $data['payer_name'],
                'payer_document' => preg_replace('/\D+/', '', $data['payer_document']),
                'payer_phone' => preg_replace('/\D+/', '', (string)($data['payer_phone'] ?? '')),
                'payload' => [
                    'payment_method' => $data['payment_method'],
                ],
            ]);
        });

        $items = [
            [
                'item_id' => (string) $package->id,
                'description' => $package->name,
                'quantity' => 1,
                'price_cents' => (int) round($package->price * 100),
            ],
        ];

        $payload = [
            'order_id' => $order->order_code,
            'payer_email' => $payerEmail,
            'payer_name' => $data['payer_name'],
            'payer_cpf_cnpj' => preg_replace('/\D+/', '', $data['payer_document']),
            'payer_phone' => preg_replace('/\D+/', '', (string)($data['payer_phone'] ?? '')),
            'notification_url' => url(config('paghiper.notification_url')),
            'return_url' => url(config('paghiper.return_url')),
            'shipping_address_zip' => '00000000',
            'days_due_date' => 3,
            'items' => $items,
        ];

        $digitableLine = null;
        $expiresAt = null;

        $pixCode = null;
        $extraResponse = null;

        if ($data['payment_method'] === 'pix') {
            $response = $client->createPix($payload);
            Log::debug('PagHiper pix.create response', [
                'order' => $order->order_code,
                'payload' => $payload,
                'response' => $response,
            ]);
            $responseData = Arr::get($response, 'pix_create_request', []);
            if (empty($responseData)) {
                $responseData = Arr::get($response, 'create_request', []);
            }
            $transactionId = Arr::get($responseData, 'transaction_id');
            [$pixCode, $qrCode, $paymentUrl, $expiresAt] = $this->extractPixData($responseData);

            if ((!$pixCode || !$qrCode) && $transactionId) {
                try {
                    $detail = $client->transactionDetails($transactionId);
                    $extraResponse = $detail;
                    $detailData = Arr::get($detail, 'status_request', []) ?: Arr::get($detail, 'pix_status_request', []);
                    [$detailPixCode, $detailQrCode, $detailLink, $detailExpires] = $this->extractPixData($detailData);
                    $pixCode = $pixCode ?: $detailPixCode;
                    $qrCode = $qrCode ?: $detailQrCode;
                    $paymentUrl = $paymentUrl ?: $detailLink;
                    $expiresAt = $expiresAt ?: $detailExpires;
                    Log::debug('PagHiper pix.status response', [
                        'order' => $order->order_code,
                        'transaction' => $transactionId,
                        'response' => $detail,
                    ]);
                } catch (\Throwable $e) {
                    Log::warning('PagHiper status failure', ['error' => $e->getMessage()]);
                }
            }
        } else {
            $payload['type_bank_slip'] = 'boletoA4';
            $response = $client->createBoleto($payload);
            $responseData = Arr::get($response, 'create_request', []);
            $transactionId = Arr::get($responseData, 'transaction_id');
            $paymentUrl = Arr::get($responseData, 'bank_slip', Arr::get($responseData, 'url'));
            $digitableLine = Arr::get($responseData, 'digitable_line');
            $dueDate = Arr::get($responseData, 'due_date');
            $expiresAt = $dueDate ? Carbon::parse($dueDate) : null;
            $qrCode = null;
        }

        if (empty($transactionId)) {
            throw new RuntimeException('Não foi possível gerar o pagamento na PagHiper.');
        }

        $order->update([
            'transaction_id' => $transactionId,
            'status' => DonationOrder::STATUS_WAITING_PAYMENT,
            'payment_url' => $paymentUrl ?? $pixCode,
            'digitable_line' => $digitableLine ?? null,
            'qr_code' => $qrCode ?? null,
            'expires_at' => $expiresAt,
            'response' => array_filter([
                'create' => $response,
                'detail' => $extraResponse,
                'debug' => [
                    'pix_code' => $pixCode,
                    'has_qr' => !empty($qrCode),
                ],
            ]),
        ]);

        return redirect()->route('donations.orders.show', $order->order_code)
            ->with('success', 'Pedido criado! Conclua o pagamento utilizando as instruções abaixo.');
    }

    public function showOrder(DonationOrder $order)
    {
        $player = session('player');
        if (!$player || $order->player_id !== $player['ID']) {
            abort(403);
        }

        $order->load('package');

        $meta = $this->statusMeta();
        $statusLabels = $meta['labels'];
        $statusClasses = $meta['classes'];

        $paymentData = $this->resolvePaymentData($order);

        return view('donations.order', [
            'order' => $order,
            'package' => $order->package,
            'payment' => $paymentData,
            'statusLabels' => $statusLabels,
            'statusClasses' => $statusClasses,
        ]);
    }

    public function status(DonationOrder $order): JsonResponse
    {
        $player = session('player');
        if (!$player || $order->player_id !== $player['ID']) {
            abort(403);
        }

        $meta = $this->statusMeta();
        $status = $order->status;

        return response()->json([
            'status' => $status,
            'label' => $meta['labels'][$status] ?? ucfirst(str_replace('_', ' ', $status)),
            'class' => $meta['classes'][$status] ?? 'status-info',
            'paid' => in_array($status, [DonationOrder::STATUS_PAID, DonationOrder::STATUS_CREDITED], true),
            'credited' => $status === DonationOrder::STATUS_CREDITED,
            'updated_at' => optional($order->updated_at)->toIso8601String(),
            'paid_at' => optional($order->paid_at)->toIso8601String(),
            'credited_at' => optional($order->credited_at)->toIso8601String(),
        ]);
    }

    private function resolvePaymentData(DonationOrder $order): array
    {
        $copyCode = $order->payment_url && !Str::startsWith($order->payment_url, ['http://', 'https://']) ? $order->payment_url : null;
        $link = $order->payment_url && Str::startsWith($order->payment_url, ['http://', 'https://']) ? $order->payment_url : null;
        $qrCode = $order->qr_code;

        $response = $order->response ?? [];
        $sources = [
            Arr::get($response, 'create.pix_create_request', []),
            Arr::get($response, 'create.status_request', []),
            Arr::get($response, 'detail.status_request', []),
            Arr::get($response, 'detail.pix_create_request', []),
        ];

        if ($order->provider === 'infinitypay') {
            $sources[] = Arr::get($response, 'infinity_link', []);
            $sources[] = Arr::get($response, 'infinity_webhook', []);
        }

        foreach ($sources as $source) {
            if (!is_array($source)) {
                continue;
            }
            $copyCode = $copyCode
                ?: Arr::get($source, 'pix_code')
                ?: Arr::get($source, 'copy_paste_code')
                ?: Arr::get($source, 'pix.copy_paste_code')
                ?: Arr::get($source, 'copy_paste')
                ?: Arr::get($source, 'emv')
                ?: Arr::get($source, 'code');

            $link = $link
                ?: Arr::get($source, 'payment_url')
                ?: Arr::get($source, 'checkout_url')
                ?: Arr::get($source, 'link')
                ?: Arr::get($source, 'invoice_url')
                ?: Arr::get($source, 'pix.link')
                ?: Arr::get($source, 'bank_slip.url_slip');

            $qrCode = $qrCode
                ?: Arr::get($source, 'pix_qr_code_base64')
                ?: Arr::get($source, 'qr_code_base64')
                ?: Arr::get($source, 'qrcode_base64')
                ?: Arr::get($source, 'pix.qr_code_base64')
                ?: Arr::get($source, 'qr_code')
                ?: Arr::get($source, 'qrcode_image')
                ?: Arr::get($source, 'bank_slip.qrcode_base64');
        }

        $updates = [];
        if (!$order->payment_url && ($copyCode || $link)) {
            $updates['payment_url'] = $copyCode ?: $link;
        }
        if (!$order->qr_code && $qrCode) {
            $updates['qr_code'] = $qrCode;
        }
        if (!empty($updates)) {
            $order->forceFill($updates)->saveQuietly();
        }

        return [
            'copy_code' => $copyCode,
            'link' => $link,
            'qr_code' => $qrCode,
        ];
    }

    private function extractPixData(array $data): array
    {
        $expiresAt = null;
        if ($date = Arr::get($data, 'due_date') ?: Arr::get($data, 'due_datetime') ?: Arr::get($data, 'expiration_date')) {
            try {
                $expiresAt = Carbon::parse($date);
            } catch (\Throwable $e) {
                $expiresAt = null;
            }
        }

        $pixBlock = Arr::get($data, 'pix_code');
        if (is_array($pixBlock)) {
            $pixCode = Arr::get($pixBlock, 'emv') ?: Arr::get($pixBlock, 'copy_paste_code');
            $qrCode = Arr::get($pixBlock, 'qrcode_base64')
                ?? Arr::get($pixBlock, 'qr_code_base64')
                ?? Arr::get($pixBlock, 'qrcode_image')
                ?? Arr::get($pixBlock, 'pix_qr_code_base64');
            $link = Arr::get($pixBlock, 'pix_url')
                ?? Arr::get($pixBlock, 'checkout_url')
                ?? Arr::get($pixBlock, 'payment_url');
        } else {
            $pixCode = $pixBlock ?: Arr::get($data, 'copy_paste_code') ?: Arr::get($data, 'emv');
            $qrCode = Arr::get($data, 'pix_qr_code_base64')
                ?? Arr::get($data, 'qr_code_base64')
                ?? Arr::get($data, 'qrcode_base64')
                ?? Arr::get($data, 'qrcode_image');
            $link = Arr::get($data, 'pix_url')
                ?? Arr::get($data, 'payment_url')
                ?? Arr::get($data, 'checkout_url')
                ?? Arr::get($data, 'invoice_url');
        }

        if (empty($qrCode) && isset($data['pix']) && is_array($data['pix'])) {
            $qrCode = Arr::get($data['pix'], 'qrcode_base64')
                ?? Arr::get($data['pix'], 'qr_code_base64')
                ?? Arr::get($data['pix'], 'qrcode');
            $pixCode = $pixCode ?: Arr::get($data['pix'], 'emv');
        }

        return [$pixCode, $qrCode, $link, $expiresAt];
    }

    public function history(Request $request)
    {
        $player = session('player');
        if (!$player) {
            return redirect()->route('player.login')->with('info', 'Faça login para visualizar suas doações.');
        }

        $orders = DonationOrder::with('package')
            ->where('player_id', $player['ID'])
            ->orderByDesc('created_at')
            ->paginate(12);

        $meta = $this->statusMeta();

        return view('donations.history', [
            'orders' => $orders,
            'statusLabels' => $meta['labels'],
            'statusClasses' => $meta['classes'],
        ]);
    }

    private function statusMeta(): array
    {
        return [
            'labels' => [
                DonationOrder::STATUS_PENDING => 'Pendente',
                DonationOrder::STATUS_WAITING_PAYMENT => 'Aguardando pagamento',
                DonationOrder::STATUS_PAID => 'Pago',
                DonationOrder::STATUS_CREDITED => 'Creditado',
                DonationOrder::STATUS_CANCELLED => 'Cancelado',
                DonationOrder::STATUS_EXPIRED => 'Expirado',
                DonationOrder::STATUS_FAILED => 'Falhou',
            ],
            'classes' => [
                DonationOrder::STATUS_PENDING => 'status-warning',
                DonationOrder::STATUS_WAITING_PAYMENT => 'status-info',
                DonationOrder::STATUS_PAID => 'status-success',
                DonationOrder::STATUS_CREDITED => 'status-success',
                DonationOrder::STATUS_CANCELLED => 'status-danger',
                DonationOrder::STATUS_EXPIRED => 'status-danger',
                DonationOrder::STATUS_FAILED => 'status-danger',
            ],
        ];
    }
}
