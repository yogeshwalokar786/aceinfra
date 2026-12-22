@extends('admin.layout')

@php
  $vPoints = old('vision_points', $about->vision_points ?? ['Future-ready urban growth corridors', 'Sustainable green & water-positive layouts']);
  $mPoints = old('mission_points', $about->mission_points ?? ['30-year parent-deed & RERA transparency', 'Complete roads & utilities prior to registration']);
  $pillars = old('pillars', $about->pillars ?? [
    ['icon' => 'fa-scale-balanced', 'title' => '100% Legal Clarity', 'desc' => 'Complete 30-year EC, mother deeds, conversion orders, and RERA documentation provided upfront.'],
    ['icon' => 'fa-road', 'title' => 'Ready Civil Infra', 'desc' => 'Concrete roads, stormwater drainage, concealed power cables, and metered water ready at launch.'],
    ['icon' => 'fa-landmark', 'title' => 'Bank Pre-Approved', 'desc' => 'Pre-sanctioned plot & construction loans with SBI, HDFC, ICICI, and Axis Bank.'],
    ['icon' => 'fa-chart-line', 'title' => 'High-Growth Corridors', 'desc' => 'Strategic land selection near expressways, tech hubs, and upcoming transit rings.'],
  ]);
  $faqRows = old('faqs', $faqs->map(fn ($f) => ['question' => $f->question, 'answer' => $f->answer])->toArray());
  $storyImg = old('story_image', $about->story_image ?? 'assets/img/hero-layout-1.webp');
@endphp

@section('title', 'About Page')
@section('page_title', 'About Page Content')

@push('styles')
  <style>
    .ab-preview { width: 100%; height: 170px; border-radius: 12px; border: 1px dashed #cbd5e1; background: #f8fafc; overflow: hidden; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; color: #94a3b8; font-size: 12px; }
    .ab-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .ab-icon-box { width: 34px; height: 34px; border-radius: 9px; background: #0f172a; color: #e5c158; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 13px; }
  </style>
@endpush

@section('content')
  <form method="POST" action="{{ route('admin.about.update') }}">
    @csrf
    @method('PUT')

    <!-- Hero Banner -->
    <div class="adv-hero d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="adv-eyebrow mb-1">Content Management</div>
        <h1 class="h4 fw-bold text-white mb-1">About Page Content</h1>
        <p class="small mb-0" style="color:#94a3b8;">Manage Company Story, Vision &amp; Mission, Core Pillars, and Frequently Asked Questions.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('about') }}" target="_blank" class="adv-btn-ghost text-decoration-none" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.16);">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live
        </a>
        <button type="submit" class="adv-btn-gold">
          <i class="fa-solid fa-floppy-disk"></i> Save About Page
        </button>
      </div>
    </div>

    @if (session('success'))
      <div class="alert alert-success py-2 px-3 small mb-4">
        <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger py-2 px-3 small mb-4">{{ $errors->first() }}</div>
    @endif

    <!-- Segmented Tabs -->
    <div class="mb-4">
      <ul class="nav nav-pills adv-tabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#abTabStory" type="button" role="tab">
            <i class="fa-solid fa-building-columns me-2"></i>Company Story
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#abTabVm" type="button" role="tab">
            <i class="fa-solid fa-bullseye me-2"></i>Vision &amp; Mission
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#abTabPillars" type="button" role="tab">
            <i class="fa-solid fa-shield-halved me-2"></i>Core Pillars
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#abTabFaqs" type="button" role="tab">
            <i class="fa-regular fa-circle-question me-2"></i>FAQs
          </button>
        </li>
      </ul>
    </div>

    <div class="tab-content">
      <!-- TAB 1: COMPANY STORY -->
      <div class="tab-pane fade show active" id="abTabStory" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-building-columns"></i></span> Company Story (Our Heritage)</h2>
          </div>
          <div class="row g-4">
            <div class="col-lg-8">
              <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Eyebrow</label><input type="text" name="story_eyebrow" class="form-control form-control-sm" value="{{ old('story_eyebrow', $about->story_eyebrow ?? 'Our Heritage') }}" /></div>
                <div class="col-md-8"><label class="form-label">Heading (supports &lt;span&gt;...&lt;/span&gt;)</label><input type="text" name="story_title" class="form-control form-control-sm" value="{{ old('story_title', $about->story_title ?? 'Driven by <span>engineering rigor</span> &amp; legal clarity') }}" /></div>
                <div class="col-12"><label class="form-label">Paragraph 1</label><textarea name="story_p1" class="form-control form-control-sm" rows="3">{{ old('story_p1', $about->story_p1 ?? 'Founded in 2008, Ace Infra Private Limited has transformed over 650 acres across high-growth corridors into 24+ thriving, MahaRERA-approved residential and commercial layouts.') }}</textarea></div>
                <div class="col-12"><label class="form-label">Paragraph 2</label><textarea name="story_p2" class="form-control form-control-sm" rows="3">{{ old('story_p2', $about->story_p2 ?? 'Every parcel undergoes a rigorous 30-year parent-deed verification, statutory NMRDA/RERA sanctioning, and complete civil execution — 40ft & 60ft concrete roads, underground power, water lines, and parks — before handover.') }}</textarea></div>
                <div class="col-md-3"><label class="form-label">Button 1 Text</label><input type="text" name="story_btn1_text" class="form-control form-control-sm" value="{{ old('story_btn1_text', $about->story_btn1_text ?? 'Explore Our Layouts') }}" /></div>
                <div class="col-md-3"><label class="form-label">Button 1 URL</label><input type="text" name="story_btn1_url" class="form-control form-control-sm" value="{{ old('story_btn1_url', $about->story_btn1_url ?? '/projects') }}" /></div>
                <div class="col-md-3"><label class="form-label">Button 2 Text</label><input type="text" name="story_btn2_text" class="form-control form-control-sm" value="{{ old('story_btn2_text', $about->story_btn2_text ?? 'Contact Advisory Desk') }}" /></div>
                <div class="col-md-3"><label class="form-label">Button 2 URL</label><input type="text" name="story_btn2_url" class="form-control form-control-sm" value="{{ old('story_btn2_url', $about->story_btn2_url ?? '/contact') }}" /></div>
              </div>
            </div>
            <div class="col-lg-4">
              <label class="form-label">Story Image</label>
              <div class="ab-preview" id="prev_storyImg">
                @if ($storyImg)
                  <img src="{{ asset($storyImg) }}" alt="Story Image" />
                @else
                  No image selected
                @endif
              </div>
              <input type="text" name="story_image" id="abStoryImg" class="form-control form-control-sm mb-2" value="{{ $storyImg }}" oninput="syncStoryImg()" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickStoryImg()"><i class="fa-regular fa-folder-open me-1"></i> Select via File Manager</button>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 2: VISION & MISSION -->
      <div class="tab-pane fade" id="abTabVm" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-bullseye"></i></span> Vision &amp; Mission</h2>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label">Section Eyebrow</label><input type="text" name="vm_eyebrow" class="form-control form-control-sm" value="{{ old('vm_eyebrow', $about->vm_eyebrow ?? 'Purpose & Direction') }}" /></div>
            <div class="col-md-4"><label class="form-label">Section Heading</label><input type="text" name="vm_title" class="form-control form-control-sm" value="{{ old('vm_title', $about->vm_title ?? 'Our <span>Vision &amp; Mission</span>') }}" /></div>
            <div class="col-md-5"><label class="form-label">Section Subtitle</label><input type="text" name="vm_subtitle" class="form-control form-control-sm" value="{{ old('vm_subtitle', $about->vm_subtitle ?? 'Guided by long-term urban foresight and uncompromising legal and civil engineering standards.') }}" /></div>
          </div>
          <div class="row g-4">
            <div class="col-lg-6">
              <div class="adv-subcard">
                <div class="fw-bold small mb-3">01 / Vision Card</div>
                <div class="mb-3"><label class="form-label">Vision Title</label><input type="text" name="vision_title" class="form-control form-control-sm" value="{{ old('vision_title', $about->vision_title ?? 'Our Vision') }}" /></div>
                <div class="mb-3"><label class="form-label">Vision Description</label><textarea name="vision_text" class="form-control form-control-sm" rows="3">{{ old('vision_text', $about->vision_text ?? 'To be the most trusted benchmark in plotted land development — creating self-sustaining, RERA-compliant townships where families build generational homes and investors achieve enduring appreciation.') }}</textarea></div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="form-label mb-0">Vision Bullet Points</label>
                  <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" onclick="addPointRow('visionPointsWrap', 'vision_points')">+ Add Point</button>
                </div>
                <div id="visionPointsWrap" class="d-grid gap-2"></div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="adv-subcard">
                <div class="fw-bold small mb-3">02 / Mission Card</div>
                <div class="mb-3"><label class="form-label">Mission Title</label><input type="text" name="mission_title" class="form-control form-control-sm" value="{{ old('mission_title', $about->mission_title ?? 'Our Mission') }}" /></div>
                <div class="mb-3"><label class="form-label">Mission Description</label><textarea name="mission_text" class="form-control form-control-sm" rows="3">{{ old('mission_text', $about->mission_text ?? 'To deliver 100% clear-title residential and commercial layouts backed by 30-year legal due diligence, completed civil infrastructure before handover, and transparent advisory.') }}</textarea></div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="form-label mb-0">Mission Bullet Points</label>
                  <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" onclick="addPointRow('missionPointsWrap', 'mission_points')">+ Add Point</button>
                </div>
                <div id="missionPointsWrap" class="d-grid gap-2"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 3: CORE PILLARS -->
      <div class="tab-pane fade" id="abTabPillars" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-shield-halved"></i></span> Core Pillars (Why Choose Ace Infra)</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addPillarRow()">+ Add Pillar</button>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-4"><label class="form-label">Eyebrow</label><input type="text" name="pillars_eyebrow" class="form-control form-control-sm" value="{{ old('pillars_eyebrow', $about->pillars_eyebrow ?? 'Why Choose Ace Infra') }}" /></div>
            <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="pillars_title" class="form-control form-control-sm" value="{{ old('pillars_title', $about->pillars_title ?? 'Our <span>four pillars</span> of trust') }}" /></div>
          </div>
          <div id="pillarsWrap" class="d-grid gap-3"></div>
        </div>
      </div>

      <!-- TAB 4: FAQS -->
      <div class="tab-pane fade" id="abTabFaqs" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-regular fa-circle-question"></i></span> Frequently Asked Questions</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addFaqRow()">+ Add FAQ</button>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label">Eyebrow</label><input type="text" name="faq_eyebrow" class="form-control form-control-sm" value="{{ old('faq_eyebrow', $about->faq_eyebrow ?? 'Buyer Clarity') }}" /></div>
            <div class="col-md-5"><label class="form-label">Heading</label><input type="text" name="faq_title" class="form-control form-control-sm" value="{{ old('faq_title', $about->faq_title ?? 'Frequently asked <span>questions</span>') }}" /></div>
            <div class="col-md-4"><label class="form-label">CTA Button Text</label><input type="text" name="faq_btn_text" class="form-control form-control-sm" value="{{ old('faq_btn_text', $about->faq_btn_text ?? 'Ask Our Legal Desk') }}" /></div>
            <div class="col-md-8"><label class="form-label">Subtitle</label><input type="text" name="faq_subtitle" class="form-control form-control-sm" value="{{ old('faq_subtitle', $about->faq_subtitle ?? 'Everything you need to know about our legal approvals, bank loans, and plot registration process.') }}" /></div>
            <div class="col-md-4"><label class="form-label">CTA Button URL</label><input type="text" name="faq_btn_url" class="form-control form-control-sm" value="{{ old('faq_btn_url', $about->faq_btn_url ?? '/contact') }}" /></div>
          </div>
          <div id="faqsWrap" class="d-grid gap-3"></div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> Save About Page
      </button>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  var assetBase = "{{ asset('') }}";
  var pillarIcons = [
    ['fa-scale-balanced', 'Legal / Balance'],
    ['fa-road', 'Roads / Civil Infra'],
    ['fa-landmark', 'Bank Approved'],
    ['fa-chart-line', 'High Growth'],
    ['fa-shield-halved', 'Security / Trust'],
    ['fa-file-shield', 'RERA / Sanction'],
    ['fa-tree', 'Green Spaces'],
    ['fa-award', 'Quality / Legacy'],
    ['fa-bolt', 'Power / Utilities'],
    ['fa-droplet', 'Water Supply']
  ];

  function escHtml(v) {
    return String(v || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  function syncStoryImg() {
    var val = (document.getElementById('abStoryImg').value || '').trim();
    var box = document.getElementById('prev_storyImg');
    if (!val) { box.innerHTML = 'No image selected'; return; }
    var url = /^https?:\/\//i.test(val) ? val : assetBase.replace(/\/$/, '') + '/' + val.replace(/^\//, '');
    box.innerHTML = '<img src="' + url + '" alt="Story Image" />';
  }

  function pickStoryImg() {
    openFileManager({
      onSelect: function (path) {
        document.getElementById('abStoryImg').value = path;
        syncStoryImg();
      }
    });
  }

  var seq = 0;
  function addPointRow(wrapId, name, val) {
    var html = '<div class="input-group input-group-sm">' +
      '<input type="text" name="' + name + '[]" class="form-control" placeholder="Bullet point" value="' + escHtml(val) + '">' +
      '<button type="button" class="btn btn-outline-danger" onclick="this.closest(\'.input-group\').remove()"><i class="fa-solid fa-xmark"></i></button>' +
      '</div>';
    document.getElementById(wrapId).insertAdjacentHTML('beforeend', html);
  }

  function addPillarRow(d) {
    d = d || {};
    var i = ++seq;
    var ic = d.icon || 'fa-scale-balanced';
    var prevId = 'pilPrev_' + i;
    var isPreset = pillarIcons.some(function (o) { return o[0] === ic; });
    var cusId = 'pilCus_' + i;
    var hidId = 'pilHid_' + i;

    var opts = pillarIcons.map(function (o) {
      return '<option value="' + o[0] + '"' + (isPreset && ic === o[0] ? ' selected' : '') + '>' + o[1] + '</option>';
    }).join('') + '<option value="__custom__"' + (!isPreset ? ' selected' : '') + '>Custom Icon (FA class)...</option>';

    var html = '<div class="adv-subcard">' +
      '<div class="d-flex justify-content-between align-items-center mb-2">' +
        '<span class="pil-title small fw-bold">Pillar #</span>' +
        '<button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="this.closest(\'.adv-subcard\').remove();renum(\'pillarsWrap\',\'.pil-title\',\'Pillar\')">- Remove</button>' +
      '</div>' +
      '<div class="row g-2">' +
        '<div class="col-md-4">' +
          '<label class="form-label">Icon</label>' +
          '<input type="hidden" name="pillars[' + i + '][icon]" id="' + hidId + '" value="' + escHtml(ic) + '">' +
          '<div class="d-flex align-items-center gap-2">' +
            '<span class="ab-icon-box" id="' + prevId + '"><i class="fa-solid ' + escHtml(ic) + '"></i></span>' +
            '<select class="form-select form-select-sm" onchange="onPilIconSel(this,\'' + hidId + '\',\'' + cusId + '\',\'' + prevId + '\')">' + opts + '</select>' +
          '</div>' +
          '<input type="text" id="' + cusId + '" class="form-control form-control-sm mt-1 ' + (!isPreset ? '' : 'd-none') + '" placeholder="e.g. fa-star" value="' + escHtml(!isPreset ? ic : '') + '" oninput="document.getElementById(\'' + hidId + '\').value=this.value;document.getElementById(\'' + prevId + '\').innerHTML=\'<i class=\\\'fa-solid \'+(this.value||\'fa-star\')+\'\\\'></i>\'">' +
        '</div>' +
        '<div class="col-md-4"><label class="form-label">Title</label><input type="text" name="pillars[' + i + '][title]" class="form-control form-control-sm" placeholder="Pillar title" value="' + escHtml(d.title) + '"></div>' +
        '<div class="col-md-4"><label class="form-label">Description</label><input type="text" name="pillars[' + i + '][desc]" class="form-control form-control-sm" placeholder="Short description" value="' + escHtml(d.desc) + '"></div>' +
      '</div></div>';
    document.getElementById('pillarsWrap').insertAdjacentHTML('beforeend', html);
    renum('pillarsWrap', '.pil-title', 'Pillar');
  }

  function onPilIconSel(sel, hidId, cusId, prevId) {
    var cus = document.getElementById(cusId);
    var hid = document.getElementById(hidId);
    var prev = document.getElementById(prevId);
    if (sel.value === '__custom__') {
      cus.classList.remove('d-none');
      cus.focus();
      var v = (cus.value || '').trim() || 'fa-star';
      hid.value = v;
      prev.innerHTML = '<i class="fa-solid ' + escHtml(v) + '"></i>';
    } else {
      cus.classList.add('d-none');
      hid.value = sel.value;
      prev.innerHTML = '<i class="fa-solid ' + escHtml(sel.value) + '"></i>';
    }
  }

  function addFaqRow(d) {
    d = d || {};
    var i = ++seq;
    var html = '<div class="adv-subcard">' +
      '<div class="d-flex justify-content-between align-items-center mb-2">' +
        '<span class="faq-title small fw-bold">FAQ #</span>' +
        '<button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="this.closest(\'.adv-subcard\').remove();renum(\'faqsWrap\',\'.faq-title\',\'FAQ\')">- Remove</button>' +
      '</div>' +
      '<div class="mb-2"><label class="form-label">Question *</label><input type="text" name="faqs[' + i + '][question]" class="form-control form-control-sm" placeholder="Enter question" value="' + escHtml(d.question) + '"></div>' +
      '<div><label class="form-label">Answer *</label><textarea name="faqs[' + i + '][answer]" class="form-control form-control-sm" rows="2" placeholder="Enter answer">' + escHtml(d.answer) + '</textarea></div>' +
      '</div>';
    document.getElementById('faqsWrap').insertAdjacentHTML('beforeend', html);
    renum('faqsWrap', '.faq-title', 'FAQ');
  }

  function renum(wrapId, sel, label) {
    document.getElementById(wrapId).querySelectorAll(sel).forEach(function (el, idx) {
      el.textContent = label + ' #' + (idx + 1);
    });
  }

  (@json(array_values($vPoints))).forEach(function (v) { addPointRow('visionPointsWrap', 'vision_points', v); });
  (@json(array_values($mPoints))).forEach(function (v) { addPointRow('missionPointsWrap', 'mission_points', v); });
  (@json(array_values($pillars))).forEach(addPillarRow);
  (@json(array_values($faqRows))).forEach(addFaqRow);
</script>
@endpush
