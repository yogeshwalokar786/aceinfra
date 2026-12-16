@php
  $ph = \App\Models\PageHeader::forPage($pageKey, [
    'breadcrumb' => $defaultBreadcrumb,
    'title' => $defaultTitle,
    'subtitle' => $defaultSubtitle,
    'bg_image' => null,
  ]);
  $hasBg = ! empty($ph['bg_image']);
@endphp

<section
  class="page-hero"
  @if ($hasBg)
    style="background: linear-gradient(180deg, rgba(24, 25, 28, 0.78) 0%, rgba(24, 25, 28, 0.88) 100%), url('{{ asset($ph['bg_image']) }}') center/cover no-repeat;"
  @endif
>
  <div class="container">
    <div class="page-breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      @if (! empty($parentLabel) && ! empty($parentRoute))
        <span>/</span> <a href="{{ $parentRoute }}">{{ $parentLabel }}</a>
      @endif
      <span>/</span> <span class="current">{{ $ph['breadcrumb'] }}</span>
    </div>
    <h1 class="page-hero-title">{!! $ph['title'] !!}</h1>
    <p class="page-hero-sub">{{ $ph['subtitle'] }}</p>
  </div>
</section>
