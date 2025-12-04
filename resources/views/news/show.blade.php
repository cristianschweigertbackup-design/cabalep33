@extends('layouts.app')

@section('content')
  <div class="stack">
    <div class="card">
      <div class="meta">
        {{ optional($post->published_at)->format('d/m/Y') ?? $post->created_at->format('d/m/Y') }}
        @if($post->category)
          · {{ \Illuminate\Support\Str::title($post->category) }}
        @endif
      </div>
      <h1 style="margin: 4px 0 8px">{{ $post->title }}</h1>
      @if($post->image)
        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" style="max-width:100%;border-radius:8px;margin:8px 0">
      @endif
      @if($post->excerpt)
        <p class="meta">{{ $post->excerpt }}</p>
      @endif
      <div style="margin-top:12px">{!! nl2br(e($post->content)) !!}</div>
    </div>
    <p><a class="btn" href="{{ route('news') }}">Voltar</a></p>
  </div>
@endsection
