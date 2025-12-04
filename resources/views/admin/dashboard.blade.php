@extends('layouts.admin')

@section('content')
  <div class="stack">
    <h1>Painel Admin</h1>
    <p>Bem-vindo, {{ auth()->user()->name ?? 'Admin' }}.</p>

    <div class="card">
      <h2>Atalhos</h2>
      <ul>
        <li><a href="{{ route('admin.slides.index') }}">Slides do Herói</a></li>
        <li><a href="{{ route('admin.news.index') }}">Gerenciar Notícias</a></li>
        <li><a href="{{ route('admin.donation-packages.index') }}">Pacotes de doação</a></li>
        <li><a href="{{ route('admin.store-items.index') }}">Gerenciar Itens da loja</a></li>
        <li><a href="{{ route('admin.store-categories.index') }}">Categorias da loja</a></li>
      </ul>
    </div>

    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button class="btn" type="submit">Sair</button>
    </form>
  </div>
@endsection
