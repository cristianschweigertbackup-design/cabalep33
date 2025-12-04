@extends('layouts.app')
@section('title', 'Checkout da Loja')
@push('styles')
<style>
    .checkout-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 28px;
    }
    @media (max-width: 1100px) {
        .checkout-grid { grid-template-columns: 1fr; }
    }
    .checkout-card {
        border-radius: 28px;
        border: 1px solid rgba(255, 195, 120, .22);
        background: rgba(12, 9, 6, .95);
        padding: 28px;
        box-shadow: 0 32px 64px rgba(0,0,0,.5);
    }
    .checkout-card h2 {
        margin: 0 0 14px;
        color: #fff6e9;
    }
    .checkout-card ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .checkout-item {
        border-radius: 18px;
        border: 1px solid rgba(255, 195, 120, .18);
        padding: 16px;
        background: rgba(0,0,0,.35);
    }
    .checkout-item header {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        color: #fff3dc;
    }
    .checkout-item p {
        margin: 4px 0 0;
        color: rgba(255, 242, 226, .72);
        font-size: .9rem;
    }
    .wallet-card {
        border-radius: 24px;
        border: 1px solid rgba(255, 195, 120, .25);
        background: radial-gradient(circle at top, rgba(255, 195, 120, .18), rgba(13, 9, 6, .92));
        padding: 24px;
        color: #fff4e5;
        box-shadow: 0 28px 55px rgba(0,0,0,.5);
    }
    .wallet-card h3 {
        margin: 0 0 10px;
    }
    .wallet-balance {
        font-size: 2.1rem;
        font-weight: 700;
        color: #ffbf60;
    }
    .wallet-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 14px;
    }
    .wallet-details span {
        display: block;
        font-size: .8rem;
        text-transform: uppercase;
        color: rgba(255, 240, 220, .7);
    }
    .wallet-details strong {
        font-size: 1rem;
    }
    .checkout-total {
        border-top: 1px dashed rgba(255, 195, 120, .35);
        margin: 18px 0 0;
        padding-top: 18px;
        display: flex;
        justify-content: space-between;
        font-size: 1.1rem;
        color: #fff7ec;
    }
    .checkout-actions {
        margin-top: 22px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .checkout-actions button,
    .checkout-actions a {
        border-radius: 16px;
        padding: 14px;
        text-transform: uppercase;
        letter-spacing: .18em;
        font-size: .75rem;
        border: none;
        text-align: center;
        cursor: pointer;
        text-decoration: none;
    }
    .checkout-actions button {
        background: linear-gradient(120deg, #fbbf24, #fb923c);
        color: #1a0c05;
        font-weight: 700;
        box-shadow: 0 20px 45px rgba(251, 146, 60, .35);
    }
    .checkout-actions button[disabled] {
        opacity: .4;
        cursor: not-allowed;
    }
    .checkout-actions a {
        background: rgba(255, 195, 120, .18);
        color: #ffe7c7;
        border: 1px solid rgba(255, 195, 120, .3);
    }
    .terms-box {
        margin-top: 18px;
        border-radius: 16px;
        border: 1px solid rgba(255, 195, 120, .2);
        padding: 16px;
        background: rgba(0,0,0,.35);
        color: rgba(255, 242, 226, .8);
        font-size: .9rem;
    }
    .terms-box label {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        cursor: pointer;
    }
    .terms-box input {
        margin-top: 4px;
    }
    .text-danger { color: #fecaca; font-size: .82rem; margin-top: 6px; display:block; }
</style>
@endpush
@section('content')
    @php($player = $player ?? session('player'))
    @php($hasBalance = ($wallet['total'] ?? 0) >= $cartTotal)
    <div class="checkout-grid">
        <section class="checkout-card">
            <h2>Resumo da sacola</h2>
            <ul>
                @foreach($cartLines as $line)
                    @php($item = $line['item'])
                    <li class="checkout-item">
                        <header>
                            <strong>{{ $item->name }}</strong>
                            <span>{{ number_format($line['subtotal'], 0, ',', '.') }} eCoins</span>
                        </header>
                        <p>{{ $line['quantity'] }}  {{ number_format($item->price, 0, ',', '.') }} eCoins
                            &mdash; Servidor {{ $item->server_idx }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="checkout-total">
                <span>Total</span>
                <strong>{{ number_format($cartTotal, 0, ',', '.') }} eCoins</strong>
            </div>
            <form method="POST" action="{{ route('store.checkout.store') }}" class="checkout-actions">
                @csrf
                <div class="terms-box">
                    <label>
                        <input type="checkbox" name="accept_terms" value="1" {{ old('accept_terms') ? 'checked' : '' }}>
                        <span>
                            Confirmo que conferi a conta/personagem de destino e estou ciente de que os itens sero enviados imediatamente aps a compra.
                        </span>
                    </label>
                    @error('accept_terms')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" {{ !$hasBalance ? 'disabled' : '' }}>
                    Confirmar entrega
                </button>
                @unless($hasBalance)
                    <small class="text-danger">Saldo insuficiente. Recarregue seus eCoins antes de concluir.</small>
                @endunless
                <a href="{{ route('store.index') }}">Ajustar itens</a>
            </form>
        </section>
        <aside class="wallet-card">
            <h3>{{ $player['UserName'] ?? $player['ID'] ?? 'Jogador' }}</h3>
            <p style="margin:0 0 8px; color:rgba(255,240,220,.75);">Carteira vinculada</p>
            <div class="wallet-balance">{{ number_format($wallet['total'] ?? 0, 0, ',', '.') }} eCoins</div>
            <div class="wallet-details">
                <div>
                    <span>Cash</span>
                    <strong>{{ number_format($wallet['cash'] ?? 0, 0, ',', '.') }}</strong>
                </div>
                <div>
                    <span>Cash bnus</span>
                    <strong>{{ number_format($wallet['cash_bonus'] ?? 0, 0, ',', '.') }}</strong>
                </div>
            </div>
            <div class="checkout-total" style="border:none; padding:0; margin-top:22px;">
                <span>Saldo aps compra</span>
                @php($remaining = max(0, ($wallet['total'] ?? 0) - $cartTotal))
                <strong>{{ number_format($remaining, 0, ',', '.') }} eCoins</strong>
            </div>
            <p style="margin-top:14px; font-size:.85rem; color:rgba(255,240,220,.75);">
                Precisa de mais créditos? <a href="{{ route('donations.index') }}" style="color:#ffddaf;">Acesse os pacotes de doação.</a>
            </p>
        </aside>
    </div>
@endsection
