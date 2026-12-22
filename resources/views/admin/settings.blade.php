@extends('admin.layout')

@section('title', 'Site Settings')
@section('page_title', 'Site Settings')

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    .st-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #c59b27; }
    .st-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03); }
    .st-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
    .st-tabs .nav-link {
      color: #475569; font-weight: 600; font-size: 13.5px; border-radius: 10px;
      padding: 10px 18px; border: 1px solid transparent;
    }
    .st-tabs .nav-link.active {
      background: #0f172a; color: #ffffff; border-color: #0f172a;
    }
    .st-preview {
      width: 100%; height: 96px; border-radius: 10px; border: 1px dashed #cbd5e1;
      background: #0f172a; display: flex; align-items: center; justify-content: center;
      overflow: hidden; margin-bottom: 10px; padding: 10px; color: #94a3b8; font-size: 12px;
    }
    .st-preview img { max-width: 100%; max-height: 100%; object-fit: contain; display: block; }
    #stOfficeMap {
      height: 290px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      z-index: 1;
    }
  </style>
@endpush

@section('content')
  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="st-eyebrow mb-1">Configuration</div>
        <h1 class="h4 fw-bold mb-0">Site Settings, Contact Map &amp; All Pages SEO</h1>
      </div>
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> Save All Settings
      </button>
    </div>

    @if (session('success'))
      <div class="alert alert-success py-2 px-3 small mb-4">
        <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger py-2 px-3 small mb-4">
        {{ $errors->first() }}
      </div>
    @endif

    <!-- Tabs -->
    <ul class="nav nav-pills st-tabs gap-2 mb-4" id="settingsTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabBrand" type="button" role="tab">
          <i class="fa-solid fa-palette me-1"></i> Brand &amp; Logos
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tabContactBtn" data-bs-toggle="pill" data-bs-target="#tabContact" type="button" role="tab">
          <i class="fa-solid fa-address-book me-1"></i> Contact Page, Map &amp; Socials
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabSeo" type="button" role="tab">
          <i class="fa-solid fa-magnifying-glass-chart me-1"></i> All Pages SEO
        </button>
      </li>
    </ul>

    <div class="tab-content">
      <!-- TAB 1: BRAND & LOGOS -->
      <div class="tab-pane fade show active" id="tabBrand" role="tabpanel">
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="st-card mb-4">
              <h2 class="h6 fw-bold mb-3">General &amp; Footer Text</h2>
              <div class="row g-3">
                <div class="col-md-8">
                  <label class="st-label">Site / Company Name</label>
                  <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $settings->site_name ?? 'Ace Infra Private Limited') }}" />
                </div>
                <div class="col-md-4 d-flex align-items-end">
                  <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="stPreloader" name="preloader_active" value="1" @checked($settings->preloader_active ?? true) />
                    <label class="form-check-label small fw-semibold" for="stPreloader">Show Page Preloader</label>
                  </div>
                </div>
                <div class="col-12">
                  <label class="st-label">Footer About Description</label>
                  <textarea name="footer_about" class="form-control" rows="2">{{ old('footer_about', $settings->footer_about ?? '') }}</textarea>
                </div>
                <div class="col-md-6">
                  <label class="st-label">Footer Compliance Badge</label>
                  <input type="text" name="footer_rera_note" class="form-control" value="{{ old('footer_rera_note', $settings->footer_rera_note ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Footer Copyright</label>
                  <input type="text" name="footer_copyright" class="form-control" value="{{ old('footer_copyright', $settings->footer_copyright ?? '') }}" />
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 d-grid gap-4">
            <div class="st-card">
              <h2 class="h6 fw-bold mb-3">Header Logo</h2>
              <div class="st-preview" id="prev_headerLogo"></div>
              <input type="text" name="header_logo" id="stHeaderLogo" class="form-control form-control-sm mb-2" value="{{ old('header_logo', $settings->header_logo ?? 'assets/img/Ace-logo.webp') }}" oninput="syncLogo('stHeaderLogo','prev_headerLogo')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickImg('stHeaderLogo','prev_headerLogo')">Select via File Manager</button>
            </div>

            <div class="st-card">
              <h2 class="h6 fw-bold mb-3">Footer Logo</h2>
              <div class="st-preview" id="prev_footerLogo"></div>
              <input type="text" name="footer_logo" id="stFooterLogo" class="form-control form-control-sm mb-2" value="{{ old('footer_logo', $settings->footer_logo ?? 'assets/img/Ace-logo.webp') }}" oninput="syncLogo('stFooterLogo','prev_footerLogo')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickImg('stFooterLogo','prev_footerLogo')">Select via File Manager</button>
            </div>

            <div class="st-card">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 fw-bold mb-0">Favicon (Optional)</h2>
                <button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="clearLogo('stFavicon','prev_favicon')">Clear</button>
              </div>
              <div class="st-preview" style="height:70px;" id="prev_favicon"></div>
              <input type="text" name="favicon" id="stFavicon" class="form-control form-control-sm mb-2" value="{{ old('favicon', $settings->favicon ?? '') }}" oninput="syncLogo('stFavicon','prev_favicon')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickImg('stFavicon','prev_favicon')">Select via File Manager</button>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 2: CONTACT PAGE, MAP & SOCIALS -->
      <div class="tab-pane fade" id="tabContact" role="tabpanel">
        <div class="row g-4">
          <div class="col-lg-6 d-grid gap-4">
            <div class="st-card">
              <h2 class="h6 fw-bold mb-3">Phone, Email, WhatsApp &amp; Office</h2>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="st-label">Primary Phone</label>
                  <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings->phone ?? '+91 84469 15896') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">WhatsApp Number (with country code)</label>
                  <input type="text" name="whatsapp" class="form-control" placeholder="918446915896" value="{{ old('whatsapp', $settings->whatsapp ?? '918446915896') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Official Email</label>
                  <input type="email" name="email" class="form-control" value="{{ old('email', $settings->email ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">NRI Desk Email</label>
                  <input type="email" name="nri_email" class="form-control" value="{{ old('nri_email', $settings->nri_email ?? '') }}" />
                </div>
                <div class="col-12">
                  <label class="st-label">Office Address</label>
                  <input type="text" name="office_address" class="form-control" value="{{ old('office_address', $settings->office_address ?? '') }}" />
                </div>
                <div class="col-12">
                  <label class="st-label">Visiting Hours</label>
                  <input type="text" name="office_hours" class="form-control" value="{{ old('office_hours', $settings->office_hours ?? '') }}" />
                </div>
              </div>
            </div>

            <!-- Interactive Office Map Pin Picker -->
            <div class="st-card">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <h2 class="h6 fw-bold mb-0">Office Map Pin (Contact Page)</h2>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetOfficeNagpur()">Center on Nagpur</button>
                  <a href="#" target="_blank" id="stGmapOpen" class="btn btn-sm btn-outline-primary">Open Google Maps &rarr;</a>
                </div>
              </div>
              <div class="row g-2 mb-2">
                <div class="col-md-6">
                  <label class="st-label">Latitude</label>
                  <input type="text" name="office_lat" id="stLat" class="form-control form-control-sm" value="{{ old('office_lat', $settings->office_lat ?? '21.114222') }}" oninput="syncOfficePin()" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Longitude</label>
                  <input type="text" name="office_lng" id="stLng" class="form-control form-control-sm" value="{{ old('office_lng', $settings->office_lng ?? '79.073417') }}" oninput="syncOfficePin()" />
                </div>
                <div class="col-md-6">
                  <div class="input-group input-group-sm">
                    <input type="text" id="stMapSearch" class="form-control" placeholder="Search place or area" onkeydown="if(event.key==='Enter'){event.preventDefault();searchOfficePlace();}" />
                    <button type="button" class="btn btn-dark" onclick="searchOfficePlace()">Find</button>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="input-group input-group-sm">
                    <input type="text" id="stPasteCoords" class="form-control" placeholder="Paste Google Maps link or lat, lng" />
                    <button type="button" class="btn btn-outline-dark" onclick="parseOfficeCoords()">Apply</button>
                  </div>
                </div>
              </div>
              <div class="small text-secondary mb-2">Click Map or Drag Pin to Set Office Location</div>
              <div id="stOfficeMap"></div>
            </div>
          </div>

          <div class="col-lg-6 d-grid gap-4">
            <div class="st-card">
              <h2 class="h6 fw-bold mb-3">Contact Page Content</h2>
              <div class="row g-3">
                <div class="col-md-5">
                  <label class="st-label">HQ Eyebrow</label>
                  <input type="text" name="contact_eyebrow" class="form-control form-control-sm" value="{{ old('contact_eyebrow', $settings->contact_eyebrow ?? 'Corporate Headquarters') }}" />
                </div>
                <div class="col-md-7">
                  <label class="st-label">HQ Heading</label>
                  <input type="text" name="contact_heading" class="form-control form-control-sm" value="{{ old('contact_heading', $settings->contact_heading ?? 'Ace Infra Private Limited') }}" />
                </div>
                <div class="col-12">
                  <label class="st-label">HQ Intro Text</label>
                  <textarea name="contact_intro" class="form-control form-control-sm" rows="2">{{ old('contact_intro', $settings->contact_intro ?? '') }}</textarea>
                </div>
                <div class="col-md-5">
                  <label class="st-label">Direct Panel Eyebrow</label>
                  <input type="text" name="direct_eyebrow" class="form-control form-control-sm" value="{{ old('direct_eyebrow', $settings->direct_eyebrow ?? 'Direct Assistance') }}" />
                </div>
                <div class="col-md-7">
                  <label class="st-label">Direct Panel Heading</label>
                  <input type="text" name="direct_heading" class="form-control form-control-sm" value="{{ old('direct_heading', $settings->direct_heading ?? 'Schedule a visit <span>without waiting</span>') }}" />
                </div>
                <div class="col-12">
                  <label class="st-label">Direct Panel Intro</label>
                  <textarea name="direct_intro" class="form-control form-control-sm" rows="2">{{ old('direct_intro', $settings->direct_intro ?? '') }}</textarea>
                </div>
              </div>
            </div>

            <div class="st-card">
              <h2 class="h6 fw-bold mb-3">Social Media Links</h2>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="st-label">Instagram URL</label>
                  <input type="text" name="instagram_url" class="form-control form-control-sm" placeholder="https://instagram.com/..." value="{{ old('instagram_url', $settings->instagram_url ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">LinkedIn URL</label>
                  <input type="text" name="linkedin_url" class="form-control form-control-sm" placeholder="https://linkedin.com/..." value="{{ old('linkedin_url', $settings->linkedin_url ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">YouTube URL</label>
                  <input type="text" name="youtube_url" class="form-control form-control-sm" placeholder="https://youtube.com/..." value="{{ old('youtube_url', $settings->youtube_url ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Facebook URL</label>
                  <input type="text" name="facebook_url" class="form-control form-control-sm" placeholder="https://facebook.com/..." value="{{ old('facebook_url', $settings->facebook_url ?? '') }}" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 3: ALL PAGES SEO (Page-wise Sub-Tabs) -->
      <div class="tab-pane fade" id="tabSeo" role="tabpanel">
        <ul class="nav nav-pills gap-2 mb-3 flex-wrap" id="seoPageSubTabs" role="tablist">
          @foreach ($seoPages as $key => $label)
            <li class="nav-item" role="presentation">
              <button class="btn btn-sm {{ $loop->first ? 'btn-dark active' : 'btn-outline-secondary' }}" data-bs-toggle="pill" data-bs-target="#seoSub_{{ $key }}" type="button" role="tab" onclick="setActiveSeoTab(this)">
                {{ $label }}
              </button>
            </li>
          @endforeach
        </ul>

        <div class="tab-content">
          @foreach ($seoPages as $key => $label)
            @php
              $seo = old("pages_seo.$key", $settings->seoFor($key));
              $slugPath = $key === 'home' ? '' : ($key === 'nri' ? 'nri-corner' : $key);
              $pageUrl = url('/' . $slugPath);
              $robots = $seo['meta_robots'] ?? 'index, follow';
            @endphp
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="seoSub_{{ $key }}" role="tabpanel">
            <div class="st-card">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                  <h2 class="h6 fw-bold mb-0">{{ $label }} — SEO &amp; Open Graph</h2>
                  <span class="badge bg-light text-secondary border">/{{ $slugPath }}</span>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:11px;">SERP Preview</span>
              </div>

              <!-- Live SERP Preview -->
              <div class="p-3 rounded-3 border bg-light mb-3">
                <div class="text-uppercase text-secondary fw-bold mb-1" style="font-size:10px;letter-spacing:0.06em;">Google Search Preview</div>
                <div class="text-success small mb-1">{{ $pageUrl }}</div>
                <div class="fw-bold mb-1" style="color:#1a0dab;font-size:15px;" id="serpT_{{ $key }}">{{ !empty($seo['meta_title']) ? $seo['meta_title'] : ($label . ' — Ace Infra Private Limited') }}</div>
                <div class="text-secondary small" id="serpD_{{ $key }}">{{ !empty($seo['meta_description']) ? $seo['meta_description'] : 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.' }}</div>
              </div>

              <div class="row g-3">
                <div class="col-md-7">
                  <div class="d-flex justify-content-between">
                    <label class="st-label">Meta Title</label>
                    <span class="text-secondary" style="font-size:11px;" id="cntT_{{ $key }}">0 / 60</span>
                  </div>
                  <input type="text" id="inpT_{{ $key }}" name="pages_seo[{{ $key }}][meta_title]" class="form-control form-control-sm" placeholder="Recommended 50–60 characters" value="{{ $seo['meta_title'] ?? '' }}" oninput="updatePageSerp('{{ $key }}', '{{ $label }}')" />
                </div>
                <div class="col-md-5">
                  <label class="st-label">Search Engine Indexing (Robots)</label>
                  <select name="pages_seo[{{ $key }}][meta_robots]" class="form-select form-select-sm">
                    <option value="index, follow" @selected($robots === 'index, follow')>index, follow (Recommended)</option>
                    <option value="noindex, follow" @selected($robots === 'noindex, follow')>noindex, follow</option>
                    <option value="index, nofollow" @selected($robots === 'index, nofollow')>index, nofollow</option>
                    <option value="noindex, nofollow" @selected($robots === 'noindex, nofollow')>noindex, nofollow</option>
                  </select>
                </div>
                <div class="col-12">
                  <div class="d-flex justify-content-between">
                    <label class="st-label">Meta Description</label>
                    <span class="text-secondary" style="font-size:11px;" id="cntD_{{ $key }}">0 / 160</span>
                  </div>
                  <textarea id="inpD_{{ $key }}" name="pages_seo[{{ $key }}][meta_description]" class="form-control form-control-sm" rows="2" placeholder="Recommended 140–160 characters summarizing this page" oninput="updatePageSerp('{{ $key }}', '{{ $label }}')">{{ $seo['meta_description'] ?? '' }}</textarea>
                </div>
                <div class="col-md-6">
                  <label class="st-label">Focus &amp; Meta Keywords</label>
                  <input type="text" name="pages_seo[{{ $key }}][meta_keywords]" class="form-control form-control-sm" placeholder="Comma-separated keywords" value="{{ $seo['meta_keywords'] ?? '' }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Canonical URL</label>
                  <input type="text" name="pages_seo[{{ $key }}][canonical_url]" class="form-control form-control-sm" placeholder="{{ $pageUrl }}" value="{{ $seo['canonical_url'] ?? '' }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Open Graph (Social) Title</label>
                  <input type="text" name="pages_seo[{{ $key }}][og_title]" class="form-control form-control-sm" placeholder="Defaults to Meta Title if blank" value="{{ $seo['og_title'] ?? '' }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Open Graph (Social) Description</label>
                  <input type="text" name="pages_seo[{{ $key }}][og_description]" class="form-control form-control-sm" placeholder="Defaults to Meta Description if blank" value="{{ $seo['og_description'] ?? '' }}" />
                </div>
                <div class="col-md-8">
                  <label class="st-label">Open Graph Image</label>
                  <div class="input-group input-group-sm">
                    <input type="text" id="seoOg_{{ $key }}" name="pages_seo[{{ $key }}][og_image]" class="form-control" placeholder="Select image via File Manager" value="{{ $seo['og_image'] ?? '' }}" />
                    <button type="button" class="btn btn-outline-dark" onclick="pickImg('seoOg_{{ $key }}')">File Manager</button>
                  </div>
                </div>
                <div class="col-12">
                  <label class="st-label">Custom JSON-LD Schema (Optional)</label>
                  <textarea name="pages_seo[{{ $key }}][schema_json]" class="form-control form-control-sm" rows="2" style="font-family:monospace;font-size:12px;" placeholder='{"&#64;context":"https://schema.org","&#64;type":"WebPage",...}'>{{ $seo['schema_json'] ?? '' }}</textarea>
                </div>
              </div>
            </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> Save All Settings
      </button>
    </div>
  </form>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  var assetBase = "{{ asset('') }}";

  function syncLogo(inputId, boxId) {
    var val = (document.getElementById(inputId).value || '').trim();
    var box = document.getElementById(boxId);
    if (!box) return;
    if (!val) {
      box.innerHTML = 'No image selected';
      return;
    }
    var url = /^https?:\/\//i.test(val) ? val : assetBase.replace(/\/$/, '') + '/' + val.replace(/^\//, '');
    box.innerHTML = '<img src="' + url + '" alt="Logo Preview" />';
  }

  function clearLogo(inputId, boxId) {
    document.getElementById(inputId).value = '';
    syncLogo(inputId, boxId);
  }

  function pickImg(inputId, boxId) {
    openFileManager({
      onSelect: function (path) {
        document.getElementById(inputId).value = path;
        if (boxId) syncLogo(inputId, boxId);
      }
    });
  }

  // Interactive Office Map Pin Picker
  var stMap, stMarker;
  (function initOfficeMap() {
    var lat = parseFloat(document.getElementById('stLat').value) || 21.114222;
    var lng = parseFloat(document.getElementById('stLng').value) || 79.073417;
    stMap = L.map('stOfficeMap').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap'
    }).addTo(stMap);

    stMarker = L.marker([lat, lng], { draggable: true }).addTo(stMap);
    stMarker.on('dragend', function () {
      var pos = stMarker.getLatLng();
      setOfficeCoords(pos.lat, pos.lng, false);
    });
    stMap.on('click', function (e) {
      setOfficeCoords(e.latlng.lat, e.latlng.lng, false);
    });
    updateOfficeGmap(lat, lng);

    var tabBtn = document.getElementById('tabContactBtn');
    if (tabBtn) {
      tabBtn.addEventListener('shown.bs.tab', function () {
        setTimeout(function () { stMap.invalidateSize(); }, 100);
      });
    }
  })();

  function setOfficeCoords(lat, lng, recenter) {
    lat = Number(lat); lng = Number(lng);
    if (isNaN(lat) || isNaN(lng)) return;
    document.getElementById('stLat').value = lat.toFixed(6);
    document.getElementById('stLng').value = lng.toFixed(6);
    stMarker.setLatLng([lat, lng]);
    if (recenter) stMap.setView([lat, lng], 16);
    updateOfficeGmap(lat, lng);
  }

  function syncOfficePin() {
    var lat = parseFloat(document.getElementById('stLat').value);
    var lng = parseFloat(document.getElementById('stLng').value);
    if (!isNaN(lat) && !isNaN(lng)) {
      stMarker.setLatLng([lat, lng]);
      stMap.panTo([lat, lng]);
      updateOfficeGmap(lat, lng);
    }
  }

  function updateOfficeGmap(lat, lng) {
    var btn = document.getElementById('stGmapOpen');
    if (btn) btn.href = 'https://www.google.com/maps?q=' + lat + ',' + lng;
  }

  function resetOfficeNagpur() {
    setOfficeCoords(21.114222, 79.073417, true);
  }

  function parseOfficeCoords() {
    var txt = (document.getElementById('stPasteCoords').value || '').trim();
    if (!txt) return;
    var m = txt.match(/@(-?\d+\.\d+),\s*(-?\d+\.\d+)/) || txt.match(/(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/);
    if (m) setOfficeCoords(parseFloat(m[1]), parseFloat(m[2]), true);
    else alert('Could not find latitude, longitude in pasted text.');
  }

  function searchOfficePlace() {
    var q = (document.getElementById('stMapSearch').value || '').trim();
    if (!q) return;
    fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(q))
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res && res.length) setOfficeCoords(parseFloat(res[0].lat), parseFloat(res[0].lon), true);
        else alert('Location not found.');
      })
      .catch(function () { alert('Place search unavailable offline.'); });
  }

  function setActiveSeoTab(btn) {
    document.querySelectorAll('#seoPageSubTabs button').forEach(function (b) {
      b.classList.remove('btn-dark', 'active');
      b.classList.add('btn-outline-secondary');
    });
    btn.classList.remove('btn-outline-secondary');
    btn.classList.add('btn-dark', 'active');
  }

  function updatePageSerp(key, label) {
    var mt = (document.getElementById('inpT_' + key).value || '').trim();
    var md = (document.getElementById('inpD_' + key).value || '').trim();
    document.getElementById('cntT_' + key).textContent = mt.length + ' / 60';
    document.getElementById('cntD_' + key).textContent = md.length + ' / 160';
    document.getElementById('serpT_' + key).textContent = mt || (label + ' — Ace Infra Private Limited');
    document.getElementById('serpD_' + key).textContent = md || 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.';
  }

  syncLogo('stHeaderLogo', 'prev_headerLogo');
  syncLogo('stFooterLogo', 'prev_footerLogo');
  syncLogo('stFavicon', 'prev_favicon');
  @foreach ($seoPages as $key => $label)
    updatePageSerp('{{ $key }}', '{{ $label }}');
  @endforeach
</script>
@endpush
