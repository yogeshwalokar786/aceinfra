<div class="container hero-container">
  @if ($slide->eyebrow || $slide->title || $slide->subtitle)
    <div class="hero-top">
      @if ($slide->eyebrow)<div class="eyebrow">{{ $slide->eyebrow }}</div>@endif
      @if ($slide->title)<h1 class="hero-title">{!! $slide->title !!}</h1>@endif
      @if ($slide->subtitle)<p class="hero-sub">{{ $slide->subtitle }}</p>@endif
    </div>
  @else
    <div></div>
  @endif

  @php
    $hasBtn1 = ! empty($slide->btn1_text);
    $hasBtn2 = ! empty($slide->btn2_text);
    $hasStat1 = ! empty($slide->stat1_val) || ! empty($slide->stat1_label);
    $hasStat2 = ! empty($slide->stat2_val) || ! empty($slide->stat2_label);
    $hasStat3 = ! empty($slide->stat3_val) || ! empty($slide->stat3_label);
  @endphp

  @if ($hasBtn1 || $hasBtn2 || $hasStat1 || $hasStat2 || $hasStat3)
    <div class="hero-bottom">
      @if ($hasBtn1 || $hasBtn2)
        <div class="hero-cta-row">
          @if ($hasBtn1)
            <a href="{{ $slide->btn1_url ?: route('projects') }}" class="slick-btn gold">
              {{ $slide->btn1_text }} <i class="fa-solid fa-arrow-right"></i>
            </a>
          @endif
          @if ($hasBtn2)
            <a href="{{ $slide->btn2_url ?: route('about') }}" class="slick-btn white">
              {{ $slide->btn2_text }}
            </a>
          @endif
        </div>
      @endif

      @if ($hasStat1 || $hasStat2 || $hasStat3)
        <div class="hero-meta-strip">
          @if ($hasStat1)<div><strong>{{ $slide->stat1_val }}</strong><span>{{ $slide->stat1_label }}</span></div>@endif
          @if ($hasStat2)<div><strong>{{ $slide->stat2_val }}</strong><span>{{ $slide->stat2_label }}</span></div>@endif
          @if ($hasStat3)<div><strong>{{ $slide->stat3_val }}</strong><span>{{ $slide->stat3_label }}</span></div>@endif
        </div>
      @endif
    </div>
  @endif
</div>
