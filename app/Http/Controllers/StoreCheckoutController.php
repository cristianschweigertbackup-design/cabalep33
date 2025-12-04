<?php

namespace App\Http\Controllers;

use App\Services\StoreCheckoutService;
use App\Support\StoreCart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class StoreCheckoutController extends Controller
{
    public function __construct(
        private readonly StoreCart $cart,
        private readonly StoreCheckoutService $checkoutService
    ) {
    }

    public function show(Request $request): View|RedirectResponse
    {
        $cartLines = $this->cart->toCollection();
        if ($cartLines->isEmpty()) {
            return redirect()->route('store.index')->with('info', 'Sua sacola está vazia.');
        }

        $player = $request->session()->get('player', []);
        $wallet = ['cash' => 0, 'cash_bonus' => 0, 'total' => 0];

        if (!empty($player['UserNum'])) {
            $wallet = $this->checkoutService->getWallet((int) $player['UserNum']);
        }

        return view('store.checkout', [
            'cartLines' => $cartLines,
            'cartTotal' => $cartLines->sum('subtotal'),
            'wallet' => $wallet,
            'player' => $player,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cartLines = $this->cart->toCollection();
        if ($cartLines->isEmpty()) {
            return redirect()->route('store.index')->with('info', 'Sua sacola está vazia.');
        }

        $player = $request->session()->get('player');
        if (empty($player) || empty($player['UserNum'])) {
            return redirect()->route('home')
                ->with('error', 'Faça login novamente para concluir a compra.')
                ->with('showLoginModal', true);
        }

        try {
            $order = $this->checkoutService->checkout($player, $cartLines);
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        } catch (Throwable $throwable) {
            report($throwable);
            return back()->with('error', 'Não foi possível concluir a compra. Tente novamente em instantes.');
        }

        $this->cart->clear();

        return redirect()
            ->route('store.index')
            ->with('success', "Pedido #{$order->id} processado com sucesso.");
    }
}
