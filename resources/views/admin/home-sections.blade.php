@extends('admin.layout')

@php
  $capRows = old('capabilities', $home->capabilities ?? [
    ['icon' => 'fa-map-location-dot', 'title' => 'Sanctioned Residential Layouts', 'desc' => 'NA & Town Planning sanctioned layouts with wide 12m & 15m paved roads and landscaped open spaces.', 'tag' => 'NA & TP Sanctioned', 'url' => '/projects'],
    ['icon' => 'fa-file-shield', 'title' => 'Clear 7/12 & Legal Titles', 'desc' => '30-year vetted title search, plot demarcation, and bank loan pre-approvals from leading national banks.', 'tag' => '100% Bank Loanable', 'url' => '/about'],
    ['icon' => 'fa-road', 'title' => 'Ready Site Infrastructure', 'desc' => 'Grand entrance gates, compound boundary walls, electricity lines, water supply, and drainage ready upfront.', 'tag' => 'Ready Before Registry', 'url' => '/projects'],
    ['icon' => 'fa-building-columns', 'title' => 'Direct Developer Plots', 'desc' => 'Transparent square-foot pricing with zero brokerage, direct sale-deed support, and guided site visits.', 'tag' => 'Zero Brokerage · Direct Sale', 'url' => '/contact'],
  ]);
  $metricRows = old('metrics', $home->metrics ?? [
    ['icon' => 'fa-calendar-check', 'tag' => 'Since 2008', 'target' => '18', 'suffix' => '+', 'title' => 'Years of Land Development', 'desc' => 'Consistent growth across high-value urban corridors.', 'bar_width' => '92%'],
    ['icon' => 'fa-layer-group', 'tag' => 'Delivered', 'target' => '24', 'suffix' => '+', 'title' => 'Gated Layouts Completed', 'desc' => 'RERA & NMRDA sanctioned townships with ready roads.', 'bar_width' => '86%'],
    ['icon' => 'fa-compass', 'tag' => 'Master-Planned', 'target' => '650', 'suffix' => '+', 'title' => 'Acres Developed', 'desc' => 'Engineered with underground utilities & civic parks.', 'bar_width' => '88%'],
    ['icon' => 'fa-users', 'tag' => 'Verified', 'target' => '4200', 'suffix' => '+', 'title' => 'Satisfied Plot Owners', 'desc' => 'Families & investors holding clear-title assets.', 'bar_width' => '96%'],
  ]);
  $procRows = old('process_steps', $home->process_steps ?? [
    ['title' => 'Guided Site Visit', 'desc' => 'Tour the layout in person, inspect road widths, parks, and surrounding growth corridors.'],
    ['title' => 'Plot Selection', 'desc' => 'Pick your preferred dimension, Vaastu facing, or corner plot and lock pricing.'],
    ['title' => 'Legal & Bank Check', 'desc' => 'Review our 30-year legal dossier and avail fast-track loans from leading banks.'],
    ['title' => 'Deed & Handover', 'desc' => 'Seamless registration, title transfer, and physical demarcation of your plot.'],
  ]);
  $chipRows = old('approval_chips', $home->approval_chips ?? ['MahaRERA Registered', 'NMRDA Sanctioned', 'SBI Pre-Approved', 'HDFC Bank', 'ICICI Bank', 'Axis Bank']);
  $appImg = old('app_image', $home->app_image ?? 'assets/img/app-hand-mockup.webp');
  $wtBg = old('walkthrough_bg', $home->walkthrough_bg ?? 'assets/img/hero-layout-2.jpg');
@endphp

@section('title', 'Home Sections')
@section('page_title', 'Home Page Sections')

@push('styles')
  <style>
    .hm-preview { width: 100%; height: 170px; border-radius: 12px; border: 1px dashed #cbd5e1; background: #0f172a; overflow: hidden; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; color: #94a3b8; font-size: 12px; }
    .hm-preview img { max-width: 100%; max-height: 100%; object-fit: contain; display: block; }
    .hm-icon-box { width: 34px; height: 34px; border-radius: 9px; background: #0f172a; color: #e5c158; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 13px; }
  </style>
@endpush

@section('content')
  <form method="POST" action="{{ route('admin.home.update') }}">
    @csrf
    @method('PUT')

    <div class="adv-hero d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="adv-eyebrow mb-1">Homepage Builder</div>
        <h1 class="h4 fw-bold text-white mb-1">Home Page Sections</h1>
        <p class="small mb-0" style="color:#94a3b8;">Manage Capabilities, Mobile App Download, Track Record Counters, Buying Process, Walkthrough Banner &amp; Approvals.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('home') }}" target="_blank" class="adv-btn-ghost text-decoration-none" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.16);">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live
        </a>
        <button type="submit" class="adv-btn-gold">
          <i class="fa-solid fa-floppy-disk"></i> Save Home Sections
        </button>
      </div>
    </div>

    @if (session('success'))
      <div class="alert alert-success py-2 px-3 small mb-4">
        <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
      </div>
    @endif

    <div class="mb-4">
      <ul class="nav nav-pills adv-tabs" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#hmTabCap" type="button" role="tab"><i class="fa-solid fa-cubes me-2"></i>Capabilities</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#hmTabApp" type="button" role="tab"><i class="fa-solid fa-mobile-screen me-2"></i>Mobile App</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#hmTabMetrics" type="button" role="tab"><i class="fa-solid fa-chart-simple me-2"></i>Counters</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#hmTabProc" type="button" role="tab"><i class="fa-solid fa-route me-2"></i>Buying Process</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#hmTabWt" type="button" role="tab"><i class="fa-solid fa-play me-2"></i>Walkthrough &amp; Trust</button></li>
      </ul>
    </div>

    <div class="tab-content">
      <!-- TAB 1: CAPABILITIES -->
      <div class="tab-pane fade show active" id="hmTabCap" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-cubes"></i></span> Capabilities Section</h2>
            <div class="d-flex align-items-center gap-3">
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="capActive" name="cap_active" value="1" @checked($home->cap_active ?? true) />
                <label class="form-check-label small fw-semibold" for="capActive">Active</label>
              </div>
              <button type="button" class="btn btn-sm btn-outline-dark" onclick="addCapRow()">+ Add Card</button>
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label">Eyebrow</label><input type="text" name="cap_eyebrow" class="form-control form-control-sm" value="{{ old('cap_eyebrow', $home->cap_eyebrow ?? 'Residential Land Development') }}" /></div>
            <div class="col-md-4"><label class="form-label">Heading</label><input type="text" name="cap_title" class="form-control form-control-sm" value="{{ old('cap_title', $home->cap_title ?? 'Trusted Nagpur <span>residential land developers</span>') }}" /></div>
            <div class="col-md-5"><label class="form-label">Subtitle</label><input type="text" name="cap_subtitle" class="form-control form-control-sm" value="{{ old('cap_subtitle', $home->cap_subtitle ?? 'From raw land acquisition to Town Planning sanction and full site development, we deliver ready-to-build residential plots for families and investors.') }}" /></div>
          </div>
          <div id="capWrap" class="d-grid gap-3"></div>
        </div>
      </div>

      <!-- TAB 2: MOBILE APP -->
      <div class="tab-pane fade" id="hmTabApp" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-mobile-screen"></i></span> Download App Section (Dark)</h2>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" id="appActive" name="app_active" value="1" @checked($home->app_active ?? true) />
              <label class="form-check-label small fw-semibold" for="appActive">Active</label>
            </div>
          </div>
          <div class="row g-4">
            <div class="col-lg-8">
              <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Eyebrow</label><input type="text" name="app_eyebrow" class="form-control form-control-sm" value="{{ old('app_eyebrow', $home->app_eyebrow ?? 'Mobile App · Launching Soon') }}" /></div>
                <div class="col-md-8"><label class="form-label">Heading</label><input type="text" name="app_title" class="form-control form-control-sm" value="{{ old('app_title', $home->app_title ?? 'All-in-one app for <span>construction &amp; materials</span>') }}" /></div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="app_desc" class="form-control form-control-sm" rows="3">{{ old('app_desc', $home->app_desc ?? 'Once your plot is registered, build effortlessly. Our upcoming mobile app delivers verified building materials, trusted civil contractors, and transparent cost tracking right to your site.') }}</textarea></div>
                <div class="col-md-6"><label class="form-label">Google Play URL (Optional)</label><input type="text" name="app_play_url" class="form-control form-control-sm" placeholder="Defaults to WhatsApp notify link" value="{{ old('app_play_url', $home->app_play_url ?? '') }}" /></div>
                <div class="col-md-6"><label class="form-label">App Store URL (Optional)</label><input type="text" name="app_store_url" class="form-control form-control-sm" placeholder="Defaults to WhatsApp notify link" value="{{ old('app_store_url', $home->app_store_url ?? '') }}" /></div>
              </div>
            </div>
            <div class="col-lg-4">
              <label class="form-label">App Mockup Image</label>
              <div class="hm-preview" id="prev_appImg"><img src="{{ asset($appImg) }}" alt="App Mockup" /></div>
              <input type="text" name="app_image" id="hmAppImg" class="form-control form-control-sm mb-2" value="{{ $appImg }}" oninput="syncPreview('hmAppImg','prev_appImg')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickHmImg('hmAppImg','prev_appImg')">Select via File Manager</button>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 3: COUNTERS -->
      <div class="tab-pane fade" id="hmTabMetrics" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-chart-simple"></i></span> Track Record Counters</h2>
            <div class="d-flex align-items-center gap-3">
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="metActive" name="metrics_active" value="1" @checked($home->metrics_active ?? true) />
                <label class="form-check-label small fw-semibold" for="metActive">Active</label>
              </div>
              <button type="button" class="btn btn-sm btn-outline-dark" onclick="addMetricRow()">+ Add Counter</button>
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label">Eyebrow</label><input type="text" name="metrics_eyebrow" class="form-control form-control-sm" value="{{ old('metrics_eyebrow', $home->metrics_eyebrow ?? 'Proven Track Record') }}" /></div>
            <div class="col-md-5"><label class="form-label">Heading</label><input type="text" name="metrics_title" class="form-control form-control-sm" value="{{ old('metrics_title', $home->metrics_title ?? 'Numbers built on <span>clear-title delivery</span>') }}" /></div>
            <div class="col-md-4"><label class="form-label">Trust Pill</label><input type="text" name="metrics_trust_pill" class="form-control form-control-sm" value="{{ old('metrics_trust_pill', $home->metrics_trust_pill ?? '100% On-Time Handover Since 2008') }}" /></div>
          </div>
          <div id="metricsWrap" class="d-grid gap-3"></div>
        </div>
      </div>

      <!-- TAB 4: BUYING PROCESS -->
      <div class="tab-pane fade" id="hmTabProc" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-route"></i></span> Buying Process Steps</h2>
            <div class="d-flex align-items-center gap-3">
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="procActive" name="process_active" value="1" @checked($home->process_active ?? true) />
                <label class="form-check-label small fw-semibold" for="procActive">Active</label>
              </div>
              <button type="button" class="btn btn-sm btn-outline-dark" onclick="addProcRow()">+ Add Step</button>
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label">Eyebrow</label><input type="text" name="process_eyebrow" class="form-control form-control-sm" value="{{ old('process_eyebrow', $home->process_eyebrow ?? 'How We Work') }}" /></div>
            <div class="col-md-4"><label class="form-label">Heading</label><input type="text" name="process_title" class="form-control form-control-sm" value="{{ old('process_title', $home->process_title ?? 'A transparent path from <span>site visit to registration</span>') }}" /></div>
            <div class="col-md-5"><label class="form-label">Subtitle</label><input type="text" name="process_subtitle" class="form-control form-control-sm" value="{{ old('process_subtitle', $home->process_subtitle ?? 'Zero hidden charges. Our in-house legal and advisory desk guides every step through sub-registrar execution.') }}" /></div>
          </div>
          <div id="procWrap" class="d-grid gap-3"></div>
        </div>
      </div>

      <!-- TAB 5: WALKTHROUGH & TRUST CHIPS -->
      <div class="tab-pane fade" id="hmTabWt" role="tabpanel">
        <div class="row g-4">
          <div class="col-lg-7">
            <div class="adv-card h-100">
              <div class="adv-card-head">
                <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-play"></i></span> Walkthrough Banner</h2>
                <div class="form-check form-switch m-0">
                  <input class="form-check-input" type="checkbox" id="wtActive" name="walkthrough_active" value="1" @checked($home->walkthrough_active ?? true) />
                  <label class="form-check-label small fw-semibold" for="wtActive">Active</label>
                </div>
              </div>
              <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Eyebrow</label><input type="text" name="walkthrough_eyebrow" class="form-control form-control-sm" value="{{ old('walkthrough_eyebrow', $home->walkthrough_eyebrow ?? 'On-Site & Virtual Tour') }}" /></div>
                <div class="col-md-7"><label class="form-label">Heading</label><input type="text" name="walkthrough_title" class="form-control form-control-sm" value="{{ old('walkthrough_title', $home->walkthrough_title ?? 'Walk through your future plot today') }}" /></div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="walkthrough_desc" class="form-control form-control-sm" rows="2">{{ old('walkthrough_desc', $home->walkthrough_desc ?? 'Schedule a guided site visit or live drone walkthrough with our property advisors to inspect available corner and park-facing plots.') }}</textarea></div>
                <div class="col-md-4"><label class="form-label">Button Text</label><input type="text" name="walkthrough_btn_text" class="form-control form-control-sm" value="{{ old('walkthrough_btn_text', $home->walkthrough_btn_text ?? 'Schedule Site Visit') }}" /></div>
                <div class="col-md-4"><label class="form-label">Button URL</label><input type="text" name="walkthrough_btn_url" class="form-control form-control-sm" value="{{ old('walkthrough_btn_url', $home->walkthrough_btn_url ?? '/contact') }}" /></div>
                <div class="col-md-4"><label class="form-label">Play Button URL</label><input type="text" name="walkthrough_play_url" class="form-control form-control-sm" value="{{ old('walkthrough_play_url', $home->walkthrough_play_url ?? '/media') }}" /></div>
                <div class="col-12">
                  <label class="form-label">Background Image</label>
                  <div class="input-group input-group-sm">
                    <input type="text" name="walkthrough_bg" id="hmWtBg" class="form-control" value="{{ $wtBg }}" />
                    <button type="button" class="btn btn-outline-dark" onclick="pickHmImg('hmWtBg')">File Manager</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="adv-card h-100">
              <div class="adv-card-head">
                <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-star"></i></span> Testimonials Rating &amp; Trust Chips</h2>
                <button type="button" class="btn btn-sm btn-outline-dark" onclick="addChipRow()">+ Add Chip</button>
              </div>
              <div class="row g-2 mb-3">
                <div class="col-md-4"><label class="form-label">Rating Score</label><input type="text" name="rating_score" class="form-control form-control-sm" value="{{ old('rating_score', $home->rating_score ?? '4.90') }}" /></div>
                <div class="col-md-8"><label class="form-label">Rating Label</label><input type="text" name="rating_label" class="form-control form-control-sm" value="{{ old('rating_label', $home->rating_label ?? '1,480+ Verified Buyers') }}" /></div>
              </div>
              <label class="form-label">Bank &amp; Approval Chips</label>
              <div id="chipsWrap" class="d-grid gap-2"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> Save Home Sections
      </button>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  var assetBase = "{{ asset('') }}";
  var hmIcons = [
    ['fa-map-location-dot', 'Layouts / Map'], ['fa-file-shield', 'Legal / Title'], ['fa-road', 'Roads / Infra'],
    ['fa-building-columns', 'Direct / Bank'], ['fa-calendar-check', 'Years / Legacy'], ['fa-layer-group', 'Townships'],
    ['fa-compass', 'Acres / Master Plan'], ['fa-users', 'Plot Owners'], ['fa-shield-halved', 'Trust'], ['fa-bolt', 'Utilities']
  ];
  function escHtml(v) { return String(v || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); }
  function syncPreview(inpId, boxId) {
    var val = (document.getElementById(inpId).value || '').trim();
    var box = document.getElementById(boxId);
    if (!box) return;
    box.innerHTML = val ? '<img src="' + (/^https?:\/\//i.test(val) ? val : assetBase.replace(/\/$/, '') + '/' + val.replace(/^\//, '')) + '" alt="Preview" />' : 'No image selected';
  }
  function pickHmImg(inpId, boxId) {
    openFileManager({ onSelect: function (p) { document.getElementById(inpId).value = p; if (boxId) syncPreview(inpId, boxId); } });
  }
  var seq = 0;
  function hmIconPicker(name, ic, prevId) {
    ic = ic || 'fa-map-location-dot';
    var isPre = hmIcons.some(function (o) { return o[0] === ic; });
    var cusId = prevId + '_c', hidId = prevId + '_h';
    var opts = hmIcons.map(function (o) { return '<option value="' + o[0] + '"' + (isPre && ic === o[0] ? ' selected' : '') + '>' + o[1] + '</option>'; }).join('') + '<option value="__custom__"' + (!isPre ? ' selected' : '') + '>Custom Icon...</option>';
    return '<input type="hidden" name="' + name + '" id="' + hidId + '" value="' + escHtml(ic) + '">' +
      '<div class="d-flex align-items-center gap-2"><span class="hm-icon-box" id="' + prevId + '"><i class="fa-solid ' + escHtml(ic) + '"></i></span>' +
      '<select class="form-select form-select-sm" onchange="onHmIc(this,\'' + hidId + '\',\'' + cusId + '\',\'' + prevId + '\')">' + opts + '</select></div>' +
      '<input type="text" id="' + cusId + '" class="form-control form-control-sm mt-1 ' + (!isPre ? '' : 'd-none') + '" placeholder="e.g. fa-star" value="' + escHtml(!isPre ? ic : '') + '" oninput="document.getElementById(\'' + hidId + '\').value=this.value;document.getElementById(\'' + prevId + '\').innerHTML=\'<i class=\\\'fa-solid \'+(this.value||\'fa-star\')+\'\\\'></i>\'">';
  }
  function onHmIc(sel, hidId, cusId, prevId) {
    var cus = document.getElementById(cusId), hid = document.getElementById(hidId), prev = document.getElementById(prevId);
    if (sel.value === '__custom__') { cus.classList.remove('d-none'); cus.focus(); var v = (cus.value || '').trim() || 'fa-star'; hid.value = v; prev.innerHTML = '<i class="fa-solid ' + escHtml(v) + '"></i>'; }
    else { cus.classList.add('d-none'); hid.value = sel.value; prev.innerHTML = '<i class="fa-solid ' + escHtml(sel.value) + '"></i>'; }
  }
  function addCapRow(d) {
    d = d || {}; var i = ++seq;
    document.getElementById('capWrap').insertAdjacentHTML('beforeend', '<div class="adv-subcard"><div class="d-flex justify-content-between mb-2"><span class="small fw-bold">Capability Card</span><button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="this.closest(\'.adv-subcard\').remove()">- Remove</button></div>' +
      '<div class="row g-2"><div class="col-md-4"><label class="form-label">Icon</label>' + hmIconPicker('capabilities[' + i + '][icon]', d.icon || 'fa-map-location-dot', 'capP_' + i) + '</div>' +
      '<div class="col-md-4"><label class="form-label">Title</label><input type="text" name="capabilities[' + i + '][title]" class="form-control form-control-sm" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-4"><label class="form-label">Footer Tag</label><input type="text" name="capabilities[' + i + '][tag]" class="form-control form-control-sm" value="' + escHtml(d.tag) + '"></div>' +
      '<div class="col-md-8"><label class="form-label">Description</label><input type="text" name="capabilities[' + i + '][desc]" class="form-control form-control-sm" value="' + escHtml(d.desc) + '"></div>' +
      '<div class="col-md-4"><label class="form-label">Link URL</label><input type="text" name="capabilities[' + i + '][url]" class="form-control form-control-sm" value="' + escHtml(d.url || '/projects') + '"></div></div></div>');
  }
  function addMetricRow(d) {
    d = d || {}; var i = ++seq;
    document.getElementById('metricsWrap').insertAdjacentHTML('beforeend', '<div class="adv-subcard"><div class="d-flex justify-content-between mb-2"><span class="small fw-bold">Counter Card</span><button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="this.closest(\'.adv-subcard\').remove()">- Remove</button></div>' +
      '<div class="row g-2"><div class="col-md-3"><label class="form-label">Icon</label>' + hmIconPicker('metrics[' + i + '][icon]', d.icon || 'fa-calendar-check', 'metP_' + i) + '</div>' +
      '<div class="col-md-2"><label class="form-label">Number</label><input type="text" name="metrics[' + i + '][target]" class="form-control form-control-sm" value="' + escHtml(d.target) + '"></div>' +
      '<div class="col-md-1"><label class="form-label">Suffix</label><input type="text" name="metrics[' + i + '][suffix]" class="form-control form-control-sm" value="' + escHtml(d.suffix || '+') + '"></div>' +
      '<div class="col-md-3"><label class="form-label">Tag</label><input type="text" name="metrics[' + i + '][tag]" class="form-control form-control-sm" value="' + escHtml(d.tag) + '"></div>' +
      '<div class="col-md-3"><label class="form-label">Title</label><input type="text" name="metrics[' + i + '][title]" class="form-control form-control-sm" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-9"><label class="form-label">Description</label><input type="text" name="metrics[' + i + '][desc]" class="form-control form-control-sm" value="' + escHtml(d.desc) + '"></div>' +
      '<div class="col-md-3"><label class="form-label">Bar Width</label><input type="text" name="metrics[' + i + '][bar_width]" class="form-control form-control-sm" value="' + escHtml(d.bar_width || '90%') + '"></div></div></div>');
  }
  function addProcRow(d) {
    d = d || {}; var i = ++seq;
    document.getElementById('procWrap').insertAdjacentHTML('beforeend', '<div class="adv-subcard"><div class="d-flex justify-content-between mb-2"><span class="small fw-bold">Process Step</span><button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="this.closest(\'.adv-subcard\').remove()">- Remove</button></div>' +
      '<div class="row g-2"><div class="col-md-4"><label class="form-label">Title</label><input type="text" name="process_steps[' + i + '][title]" class="form-control form-control-sm" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-8"><label class="form-label">Description</label><input type="text" name="process_steps[' + i + '][desc]" class="form-control form-control-sm" value="' + escHtml(d.desc) + '"></div></div></div>');
  }
  function addChipRow(val) {
    document.getElementById('chipsWrap').insertAdjacentHTML('beforeend', '<div class="input-group input-group-sm"><input type="text" name="approval_chips[]" class="form-control" value="' + escHtml(val) + '"><button type="button" class="btn btn-outline-danger" onclick="this.closest(\'.input-group\').remove()"><i class="fa-solid fa-xmark"></i></button></div>');
  }
  (@json(array_values($capRows))).forEach(addCapRow);
  (@json(array_values($metricRows))).forEach(addMetricRow);
  (@json(array_values($procRows))).forEach(addProcRow);
  (@json(array_values($chipRows))).forEach(addChipRow);
</script>
@endpush
