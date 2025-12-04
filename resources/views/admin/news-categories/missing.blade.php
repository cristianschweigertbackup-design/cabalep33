@extends('layouts.admin')

@section('content')
  <div class="stack" style="max-width:680px">
    <h1>Categorias de notícias</h1>
    @if(session('error'))
      <div class="card" style="border-color:#b45309;color:#fed7aa;background:rgba(180,83,9,.18)">{{ session('error') }}</div>
    @endif
    <div class="card" style="border:1px dashed rgba(148,163,184,.45);background:rgba(15,23,42,.45);color:rgba(226,232,240,.86)">
      <h2 style="margin-top:0">Migração pendente</h2>
      <p>As categorias de notícias dependem da tabela <code>news_categories</code>, que ainda não foi criada.</p>
      <ol style="margin:12px 0 0 16px;padding-left:12px;line-height:1.6">
        <li>Abra o terminal na raiz do projeto.</li>
        <li>Execute <code>php artisan migrate</code> para aplicar as novas migrações.</li>
        <li>Retorne a esta página para cadastrar e gerenciar as categorias.</li>
      </ol>
      <p style="margin-top:16px">Após migrar, você poderá associar categorias diretamente às notícias publicadas.</p>
    </div>
    <p>
      <a class="btn btn-outline-secondary" href="{{ route('admin.news.index') }}">Voltar para notícias</a>
    </p>
  </div>
@endsection
