@extends('admin.layout')

@php
  $isEdit = isset($project) && $project !== null;
  $plotRows = old('plot_configs', $isEdit ? ($project->plot_configs ?? []) : []);
  $amenityRows = old('amenities', $isEdit ? ($project->amenities ?? []) : []);
  $driverRows = old('growth_drivers', $isEdit ? ($project->growth_drivers ?? []) : []);
  $connRows = old('connectivity', $isEdit ? ($project->connectivity ?? []) : []);
  $galleryRows = old('gallery_images', $isEdit ? ($project->gallery_images ?? []) : []);
  $initLat = old('map_lat', $project->map_lat ?? '20.95681319');
  $initLng = old('map_lng', $project->map_lng ?? '79.04732431');
@endphp

@section('title', $isEdit ? 'Edit Project' : 'Add Project')
@section('page_title', $isEdit ? 'Edit Project' : 'Add Project')

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    .pf-sticky-bar {
      position: sticky;
      top: 12px;
      z-index: 30;
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(10px);
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 12px 18px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }
    .pf-jump-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 11px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      color: #475569;
      background: #f1f5f9;
      text-decoration: none;
      transition: all .15s;
    }
    .pf-jump-pill:hover { background: #0f172a; color: #fff; }
    .pf-count-badge {
      font-size: 10px;
      font-weight: 700;
      padding: 1px 6px;
      border-radius: 999px;
      background: #e2e8f0;
      color: #0f172a;
    }
    .pf-thumb-box {
      width: 64px;
      height: 44px;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      background: #f8fafc;
      overflow: hidden;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #94a3b8;
      font-size: 16px;
    }
    .pf-thumb-box img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pf-icon-preview {
      width: 34px;
      height: 31px;
      border-radius: 8px;
      background: #0f172a;
      color: #e5c158;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 13px;
    }
    #pfMapPicker {
      height: 340px;
      border-radius: 12px;
      border: 1px solid #cbd5e1;
      z-index: 1;
    }
    .pf-row-card {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 10px;
      transition: border-color .15s;
    }
    .pf-row-card:hover { border-color: #cbd5e1; }
  </style>
@endpush

@section('content')
  <!-- Sticky Header & Quick Jump -->
  <div class="pf-sticky-bar mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
      <div>
        <a href="{{ route('admin.projects.index') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1">
          <i class="fa-solid fa-arrow-left"></i> Back to Projects
        </a>
        <div class="d-flex align-items-center gap-2 mt-1">
          <h1 class="h5 fw-bold mb-0">{{ $isEdit ? 'Edit: ' . $project->name : 'Add New Project' }}</h1>
          <span class="badge bg-light text-secondary border small" id="pfSlugPreview">/{{ $isEdit ? $project->slug : 'project-slug' }}</span>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        @if ($isEdit)
          <a href="{{ route('project.details', $project->slug) }}" target="_blank" class="adv-btn-ghost text-decoration-none">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live
          </a>
        @endif
        <button type="submit" form="projectPageForm" class="adv-btn-gold">
          <i class="fa-solid fa-floppy-disk"></i> {{ $isEdit ? 'Update Project' : 'Save Project' }}
        </button>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-3 pt-2 border-top">
      <a href="#sec-basic" class="pf-jump-pill">1. Basic</a>
      <a href="#sec-media" class="pf-jump-pill">2. Media &amp; Map Pin</a>
      <a href="#sec-plots" class="pf-jump-pill">3. Plots <span class="pf-count-badge" id="cntPlots">0</span></a>
      <a href="#sec-amenities" class="pf-jump-pill">4. Amenities <span class="pf-count-badge" id="cntAmenities">0</span></a>
      <a href="#sec-drivers" class="pf-jump-pill">5. Growth <span class="pf-count-badge" id="cntDrivers">0</span></a>
      <a href="#sec-conn" class="pf-jump-pill">6. Connectivity <span class="pf-count-badge" id="cntConn">0</span></a>
      <a href="#sec-gallery" class="pf-jump-pill">7. Gallery <span class="pf-count-badge" id="cntGallery">0</span></a>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-4">
      <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $errors->first() }}
    </div>
  @endif

  <form id="projectPageForm" method="POST" action="{{ $isEdit ? route('admin.projects.update', $project->id) : route('admin.projects.store') }}">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <!-- 1. Basic Info -->
    <div id="sec-basic" class="adv-panel p-4 mb-4">
      <div class="small fw-bold text-uppercase text-warning mb-3">1. Basic Details</div>
      <div class="row g-3">
        <div class="col-md-5">
          <label class="form-label">Project Name *</label>
          <input type="text" name="name" id="pfName" class="form-control" required value="{{ old('name', $project->name ?? '') }}" />
        </div>
        <div class="col-md-3">
          <label class="form-label">Category *</label>
          @php $cat = old('category', $project->category ?? 'ready'); @endphp
          <select name="category" class="form-select" required>
            <option value="ready" @selected($cat === 'ready')>Ready</option>
            <option value="ongoing" @selected($cat === 'ongoing')>Ongoing</option>
            <option value="upcoming" @selected($cat === 'upcoming')>Upcoming</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Status Badge *</label>
          <input type="text" name="status" class="form-control" required value="{{ old('status', $project->status ?? 'Ready For Registration') }}" />
        </div>
        <div class="col-md-8">
          <label class="form-label">Location *</label>
          <input type="text" name="location" class="form-control" required value="{{ old('location', $project->location ?? '') }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label">Starting Price *</label>
          <input type="text" name="price" class="form-control" required value="{{ old('price', $project->price ?? '') }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label">Total Acres / Plots *</label>
          <input type="text" name="acres" class="form-control" required value="{{ old('acres', $project->acres ?? '') }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label">Plot Sizes *</label>
          <input type="text" name="sizes" class="form-control" required value="{{ old('sizes', $project->sizes ?? '') }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label">Approved Banks</label>
          <input type="text" name="approved_banks" class="form-control" value="{{ old('approved_banks', $project->approved_banks ?? 'SBI, HDFC, ICICI & Axis Bank') }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Sanction / Approval *</label>
          <input type="text" name="approval" class="form-control" required value="{{ old('approval', $project->approval ?? '') }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Khasra / RERA No. *</label>
          <input type="text" name="rera" class="form-control" required value="{{ old('rera', $project->rera ?? '') }}" />
        </div>
        <div class="col-12">
          <label class="form-label">Overview *</label>
          <textarea name="overview" class="form-control" rows="3" required>{{ old('overview', $project->overview ?? '') }}</textarea>
        </div>
      </div>
    </div>

    <!-- 2. Media & Interactive Map Pin -->
    <div id="sec-media" class="adv-panel p-4 mb-4">
      <div class="small fw-bold text-uppercase text-warning mb-3">2. Media, Brochure &amp; Interactive Map Pin</div>
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label class="form-label">Cover Image *</label>
          <div class="d-flex align-items-center gap-2">
            <div class="pf-thumb-box" id="prev_pfImage"><i class="fa-regular fa-image"></i></div>
            <div class="input-group">
              <input type="text" name="image" id="pfImage" class="form-control" required value="{{ old('image', $project->image ?? 'assets/img/hero-layout-1.webp') }}" oninput="syncThumb('pfImage','prev_pfImage')" />
              <button type="button" class="adv-btn-ghost" onclick="pickPath('pfImage','prev_pfImage')">Pick</button>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Project Logo (Optional)</label>
          <div class="d-flex align-items-center gap-2">
            <div class="pf-thumb-box" id="prev_pfLogo"><i class="fa-regular fa-image"></i></div>
            <div class="input-group">
              <input type="text" name="logo_image" id="pfLogo" class="form-control" value="{{ old('logo_image', $project->logo_image ?? '') }}" oninput="syncThumb('pfLogo','prev_pfLogo')" />
              <button type="button" class="adv-btn-ghost" onclick="pickPath('pfLogo','prev_pfLogo')">Pick</button>
              <button type="button" class="btn btn-outline-secondary" title="Clear" onclick="clearPath('pfLogo','prev_pfLogo')"><i class="fa-solid fa-xmark"></i></button>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Zoning / Layout Map Image (Optional)</label>
          <div class="d-flex align-items-center gap-2">
            <div class="pf-thumb-box" id="prev_pfZoning"><i class="fa-solid fa-map"></i></div>
            <div class="input-group">
              <input type="text" name="zoning_map_image" id="pfZoning" class="form-control" value="{{ old('zoning_map_image', $project->zoning_map_image ?? '') }}" oninput="syncThumb('pfZoning','prev_pfZoning')" />
              <button type="button" class="adv-btn-ghost" onclick="pickPath('pfZoning','prev_pfZoning')">Pick</button>
              <button type="button" class="btn btn-outline-secondary" title="Clear" onclick="clearPath('pfZoning','prev_pfZoning')"><i class="fa-solid fa-xmark"></i></button>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">Brochure PDF (Optional)</label>
          <div class="input-group">
            <input type="text" name="brochure_path" id="pfBrochure" class="form-control" value="{{ old('brochure_path', $project->brochure_path ?? '') }}" oninput="syncPdfLink()" />
            <button type="button" class="adv-btn-ghost" onclick="pickPath('pfBrochure', null, syncPdfLink)">Pick</button>
            <a href="#" target="_blank" id="pfPdfViewBtn" class="btn btn-outline-dark d-none" title="Open PDF"><i class="fa-solid fa-file-pdf text-danger"></i></a>
            <button type="button" class="btn btn-outline-secondary" title="Clear" onclick="clearPath('pfBrochure', null, syncPdfLink)"><i class="fa-solid fa-xmark"></i></button>
          </div>
        </div>
      </div>

      <!-- Interactive Map Pin Picker -->
      <div class="p-3 rounded-3 bg-light border">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
          <div>
            <div class="fw-bold small"><i class="fa-solid fa-location-dot text-danger me-1"></i> Interactive Map Pin Picker</div>
            <div class="text-secondary" style="font-size:12px;">Click anywhere on the map, drag the pin, search a place, or paste a Google Maps URL / coordinates.</div>
          </div>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="resetMapToNagpur()"><i class="fa-solid fa-crosshairs"></i> Nagpur Center</button>
            <a href="#" target="_blank" id="pfGmapOpenBtn" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-arrow-up-right-from-square"></i> Open in Google Maps</a>
          </div>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-md-5">
            <div class="input-group input-group-sm">
              <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="text" id="pfMapSearch" class="form-control" placeholder="Search place (e.g. Butibori, Nagpur)" onkeydown="if(event.key==='Enter'){event.preventDefault();searchMapPlace();}" />
              <button type="button" class="btn btn-dark" onclick="searchMapPlace()">Find</button>
            </div>
          </div>
          <div class="col-md-4">
            <div class="input-group input-group-sm">
              <input type="text" id="pfPasteCoords" class="form-control" placeholder="Paste Google Maps link or 20.95, 79.04" />
              <button type="button" class="btn btn-outline-dark" onclick="parsePastedCoords()">Apply</button>
            </div>
          </div>
          <div class="col-md-3">
            <div class="row g-1">
              <div class="col-6">
                <input type="text" name="map_lat" id="pfLat" class="form-control form-control-sm" placeholder="Lat" value="{{ $initLat }}" oninput="syncPinFromInputs()" />
              </div>
              <div class="col-6">
                <input type="text" name="map_lng" id="pfLng" class="form-control form-control-sm" placeholder="Lng" value="{{ $initLng }}" oninput="syncPinFromInputs()" />
              </div>
            </div>
          </div>
        </div>

        <div id="pfMapPicker"></div>
      </div>
    </div>

    <!-- 3. Plot Configurations -->
    <div id="sec-plots" class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <span class="small fw-bold text-uppercase text-warning">3. Plot Configurations</span>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addPlotRow({dimension:'30 x 40 ft',area:'1,200 Sq.Ft',facing:'East / North',status:'Available'})">+ Standard 30x40</button>
          <button type="button" class="btn btn-sm btn-outline-dark" onclick="addPlotRow()"><i class="fa-solid fa-plus"></i> Add Plot Row</button>
        </div>
      </div>
      <div id="pfPlotsWrap" class="d-grid gap-2"></div>
    </div>

    <!-- 4. Amenities -->
    <div id="sec-amenities" class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <span class="small fw-bold text-uppercase text-warning">4. Amenities / Infrastructure</span>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="loadAmenityPresets()">+ Standard Amenities</button>
          <button type="button" class="btn btn-sm btn-outline-dark" onclick="addIconCardRow('pfAmenitiesWrap', 'amenities')"><i class="fa-solid fa-plus"></i> Add Amenity</button>
        </div>
      </div>
      <div id="pfAmenitiesWrap" class="d-grid gap-2"></div>
    </div>

    <!-- 5. Growth Highlights -->
    <div id="sec-drivers" class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <span class="small fw-bold text-uppercase text-warning">5. Nearby Growth Highlights</span>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="loadDriverPresets()">+ Nagpur Growth</button>
          <button type="button" class="btn btn-sm btn-outline-dark" onclick="addIconCardRow('pfDriversWrap', 'growth_drivers')"><i class="fa-solid fa-plus"></i> Add Highlight</button>
        </div>
      </div>
      <div id="pfDriversWrap" class="d-grid gap-2"></div>
    </div>

    <!-- 6. Connectivity -->
    <div id="sec-conn" class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <span class="small fw-bold text-uppercase text-warning">6. Connectivity Access</span>
        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addConnRow()"><i class="fa-solid fa-plus"></i> Add Connectivity</button>
      </div>
      <div id="pfConnWrap" class="d-grid gap-2"></div>
    </div>

    <!-- 7. Gallery Images -->
    <div id="sec-gallery" class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <span class="small fw-bold text-uppercase text-warning">7. Project Gallery</span>
        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addGalleryRow()"><i class="fa-solid fa-plus"></i> Add Gallery Image</button>
      </div>
      <div id="pfGalleryWrap" class="d-grid gap-2"></div>
    </div>

    <div class="d-flex justify-content-end gap-2">
      <a href="{{ route('admin.projects.index') }}" class="adv-btn-ghost text-decoration-none">Cancel</a>
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> {{ $isEdit ? 'Update Project' : 'Save Project' }}
      </button>
    </div>
  </form>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  var assetBase = "{{ asset('') }}";
  var iconOptions = [
    ['fa-expand', 'Area / Acres'], ['fa-road', 'Roads'], ['fa-bolt', 'Power'],
    ['fa-droplet', 'Water'], ['fa-tree', 'Park / Greens'], ['fa-border-all', 'Demarcation'],
    ['fa-file-shield', 'Sanction / Legal'], ['fa-shield-halved', 'Security'], ['fa-city', 'Business Hub'],
    ['fa-industry', 'Industrial'], ['fa-battery-full', 'EV / Battery'], ['fa-solar-panel', 'Solar'],
    ['fa-train-subway', 'Metro'], ['fa-plane-departure', 'Airport'], ['fa-graduation-cap', 'School'],
    ['fa-hospital', 'Hospital']
  ];

  function escHtml(v) {
    return String(v || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  function resolveAssetUrl(path) {
    path = (path || '').trim();
    if (!path) return '';
    if (/^https?:\/\//i.test(path)) return path;
    return assetBase.replace(/\/$/, '') + '/' + path.replace(/^\//, '');
  }

  function syncThumb(inputId, boxId) {
    var inp = document.getElementById(inputId);
    var box = document.getElementById(boxId);
    if (!inp || !box) return;
    var val = inp.value.trim();
    if (!val) {
      box.innerHTML = '<i class="fa-regular fa-image"></i>';
      return;
    }
    var src = resolveAssetUrl(val.replace(/\.jpg$/i, '.webp'));
    box.innerHTML = '<img src="' + escHtml(src) + '" onerror="this.src=\'' + escHtml(resolveAssetUrl(val)) + '\'" alt="Preview" />';
  }

  function syncPdfLink() {
    var inp = document.getElementById('pfBrochure');
    var btn = document.getElementById('pfPdfViewBtn');
    if (!inp || !btn) return;
    var val = inp.value.trim();
    if (val) {
      btn.href = resolveAssetUrl(val);
      btn.classList.remove('d-none');
    } else {
      btn.classList.add('d-none');
    }
  }

  function clearPath(inputId, boxId, extraCb) {
    var inp = document.getElementById(inputId);
    if (inp) inp.value = '';
    if (boxId) syncThumb(inputId, boxId);
    if (extraCb) extraCb();
  }

  function pickPath(inputId, boxId, extraCb) {
    openFileManager({
      onSelect: function (path) {
        var el = document.getElementById(inputId);
        if (el) el.value = path;
        if (boxId) syncThumb(inputId, boxId);
        if (extraCb) extraCb();
      }
    });
  }

  // Slug live preview for new projects
  var nameInp = document.getElementById('pfName');
  var slugEl = document.getElementById('pfSlugPreview');
  if (nameInp && slugEl && {{ $isEdit ? 'false' : 'true' }}) {
    nameInp.addEventListener('input', function () {
      var s = nameInp.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
      slugEl.textContent = '/' + (s || 'project-slug');
    });
  }

  // Interactive Leaflet Map Pin Picker
  var pfMap, pfMarker;
  (function initMapPicker() {
    var lat = parseFloat(document.getElementById('pfLat').value) || 20.95681319;
    var lng = parseFloat(document.getElementById('pfLng').value) || 79.04732431;
    pfMap = L.map('pfMapPicker').setView([lat, lng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap'
    }).addTo(pfMap);

    pfMarker = L.marker([lat, lng], { draggable: true }).addTo(pfMap);
    pfMarker.on('dragend', function () {
      var pos = pfMarker.getLatLng();
      setMapCoords(pos.lat, pos.lng, false);
    });
    pfMap.on('click', function (e) {
      setMapCoords(e.latlng.lat, e.latlng.lng, false);
    });
    updateGmapLink(lat, lng);
  })();

  function setMapCoords(lat, lng, recenter) {
    lat = Number(lat); lng = Number(lng);
    if (isNaN(lat) || isNaN(lng)) return;
    document.getElementById('pfLat').value = lat.toFixed(6);
    document.getElementById('pfLng').value = lng.toFixed(6);
    pfMarker.setLatLng([lat, lng]);
    if (recenter) pfMap.setView([lat, lng], 15);
    updateGmapLink(lat, lng);
  }

  function syncPinFromInputs() {
    var lat = parseFloat(document.getElementById('pfLat').value);
    var lng = parseFloat(document.getElementById('pfLng').value);
    if (!isNaN(lat) && !isNaN(lng)) {
      pfMarker.setLatLng([lat, lng]);
      pfMap.panTo([lat, lng]);
      updateGmapLink(lat, lng);
    }
  }

  function updateGmapLink(lat, lng) {
    var btn = document.getElementById('pfGmapOpenBtn');
    if (btn) btn.href = 'https://www.google.com/maps?q=' + lat + ',' + lng;
  }

  function resetMapToNagpur() {
    setMapCoords(21.1458, 79.0882, true);
  }

  function parsePastedCoords() {
    var txt = (document.getElementById('pfPasteCoords').value || '').trim();
    if (!txt) return;
    var m = txt.match(/@(-?\d+\.\d+),\s*(-?\d+\.\d+)/) || txt.match(/(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/);
    if (m) {
      setMapCoords(parseFloat(m[1]), parseFloat(m[2]), true);
    } else {
      alert('Could not find latitude, longitude in the pasted text.');
    }
  }

  function searchMapPlace() {
    var q = (document.getElementById('pfMapSearch').value || '').trim();
    if (!q) return;
    fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(q))
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res && res.length) {
          setMapCoords(parseFloat(res[0].lat), parseFloat(res[0].lon), true);
        } else {
          alert('Location not found. Try a broader area name.');
        }
      })
      .catch(function () { alert('Place search unavailable offline.'); });
  }

  // Repeatable Row Builders + Reorder + Live Counters
  var rowSeq = 0;
  function nextIdx() { return ++rowSeq; }

  function updateCounts() {
    document.getElementById('cntPlots').textContent = document.getElementById('pfPlotsWrap').children.length;
    document.getElementById('cntAmenities').textContent = document.getElementById('pfAmenitiesWrap').children.length;
    document.getElementById('cntDrivers').textContent = document.getElementById('pfDriversWrap').children.length;
    document.getElementById('cntConn').textContent = document.getElementById('pfConnWrap').children.length;
    document.getElementById('cntGallery').textContent = document.getElementById('pfGalleryWrap').children.length;
  }

  function moveRow(btn, dir) {
    var row = btn.closest('.pf-row-card');
    if (!row || !row.parentNode) return;
    if (dir < 0 && row.previousElementSibling) {
      row.parentNode.insertBefore(row, row.previousElementSibling);
    } else if (dir > 0 && row.nextElementSibling) {
      row.parentNode.insertBefore(row.nextElementSibling, row);
    }
  }

  function removeRow(btn) {
    var row = btn.closest('.pf-row-card');
    if (row) row.remove();
    updateCounts();
  }

  function rowControlsHtml() {
    return '<div class="btn-group btn-group-sm">' +
      '<button type="button" class="btn btn-outline-secondary" title="Move Up" onclick="moveRow(this,-1)"><i class="fa-solid fa-arrow-up"></i></button>' +
      '<button type="button" class="btn btn-outline-secondary" title="Move Down" onclick="moveRow(this,1)"><i class="fa-solid fa-arrow-down"></i></button>' +
      '<button type="button" class="btn btn-outline-danger" title="Remove" onclick="removeRow(this)"><i class="fa-solid fa-xmark"></i></button>' +
      '</div>';
  }

  function iconSelectHtml(name, selected, previewId) {
    return '<div class="d-flex align-items-center gap-2">' +
      '<span class="pf-icon-preview" id="' + previewId + '"><i class="fa-solid ' + escHtml(selected || 'fa-road') + '"></i></span>' +
      '<select name="' + name + '" class="form-select form-select-sm" onchange="document.getElementById(\'' + previewId + '\').innerHTML=\'<i class=\\\'fa-solid \' + this.value + \'\\\'></i>\'">' +
      iconOptions.map(function (o) {
        return '<option value="' + o[0] + '"' + (selected === o[0] ? ' selected' : '') + '>' + o[1] + '</option>';
      }).join('') + '</select></div>';
  }

  function addPlotRow(d) {
    d = d || {};
    var i = nextIdx();
    var html = '<div class="pf-row-card row g-2 align-items-center mx-0">' +
      '<div class="col-md-3"><input type="text" name="plot_configs[' + i + '][dimension]" class="form-control form-control-sm" placeholder="30 x 40 ft" value="' + escHtml(d.dimension) + '"></div>' +
      '<div class="col-md-3"><input type="text" name="plot_configs[' + i + '][area]" class="form-control form-control-sm" placeholder="1,200 Sq.Ft" value="' + escHtml(d.area) + '"></div>' +
      '<div class="col-md-2"><input type="text" name="plot_configs[' + i + '][facing]" class="form-control form-control-sm" placeholder="East / North" value="' + escHtml(d.facing) + '"></div>' +
      '<div class="col-md-2"><select name="plot_configs[' + i + '][status]" class="form-select form-select-sm"><option value="Available"' + (d.status !== 'Limited' ? ' selected' : '') + '>Available</option><option value="Limited"' + (d.status === 'Limited' ? ' selected' : '') + '>Limited</option></select></div>' +
      '<div class="col-md-2 text-end">' + rowControlsHtml() + '</div>' +
      '</div>';
    document.getElementById('pfPlotsWrap').insertAdjacentHTML('beforeend', html);
    updateCounts();
  }

  function addIconCardRow(wrapId, prefix, d) {
    d = d || {};
    var i = nextIdx();
    var prevId = 'icPrev_' + i;
    var html = '<div class="pf-row-card row g-2 align-items-center mx-0">' +
      '<div class="col-md-3">' + iconSelectHtml(prefix + '[' + i + '][icon]', d.icon || 'fa-road', prevId) + '</div>' +
      '<div class="col-md-3"><input type="text" name="' + prefix + '[' + i + '][title]" class="form-control form-control-sm" placeholder="Title" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-4"><input type="text" name="' + prefix + '[' + i + '][sub]" class="form-control form-control-sm" placeholder="Subtitle" value="' + escHtml(d.sub) + '"></div>' +
      '<div class="col-md-2 text-end">' + rowControlsHtml() + '</div>' +
      '</div>';
    document.getElementById(wrapId).insertAdjacentHTML('beforeend', html);
    updateCounts();
  }

  function addConnRow(d) {
    d = d || {};
    var i = nextIdx();
    var prevId = 'connPrev_' + i;
    var html = '<div class="pf-row-card row g-2 align-items-center mx-0">' +
      '<div class="col-md-3">' + iconSelectHtml('connectivity[' + i + '][icon]', d.icon || 'fa-train-subway', prevId) + '</div>' +
      '<div class="col-md-2"><input type="text" name="connectivity[' + i + '][time]" class="form-control form-control-sm" placeholder="05 MIN" value="' + escHtml(d.time) + '"></div>' +
      '<div class="col-md-2"><input type="text" name="connectivity[' + i + '][title]" class="form-control form-control-sm" placeholder="Landmark" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-3"><input type="text" name="connectivity[' + i + '][desc]" class="form-control form-control-sm" placeholder="Short description" value="' + escHtml(d.desc) + '"></div>' +
      '<div class="col-md-2 text-end">' + rowControlsHtml() + '</div>' +
      '</div>';
    document.getElementById('pfConnWrap').insertAdjacentHTML('beforeend', html);
    updateCounts();
  }

  function addGalleryRow(d) {
    d = d || {};
    var i = nextIdx();
    var inpId = 'galImg_' + i;
    var boxId = 'galPrev_' + i;
    var html = '<div class="pf-row-card row g-2 align-items-center mx-0">' +
      '<div class="col-md-6"><div class="d-flex align-items-center gap-2"><div class="pf-thumb-box" id="' + boxId + '"><i class="fa-regular fa-image"></i></div><div class="input-group input-group-sm"><input type="text" id="' + inpId + '" name="gallery_images[' + i + '][image]" class="form-control" placeholder="assets/img/..." value="' + escHtml(d.image) + '" oninput="syncThumb(\'' + inpId + '\',\'' + boxId + '\')"><button type="button" class="adv-btn-ghost" onclick="pickPath(\'' + inpId + '\',\'' + boxId + '\')">Pick</button></div></div></div>' +
      '<div class="col-md-4"><input type="text" name="gallery_images[' + i + '][caption]" class="form-control form-control-sm" placeholder="Caption" value="' + escHtml(d.caption) + '"></div>' +
      '<div class="col-md-2 text-end">' + rowControlsHtml() + '</div>' +
      '</div>';
    document.getElementById('pfGalleryWrap').insertAdjacentHTML('beforeend', html);
    if (d.image) syncThumb(inpId, boxId);
    updateCounts();
  }

  function loadAmenityPresets() {
    [
      {icon: 'fa-road', title: '12m & 15m Tar Roads', sub: 'Wide paved internal network'},
      {icon: 'fa-bolt', title: 'Electricity Network', sub: 'Poles & street lights installed'},
      {icon: 'fa-droplet', title: 'Water Supply', sub: 'Common well & distribution lines'},
      {icon: 'fa-tree', title: '20% Open & Utility Space', sub: 'Landscaped parks & green zones'}
    ].forEach(function (r) { addIconCardRow('pfAmenitiesWrap', 'amenities', r); });
  }

  function loadDriverPresets() {
    [
      {icon: 'fa-city', title: 'New Nagpur IBFC', sub: '1,710-acre business hub nearby'},
      {icon: 'fa-industry', title: 'Butibori MIDC-II', sub: '3,846-acre industrial expansion'},
      {icon: 'fa-plane-departure', title: 'MIHAN & Airport', sub: 'Rapidly growing aviation corridor'}
    ].forEach(function (r) { addIconCardRow('pfDriversWrap', 'growth_drivers', r); });
  }

  (function initForm() {
    syncThumb('pfImage', 'prev_pfImage');
    syncThumb('pfLogo', 'prev_pfLogo');
    syncThumb('pfZoning', 'prev_pfZoning');
    syncPdfLink();

    var plots = @json(array_values($plotRows));
    var amenities = @json(array_values($amenityRows));
    var drivers = @json(array_values($driverRows));
    var conn = @json(array_values($connRows));
    var gallery = @json(array_values($galleryRows));

    if (plots.length) plots.forEach(addPlotRow); else addPlotRow();
    if (amenities.length) amenities.forEach(function (r) { addIconCardRow('pfAmenitiesWrap', 'amenities', r); }); else addIconCardRow('pfAmenitiesWrap', 'amenities');
    if (drivers.length) drivers.forEach(function (r) { addIconCardRow('pfDriversWrap', 'growth_drivers', r); }); else addIconCardRow('pfDriversWrap', 'growth_drivers');
    if (conn.length) conn.forEach(addConnRow); else addConnRow();
    if (gallery.length) gallery.forEach(addGalleryRow); else addGalleryRow();
  })();
</script>
@endpush
