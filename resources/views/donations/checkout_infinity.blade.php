@extends('layouts.app')

@section('title', 'Checkout Infinity Pay')

@section('content')
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    .checkout-page { position:relative; padding:28px; border-radius:30px; background:linear-gradient(140deg,rgba(6,9,24,.94),rgba(10,15,28,.9)), url('{{ asset('images/bg-fon.jpg') }}') center / cover fixed; overflow:hidden; margin-bottom:26px; box-shadow:0 25px 55px rgba(0,0,0,.45); }
    .checkout-page::before { content:""; position:absolute; inset:0; background:radial-gradient(circle at top right,rgba(248,113,113,.35),transparent 55%); opacity:.5; pointer-events:none; }
    .checkout-page > * { position:relative; z-index:1; }
    .checkout-hero { border-radius:24px; border:1px solid rgba(255,255,255,.08); background:linear-gradient(120deg,rgba(229,62,62,.35),rgba(15,15,25,.75)); padding:28px; margin-bottom:24px; position:relative; overflow:hidden; box-shadow:0 25px 45px rgba(0,0,0,.35); }
    .checkout-hero::after { content:""; position:absolute; inset:0; background:linear-gradient(120deg,rgba(5,6,14,.9),rgba(10,11,20,.78)); }
    .checkout-hero-content { position:relative; z-index:1; display:flex; flex-wrap:wrap; gap:18px; justify-content:space-between; align-items:center; }
    .checkout-hero h1 { margin:0; font-size:2rem; color:#fff; }
    .checkout-hero p { margin:0; color:rgba(255,255,255,.75); max-width:520px; }
    .checkout-hero .badge { text-transform:uppercase; letter-spacing:.28em; font-size:.65rem; color:#ffb347; }

    .checkout-layout { display:grid; gap:20px; grid-template-columns: minmax(0,1fr) 320px; }
    @media (max-width:1024px) { .checkout-layout { grid-template-columns:1fr; } }

    .checkout-card { border-radius:24px; border:1px solid rgba(255,255,255,.08); background:linear-gradient(180deg,rgba(3,5,14,.95),rgba(9,12,22,.9)); padding:24px; box-shadow:0 25px 45px rgba(0,0,0,.4); color:#fff; }
    .checkout-card h2 { margin:0 0 12px; font-size:1.35rem; }
    .checkout-card p { margin:0 0 18px; color:#c3c8dc; }

    .checkout-form { display:grid; gap:16px; }
    .checkout-form label { display:grid; gap:6px; text-transform:uppercase; letter-spacing:.22em; font-size:.68rem; color:#9ba3c3; }
    .checkout-form input,
    .checkout-form select { border-radius:14px; border:1px solid rgba(255,255,255,.08); padding:12px; background:#050714; color:#f7f8ff; font-size:.9rem; transition:border-color .2s; }
    .checkout-form input:focus,
    .checkout-form select:focus { outline:none; border-color:#ffb347; box-shadow:0 0 0 2px rgba(255,179,71,.3); }

    .checkout-hint { border-radius:18px; border:1px dashed rgba(255,255,255,.15); padding:16px; background:rgba(255,255,255,.02); font-size:.82rem; color:#c0c6dc; }

    .checkout-actions { display:flex; flex-wrap:wrap; gap:12px; justify-content:flex-end; }
    .checkout-btn {
      border:none;
      font-family:'Lato','Open Sans',sans-serif;
      font-size:.85rem;
      color:#fff;
      background:none;
      cursor:pointer;
      padding:14px 48px 14px 92px;
      display:inline-flex;
      text-transform:uppercase;
      letter-spacing:.18em;
      font-weight:700;
      outline:none;
      position:relative;
      text-decoration:none;
      border-radius:12px;
      transition:all .3s ease;
      min-width:250px;
      justify-content:flex-start;
      align-items:center;
      gap:16px;
    }
    .checkout-btn:after { display:none; }
    .checkout-btn:before {
      font-family:'FontAwesome';
      line-height:1;
      position:absolute;
      left:26px;
      font-size:1.3rem;
    }
    .checkout-btn.btn-outline {
      background:rgba(255,255,255,.06);
      color:#d8dff3;
      border:1px solid rgba(255,255,255,.16);
    }
    .checkout-btn.btn-outline:before { content:"\f017"; }
    .checkout-btn.btn-outline:hover { filter:brightness(1.08); }

    .checkout-btn.btn-success {
      background:linear-gradient(120deg,#c53030,#9b2c2c);
      color:#ffe9e9;
    }
    .checkout-btn.btn-success:before { content:"\f09d"; }
    .checkout-btn.btn-success:hover { filter:brightness(1.05); }

    .checkout-summary { border-radius:24px; border:1px solid rgba(255,255,255,.08); background:linear-gradient(180deg,rgba(5,9,20,.95),rgba(11,16,32,.9)); padding:24px; color:#fff; box-shadow:0 20px 40px rgba(0,0,0,.35); }
    .checkout-summary h3 { margin:0 0 14px; font-size:1.2rem; }
    .summary-list { display:grid; gap:12px; }
    .summary-list div { border-bottom:1px solid rgba(255,255,255,.05); padding-bottom:10px; }
    .summary-list span { display:block; text-transform:uppercase; letter-spacing:.2em; font-size:.64rem; color:#8b92af; }
    .summary-list strong { display:block; margin-top:4px; font-size:1rem; color:#f7f8ff; }
  </style>

  <div class="checkout-page">
    <div class="checkout-hero">
      <div class="checkout-hero-content">
        <div>
          <span class="badge">Infinity Pay</span>
          <h1>Finalizar compra</h1>
          <p>Geraremos o pagamento direto na Infinity Pay. Assim que a confirmação chegar, os e-coin serão liberados automaticamente.</p>
        </div>
        <div>
          <span class="badge">Pacote selecionado</span>
          <h2 style="margin:6px 0 0;font-size:1.4rem;">{{ $package->name }}</h2>
        </div>
      </div>
    </div>

    <div class="checkout-layout">
      <section class="checkout-card">
        <h2>Dados do pagador</h2>
        <p>Utilize informações corretas para evitar atrasos na compensação do pagamento.</p>

        <form method="POST" action="{{ route('donations.infinity.store', $package->slug) }}" class="checkout-form">
          @csrf

          <label>
            Nome completo
            <input type="text" name="payer_name" value="{{ old('payer_name', $player['UserName'] ?? $player['ID']) }}" required>
          </label>

          <label>
            CPF ou CNPJ
            <input type="text" name="payer_document" value="{{ old('payer_document') }}" placeholder="Somente números" required>
          </label>

          <label>
            Telefone
            <input type="text" name="payer_phone" value="{{ old('payer_phone') }}" placeholder="DDD + número">
          </label>

          <label>
            E-mail
            <input type="email" name="payer_email" value="{{ old('payer_email', $player['email'] ?? '') }}" placeholder="email@exemplo.com">
          </label>

          <label>
            CEP
            <input type="text" name="address_zip" value="{{ old('address_zip') }}" placeholder="Opcional">
          </label>

          <label>
            Número
            <input type="text" name="address_number" value="{{ old('address_number') }}" placeholder="Opcional">
          </label>

          <label>
            Complemento
            <input type="text" name="address_complement" value="{{ old('address_complement') }}" placeholder="Apartamento, bloco...">
          </label>

          <div class="checkout-hint">
            <strong>Importante:</strong>
            <ul style="margin:6px 0 0 18px;">
              <li>O cliente escolhe Pix, boleto ou cartão diretamente no checkout da Infinity Pay.</li>
              <li>Após o pagamento, a Infinity redireciona de volta para o site com o comprovante.</li>
              <li>Guarde o código do pedido para qualquer atendimento futuro.</li>
            </ul>
          </div>

          <div class="checkout-actions">
            <a href="{{ route('donations.index') }}" class="checkout-btn btn-outline">Cancelar</a>
            <button type="submit" class="checkout-btn btn-success">Gerar pagamento</button>
          </div>
        </form>
      </section>

      <aside class="checkout-summary">
        <h3>Resumo do pacote</h3>
        <div class="summary-list">
          <div>
            <span>Pacote</span>
            <strong>{{ $package->name }}</strong>
          </div>
          <div>
            <span>Preço</span>
            <strong>{{ strtoupper($package->currency) }} {{ $package->formatted_price }}</strong>
          </div>
          <div>
            <span>E-coin recebido</span>
            <strong>{{ number_format($package->ecoin) }}</strong>
          </div>
          <div>
            <span>Descrição</span>
            <strong>{{ $package->description ?: 'Sem descrição adicional.' }}</strong>
          </div>
        </div>
      </aside>
    </div>
  </div>
@endsection
