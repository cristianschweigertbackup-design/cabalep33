<?php

namespace App\Http\Controllers;

use App\Models\DonationOrder;
use App\Services\DonationCreditService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class InfinityPayWebhookController extends Controller
{
    public function __construct(private DonationCreditService $creditService)
    {
    }

    public function handle(Request $request)
    {
        $payload = $request->all();
        Log::info('Infinity Pay webhook received', ['payload' => $payload]);

        $reference = Arr::get($payload, 'order_nsu')
            ?? Arr::get($payload, 'reference')
            ?? Arr::get($payload, 'order_id');

        if (!$reference) {
            Log::warning('Infinity Pay webhook sem referencia', ['payload' => $payload]);
            return response('ignored', Response::HTTP_OK);
        }

        $order = DonationOrder::where('order_code', $reference)->first();
        if (!$order) {
            Log::warning('Infinity Pay webhook order nao encontrado', ['order_code' => $reference]);
            return response('order not found', Response::HTTP_OK);
        }

        if ($order->provider !== 'infinitypay') {
            Log::info('Infinity Pay webhook ignorado: provider diferente', [
                'order' => $order->order_code,
                'provider' => $order->provider,
            ]);
            return response('ignored', Response::HTTP_OK);
        }

        $transactionId = Arr::get($payload, 'transaction_nsu')
            ?? Arr::get($payload, 'transaction_id');

        $paidFlag = Arr::get($payload, 'paid');
        if ($paidFlag === null) {
            $amount = (int) Arr::get($payload, 'amount', 0);
            $paidAmount = (int) Arr::get($payload, 'paid_amount', 0);
            $paidFlag = $paidAmount > 0 && $paidAmount >= $amount;
        } else {
            $paidFlag = filter_var($paidFlag, FILTER_VALIDATE_BOOLEAN);
        }

        $cancelled = filter_var(
            Arr::get($payload, 'canceled') ?? Arr::get($payload, 'cancelled'),
            FILTER_VALIDATE_BOOLEAN
        );

        DB::transaction(function () use ($order, $transactionId, $payload, $paidFlag, $cancelled) {
            $locked = DonationOrder::where('id', $order->id)->lockForUpdate()->first();

            $updates = [
                'transaction_id' => $transactionId ?: $locked->transaction_id,
                'response' => array_merge($locked->response ?? [], ['infinity_webhook' => $payload]),
            ];

            if ($receipt = Arr::get($payload, 'receipt_url')) {
                $updates['payment_url'] = $receipt;
            }

            $normalizedStatus = $locked->status;
            if ($cancelled) {
                $normalizedStatus = DonationOrder::STATUS_CANCELLED;
            } elseif ($paidFlag) {
                $normalizedStatus = DonationOrder::STATUS_PAID;
            }

            if ($normalizedStatus !== $locked->status) {
                $updates['status'] = $normalizedStatus;
            }

            if (in_array($normalizedStatus, [DonationOrder::STATUS_PAID, DonationOrder::STATUS_CREDITED], true) && $locked->paid_at === null) {
                $updates['paid_at'] = now();
            }

            $locked->update($updates);

            if (in_array($normalizedStatus, [DonationOrder::STATUS_PAID, DonationOrder::STATUS_CREDITED], true) && $locked->credited_at === null) {
                try {
                    if ($locked->player_user_num) {
                        $this->creditService->credit((int) $locked->player_user_num, (int) $locked->ecoin);
                        $locked->update([
                            'status' => DonationOrder::STATUS_CREDITED,
                            'credited_at' => now(),
                        ]);
                    } else {
                        Log::warning('Infinity Pay order sem player_user_num', ['order' => $locked->order_code]);
                    }
                } catch (\Throwable $e) {
                    Log::error('Falha ao creditar apos webhook Infinity Pay', [
                        'order' => $locked->order_code,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });

        return response()->json(['success' => true, 'message' => null], Response::HTTP_OK);
    }
}
