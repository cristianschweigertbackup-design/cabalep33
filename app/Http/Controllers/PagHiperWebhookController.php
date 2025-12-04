<?php

namespace App\Http\Controllers;

use App\Models\DonationOrder;
use App\Services\DonationCreditService;
use App\Services\PagHiperClient;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class PagHiperWebhookController extends Controller
{
    public function __construct(private PagHiperClient $client, private DonationCreditService $creditService)
    {
    }

    public function handle(Request $request)
    {
        Log::info('PagHiper webhook received', ['payload' => $request->all()]);
        $notificationId = $request->input('notification_id');
        $transactionId = $request->input('transaction_id');
        $postedOrderId = $request->input('order_id');

        $existingOrder = null;
        if ($transactionId) {
            $existingOrder = DonationOrder::where('transaction_id', $transactionId)->first();
        }
        if (!$existingOrder && $postedOrderId) {
            $existingOrder = DonationOrder::where('order_code', $postedOrderId)->first();
        }

        if (!$notificationId && !$transactionId) {
            Log::warning('PagHiper webhook sem identificadores', ['request' => $request->all()]);
            return response('missing identifiers', Response::HTTP_BAD_REQUEST);
        }

        try {
            if ($notificationId) {
                $response = $this->client->notificationDetails($notificationId, $transactionId, $existingOrder?->order_code);
                $payload = Arr::get($response, 'notification_request', $response);

                $resultFlag = strtolower((string) Arr::get($payload, 'status_request.result', ''));
                if ($resultFlag === 'reject' && $transactionId) {
                    Log::warning('PagHiper notification returned reject, attempting status lookup', [
                        'transaction_id' => $transactionId,
                        'response' => $response,
                    ]);
                    $statusResponse = $this->client->transactionDetails($transactionId, $existingOrder?->order_code);
                    $payloadStatus = Arr::get($statusResponse, 'status_request', $statusResponse);
                    if (is_array($payloadStatus) && !empty($payloadStatus)) {
                        $payload = $payloadStatus;
                        if (!Arr::has($payload, 'transaction_id')) {
                            $payload['transaction_id'] = $transactionId;
                        }
                    }
                }
            } else {
                $response = $this->client->transactionDetails($transactionId, $existingOrder?->order_code);
                $payload = Arr::get($response, 'status_request', $response);
            }
        } catch (\Throwable $e) {
            Log::error('PagHiper webhook fetch error', ['error' => $e->getMessage()]);
            return response('fetch error', Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $orderCode = Arr::get($payload, 'order_id')
            ?? Arr::get($payload, 'order_key')
            ?? Arr::get($payload, 'order');

        if (!$orderCode && $existingOrder) {
            $orderCode = $existingOrder->order_code;
        }

        $status = Arr::get($payload, 'status');
        if (!$status && Arr::has($payload, 'status_request.status')) {
            $status = Arr::get($payload, 'status_request.status');
        }
        if (!$status && Arr::has($payload, 'pix_status_request.status')) {
            $status = Arr::get($payload, 'pix_status_request.status');
        }
        if (!$status && Arr::has($payload, 'status_general')) {
            $status = Arr::get($payload, 'status_general');
        }
        $status = is_string($status) ? strtolower($status) : '';

        $transactionId = Arr::get($payload, 'transaction_id', $transactionId)
            ?? Arr::get($payload, 'transaction');

        if (!$orderCode && !$status) {
            Log::warning('PagHiper webhook sem dados suficientes após fallback', ['payload' => $payload]);
            return response('ignored', Response::HTTP_OK);
        }

        if (!$orderCode || !$status) {
            Log::warning('PagHiper webhook payload incompleto', ['payload' => $payload]);
            return response('invalid payload', Response::HTTP_BAD_REQUEST);
        }

        try {
            DB::transaction(function () use ($orderCode, $status, $transactionId, $existingOrder) {
                $order = $existingOrder
                    ? DonationOrder::where('id', $existingOrder->id)->lockForUpdate()->first()
                    : DonationOrder::where('order_code', $orderCode)->lockForUpdate()->first();

                if (!$order) {
                    throw new \RuntimeException('order not found');
                }

                $updates = [
                    'transaction_id' => $transactionId ?: $order->transaction_id,
                ];

                $normalizedStatus = match ($status) {
                    'pending', 'pending_payment' => DonationOrder::STATUS_WAITING_PAYMENT,
                    'paid', 'completed', 'approved' => DonationOrder::STATUS_PAID,
                    'canceled', 'cancelled' => DonationOrder::STATUS_CANCELLED,
                    'refunded' => DonationOrder::STATUS_CANCELLED,
                    'expired' => DonationOrder::STATUS_EXPIRED,
                    default => $order->status,
                };

                if ($normalizedStatus !== $order->status) {
                    $updates['status'] = $normalizedStatus;
                }

                if (in_array($normalizedStatus, [DonationOrder::STATUS_PAID, DonationOrder::STATUS_CREDITED]) && $order->paid_at === null) {
                    $updates['paid_at'] = now();
                }

                if (!empty($updates)) {
                    $order->update($updates);
                }

                if (in_array($normalizedStatus, [DonationOrder::STATUS_PAID, DonationOrder::STATUS_CREDITED]) && $order->credited_at === null) {
                    try {
                        if ($order->player_user_num) {
                            $this->creditService->credit((int) $order->player_user_num, (int) $order->ecoin);
                            $order->update([
                                'status' => DonationOrder::STATUS_CREDITED,
                                'credited_at' => now(),
                            ]);
                        } else {
                            Log::warning('Donation order sem user num para crédito', ['order' => $order->order_code]);
                        }
                    } catch (\Throwable $e) {
                        Log::error('Falha ao creditar e-coin', [
                            'order' => $order->order_code,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'order not found') {
                Log::warning('PagHiper webhook order não encontrado', ['order' => $orderCode]);
                return response('order not found', Response::HTTP_OK);
            }
            Log::error('PagHiper webhook runtime', ['error' => $e->getMessage()]);
            return response('error', Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response('ok', Response::HTTP_OK);
    }
}
