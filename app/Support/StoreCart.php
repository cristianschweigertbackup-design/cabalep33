<?php

namespace App\Support;

use App\Models\StoreItem;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

class StoreCart
{
    private const SESSION_KEY = 'store.cart';

    public function __construct(private readonly Session $session)
    {
    }

    public function lines(): array
    {
        return $this->session->get(self::SESSION_KEY, []);
    }

    public function add(StoreItem $item, int $quantity): array
    {
        $lines = $this->lines();
        $line = $lines[$item->id] ?? ['item_id' => $item->id, 'quantity' => 0];

        $totalExcludingCurrent = $this->sumQuantities($lines, $item->id);
        $line['quantity'] = $this->normalizeQuantity($item, $line['quantity'] + $quantity);
        $line['quantity'] = min($line['quantity'], max(0, 30 - $totalExcludingCurrent));

        if ($line['quantity'] <= 0) {
            unset($lines[$item->id]);
        } else {
            $lines[$item->id] = $line;
        }

        $this->session->put(self::SESSION_KEY, $lines);

        return $line;
    }

    public function set(StoreItem $item, int $quantity): array
    {
        $lines = $this->lines();
        $line = ['item_id' => $item->id, 'quantity' => $this->normalizeQuantity($item, $quantity)];

        $totalExcludingCurrent = $this->sumQuantities($lines, $item->id);
        $line['quantity'] = min($line['quantity'], max(0, 30 - $totalExcludingCurrent));

        if ($line['quantity'] <= 0) {
            unset($lines[$item->id]);
        } else {
            $lines[$item->id] = $line;
        }

        $this->session->put(self::SESSION_KEY, $lines);

        return $line;
    }

    public function remove(int $itemId): void
    {
        $lines = $this->lines();
        unset($lines[$itemId]);
        $this->session->put(self::SESSION_KEY, $lines);
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    public function toCollection(): Collection
    {
        $lines = $this->lines();
        if (empty($lines)) {
            return collect();
        }

        $items = StoreItem::query()
            ->whereIn('id', array_column($lines, 'item_id'))
            ->get()
            ->keyBy('id');

        $normalized = [];
        $changed = false;
        $collection = collect();

        $runningTotal = 0;

        foreach ($lines as $line) {
            $item = $items->get($line['item_id'] ?? null);
            if (!$item || !$item->is_active) {
                $changed = true;
                continue;
            }

            $quantity = $this->normalizeQuantity($item, (int) ($line['quantity'] ?? 0));
            $quantity = min($quantity, max(0, 30 - $runningTotal));
            if ($quantity <= 0) {
                $changed = true;
                continue;
            }

            if ($quantity !== (int) ($line['quantity'] ?? 0)) {
                $changed = true;
            }

            $normalized[$item->id] = ['item_id' => $item->id, 'quantity' => $quantity];

            $collection->push([
                'item_id' => $item->id,
                'item' => $item,
                'quantity' => $quantity,
                'subtotal' => $quantity * (int) $item->price,
            ]);

            $runningTotal += $quantity;
            if ($runningTotal >= 30) {
                break;
            }
        }

        if ($changed) {
            $this->session->put(self::SESSION_KEY, $normalized);
        }

        return $collection->values();
    }

    private function normalizeQuantity(StoreItem $item, int $quantity): int
    {
        $quantity = max(0, $quantity);

        if (!$item->hasUnlimitedStock() && $item->stock !== null) {
            $quantity = min($quantity, max(0, (int) $item->stock));
        }

        return $quantity;
    }

    private function sumQuantities(array $lines, ?int $excludeItemId = null): int
    {
        $total = 0;
        foreach ($lines as $line) {
            if (!empty($excludeItemId) && ($line['item_id'] ?? null) === $excludeItemId) {
                continue;
            }
            $total += (int) ($line['quantity'] ?? 0);
        }

        return $total;
    }
}
