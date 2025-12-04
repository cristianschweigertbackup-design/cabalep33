<?php

namespace App\Http\Controllers;

use App\Models\DonationOrder;
use App\Models\DonationPackage;
use App\Services\DonationCreditService;
use App\Services\InfinityPayClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InfinityPayCheckoutController extends Controller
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

        return view('donations.checkout_infinity', [
            'package' => $package,
            'player' => $player,
        ]);
    }

    public function store(Request $request, string $slug, InfinityPayClient $client)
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
            'address_zip' => ['nullable', 'string', 'max:12'],
            'address_number' => ['nullable', 'string', 'max:10'],
            'address_complement' => ['nullable', 'string', 'max:60'],
        ]);

        $payerEmail = $data['payer_email'] ?? $player['email'] ?? null;
        if (!$payerEmail) {
            return back()->withErrors(['payer_email' => 'Informe um e-mail para envio do comprovante.'])->withInput();
        }

        $order = null;
        DB::transaction(function () use (&$order, $player, $package, $data, $payerEmail) {
            $order = DonationOrder::create([
                'donation_package_id' => $package->id,
                'provider' => 'infinitypay',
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
            ]);
        });

        $amountCents = (int) round($package->price * 100);
        $redirectUrl = config('infinitypay.redirect_url') ?: route('donations.infinity.redirect');
        $webhookUrl = config('infinitypay.webhook_url') ?: url(config('infinitypay.webhook_route'));

        $payload = [
            'redirect_url' => $redirectUrl,
            'webhook_url' => $webhookUrl,
            'order_nsu' => $order->order_code,
            'items' => [
                [
                    'quantity' => 1,
                    'price' => $amountCents,
                    'description' => $package->name,
                ],
            ],
            'customer' => [
                'name' => $data['payer_name'],
                'email' => $payerEmail,
                'phone_number' => preg_replace('/\D+/', '', (string)($data['payer_phone'] ?? '')),
            ],
        ];

        if ($document = preg_replace('/\D+/', '', $data['payer_document'])) {
            $payload['customer']['document'] = $document;
        }

        if (!empty($data['address_zip'])) {
            $payload['address'] = array_filter([
                'cep' => preg_replace('/\D+/', '', $data['address_zip']),
                'number' => $data['address_number'] ?? null,
                'complement' => $data['address_complement'] ?? null,
            ]);
        }

        try {
            $response = $client->createCheckoutLink($payload);
        } catch (\Throwable $e) {
            Log::error('Infinity Pay checkout link failed', [
                'order' => $order->order_code,
                'error' => $e->getMessage(),
            ]);
            $order->update(['status' => DonationOrder::STATUS_FAILED]);
            return back()->withErrors(['payer_name' => 'Falha ao gerar o pagamento na Infinity Pay. Tente novamente.'])->withInput();
        }

        Log::debug('Infinity Pay link response', [
            'order' => $order->order_code,
            'response' => $response,
        ]);

        $order->update([
            'status' => DonationOrder::STATUS_WAITING_PAYMENT,
            'payment_url' => $response['url'],
            'response' => array_filter([
                'infinity_link' => $response,
            ]),
        ]);

        return redirect()->route('donations.orders.show', $order->order_code)
            ->with('success', 'Pedido criado via Infinity Pay! Envie o link ao cliente ou acompanhe o pedido no histórico.');
    }

    public function redirect(Request $request, InfinityPayClient $client, DonationCreditService $creditService)
    {
        $orderCode = $request->query('order_nsu');
        $transactionId = $request->query('transaction_nsu');
        $slug = $request->query('slug');

        if (!$orderCode || !$transactionId || !$slug) {
            return redirect()->route('donations.orders.history')->with('error', 'Retorno inválido da Infinity Pay.');
        }

        $order = DonationOrder::where('order_code', $orderCode)->first();
        if (!$order) {
            return redirect()->route('donations.orders.history')->with('error', 'Pedido não encontrado.');
        }

        try {
            $response = $client->checkPayment([
                'order_nsu' => $orderCode,
                'transaction_nsu' => $transactionId,
                'slug' => $slug,
            ]);
        } catch (\Throwable $e) {
            Log::error('Infinity Pay payment_check failed', [
                'order' => $orderCode,
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('donations.orders.show', $order->order_code)
                ->with('error', 'Não foi possível validar o pagamento. Tente novamente em instantes.');
        }

        $paid = (bool) ($response['paid'] ?? false);
        if ($paid) {
            $this->markAsPaid($order, $transactionId, $creditService);
            return redirect()->route('donations.orders.show', $order->order_code)
                ->with('success', 'Pagamento aprovado via Infinity Pay! Seus e-coins foram liberados.');
        }

        return redirect()->route('donations.orders.show', $order->order_code)
            ->with('info', 'Pagamento ainda não foi confirmado. Assim que a Infinity Pay validar, atualizaremos o pedido automaticamente.');
    }

    private function markAsPaid(DonationOrder $order, string $transactionId, DonationCreditService $creditService): void
    {
        DB::transaction(function () use ($order, $transactionId, $creditService) {
            $locked = DonationOrder::where('id', $order->id)->lockForUpdate()->first();
            $updates = [
                'transaction_id' => $transactionId,
                'status' => DonationOrder::STATUS_PAID,
                'paid_at' => $locked->paid_at ?? now(),
            ];
            $locked->update($updates);

            if ($locked->credited_at === null && $locked->player_user_num) {
                try {
                    $creditService->credit((int) $locked->player_user_num, (int) $locked->ecoin);
                    $locked->update([
                        'status' => DonationOrder::STATUS_CREDITED,
                        'credited_at' => now(),
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Falha ao creditar após confirmação Infinity Pay', [
                        'order' => $locked->order_code,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });
    }
}
