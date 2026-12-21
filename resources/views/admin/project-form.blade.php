@extends('admin.layout')

@php
  $isEdit = isset($project) && $project !== null;
  $plotRows = old('plot_configs', $isEdit ? ($project->plot_configs ?? []) : []);
  $amenityRows = old('amenities', $isEdit ? ($project->amenities ?? []) : []);
  $driverRows = old('growth_drivers', $isEdit ? ($project->growth_drivers ?? []) : []);
  $connRows = old('connectivity', $isEdit ? ($project->connectivity ?? []) : []);
  $galleryRows = old('gallery_images', $isEdit ? ($project->gallery_images ?? []) : []);
  $initLat = old('map_lat', $project->map_lat ?? '');
  $initLng = old('map_lng', $project->map_lng ?? '');
  $cat = old('category', $project->category ?? 'ready');
@endphp

@section('title', $isEdit ? 'Edit Project' : 'Add New Project')
@section('page_title', $isEdit ? 'Edit Project' : 'Add New Project')

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    .pf-eyebrow {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #c59b27;
    }
    .pf-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 22px 24px;
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    }
    .pf-card-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 18px;
    }
    .pf-card-title {
      font-size: 15px;
      font-weight: 700;
      color: #0f172a;
      margin: 0;
    }
    .pf-label {
      font-size: 12px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
      display: block;
    }
    .pf-subcard {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 16px;
    }
    .pf-subcard-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 12px;
    }
    .pf-subcard-title {
      font-size: 12.5px;
      font-weight: 700;
      color: #0f172a;
    }
    .pf-remove-btn {
      background: none;
      border: none;
      padding: 0;
      font-size: 12px;
      font-weight: 600;
      color: #64748b;
      cursor: pointer;
    }
    .pf-remove-btn:hover { color: #dc2626; }
    .pf-fm-btn {
      width: 100%;
      padding: 9px 14px;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      background: #f8fafc;
      color: #0f172a;
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      transition: background .15s;
    }
    .pf-fm-btn:hover { background: #f1f5f9; }
    .pf-sidebar-sticky {
      position: sticky;
      top: 18px;
    }
    .pf-media-preview {
      width: 100%;
      height: 148px;
      border-radius: 10px;
      border: 1px dashed #cbd5e1;
      background: #f8fafc;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      margin-bottom: 12px;
      color: #94a3b8;
      font-size: 13px;
    }
    .pf-media-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .pf-icon-box {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      border: 1px solid #e2e8f0;
      background: #f8fafc;
      color: #c59b27;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 14px;
    }
    #pfMapPicker {
      height: 290px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      z-index: 1;
    }
  </style>
@endpush

@section('content')
  <div class="mb-4">
    <div class="pf-eyebrow mb-1">Portfolio</div>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Edit Project' : 'Add New Project' }}</h1>
      <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-secondary px-3">
        &larr; Back to All Projects
      </a>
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

    <div class="row g-4 align-items-start">
      <!-- LEFT MAIN COLUMN -->
      <div class="col-lg-8 d-grid gap-4">

        <!-- Project Overview -->
        <div class="pf-card">
          <div class="pf-card-head">
            <h2 class="pf-card-title">Project Overview</h2>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="pf-label">Project Name *</label>
              <input type="text" name="name" id="pfName" class="form-control" placeholder="Add project name" required value="{{ old('name', $project->name ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">URL Slug</label>
              <input type="text" id="pfSlugPreview" class="form-control bg-light text-secondary" value="{{ $isEdit ? $project->slug : 'auto-generated' }}" readonly />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Status Pill</label>
              <input type="text" name="status" class="form-control" placeholder="Add status badge" value="{{ old('status', $project->status ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Location</label>
              <input type="text" name="location" class="form-control" placeholder="Add project location" value="{{ old('location', $project->location ?? '') }}" />
            </div>
            <div class="col-12">
              <label class="pf-label">Overview Text</label>
              <textarea name="overview" class="form-control" rows="4" placeholder="Add project overview...">{{ old('overview', $project->overview ?? '') }}</textarea>
            </div>
          </div>
        </div>

        <!-- Key Specifications -->
        <div class="pf-card">
          <div class="pf-card-head">
            <h2 class="pf-card-title">Key Specifications</h2>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="pf-label">Starting Price</label>
              <input type="text" name="price" class="form-control" placeholder="Add starting price" value="{{ old('price', $project->price ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Total Acres / Plots</label>
              <input type="text" name="acres" class="form-control" placeholder="Add total acres / plots" value="{{ old('acres', $project->acres ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Plot Sizes</label>
              <input type="text" name="sizes" class="form-control" placeholder="Add plot sizes" value="{{ old('sizes', $project->sizes ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Approved Banks</label>
              <input type="text" name="approved_banks" class="form-control" placeholder="Add approved banks" value="{{ old('approved_banks', $project->approved_banks ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Sanction / Approval</label>
              <input type="text" name="approval" class="form-control" placeholder="Add sanction / approval details" value="{{ old('approval', $project->approval ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Khasra / RERA No.</label>
              <input type="text" name="rera" class="form-control" placeholder="Add Khasra or RERA number" value="{{ old('rera', $project->rera ?? '') }}" />
            </div>
          </div>
        </div>

        <!-- Map Location & Zoning -->
        <div class="pf-card">
          <div class="pf-card-head">
            <h2 class="pf-card-title">Map Location &amp; Zoning</h2>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetMapToNagpur()">Center on Nagpur</button>
              <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearMapCoords()">Clear Pin</button>
            </div>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="pf-label">Map Latitude</label>
              <input type="text" name="map_lat" id="pfLat" class="form-control" value="{{ $initLat }}" oninput="syncPinFromInputs()" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Map Longitude</label>
              <input type="text" name="map_lng" id="pfLng" class="form-control" value="{{ $initLng }}" oninput="syncPinFromInputs()" />
            </div>
            <div class="col-md-6">
              <div class="input-group input-group-sm">
                <input type="text" id="pfMapSearch" class="form-control" placeholder="Search place or city" onkeydown="if(event.key==='Enter'){event.preventDefault();searchMapPlace();}" />
                <button type="button" class="btn btn-dark" onclick="searchMapPlace()">Find</button>
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-group input-group-sm">
                <input type="text" id="pfPasteCoords" class="form-control" placeholder="Paste Google Maps link or lat, lng" />
                <button type="button" class="btn btn-outline-dark" onclick="parsePastedCoords()">Apply</button>
              </div>
            </div>
          </div>
          <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="small text-secondary">Click Map or Drag Pin to Set Location</span>
            <a href="#" target="_blank" id="pfGmapOpenBtn" class="small text-decoration-none">Open in Google Maps &rarr;</a>
          </div>
          <div id="pfMapPicker" class="mb-3"></div>
          <div>
            <label class="pf-label">Zoning / Layout Map Image (Optional)</label>
            <div class="d-flex gap-2">
              <input type="text" name="zoning_map_image" id="pfZoning" class="form-control form-control-sm" placeholder="assets/img/..." value="{{ old('zoning_map_image', $project->zoning_map_image ?? '') }}" />
              <button type="button" class="btn btn-sm btn-outline-dark text-nowrap" onclick="pickPath('pfZoning')">Select via File Manager</button>
            </div>
          </div>
        </div>

        <!-- Plot Configurations -->
        <div class="pf-card">
          <div class="pf-card-head">
            <h2 class="pf-card-title">Plot Configurations</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addPlotRow()">+ Add Plot</button>
          </div>
          <div id="pfPlotsWrap" class="d-grid gap-3"></div>
        </div>

        <!-- Curated Amenities & Icon Selector -->
        <div class="pf-card">
          <div class="pf-card-head">
            <h2 class="pf-card-title">Curated Amenities &amp; Icon Selector</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addIconCardRow('pfAmenitiesWrap', 'amenities', 'Amenity')">+ Add Amenity</button>
          </div>
          <div id="pfAmenitiesWrap" class="d-grid gap-3"></div>
        </div>

        <!-- Nearby Growth Highlights -->
        <div class="pf-card">
          <div class="pf-card-head">
            <h2 class="pf-card-title">Nearby Growth Highlights</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addIconCardRow('pfDriversWrap', 'growth_drivers', 'Highlight')">+ Add Highlight</button>
          </div>
          <div id="pfDriversWrap" class="d-grid gap-3"></div>
        </div>

        <!-- Connectivity Access -->
        <div class="pf-card">
          <div class="pf-card-head">
            <h2 class="pf-card-title">Connectivity Access</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addConnRow()">+ Add Landmark</button>
          </div>
          <div id="pfConnWrap" class="d-grid gap-3"></div>
        </div>

        <!-- Project Gallery -->
        <div class="pf-card">
          <div class="pf-card-head">
            <h2 class="pf-card-title">Project Gallery</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addGalleryRow()">+ Add Photo</button>
          </div>
          <div id="pfGalleryWrap" class="d-grid gap-3"></div>
        </div>

        <!-- SEO & Open Graph -->
        <div class="pf-card">
          <div class="pf-card-head">
            <h2 class="pf-card-title">SEO &amp; Open Graph</h2>
            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:11px;">SERP Preview</span>
          </div>

          <!-- Google SERP Preview -->
          <div class="p-3 rounded-3 border bg-light mb-3">
            <div class="text-uppercase text-secondary fw-bold mb-1" style="font-size:10px;letter-spacing:0.06em;">Google Search Preview</div>
            <div class="text-success small mb-1" id="serpUrl">{{ url('/projects') }}/{{ $isEdit ? $project->slug : 'your-slug' }}</div>
            <div class="fw-bold mb-1" style="color:#1a0dab;font-size:15px;" id="serpTitle">{{ old('meta_title', $project->meta_title ?? '') ?: (($project->name ?? 'Page Title') . ' — Ace Infra Private Limited') }}</div>
            <div class="text-secondary small" id="serpDesc">{{ old('meta_description', $project->meta_description ?? '') ?: 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.' }}</div>
          </div>

          <div class="row g-3">
            <div class="col-md-7">
              <div class="d-flex justify-content-between">
                <label class="pf-label">Meta Title</label>
                <span class="text-secondary" style="font-size:11px;" id="metaTitleCnt">0 / 60</span>
              </div>
              <input type="text" name="meta_title" id="pfMetaTitle" class="form-control form-control-sm" placeholder="Recommended 50–60 characters" value="{{ old('meta_title', $project->meta_title ?? '') }}" oninput="updateSerpPreview()" />
            </div>
            <div class="col-md-5">
              <label class="pf-label">Search Engine Indexing (Robots)</label>
              @php $robots = old('meta_robots', $project->meta_robots ?? 'index, follow'); @endphp
              <select name="meta_robots" class="form-select form-select-sm">
                <option value="index, follow" @selected($robots === 'index, follow')>index, follow (Recommended)</option>
                <option value="noindex, follow" @selected($robots === 'noindex, follow')>noindex, follow</option>
                <option value="index, nofollow" @selected($robots === 'index, nofollow')>index, nofollow</option>
                <option value="noindex, nofollow" @selected($robots === 'noindex, nofollow')>noindex, nofollow</option>
              </select>
            </div>
            <div class="col-12">
              <div class="d-flex justify-content-between">
                <label class="pf-label">Meta Description</label>
                <span class="text-secondary" style="font-size:11px;" id="metaDescCnt">0 / 160</span>
              </div>
              <textarea name="meta_description" id="pfMetaDesc" class="form-control form-control-sm" rows="2" placeholder="Recommended 140–160 characters summarizing this page for search engines" oninput="updateSerpPreview()">{{ old('meta_description', $project->meta_description ?? '') }}</textarea>
            </div>
            <div class="col-md-6">
              <label class="pf-label">Focus &amp; Meta Keywords</label>
              <input type="text" name="meta_keywords" class="form-control form-control-sm" placeholder="Add focus &amp; meta keywords" value="{{ old('meta_keywords', $project->meta_keywords ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Canonical URL</label>
              <input type="text" name="canonical_url" class="form-control form-control-sm" placeholder="{{ url('/projects') }}/{{ $isEdit ? $project->slug : 'project-slug' }}" value="{{ old('canonical_url', $project->canonical_url ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Open Graph (Social) Title</label>
              <input type="text" name="og_title" class="form-control form-control-sm" placeholder="Defaults to Meta Title if blank" value="{{ old('og_title', $project->og_title ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Open Graph (Social) Description</label>
              <input type="text" name="og_description" class="form-control form-control-sm" placeholder="Defaults to Meta Description if blank" value="{{ old('og_description', $project->og_description ?? '') }}" />
            </div>
            <div class="col-md-8">
              <label class="pf-label">Open Graph Image</label>
              <div class="input-group input-group-sm">
                <input type="text" name="og_image" id="pfOgImg" class="form-control" placeholder="Defaults to Hero Image if blank" value="{{ old('og_image', $project->og_image ?? '') }}" />
                <button type="button" class="btn btn-outline-dark" onclick="pickPath('pfOgImg')">Select / Upload via File Manager</button>
              </div>
            </div>
            <div class="col-12">
              <label class="pf-label">Custom JSON-LD Schema (Optional — auto-generated if blank)</label>
              <textarea name="schema_json" class="form-control form-control-sm" rows="3" style="font-family:monospace;font-size:12px;" placeholder='{"&#64;context":"https://schema.org","&#64;type":"RealEstateListing",...}'>{{ old('schema_json', $project->schema_json ?? '') }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT SIDEBAR COLUMN -->
      <div class="col-lg-4">
        <div class="pf-sidebar-sticky d-grid gap-4">

          <!-- Publishing -->
          <div class="pf-card">
            <div class="pf-card-head">
              <h2 class="pf-card-title">Publishing</h2>
            </div>
            <div class="mb-3">
              <label class="pf-label">Stage *</label>
              <select name="category" class="form-select" required>
                <option value="ready" @selected($cat === 'ready')>Ready</option>
                <option value="ongoing" @selected($cat === 'ongoing')>Ongoing</option>
                <option value="upcoming" @selected($cat === 'upcoming')>Upcoming</option>
              </select>
            </div>
            @if ($isEdit)
              <div class="mb-3">
                <a href="{{ route('project.details', $project->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary w-100">
                  <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Project
                </a>
              </div>
            @endif
            <button type="submit" class="adv-btn-gold w-100 justify-content-center">
              {{ $isEdit ? 'Update Project' : 'Save Project' }}
            </button>
          </div>

          <!-- Cover / Hero Image -->
          <div class="pf-card">
            <div class="pf-card-head">
              <h2 class="pf-card-title">Hero Image</h2>
              <button type="button" class="pf-remove-btn" onclick="clearPath('pfImage','prev_pfImage')">Clear</button>
            </div>
            <div class="pf-media-preview" id="prev_pfImage">No image selected</div>
            <input type="text" name="image" id="pfImage" class="form-control form-control-sm mb-2" placeholder="Select hero image via File Manager" value="{{ old('image', $project->image ?? '') }}" oninput="syncThumb('pfImage','prev_pfImage')" />
            <button type="button" class="pf-fm-btn" onclick="pickPath('pfImage','prev_pfImage')">Select / Upload via File Manager</button>
          </div>

          <!-- Project Logo -->
          <div class="pf-card">
            <div class="pf-card-head">
              <h2 class="pf-card-title">Project Logo</h2>
              <button type="button" class="pf-remove-btn" onclick="clearPath('pfLogo','prev_pfLogo')">Clear</button>
            </div>
            <div class="pf-media-preview" style="height:100px;" id="prev_pfLogo">Optional</div>
            <input type="text" name="logo_image" id="pfLogo" class="form-control form-control-sm mb-2" value="{{ old('logo_image', $project->logo_image ?? '') }}" oninput="syncThumb('pfLogo','prev_pfLogo')" />
            <button type="button" class="pf-fm-btn" onclick="pickPath('pfLogo','prev_pfLogo')">Select / Upload via File Manager</button>
          </div>

          <!-- Project Brochure -->
          <div class="pf-card">
            <div class="pf-card-head">
              <h2 class="pf-card-title">Project Brochure</h2>
              <button type="button" class="pf-remove-btn" onclick="clearPath('pfBrochure', null, syncPdfLink)">Clear</button>
            </div>
            <input type="text" name="brochure_path" id="pfBrochure" class="form-control form-control-sm mb-2" placeholder="Select brochure PDF via File Manager" value="{{ old('brochure_path', $project->brochure_path ?? '') }}" oninput="syncPdfLink()" />
            <button type="button" class="pf-fm-btn" onclick="pickPath('pfBrochure', null, syncPdfLink)">Select / Upload via File Manager</button>
            <a href="#" target="_blank" id="pfPdfViewBtn" class="btn btn-sm btn-outline-dark w-100 mt-2 d-none">
              <i class="fa-solid fa-file-pdf text-danger me-1"></i> Open Selected Brochure
            </a>
          </div>

        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  var assetBase = "{{ asset('') }}";
  var iconOptions = [
    ['fa-expand', 'Area / Acres'],
    ['fa-border-all', 'Plot Demarcation'],
    ['fa-ruler-combined', 'Plot Dimensions'],
    ['fa-compass', 'Vastu / Facing'],
    ['fa-map-location-dot', 'Master Plan / Location'],
    ['fa-draw-polygon', 'Boundary Wall'],
    ['fa-house-chimney', 'Villa / Residential'],
    ['fa-building', 'Township / Civic'],
    ['fa-dungeon', 'Grand Entrance Gate'],
    ['fa-road', 'Tar / Concrete Roads'],
    ['fa-lightbulb', 'Street Lights'],
    ['fa-bolt', 'Electricity / Power'],
    ['fa-plug-circle-bolt', 'Underground Cabling'],
    ['fa-droplet', 'Water Supply'],
    ['fa-faucet-drip', 'Tap Water / Overhead Tank'],
    ['fa-water', 'Stormwater / Rainwater'],
    ['fa-solar-panel', 'Solar Energy'],
    ['fa-wifi', 'Fiber / Wi-Fi'],
    ['fa-recycle', 'STP / Waste Management'],
    ['fa-tree', 'Park / Green Belt'],
    ['fa-seedling', 'Landscaped Gardens'],
    ['fa-leaf', '20% Open Greens'],
    ['fa-person-running', 'Jogging / Walking Track'],
    ['fa-bicycle', 'Cycling Track'],
    ['fa-children', 'Kids Play Area'],
    ['fa-dumbbell', 'Open Gym / Fitness'],
    ['fa-person-swimming', 'Swimming Pool'],
    ['fa-spa', 'Yoga / Wellness'],
    ['fa-champagne-glasses', 'Clubhouse / Hall'],
    ['fa-umbrella-beach', 'Gazebo / Sit-out'],
    ['fa-futbol', 'Sports Court'],
    ['fa-table-tennis-paddle-ball', 'Indoor Games'],
    ['fa-om', 'Temple / Meditation'],
    ['fa-paw', 'Pet Zone'],
    ['fa-shield-halved', '24x7 Security'],
    ['fa-video', 'CCTV Surveillance'],
    ['fa-fire-extinguisher', 'Fire Safety'],
    ['fa-file-shield', 'TP / RERA Sanctioned'],
    ['fa-certificate', 'Clear 7/12 Title'],
    ['fa-landmark', 'Bank Loan Approved'],
    ['fa-city', 'Business Hub / IBFC'],
    ['fa-industry', 'Industrial / MIDC'],
    ['fa-battery-full', 'EV / Battery Plant'],
    ['fa-charging-station', 'EV Charging'],
    ['fa-train-subway', 'Metro Station'],
    ['fa-train', 'Railway Station'],
    ['fa-plane-departure', 'Airport / MIHAN'],
    ['fa-bus', 'Highway / Transit'],
    ['fa-car', 'Ring Road / Parking'],
    ['fa-graduation-cap', 'School / University'],
    ['fa-hospital', 'Hospital / AIIMS'],
    ['fa-bag-shopping', 'Mall / Retail'],
    ['fa-utensils', 'Cafe / Dining'],
    ['fa-chart-line', 'Growth / Appreciation'],
    ['fa-location-dot', 'Landmark Pin']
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
      box.innerHTML = 'No image selected';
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

  // Live slug preview for new project
  var nameInp = document.getElementById('pfName');
  var slugInp = document.getElementById('pfSlugPreview');
  if (nameInp && slugInp && {{ $isEdit ? 'false' : 'true' }}) {
    nameInp.addEventListener('input', function () {
      var s = nameInp.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
      slugInp.value = s || 'auto-generated';
    });
  }

  // Interactive Leaflet Map Pin Picker
  var pfMap, pfMarker;
  (function initMapPicker() {
    var lat = parseFloat(document.getElementById('pfLat').value) || 20.95681319;
    var lng = parseFloat(document.getElementById('pfLng').value) || 79.04732431;
    pfMap = L.map('pfMapPicker').setView([lat, lng], 13);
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
    if (recenter) pfMap.setView([lat, lng], 14);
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

  function clearMapCoords() {
    document.getElementById('pfLat').value = '';
    document.getElementById('pfLng').value = '';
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

  // Repeatable Subcard Builders
  var rowSeq = 0;
  function nextIdx() { return ++rowSeq; }

  function renumberWrap(wrapId, label) {
    var cards = document.getElementById(wrapId).querySelectorAll('.pf-subcard-title');
    cards.forEach(function (el, idx) {
      el.textContent = label + ' #' + (idx + 1);
    });
  }

  function removeSubcard(btn, wrapId, label) {
    btn.closest('.pf-subcard').remove();
    renumberWrap(wrapId, label);
  }

  function onIconSelectChange(sel, hiddenId, customId, previewId) {
    var hidden = document.getElementById(hiddenId);
    var custom = document.getElementById(customId);
    var prev = document.getElementById(previewId);
    if (sel.value === '__custom__') {
      custom.classList.remove('d-none');
      custom.focus();
      var val = (custom.value || '').trim() || 'fa-star';
      hidden.value = val;
      prev.innerHTML = '<i class="fa-solid ' + escHtml(val) + '"></i>';
    } else {
      custom.classList.add('d-none');
      hidden.value = sel.value;
      prev.innerHTML = '<i class="fa-solid ' + escHtml(sel.value) + '"></i>';
    }
  }

  function onCustomIconInput(inp, hiddenId, previewId) {
    var val = inp.value.trim();
    document.getElementById(hiddenId).value = val;
    document.getElementById(previewId).innerHTML = '<i class="fa-solid ' + escHtml(val || 'fa-star') + '"></i>';
  }

  function iconSelectHtml(name, selected, previewId) {
    var val = selected || 'fa-road';
    var isPreset = iconOptions.some(function (o) { return o[0] === val; });
    var uid = previewId + '_ic';
    var hiddenId = uid + '_val';
    var customId = uid + '_cus';
    return '<div>' +
      '<input type="hidden" name="' + name + '" id="' + hiddenId + '" value="' + escHtml(val) + '">' +
      '<div class="d-flex align-items-center gap-2">' +
        '<span class="pf-icon-box" id="' + previewId + '"><i class="fa-solid ' + escHtml(val) + '"></i></span>' +
        '<select class="form-select form-select-sm" onchange="onIconSelectChange(this,\'' + hiddenId + '\',\'' + customId + '\',\'' + previewId + '\')">' +
        iconOptions.map(function (o) {
          return '<option value="' + o[0] + '"' + (isPreset && val === o[0] ? ' selected' : '') + '>' + o[1] + '</option>';
        }).join('') +
        '<option value="__custom__"' + (!isPreset ? ' selected' : '') + '>Custom Icon (FA class)...</option>' +
        '</select>' +
      '</div>' +
      '<input type="text" id="' + customId + '" class="form-control form-control-sm mt-1 ' + (!isPreset ? '' : 'd-none') + '" placeholder="e.g. fa-umbrella or fa-mosque" value="' + escHtml(!isPreset ? val : '') + '" oninput="onCustomIconInput(this,\'' + hiddenId + '\',\'' + previewId + '\')">' +
    '</div>';
  }

  function addPlotRow(d) {
    d = d || {};
    var i = nextIdx();
    var html = '<div class="pf-subcard">' +
      '<div class="pf-subcard-head"><span class="pf-subcard-title">Plot #</span><button type="button" class="pf-remove-btn" onclick="removeSubcard(this,\'pfPlotsWrap\',\'Plot\')">- Remove</button></div>' +
      '<div class="row g-2">' +
      '<div class="col-md-3"><label class="pf-label">Dimension</label><input type="text" name="plot_configs[' + i + '][dimension]" class="form-control form-control-sm" placeholder="30 x 40 ft" value="' + escHtml(d.dimension) + '"></div>' +
      '<div class="col-md-3"><label class="pf-label">Area</label><input type="text" name="plot_configs[' + i + '][area]" class="form-control form-control-sm" placeholder="1,200 Sq.Ft" value="' + escHtml(d.area) + '"></div>' +
      '<div class="col-md-3"><label class="pf-label">Facing</label><input type="text" name="plot_configs[' + i + '][facing]" class="form-control form-control-sm" placeholder="East / North" value="' + escHtml(d.facing) + '"></div>' +
      '<div class="col-md-3"><label class="pf-label">Status</label><select name="plot_configs[' + i + '][status]" class="form-select form-select-sm"><option value="Available"' + (d.status !== 'Limited' ? ' selected' : '') + '>Available</option><option value="Limited"' + (d.status === 'Limited' ? ' selected' : '') + '>Limited</option></select></div>' +
      '</div></div>';
    document.getElementById('pfPlotsWrap').insertAdjacentHTML('beforeend', html);
    renumberWrap('pfPlotsWrap', 'Plot');
  }

  function addIconCardRow(wrapId, prefix, label, d) {
    d = d || {};
    var i = nextIdx();
    var prevId = 'icPrev_' + i;
    var html = '<div class="pf-subcard">' +
      '<div class="pf-subcard-head"><span class="pf-subcard-title">' + label + ' #</span><button type="button" class="pf-remove-btn" onclick="removeSubcard(this,\'' + wrapId + '\',\'' + label + '\')">- Remove</button></div>' +
      '<div class="row g-2 mb-2">' +
      '<div class="col-md-5"><label class="pf-label">Icon</label>' + iconSelectHtml(prefix + '[' + i + '][icon]', d.icon || 'fa-road', prevId) + '</div>' +
      '<div class="col-md-7"><label class="pf-label">' + label + ' Title</label><input type="text" name="' + prefix + '[' + i + '][title]" class="form-control form-control-sm" placeholder="Title" value="' + escHtml(d.title) + '"></div>' +
      '</div>' +
      '<div><label class="pf-label">Description</label><input type="text" name="' + prefix + '[' + i + '][sub]" class="form-control form-control-sm" placeholder="Short description" value="' + escHtml(d.sub) + '"></div>' +
      '</div>';
    document.getElementById(wrapId).insertAdjacentHTML('beforeend', html);
    renumberWrap(wrapId, label);
  }

  function addConnRow(d) {
    d = d || {};
    var i = nextIdx();
    var prevId = 'connPrev_' + i;
    var html = '<div class="pf-subcard">' +
      '<div class="pf-subcard-head"><span class="pf-subcard-title">Landmark #</span><button type="button" class="pf-remove-btn" onclick="removeSubcard(this,\'pfConnWrap\',\'Landmark\')">- Remove</button></div>' +
      '<div class="row g-2 mb-2">' +
      '<div class="col-md-4"><label class="pf-label">Icon</label>' + iconSelectHtml('connectivity[' + i + '][icon]', d.icon || 'fa-train-subway', prevId) + '</div>' +
      '<div class="col-md-3"><label class="pf-label">Time / Distance</label><input type="text" name="connectivity[' + i + '][time]" class="form-control form-control-sm" placeholder="05 MIN" value="' + escHtml(d.time) + '"></div>' +
      '<div class="col-md-5"><label class="pf-label">Landmark Name</label><input type="text" name="connectivity[' + i + '][title]" class="form-control form-control-sm" placeholder="Add landmark name" value="' + escHtml(d.title) + '"></div>' +
      '</div>' +
      '<div><label class="pf-label">Description</label><input type="text" name="connectivity[' + i + '][desc]" class="form-control form-control-sm" placeholder="Short description" value="' + escHtml(d.desc) + '"></div>' +
      '</div>';
    document.getElementById('pfConnWrap').insertAdjacentHTML('beforeend', html);
    renumberWrap('pfConnWrap', 'Landmark');
  }

  function addGalleryRow(d) {
    d = d || {};
    var i = nextIdx();
    var inpId = 'galImg_' + i;
    var html = '<div class="pf-subcard">' +
      '<div class="pf-subcard-head"><span class="pf-subcard-title">Photo #</span><button type="button" class="pf-remove-btn" onclick="removeSubcard(this,\'pfGalleryWrap\',\'Photo\')">- Remove</button></div>' +
      '<div class="row g-2">' +
      '<div class="col-md-6"><label class="pf-label">Image</label><div class="input-group input-group-sm"><input type="text" id="' + inpId + '" name="gallery_images[' + i + '][image]" class="form-control" placeholder="assets/img/..." value="' + escHtml(d.image) + '"><button type="button" class="btn btn-outline-dark" onclick="pickPath(\'' + inpId + '\')">File Manager</button></div></div>' +
      '<div class="col-md-6"><label class="pf-label">Caption</label><input type="text" name="gallery_images[' + i + '][caption]" class="form-control form-control-sm" placeholder="Caption" value="' + escHtml(d.caption) + '"></div>' +
      '</div></div>';
    document.getElementById('pfGalleryWrap').insertAdjacentHTML('beforeend', html);
    renumberWrap('pfGalleryWrap', 'Photo');
  }

  function updateSerpPreview() {
    var mt = (document.getElementById('pfMetaTitle').value || '').trim();
    var md = (document.getElementById('pfMetaDesc').value || '').trim();
    var nm = (document.getElementById('pfName').value || '').trim();
    document.getElementById('metaTitleCnt').textContent = mt.length + ' / 60';
    document.getElementById('metaDescCnt').textContent = md.length + ' / 160';
    document.getElementById('serpTitle').textContent = mt || ((nm || 'Page Title') + ' — Ace Infra Private Limited');
    document.getElementById('serpDesc').textContent = md || 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.';
  }

  (function initForm() {
    syncThumb('pfImage', 'prev_pfImage');
    syncThumb('pfLogo', 'prev_pfLogo');
    syncPdfLink();
    updateSerpPreview();

    var plots = @json(array_values($plotRows));
    var amenities = @json(array_values($amenityRows));
    var drivers = @json(array_values($driverRows));
    var conn = @json(array_values($connRows));
    var gallery = @json(array_values($galleryRows));

    if (plots.length) plots.forEach(addPlotRow); else addPlotRow();
    if (amenities.length) amenities.forEach(function (r) { addIconCardRow('pfAmenitiesWrap', 'amenities', 'Amenity', r); }); else addIconCardRow('pfAmenitiesWrap', 'amenities', 'Amenity');
    if (drivers.length) drivers.forEach(function (r) { addIconCardRow('pfDriversWrap', 'growth_drivers', 'Highlight', r); }); else addIconCardRow('pfDriversWrap', 'growth_drivers', 'Highlight');
    if (conn.length) conn.forEach(addConnRow); else addConnRow();
    if (gallery.length) gallery.forEach(addGalleryRow);
  })();
</script>
@endpush
