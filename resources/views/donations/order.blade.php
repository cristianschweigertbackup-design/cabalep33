@extends('layouts.app')

@section('content')
  @php use Illuminate\Support\Str; @endphp
  @php $gatewayLabel = $order->provider === 'infinitypay' ? 'Infinity Pay' : 'PagHiper'; @endphp
  <style>
    .order-wrapper { display:grid; gap:24px; grid-template-columns: minmax(0,1fr) 320px; align-items:start; color:#eef1ff; }
    .order-panel { background: rgba(12,18,34,.92); border:1px solid rgba(110,120,190,.28); border-radius:24px; padding:26px; box-shadow:0 28px 60px rgba(6,8,20,.5); display:grid; gap:20px; }
    .order-panel h1 { margin:0; font-size:1.7rem; }
    .order-steps { display:grid; gap:16px; }
    .order-card { background: rgba(16,22,40,.9); border:1px solid rgba(110,120,190,.28); border-radius:18px; padding:18px 20px; display:grid; gap:12px; }
    .order-card strong { text-transform:uppercase; letter-spacing:.16em; font-size:.72rem; color:rgba(205,210,240,.7); }
    .order-code { font-size:1.05rem; font-weight:700; letter-spacing:.08em; }
    .status-chip { display:inline-flex; align-items:center; justify-content:center; min-width:130px; padding:7px 14px; border-radius:8px; font-size:.7rem; text-transform:uppercase; letter-spacing:.14em; font-weight:700; border:1px solid transparent; }
    .status-chip.status-warning { background:#fde68a; color:#92400e; border-color:#f59e0b; }
    .status-chip.status-info { background:#bfdbfe; color:#1e3a8a; border-color:#3b82f6; }
    .status-chip.status-success { background:#bbf7d0; color:#14532d; border-color:#22c55e; }
    .status-chip.status-danger { background:#fecaca; color:#7f1d1d; border-color:#ef4444; }
    .order-actions { display:flex; gap:12px; flex-wrap:wrap; }
    .order-actions a, .order-actions button { padding:12px 22px; border-radius:14px; letter-spacing:.12em; font-weight:700; text-transform:uppercase; font-size:.82rem; text-decoration:none; }
    .order-actions .primary { background: linear-gradient(120deg, rgba(34,197,94,.9), rgba(16,185,129,.88)); color:#062818; border:none; transition:transform .2s ease, box-shadow .2s ease, filter .2s ease; border-radius:8px; padding:10px 20px; font-size:.76rem; letter-spacing:.1em; }
    .order-actions .primary:hover { transform:translateY(-2px); filter:brightness(1.02); box-shadow:0 16px 32px rgba(16,185,129,.28); }
    .order-actions .outline { border:1px solid rgba(110,120,190,.35); color:rgba(205,210,240,.85); background:none; }
    .order-side { background: rgba(12,18,34,.92); border:1px solid rgba(110,120,190,.28); border-radius:22px; padding:24px; display:grid; gap:16px; }
    .order-side h2 { margin:0; font-size:1.1rem; letter-spacing:.08em; }
    .order-side dl { margin:0; display:grid; gap:12px; }
    .order-side dt { font-size:.7rem; letter-spacing:.16em; text-transform:uppercase; color:rgba(205,210,240,.65); }
    .order-side dd { margin:0; font-size:.9rem; }
    .order-helper { background: rgba(18,24,42,.9); border:1px dashed rgba(110,120,190,.35); border-radius:18px; padding:18px; font-size:.82rem; color:rgba(205,210,240,.75); }
    .qr-wrapper { display:grid; place-items:center; background:rgba(10,14,28,.9); border:1px solid rgba(110,120,190,.35); border-radius:18px; padding:18px; }
    .qr-wrapper img { width:220px; height:220px; object-fit:contain; }
    .order-copy { background:rgba(10,14,28,.9); border:1px solid rgba(110,120,190,.35); border-radius:16px; padding:14px; font-family:monospace; font-size:.85rem; word-break:break-word; color:#f8f9ff; }
    .order-copy small { display:block; color:rgba(205,210,240,.65); margin-bottom:8px; text-transform:uppercase; letter-spacing:.12em; font-size:.7rem; }
    @media (max-width: 980px) { .order-wrapper { grid-template-columns:1fr; } }
  </style>

  <div id="order-status-watcher"
       data-endpoint="{{ route('donations.orders.status', $order->order_code) }}"
       data-current-status="{{ $order->status }}"
       data-success-statuses='@json([\App\Models\DonationOrder::STATUS_PAID, \App\Models\DonationOrder::STATUS_CREDITED])'
       data-interval="7000"
       hidden></div>

  <div class="order-wrapper">
    @php
      $statusKey = $order->status;
      $statusLabel = $statusLabels[$statusKey] ?? strtoupper(str_replace('_',' ',$statusKey));
      $statusClass = $statusClasses[$statusKey] ?? 'status-info';
    @endphp
    <section class="order-panel">
      <div>
        <h1>Detalhes do pagamento</h1>
        <p style="margin:6px 0 0; color:rgba(205,210,240,.75);">Pedido <span class="order-code">{{ $order->order_code }}</span></p>
        <p style="margin:4px 0 0; color:rgba(205,210,240,.6); font-size:.85rem;">Processado via <strong>{{ $gatewayLabel }}</strong></p>
      </div>

      <div class="order-card">
        <strong>Status atual</strong>
        <span class="status-chip {{ $statusClass }}" data-order-status>{{ $statusLabel }}</span>
        <p style="margin:0; color:rgba(205,210,240,.72); font-size:.88rem;">
          @if ($order->status === \App\Models\DonationOrder::STATUS_WAITING_PAYMENT)
            Aguarde a confirmação após efetuar o pagamento.
          @elseif ($order->status === \App\Models\DonationOrder::STATUS_PAID)
            Pagamento confirmado! O crédito será liberado em instantes.
          @elseif ($order->status === \App\Models\DonationOrder::STATUS_CREDITED)
            Tudo certo! Os e-coins já foram creditados na sua conta.
          @elseif ($order->status === \App\Models\DonationOrder::STATUS_CANCELLED)
            O pedido foi cancelado. Você pode gerar um novo pagamento.
          @elseif ($order->status === \App\Models\DonationOrder::STATUS_EXPIRED)
            O pagamento venceu. Gere um novo pedido para continuar.
          @else
            Estamos processando as informações do seu pagamento.
          @endif
        </p>
      </div>

      @php
        $paymentLink = $payment['link'] ?? null;
        $isLink = $paymentLink && Str::startsWith($paymentLink, ['http://','https://']);
        $copyCode = $payment['copy_code'] ?? null;
        $qrImage = $payment['qr_code'] ?? null;
        $isSettled = in_array(
          $order->status,
          [
            \App\Models\DonationOrder::STATUS_PAID,
            \App\Models\DonationOrder::STATUS_CREDITED,
          ],
          true
        );
        $showPaymentInstructions = !$isSettled && ($paymentLink || $copyCode || $order->digitable_line || $qrImage);
      @endphp
      @if ($showPaymentInstructions)
        <div class="order-card">
          <strong>Como pagar</strong>
          @if ($order->digitable_line)
            <div>
              <span style="display:block;font-size:.76rem;color:rgba(205,210,240,.7);margin-bottom:6px;">Linha digitável</span>
              <code style="font-size:1rem;word-break:break-word;">{{ $order->digitable_line }}</code>
            </div>
          @endif
          @if ($paymentLink && $isLink)
            <div class="order-actions" style="margin-top:8px;">
              <a class="primary" href="{{ $paymentLink }}" target="_blank" rel="noopener">Abrir boleto / link de pagamento</a>
            </div>
          @endif
          @if ($copyCode && !$isLink)
            <div class="order-copy">
              <small>Código pix copia e cola</small>
              <div>{{ $copyCode }}</div>
            </div>
          @endif
          @if ($qrImage)
            <div class="qr-wrapper">
              @if(Str::startsWith($qrImage, ['http://', 'https://']))
                <img src="{{ $qrImage }}" alt="QR Code {{ $gatewayLabel }}">
              @else
                <img src="data:image/png;base64,{{ $qrImage }}" alt="QR Code {{ $gatewayLabel }}">
              @endif
              <small style="margin-top:10px;color:rgba(205,210,240,.65);">Escaneie com seu app de banco para pagar via Pix.</small>
            </div>
          @endif
        </div>
      @endif

      @if (session('success'))
        <div class="order-card" style="border-color:rgba(34,197,94,.4);background:rgba(22,163,74,.2);color:#dcfce7;">
          <strong>Sucesso</strong>
          <p style="margin:0;">{{ session('success') }}</p>
        </div>
      @endif

      <div class="order-helper">
        <strong>Dicas:</strong>
        <ul style="margin:6px 0 0 18px;">
          <li>Pagamento via Pix costuma ser reconhecido em poucos minutos.</li>
          <li>Guarde o comprovante. Em caso de dúvidas, informe o código do pedido.</li>
          <li>Se o status não mudar após 1 hora, abra um chamado com nossa equipe.</li>
        </ul>
      </div>

      <div class="order-actions" style="justify-content:flex-start;">
        <a class="outline" href="{{ route('donations.orders.history') }}">Voltar ao histórico</a>
      </div>
    </section>

    <aside class="order-side">
      <h2>Resumo do pacote</h2>
      <dl>
        <div>
          <dt>Pacote</dt>
          <dd>{{ $package->name }}</dd>
        </div>
        <div>
          <dt>Valor</dt>
          <dd>{{ strtoupper($order->currency) }} {{ number_format($order->amount, 2, ',', '.') }}</dd>
        </div>
        <div>
          <dt>E-coin</dt>
          <dd>{{ number_format($order->ecoin) }}</dd>
        </div>
        <div>
          <dt>Gerado em</dt>
          <dd>{{ $order->created_at->format('d/m/Y H:i') }}</dd>
        </div>
        @if ($order->expires_at)
          <div>
            <dt>Válido até</dt>
            <dd>{{ $order->expires_at->format('d/m/Y H:i') }}</dd>
          </div>
        @endif
        @if ($order->paid_at)
          <div>
            <dt>Pago em</dt>
            <dd>{{ $order->paid_at->format('d/m/Y H:i') }}</dd>
          </div>
        @endif
        @if ($order->credited_at)
          <div>
            <dt>Creditado em</dt>
            <dd>{{ $order->credited_at->format('d/m/Y H:i') }}</dd>
          </div>
        @endif
      </dl>

      <a class="outline" href="{{ route('donations.index') }}">Ver outros pacotes</a>
    </aside>
  </div>
@endsection

@push('scripts')
  <script>
    (() => {
      const watcher = document.getElementById('order-status-watcher');
      if (!watcher || !window.fetch) {
        return;
      }

      const endpoint = watcher.dataset.endpoint;
      if (!endpoint) {
        return;
      }

      let currentStatus = watcher.dataset.currentStatus || '';
      const successStatuses = JSON.parse(watcher.dataset.successStatuses || '[]');
      let notified = successStatuses.includes(currentStatus);
      const statusChip = document.querySelector('[data-order-status]');
      const interval = Number(watcher.dataset.interval || 7000);
      const headers = { 'X-Requested-With': 'XMLHttpRequest' };

      const timer = setInterval(checkStatus, interval);
      checkStatus();

      async function checkStatus() {
        try {
          const response = await fetch(endpoint, { headers });
          if (response.status === 401 || response.status === 403) {
            clearInterval(timer);
            return;
          }
          if (!response.ok) {
            return;
          }
          const data = await response.json();
          if (!data || !data.status) {
            return;
          }

          if (data.status !== currentStatus) {
            currentStatus = data.status;
            updateChip(data);
          }

          if (successStatuses.includes(currentStatus) && !notified) {
            notified = true;
            triggerPaidAlert();
          }

          if (successStatuses.includes(currentStatus)) {
            clearInterval(timer);
          }
        } catch (error) {
          console.error('Order status polling failed', error);
        }
      }

      function updateChip(data) {
        if (!statusChip) {
          return;
        }
        const nextClass = data.class || '';
        statusChip.className = ['status-chip', nextClass].filter(Boolean).join(' ').trim();
        statusChip.textContent = data.label || data.status;
      }

      function triggerPaidAlert() {
        if (!window.Swal) {
          window.location.reload();
          return;
        }

        Swal.fire({
          icon: 'success',
          title: 'Pagamento concluído!',
          text: 'Confirmamos o seu pagamento e os e-coins estão sendo liberados.',
          confirmButtonText: 'Atualizar detalhes',
          confirmButtonColor: '#16a34a',
          background: 'linear-gradient(135deg, rgba(7,11,23,.96), rgba(12,18,34,.94))',
          color: '#f4f7ff',
          allowOutsideClick: false,
          allowEscapeKey: false,
        }).then(() => window.location.reload());
      }
    })();
  </script>
@endpush
