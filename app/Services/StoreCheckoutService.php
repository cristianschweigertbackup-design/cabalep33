<?php

namespace App\Services;

use App\Models\StoreItem;
use App\Models\StoreOrder;
use App\Models\StoreOrderItem;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class StoreCheckoutService
{
    public function __construct(
        private ?string $cashConnection = null,
        private ?string $cashTable = null,
        private ?string $cashTranTable = null,
        private ?string $deliveryProcedure = null,
        private ?string $defaultMemo = '0'
    ) {
        $this->cashConnection = $cashConnection ?: config('store.cash_connection');
        $this->cashTable = $cashTable ?: config('store.cash_table');
        $this->cashTranTable = $cashTranTable ?: config('store.cash_tran_table', 'CabalCash.dbo.CashTran');
        $this->deliveryProcedure = $deliveryProcedure ?: config('store.delivery_procedure', '[CabalCash].[dbo].[up_AddMyCashItemByItem]');
        $this->defaultMemo = $defaultMemo ?: config('store.delivery_memo', '0');
    }

    public function getWallet(int $userNum): array
    {
        try {
            $row = DB::connection($this->cashConnection)
                ->table(DB::raw($this->cashTable))
                ->where('UserNum', $userNum)
                ->first(['Cash', 'CashBonus', 'CashTotal']);
        } catch (\Throwable $throwable) {
            return ['cash' => 0, 'cash_bonus' => 0, 'total' => 0];
        }

        $cash = (int) ($row->Cash ?? 0);
        $cashBonus = (int) ($row->CashBonus ?? 0);
        $total = $cash + $cashBonus;

        return ['cash' => $cash, 'cash_bonus' => $cashBonus, 'total' => $total];
    }

    public function checkout(array $player, Collection $cartLines): StoreOrder
    {
        if (empty($player['UserNum'])) {
            throw new RuntimeException('Jogador não encontrado na sessão.');
        }

        if ($cartLines->isEmpty()) {
            throw new RuntimeException('Sua sacola está vazia.');
        }

        $userNum = (int) $player['UserNum'];
        $account = (string) ($player['ID'] ?? 'Conta');

        return DB::transaction(function () use ($userNum, $account, $cartLines) {
            $itemIds = $cartLines->pluck('item.id')->unique()->all();
            /** @var EloquentCollection|StoreItem[] $items */
            $items = StoreItem::query()
                ->whereIn('id', $itemIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lines = $cartLines->map(function (array $line) use ($items) {
                /** @var StoreItem|null $item */
                $item = $items->get($line['item']->id ?? null);

                if (!$item || !$item->is_active) {
                    throw new RuntimeException('Um dos itens da sacola não está mais disponível.');
                }

                $quantity = (int) $line['quantity'];
                if ($quantity <= 0) {
                    throw new RuntimeException('Quantidade inválida encontrada na sacola.');
                }

                if ($item->max_per_order !== null && $quantity > $item->max_per_order) {
                    throw new RuntimeException("O item {$item->name} permite no máximo {$item->max_per_order} unidade(s) por compra.");
                }

                if (!$item->hasUnlimitedStock()) {
                    if ($item->stock === null || $item->stock < $quantity) {
                        throw new RuntimeException("O item {$item->name} está sem estoque suficiente.");
                    }
                }

                return [
                    'item' => $item,
                    'quantity' => $quantity,
                    'unit_price' => (int) $item->price,
                    'total_price' => (int) $item->price * $quantity,
                    'server_idx' => (int) ($item->server_idx ?? config('store.default_server_idx', 1)),
                    'item_idx' => (int) $item->item_idx,
                    'item_opt' => (int) $item->item_opt,
                    'duration_idx' => (int) $item->duration_idx,
                    'memo' => $item->meta['memo'] ?? $this->defaultMemo,
                    'meta' => $item->meta ?? null,
                ];
            });

            $totalPrice = $lines->sum('total_price');
            if ($totalPrice <= 0) {
                throw new RuntimeException('Não foi possível calcular o total da sacola.');
            }

            $this->assertPerPlayerLimits($userNum, $lines);

            foreach ($lines as $line) {
                /** @var StoreItem $item */
                $item = $line['item'];
                if (!$item->hasUnlimitedStock()) {
                    // Persist back to the real quantity column (model aliases stock -> quantity).
                    $item->quantity = max(0, (int) $item->quantity - $line['quantity']);
                    $item->save();
                }
            }

            $order = StoreOrder::create([
                'user_num' => $userNum,
                'account_name' => $account,
                'total_price' => $totalPrice,
                'status' => StoreOrder::STATUS_PENDING,
                'cart_snapshot' => $lines->map(function ($line) {
                    /** @var StoreItem $item */
                    $item = $line['item'];
                    return [
                        'item_id' => $item->id,
                        'name' => $item->name,
                        'quantity' => $line['quantity'],
                        'unit_price' => $line['unit_price'],
                    ];
                })->values()->all(),
            ]);

            foreach ($lines as $line) {
                /** @var StoreItem $item */
                $item = $line['item'];
                $order->items()->create([
                    'store_item_id' => $item->id,
                    'name' => $item->name,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['total_price'],
                    'item_idx' => $line['item_idx'],
                    'item_opt' => $line['item_opt'],
                    'duration_idx' => $line['duration_idx'],
                    'server_idx' => $line['server_idx'],
                    'memo' => (string) ($line['memo'] ?? $this->defaultMemo),
                    'meta' => $line['meta'],
                ]);
            }

            [$cashDebit, $bonusDebit] = $this->chargeAndDeliver($userNum, $lines, $totalPrice);

            $order->update([
                'status' => StoreOrder::STATUS_COMPLETED,
                'processed_at' => now(),
                'cash_spent' => $cashDebit,
                'cash_bonus_spent' => $bonusDebit,
            ]);

            return $order;
        });
    }

    private function chargeAndDeliver(int $userNum, Collection $lines, int $totalPrice): array
    {
        return DB::connection($this->cashConnection)->transaction(function ($connection) use ($userNum, $lines, $totalPrice) {
            $wallet = $connection->table(DB::raw($this->cashTable))
                ->lockForUpdate()
                ->where('UserNum', $userNum)
                ->first(['UserNum', 'Cash', 'CashBonus']);

            if (!$wallet) {
                throw new RuntimeException('Conta de cash não encontrada.');
            }

            $cash = (int) ($wallet->Cash ?? 0);
            $cashBonus = (int) ($wallet->CashBonus ?? 0);
            $available = $cash + $cashBonus;

            if ($available < $totalPrice) {
                throw new RuntimeException('Saldo insuficiente para concluir a compra.');
            }

            $cashDebit = min($cash, $totalPrice);
            $bonusDebit = max(0, $totalPrice - $cashDebit);

            $newCash = $cash - $cashDebit;
            $newBonus = $cashBonus - $bonusDebit;

            $timestamp = now()->format('Y-m-d\TH:i:s');

            $updateData = [
                'Cash' => $newCash,
                'CashBonus' => $newBonus,
                'UpdateDateTime' => DB::raw("'" . $timestamp . "'"),
            ];

            $connection->table(DB::raw($this->cashTable))
                ->where('UserNum', $userNum)
                ->update($updateData);

            $tranNo = 0;
            try {
                $tranNo = (int) ($connection->table(DB::raw($this->cashTranTable ?? 'CabalCash.dbo.CashTran'))
                    ->max('TranNo') ?? 0);
            } catch (\Throwable $e) {
                $tranNo = (int) (microtime(true));
            }

            foreach ($lines as $line) {
                for ($i = 0; $i < $line['quantity']; $i++) {
                    $tranNo++;
                    $result = $connection->select(
                        <<<SQL
SET NOCOUNT ON;
DECLARE @return_value int;
EXEC @return_value = {$this->deliveryProcedure}
    @UserNum = :user_num,
    @TranNo = :tran_no,
    @ServerIdx = :server_idx,
    @ItemIdx = :item_idx,
    @ItemOpt = :item_opt,
    @DurationIdx = :duration_idx,
    @Memo = :memo;
SELECT @return_value AS return_value;
SQL,
                        [
                            'user_num' => $userNum,
                            'tran_no' => $tranNo,
                            'server_idx' => $line['server_idx'],
                            'item_idx' => $line['item_idx'],
                            'item_opt' => $line['item_opt'],
                            'duration_idx' => $line['duration_idx'],
                            'memo' => (string) ($line['memo'] ?? $this->defaultMemo),
                        ]
                    );

                    $row = $result[0] ?? null;
                    $returnValue = (int) (
                        $row->return_value
                        ?? $row->RETURN_VALUE
                        ?? $row->ReturnValue
                        ?? $row->Ret
                        ?? $row->ret
                        ?? -1
                    );
                    if ($returnValue !== 0) {
                        Log::error('cash_delivery_failed', [
                            'user_num' => $userNum,
                            'tran_no' => $tranNo,
                            'item_idx' => $line['item_idx'],
                            'item_opt' => $line['item_opt'],
                            'duration_idx' => $line['duration_idx'],
                            'memo' => (string) ($line['memo'] ?? $this->defaultMemo),
                            'result' => $result,
                        ]);

                        throw new RuntimeException("Falha ao enviar o item {$line['item']->name} (retorno {$returnValue}).");
                    }
                }
            }

            return [$cashDebit, $bonusDebit];
        });
    }

    private function assertPerPlayerLimits(int $userNum, Collection $lines): void
    {
        $restrictedItems = $lines
            ->filter(fn ($line) => $line['item']->max_per_player !== null)
            ->pluck('item');

        if ($restrictedItems->isEmpty()) {
            return;
        }

        $itemIds = $restrictedItems->pluck('id')->unique()->values();

        $historical = StoreOrderItem::query()
            ->selectRaw('store_item_id, SUM(quantity) as total_qty')
            ->whereIn('store_item_id', $itemIds)
            ->whereHas('order', function ($query) use ($userNum) {
                $query->where('user_num', $userNum)
                    ->where('status', StoreOrder::STATUS_COMPLETED);
            })
            ->groupBy('store_item_id')
            ->pluck('total_qty', 'store_item_id');

        foreach ($lines as $line) {
            /** @var StoreItem $item */
            $item = $line['item'];
            if ($item->max_per_player === null) {
                continue;
            }

            $alreadyBought = (int) ($historical[$item->id] ?? 0);
            if ($alreadyBought + $line['quantity'] > $item->max_per_player) {
                throw new RuntimeException("Você já atingiu o limite de {$item->max_per_player} unidade(s) para {$item->name}.");
            }
        }
    }
}
