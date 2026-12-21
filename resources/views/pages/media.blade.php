@extends('layouts.app')

@section('title', 'Media & Press Clippings — Ace Infra Private Limited')

@section('content')
  @include('partials.page-hero', [
    'pageKey' => 'media',
    'defaultBreadcrumb' => 'Media',
    'defaultTitle' => 'Drone Tours &amp; <span>Site Gallery</span>',
    'defaultSubtitle' => 'Inspect real site progress, completed entrance boulevards, road infrastructure, and aerial walkthroughs across our active layouts.',
  ])

  @php
    $videos = [];
    if ($featured && $featured->is_active) {
      if (is_array($featured->videos) && count($featured->videos)) {
        $videos = array_values(array_filter($featured->videos, fn ($v) => !empty($v['video_path'])));
      } elseif (!empty($featured->video_path)) {
        $videos = [[
          'video_path' => $featured->video_path,
          'poster_path' => $featured->poster_path,
          'eyebrow' => $featured->eyebrow,
          'title' => $featured->title,
          'description' => $featured->description,
          'btn_text' => $featured->btn_text,
          'btn_url' => $featured->btn_url,
        ]];
      }
    }
  @endphp

  @if (count($videos))
    <!-- Featured Drone Videos -->
    <section class="sec-pad">
      <div class="container d-grid gap-5">
        @foreach ($videos as $idx => $vid)
          <div class="row align-items-center gy-4">
            <div class="col-lg-7 {{ $idx % 2 === 1 ? 'order-lg-2' : '' }}">
              <div class="rounded-4 overflow-hidden border" style="border-color: rgba(11,17,30,0.12) !important;">
                <video class="w-100 d-block" controls muted loop playsinline @if(!empty($vid['poster_path'])) poster="{{ asset($vid['poster_path']) }}" @endif style="max-height: 400px; object-fit: cover;">
                  <source src="{{ asset($vid['video_path']) }}" type="video/mp4" />
                </video>
              </div>
            </div>
            <div class="col-lg-5 {{ $idx % 2 === 1 ? 'order-lg-1 pe-lg-4' : 'ps-lg-4' }}">
              @if (!empty($vid['eyebrow']))
                <div class="eyebrow">{{ $vid['eyebrow'] }}</div>
              @endif
              @if (!empty($vid['title']))
                <h2 class="sec-title">{!! $vid['title'] !!}</h2>
              @endif
              @if (!empty($vid['description']))
                <p>{{ $vid['description'] }}</p>
              @endif
              @if (!empty($vid['btn_text']) && !empty($vid['btn_url']))
                <a href="{{ url($vid['btn_url']) }}" class="slick-btn gold mt-2">{{ $vid['btn_text'] }} <i class="fa-solid fa-arrow-right"></i></a>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    </section>
  @endif

  <!-- Newspaper Clippings Archive -->
  <section class="sec-pad" style="background-color: var(--c-surface); border-top: 1px solid var(--c-border);">
    <div class="container">
      <div class="row align-items-end gy-3 mb-4">
        <div class="col-lg-7">
          <div class="eyebrow">In The News</div>
          <h2 class="sec-title mb-0">Press &amp; <span>newspaper clippings</span></h2>
        </div>
        <div class="col-lg-5">
          <p class="mb-0">Editorial coverage, RERA milestones, and regional real-estate features highlighting Ace Infra Private Limited across leading publications.</p>
        </div>
      </div>

      <!-- Coverage Stats Strip -->
      <div class="press-stats-strip">
        <div class="press-stat-item">
          <span class="press-stat-val">{{ $clippings->count() }}</span>
          <span class="press-stat-lbl">Featured Clippings</span>
        </div>
        <div class="press-stat-item">
          <span class="press-stat-val">{{ $publications->count() }}</span>
          <span class="press-stat-lbl">Leading Publications</span>
        </div>
        <div class="press-stat-item">
          <span class="press-stat-val">100%</span>
          <span class="press-stat-lbl">Verified Archives</span>
        </div>
      </div>

      <!-- Clippings Grid -->
      <div class="row g-4" id="pressClippingsGrid">
        @foreach ($clippings as $clip)
          <div class="col-lg-4 col-md-6 press-item" data-pub="{{ $clip->publication }}">
            @php
              $rawImg = $clip->image ?: 'assets/img/press-placeholder.svg';
              $clipImg = asset(file_exists(public_path($rawImg)) ? $rawImg : 'assets/img/press-placeholder.svg');
            @endphp
            <article class="press-card" data-img="{{ $clipImg }}" data-title="{{ $clip->title }}" data-pub="{{ $clip->publication }}" data-date="{{ $clip->published_date }}">
              <div class="press-card-img">
                <img src="{{ $clipImg }}" alt="{{ $clip->title }}" loading="lazy" />
                <span class="press-zoom-badge"><i class="fa-solid fa-magnifying-glass-plus"></i> Read Cutout</span>
              </div>
              <div class="press-card-body">
                <div class="press-meta">
                  <span class="press-pub">{{ $clip->publication }}</span>
                  <span class="press-date">{{ $clip->published_date }}</span>
                </div>
                <h3 class="press-title">{{ $clip->title }}</h3>
              </div>
            </article>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Lightbox Modal -->
  <div class="modal fade" id="mediaLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content" style="background: #18191c; color: #fff; border: 1px solid rgba(201, 162, 39,0.3); border-radius: 6px; overflow: hidden;">
        <div class="modal-header border-bottom" style="border-color: rgba(255,255,255,0.12) !important;">
          <div>
            <span class="press-pub d-block mb-1" id="lightboxMeta">Publication</span>
            <h5 class="modal-title text-white fs-6 mb-0" id="lightboxCaption">Headline</h5>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-3 text-center" style="background: #0d0e10;">
          <img id="lightboxImg" src="" alt="Newspaper Cutout" class="img-fluid rounded" style="max-height: 72vh;" />
        </div>
      </div>
    </div>
  </div>
@endsection
