@extends('layouts.admin')

@section('content')
  <div class="stack" style="gap:20px">
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px">
      <div>
        <h1 style="margin:0;font-size:1.6rem">Pacotes de doacao</h1>
        <p style="margin:4px 0 0; color:rgba(200,205,230,.7)">Gerencie os pacotes disponiveis na pagina de doacoes.</p>
      </div>
      <a class="btn btn-primary" href="{{ route('admin.donation-packages.create') }}">Novo pacote</a>
    </div>

    @if (session('success'))
      <div class="card" style="border-color:#166534;color:#bbf7d0;background:rgba(22,101,52,.15)">
        {{ session('success') }}
      </div>
    @endif

    <div class="card" style="overflow-x:auto">
      <table style="width:100%; border-collapse:separate; border-spacing:0 8px">
        <thead style="text-transform:uppercase; font-size:.72rem; letter-spacing:.12em; color:rgba(180,186,220,.75)">
          <tr>
            <th style="padding:12px 16px; text-align:left">Pacote</th>
            <th style="padding:12px 16px; text-align:left">Preco</th>
            <th style="padding:12px 16px; text-align:left">E-coin</th>
            <th style="padding:12px 16px; text-align:left">Estoque</th>
            <th style="padding:12px 16px; text-align:left">Destaque</th>
            <th style="padding:12px 16px; text-align:left">Status</th>
            <th style="padding:12px 16px; text-align:right">Acoes</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($packages as $package)
            <tr style="background:rgba(14,18,34,.85); border:1px solid rgba(110,120,190,.25)">
              <td style="padding:14px 16px; border-left:1px solid rgba(110,120,190,.25); border-top-left-radius:10px; border-bottom-left-radius:10px">
                <strong>{{ $package->name }}</strong>
                <div style="font-size:.78rem; color:rgba(190,196,230,.7)">Slug: {{ $package->slug }}</div>
              </td>
              <td style="padding:14px 16px">
                {{ strtoupper($package->currency) }} {{ $package->formatted_price }}
              </td>
              <td style="padding:14px 16px">
                {{ number_format($package->ecoin) }}
              </td>
              <td style="padding:14px 16px">
                {{ $package->stock !== null ? number_format($package->stock) : 'Ilimitado' }}
              </td>
              <td style="padding:14px 16px">
                @if ($package->badge_label)
                  <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:999px;background:rgba(250,204,21,.1);color:#facc15;font-size:.72rem">{{ $package->badge_label }}</span>
                @else
                  <span style="color:rgba(180,186,220,.6);font-size:.75rem">Sem destaque</span>
                @endif
              </td>
              <td style="padding:14px 16px">
                @if ($package->is_active)
                  <span style="color:#4ade80;font-weight:600">Ativo</span>
                @else
                  <span style="color:#f87171;font-weight:600">Inativo</span>
                @endif
              </td>
              <td style="padding:10px 16px; border-right:1px solid rgba(110,120,190,.25); border-top-right-radius:10px; border-bottom-right-radius:10px">
                <div style="display:flex; justify-content:flex-end; gap:10px">
                  <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.donation-packages.edit', $package) }}">Editar</a>
                  <form method="POST" action="{{ route('admin.donation-packages.destroy', $package) }}" onsubmit="return confirm('Remover este pacote?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="padding:24px; text-align:center; color:rgba(180,188,225,.7)">
                Nenhum pacote cadastrado ainda.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $packages->withQueryString()->links() }}
  </div>
@endsection
