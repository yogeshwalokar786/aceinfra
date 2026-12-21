@php
  $dir = \App\Models\DirectorSetting::current();
  $showDir = $dir ? $dir->is_active : true;
  $dName = $dir->name ?? 'Mr. Mahesh Balpande';
  $dRole = $dir->role ?? 'Managing Director';
  $dEdu = $dir->education ?? null;
  $dPhoto = $dir->photo ?? 'assets/img/director-placeholder.svg';
  $dEyebrow = $dir->eyebrow ?? "From The Director's Desk";
  $dTitle = $dir->title ?? 'Building land assets with <span>integrity &amp; clarity</span>';
  $dQuote = $dir->quote ?? '“At Ace Infra Private Limited, every plotted layout begins with one non-negotiable promise — 30-year vetted legal titles, infrastructure completed before handover, and growth corridors built for generational value.”';
  $dNote = $dir->note ?? 'Our engineering and legal teams personally audit every parcel before launch so families and investors can register with complete confidence.';
  $dStats = array_filter([
    ['val' => $dir->stat1_val ?? '18+ Years', 'label' => $dir->stat1_label ?? 'Land & Infra Leadership'],
    ['val' => $dir->stat2_val ?? '24+ Layouts', 'label' => $dir->stat2_label ?? 'Zero-Dispute Handover'],
    ['val' => $dir->stat3_val ?? '650+ Acres', 'label' => $dir->stat3_label ?? 'Master-Planned'],
  ], fn ($s) => !empty($s['val']));
@endphp

@if ($showDir)
  <!-- Director's Desk Section -->
  <section class="sec-pad director-section" id="director">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-5">
          <div class="director-card">
            <div class="director-photo">
              <img src="{{ asset($dPhoto ?: 'assets/img/director-placeholder.svg') }}" alt="{{ $dName }}" width="400" height="400" loading="lazy" decoding="async" />
            </div>
            <div class="director-badge">
              <span>{{ $dRole }}</span>
              <strong>{{ $dName }}</strong>
              @if (!empty($dEdu))
                <small class="d-block mt-1" style="color:#cbd5e1;font-size:11.5px;">{{ $dEdu }}</small>
              @endif
            </div>
          </div>
        </div>
        <div class="col-lg-6 offset-lg-1">
          @if (!empty($dEyebrow))
            <div class="eyebrow">{{ $dEyebrow }}</div>
          @endif
          @if (!empty($dTitle))
            <h2 class="sec-title">{!! $dTitle !!}</h2>
          @endif
          @if (!empty($dQuote))
            <blockquote class="director-quote">{{ $dQuote }}</blockquote>
          @endif
          @if (!empty($dNote))
            <p class="director-note">{{ $dNote }}</p>
          @endif
          @if (count($dStats))
            <div class="director-highlights">
              @foreach ($dStats as $st)
                <div class="dh-item"><strong>{{ $st['val'] }}</strong><span>{{ $st['label'] }}</span></div>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
@endif
