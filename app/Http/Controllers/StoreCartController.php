<?php

namespace App\Http\Controllers;

use App\Models\StoreItem;
use App\Support\StoreCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StoreCartController extends Controller
{
    public function __construct(private readonly StoreCart $cart)
    {
    }

    public function store(Request $request, StoreItem $item): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        if (!$this->isAvailable($item)) {
            return back()->with('error', 'Este item não está disponível no momento.');
        }

        $existing = $this->cart->lines()[$item->id]['quantity'] ?? 0;

        $line = $this->cart->add($item, (int) $data['quantity']);
        if (($line['quantity'] ?? 0) <= 0) {
            return back()->with('info', 'Item removido da sacola.');
        }

        $added = max(0, (int) $line['quantity'] - (int) $existing);
        $message = $added > 0
            ? "{$item->name} atualizado na sacola (+{$added})."
            : "{$item->name} mantido no limite permitido.";

        return back()->with('success', $message);
    }

    public function update(Request $request, StoreItem $item): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        if (!$this->isAvailable($item)) {
            $this->cart->remove($item->id);
            return back()->with('error', 'Este item não está mais disponível e foi removido da sacola.');
        }

        $line = $this->cart->set($item, (int) $data['quantity']);
        if (($line['quantity'] ?? 0) <= 0) {
            return back()->with('info', "{$item->name} removido da sacola.");
        }

        return back()->with('success', "{$item->name} atualizado para {$line['quantity']}x.");
    }

    public function destroy(StoreItem $item): RedirectResponse
    {
        $this->cart->remove($item->id);

        return back()->with('info', "{$item->name} removido da sacola.");
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return back()->with('info', 'Sacola esvaziada.');
    }

    private function isAvailable(StoreItem $item): bool
    {
        if (!$item->is_active) {
            return false;
        }

        if (!$item->hasUnlimitedStock() && ((int) $item->stock) <= 0) {
            return false;
        }

        return true;
    }
}
