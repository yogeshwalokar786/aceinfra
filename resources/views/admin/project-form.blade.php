@extends('admin.layout')

@php
  $isEdit = isset($project) && $project !== null;
  $plotRows = old('plot_configs', $isEdit ? ($project->plot_configs ?? []) : []);
  $amenityRows = old('amenities', $isEdit ? ($project->amenities ?? []) : []);
  $driverRows = old('growth_drivers', $isEdit ? ($project->growth_drivers ?? []) : []);
  $connRows = old('connectivity', $isEdit ? ($project->connectivity ?? []) : []);
  $galleryRows = old('gallery_images', $isEdit ? ($project->gallery_images ?? []) : []);
@endphp

@section('title', $isEdit ? 'Edit Project' : 'Add Project')
@section('page_title', $isEdit ? 'Edit Project' : 'Add Project')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <a href="{{ route('admin.projects.index') }}" class="text-secondary text-decoration-none small d-inline-flex align-items-center gap-1 mb-1">
        <i class="fa-solid fa-arrow-left"></i> Back to Projects
      </a>
      <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Edit Project — ' . $project->name : 'Add New Project' }}</h1>
    </div>
    <div class="d-flex gap-2">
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

  @if ($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-4">
      {{ $errors->first() }}
    </div>
  @endif

  <form id="projectPageForm" method="POST" action="{{ $isEdit ? route('admin.projects.update', $project->id) : route('admin.projects.store') }}">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <!-- 1. Basic Info -->
    <div class="adv-panel p-4 mb-4">
      <div class="small fw-bold text-uppercase text-warning mb-3">1. Basic Details</div>
      <div class="row g-3">
        <div class="col-md-5">
          <label class="form-label">Project Name *</label>
          <input type="text" name="name" class="form-control" required value="{{ old('name', $project->name ?? '') }}" />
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

    <!-- 2. Media & Map -->
    <div class="adv-panel p-4 mb-4">
      <div class="small fw-bold text-uppercase text-warning mb-3">2. Cover, Logo, Brochure &amp; Map</div>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Cover Image *</label>
          <div class="input-group">
            <input type="text" name="image" id="pfImage" class="form-control" required value="{{ old('image', $project->image ?? 'assets/img/hero-layout-1.webp') }}" />
            <button type="button" class="adv-btn-ghost" onclick="pickPath('pfImage')">Pick</button>
          </div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Project Logo (Optional)</label>
          <div class="input-group">
            <input type="text" name="logo_image" id="pfLogo" class="form-control" value="{{ old('logo_image', $project->logo_image ?? '') }}" />
            <button type="button" class="adv-btn-ghost" onclick="pickPath('pfLogo')">Pick</button>
          </div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Brochure PDF (Optional)</label>
          <div class="input-group">
            <input type="text" name="brochure_path" id="pfBrochure" class="form-control" value="{{ old('brochure_path', $project->brochure_path ?? '') }}" />
            <button type="button" class="adv-btn-ghost" onclick="pickPath('pfBrochure')">Pick</button>
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label">Map Latitude</label>
          <input type="text" name="map_lat" class="form-control" placeholder="20.95681319" value="{{ old('map_lat', $project->map_lat ?? '') }}" />
        </div>
        <div class="col-md-3">
          <label class="form-label">Map Longitude</label>
          <input type="text" name="map_lng" class="form-control" placeholder="79.04732431" value="{{ old('map_lng', $project->map_lng ?? '') }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Zoning Map Image</label>
          <div class="input-group">
            <input type="text" name="zoning_map_image" id="pfZoning" class="form-control" value="{{ old('zoning_map_image', $project->zoning_map_image ?? '') }}" />
            <button type="button" class="adv-btn-ghost" onclick="pickPath('pfZoning')">Pick</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. Plot Configurations -->
    <div class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="small fw-bold text-uppercase text-warning">3. Plot Configurations</span>
        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addPlotRow()"><i class="fa-solid fa-plus"></i> Add Plot Row</button>
      </div>
      <div id="pfPlotsWrap" class="d-grid gap-2"></div>
    </div>

    <!-- 4. Amenities -->
    <div class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="small fw-bold text-uppercase text-warning">4. Amenities / Infrastructure</span>
        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addIconCardRow('pfAmenitiesWrap', 'amenities')"><i class="fa-solid fa-plus"></i> Add Amenity</button>
      </div>
      <div id="pfAmenitiesWrap" class="d-grid gap-2"></div>
    </div>

    <!-- 5. Growth Highlights -->
    <div class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="small fw-bold text-uppercase text-warning">5. Nearby Growth Highlights</span>
        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addIconCardRow('pfDriversWrap', 'growth_drivers')"><i class="fa-solid fa-plus"></i> Add Highlight</button>
      </div>
      <div id="pfDriversWrap" class="d-grid gap-2"></div>
    </div>

    <!-- 6. Connectivity -->
    <div class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="small fw-bold text-uppercase text-warning">6. Connectivity Access</span>
        <button type="button" class="btn btn-sm btn-outline-dark" onclick="addConnRow()"><i class="fa-solid fa-plus"></i> Add Connectivity</button>
      </div>
      <div id="pfConnWrap" class="d-grid gap-2"></div>
    </div>

    <!-- 7. Gallery Images -->
    <div class="adv-panel p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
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
<script>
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

  function iconSelectHtml(name, selected) {
    return '<select name="' + name + '" class="form-select form-select-sm">' +
      iconOptions.map(function (o) {
        return '<option value="' + o[0] + '"' + (selected === o[0] ? ' selected' : '') + '>' + o[1] + '</option>';
      }).join('') + '</select>';
  }

  function pickPath(inputId) {
    openFileManager({
      onSelect: function (path) {
        var el = document.getElementById(inputId);
        if (el) el.value = path;
      }
    });
  }

  var rowSeq = 0;
  function nextIdx() { return ++rowSeq; }

  function addPlotRow(d) {
    d = d || {};
    var i = nextIdx();
    var html = '<div class="row g-2 align-items-center p-2 rounded-2 bg-light border">' +
      '<div class="col-md-3"><input type="text" name="plot_configs[' + i + '][dimension]" class="form-control form-control-sm" placeholder="30 x 40 ft" value="' + escHtml(d.dimension) + '"></div>' +
      '<div class="col-md-3"><input type="text" name="plot_configs[' + i + '][area]" class="form-control form-control-sm" placeholder="1,200 Sq.Ft" value="' + escHtml(d.area) + '"></div>' +
      '<div class="col-md-3"><input type="text" name="plot_configs[' + i + '][facing]" class="form-control form-control-sm" placeholder="East / North" value="' + escHtml(d.facing) + '"></div>' +
      '<div class="col-md-2"><select name="plot_configs[' + i + '][status]" class="form-select form-select-sm"><option value="Available"' + (d.status !== 'Limited' ? ' selected' : '') + '>Available</option><option value="Limited"' + (d.status === 'Limited' ? ' selected' : '') + '>Limited</option></select></div>' +
      '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'.row\').remove()"><i class="fa-solid fa-xmark"></i></button></div>' +
      '</div>';
    document.getElementById('pfPlotsWrap').insertAdjacentHTML('beforeend', html);
  }

  function addIconCardRow(wrapId, prefix, d) {
    d = d || {};
    var i = nextIdx();
    var html = '<div class="row g-2 align-items-center p-2 rounded-2 bg-light border">' +
      '<div class="col-md-3">' + iconSelectHtml(prefix + '[' + i + '][icon]', d.icon || 'fa-road') + '</div>' +
      '<div class="col-md-4"><input type="text" name="' + prefix + '[' + i + '][title]" class="form-control form-control-sm" placeholder="Title" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-4"><input type="text" name="' + prefix + '[' + i + '][sub]" class="form-control form-control-sm" placeholder="Subtitle" value="' + escHtml(d.sub) + '"></div>' +
      '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'.row\').remove()"><i class="fa-solid fa-xmark"></i></button></div>' +
      '</div>';
    document.getElementById(wrapId).insertAdjacentHTML('beforeend', html);
  }

  function addConnRow(d) {
    d = d || {};
    var i = nextIdx();
    var html = '<div class="row g-2 align-items-center p-2 rounded-2 bg-light border">' +
      '<div class="col-md-2">' + iconSelectHtml('connectivity[' + i + '][icon]', d.icon || 'fa-train-subway') + '</div>' +
      '<div class="col-md-2"><input type="text" name="connectivity[' + i + '][time]" class="form-control form-control-sm" placeholder="05 MIN" value="' + escHtml(d.time) + '"></div>' +
      '<div class="col-md-3"><input type="text" name="connectivity[' + i + '][title]" class="form-control form-control-sm" placeholder="Landmark" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-4"><input type="text" name="connectivity[' + i + '][desc]" class="form-control form-control-sm" placeholder="Short description" value="' + escHtml(d.desc) + '"></div>' +
      '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'.row\').remove()"><i class="fa-solid fa-xmark"></i></button></div>' +
      '</div>';
    document.getElementById('pfConnWrap').insertAdjacentHTML('beforeend', html);
  }

  function addGalleryRow(d) {
    d = d || {};
    var i = nextIdx();
    var inpId = 'galImg_' + i;
    var html = '<div class="row g-2 align-items-center p-2 rounded-2 bg-light border">' +
      '<div class="col-md-6"><div class="input-group input-group-sm"><input type="text" id="' + inpId + '" name="gallery_images[' + i + '][image]" class="form-control" placeholder="assets/img/..." value="' + escHtml(d.image) + '"><button type="button" class="adv-btn-ghost" onclick="pickPath(\'' + inpId + '\')">Pick</button></div></div>' +
      '<div class="col-md-5"><input type="text" name="gallery_images[' + i + '][caption]" class="form-control form-control-sm" placeholder="Caption" value="' + escHtml(d.caption) + '"></div>' +
      '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'.row\').remove()"><i class="fa-solid fa-xmark"></i></button></div>' +
      '</div>';
    document.getElementById('pfGalleryWrap').insertAdjacentHTML('beforeend', html);
  }

  (function initFormRows() {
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
