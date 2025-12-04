@extends('layouts.app')

@section('title', 'Notícias')

@section('content')
  @php
    $items = collect($news->items());
    $featured = $items->take(3);
    $gridItems = $items->slice(0);
  @endphp

  <style>
    .newsPage-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:22px; margin-top:35px; }
    .newsCard { background:rgba(0,0,0,.82); border:1px solid rgba(255,255,255,.05); border-radius:18px; overflow:hidden; display:flex; flex-direction:column; box-shadow:0 20px 40px rgba(0,0,0,.45); }
    .newsCard figure { position:relative; padding-top:55%; margin:0; overflow:hidden; }
    .newsCard figure img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; transition:transform .4s ease; }
    .newsCard:hover figure img { transform:scale(1.05); }
    .newsCard-body { padding:20px 22px 26px; display:flex; flex-direction:column; flex:1; }
    .newsCard-body .news-date { text-transform:uppercase; letter-spacing:.28em; font-size:10px; color:#a7a7a7; margin-bottom:10px; }
    .newsCard-body h3 { margin:0 0 10px; font-size:22px; font-weight:600; line-height:1.3; color:#fff; }
    .newsCard-body p { color:#b3b3b3; margin:0 0 18px; flex:1; }
    .newsCard-body .readmore { display:inline-flex; align-items:center; gap:10px; text-transform:uppercase; letter-spacing:.18em; font-size:11px; color:#fbbf24; }
    .newsCard-body .readmore:after { content:""; width:30px; height:1px; background:#fbbf24; }
    .newsFilters { margin-top:30px; display:flex; flex-wrap:wrap; gap:12px; align-items:center; }
    .newsFilters span { text-transform:uppercase; letter-spacing:.22em; font-size:11px; color:#8a8a8a; }
    .newsFilters .rang-button { cursor:pointer; }
    .news-pagination { margin:40px 0 10px; text-align:center; }
    .newsPage-featured .newsBlockContainer-right { min-height:530px; }
    .newsPage-featured .news-list a .news-type { text-transform:uppercase; }
  </style>

  <div class="breadcrumbs">
    <a href="{{ route('home') }}">Home</a> <span></span> <strong>Notícias</strong>
  </div>

  <div class="newsBlockContainer flex-s newsPage-featured">
    <div class="newsBlockContainer-left">
      <div class="swiper-container swiper-news">
        <div class="swiper-wrapper">
          @forelse($featured as $item)
            @php
              $image = $item->image ? asset($item->image) : asset('images/bg-fon.jpg');
              $date = optional($item->published_at ?? $item->created_at)->format('d/m/Y');
              $summary = $item->excerpt ?: ($item->content ? \Illuminate\Support\Str::limit(strip_tags($item->content), 90) : '');
            @endphp
            <div class="swiper-slide" style="background-image:url('{{ $image }}')">
              <div class="sliderNewsBlock">
                <a href="{{ route('news.show', $item->slug) }}" class="playButton" aria-label="Ler notícia"></a>
                <h3>{{ $item->title }}</h3>
                <p>{{ $summary }}</p>
                <span class="news-date">{{ $date }}</span>
              </div>
            </div>
          @empty
            <div class="swiper-slide" style="background-image:url('{{ asset('images/bg-fon.jpg') }}')">
              <div class="sliderNewsBlock">
                <h3>Sem notícias</h3>
                <p>Em breve novas atualizações.</p>
              </div>
            </div>
          @endforelse
        </div>
        <div class="swiperNews-nav">
          <div class="swiper-pagination"></div>
          <div class="swiper-button-next swiper-buttons"></div>
          <div class="swiper-button-prev swiper-buttons"></div>
        </div>
      </div>
    </div>
    <div class="newsBlockContainer-right">
      <div class="newsTitle">
        NEWS
        <a href="{{ route('news') }}">latest</a>
      </div>
      <a href="{{ route('rankings') }}" class="weeklyButton">
        <p>[ destaque da semana ]</p>
        <span>{{ optional($featured->first())->title ?? 'Ranking atualizado' }}</span>
      </a>
      <div class="news-list">
        @forelse($items as $item)
          @php
            $date = optional($item->published_at ?? $item->created_at)->format('d / m');
            $tag = $supportsCategory ? strtoupper($item->category ?? 'News') : 'NEWS';
            $colorClass = ['NEWS'=>'color-green','EVENT'=>'color-orange','UPDATE'=>'color-blue'][$tag] ?? 'color-green';
          @endphp
          <a href="{{ route('news.show', $item->slug) }}" title="{{ $item->title }}">
            <span class="news-type {{ $colorClass }}">[ {{ $tag }} ]</span>
            <span class="news-title">{{ $item->title }}</span>
            <span class="news-date">{{ $date }}</span>
          </a>
        @empty
          <p class="news-empty">Nenhuma notícia encontrada.</p>
        @endforelse
      </div>
      <a href="{{ $news->url(1) }}" class="moreNews flex-c-c"><span>[ Mais notícias ]</span></a>
    </div>
  </div>

  @if($supportsCategory && $categories->isNotEmpty())
    <div class="newsFilters">
      <span>Filtrar por categoria:</span>
      <div class="rankingTabs flex">
        <div class="rang-button {{ !$activeCategory ? 'active' : '' }}">
          <a href="{{ route('news') }}">Todas</a>
        </div>
        @foreach($categories as $category)
          <div class="rang-button {{ $activeCategory === $category->slug ? 'active' : '' }}">
            <a href="{{ route('news', ['categoria' => $category->slug]) }}">{{ $category->name }}</a>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <div class="newsPage-grid">
    @forelse($gridItems as $item)
      @php
        $image = $item->image ? asset($item->image) : asset('images/bg-fon.jpg');
        $date = optional($item->published_at ?? $item->created_at)->format('d/m/Y');
        $summary = $item->excerpt ?: ($item->content ? \Illuminate\Support\Str::limit(strip_tags($item->content), 140) : '');
      @endphp
      <article class="newsCard">
        <figure><img src="{{ $image }}" alt="{{ $item->title }}"></figure>
        <div class="newsCard-body">
          <span class="news-date">{{ $date }}</span>
          <h3>{{ $item->title }}</h3>
          @if($summary)
            <p>{{ $summary }}</p>
          @endif
          <a class="readmore" href="{{ route('news.show', $item->slug) }}">Ler notícia</a>
        </div>
      </article>
    @empty
      <p>Sem notícias para exibir.</p>
    @endforelse
  </div>

  <div class="news-pagination">
    {{ $news->links() }}
  </div>
@endsection
