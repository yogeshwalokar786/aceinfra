@extends('admin.layout')

@section('title', 'Projects')
@section('page_title', 'Projects & Layouts')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Plotted Layouts &amp; Projects</h1>
      <p class="text-secondary small mb-0">Manage projects and all single-page sections (plots, amenities, growth highlights, connectivity, gallery, map &amp; brochure).</p>
    </div>
    <button type="button" class="adv-btn-gold" onclick="openAddProjectModal()">
      <i class="fa-solid fa-plus"></i> Add Project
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

  <div class="adv-panel">
    <div class="table-responsive">
      <table class="adv-table">
        <thead>
          <tr>
            <th>Image</th>
            <th>Project</th>
            <th>Location &amp; Scale</th>
            <th>Price &amp; Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($projects as $p)
            <tr>
              <td>
                <img src="{{ asset(str_replace('.jpg', '.webp', $p->image)) }}" alt="{{ $p->name }}" style="width:84px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" />
              </td>
              <td>
                <div class="fw-bold">{{ $p->name }}</div>
                <span class="badge bg-light text-dark border text-uppercase" style="font-size:10px;">{{ $p->category }}</span>
              </td>
              <td>
                <div class="small fw-semibold">{{ $p->location }}</div>
                <div class="small text-secondary">{{ $p->acres }} &middot; {{ $p->sizes }}</div>
              </td>
              <td>
                <div class="fw-bold text-dark">{{ $p->price }}</div>
                <span class="badge bg-warning text-dark">{{ $p->status }}</span>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <a href="{{ route('project.details', $p->slug) }}" target="_blank" class="adv-btn-ghost px-2 py-1" title="View Live">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                  </a>
                  <button
                    type="button"
                    class="adv-btn-ghost px-2 py-1 edit-proj-btn"
                    data-project='@json($p)'
                  >
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.projects.destroy', $p->id) }}" onsubmit="return confirm('Delete this project?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger"><i class="fa-regular fa-trash-can"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-secondary py-5">No projects added yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Shared Add/Edit Project Modal -->
  <div class="modal fade" id="projectFormModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold" id="projectModalTitle">Add Project</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="projectMainForm" method="POST" action="{{ route('admin.projects.store') }}">
          @csrf
          <input type="hidden" name="_method" id="projectFormMethod" value="POST" />
          <div class="modal-body p-4">
            <!-- 1. Basic Info -->
            <div class="small fw-bold text-uppercase text-warning mb-2">1. Basic Details</div>
            <div class="row g-3 mb-3">
              <div class="col-md-5"><label class="form-label">Project Name *</label><input type="text" name="name" id="pfName" class="form-control" required /></div>
              <div class="col-md-3">
                <label class="form-label">Category *</label>
                <select name="category" id="pfCategory" class="form-select" required>
                  <option value="ready">Ready</option>
                  <option value="ongoing">Ongoing</option>
                  <option value="upcoming">Upcoming</option>
                </select>
              </div>
              <div class="col-md-4"><label class="form-label">Status Badge *</label><input type="text" name="status" id="pfStatus" class="form-control" required /></div>
              <div class="col-md-8"><label class="form-label">Location *</label><input type="text" name="location" id="pfLocation" class="form-control" required /></div>
              <div class="col-md-4"><label class="form-label">Starting Price *</label><input type="text" name="price" id="pfPrice" class="form-control" required /></div>
              <div class="col-md-4"><label class="form-label">Total Acres / Plots *</label><input type="text" name="acres" id="pfAcres" class="form-control" required /></div>
              <div class="col-md-4"><label class="form-label">Plot Sizes *</label><input type="text" name="sizes" id="pfSizes" class="form-control" required /></div>
              <div class="col-md-4"><label class="form-label">Approved Banks</label><input type="text" name="approved_banks" id="pfBanks" class="form-control" value="SBI, HDFC, ICICI & Axis Bank" /></div>
              <div class="col-md-6"><label class="form-label">Sanction / Approval *</label><input type="text" name="approval" id="pfApproval" class="form-control" required /></div>
              <div class="col-md-6"><label class="form-label">Khasra / RERA No. *</label><input type="text" name="rera" id="pfRera" class="form-control" required /></div>
              <div class="col-12"><label class="form-label">Overview *</label><textarea name="overview" id="pfOverview" class="form-control" rows="2" required></textarea></div>
            </div>

            <!-- 2. Media & Map -->
            <div class="small fw-bold text-uppercase text-warning mt-4 mb-2">2. Cover, Logo, Brochure &amp; Map</div>
            <div class="row g-3 mb-3">
              <div class="col-md-4">
                <label class="form-label">Cover Image *</label>
                <div class="input-group input-group-sm">
                  <input type="text" name="image" id="pfImage" class="form-control" required />
                  <button type="button" class="adv-btn-ghost" onclick="pickPath('pfImage')">Pick</button>
                </div>
              </div>
              <div class="col-md-4">
                <label class="form-label">Project Logo (Optional)</label>
                <div class="input-group input-group-sm">
                  <input type="text" name="logo_image" id="pfLogo" class="form-control" />
                  <button type="button" class="adv-btn-ghost" onclick="pickPath('pfLogo')">Pick</button>
                </div>
              </div>
              <div class="col-md-4">
                <label class="form-label">Brochure PDF (Optional)</label>
                <div class="input-group input-group-sm">
                  <input type="text" name="brochure_path" id="pfBrochure" class="form-control" />
                  <button type="button" class="adv-btn-ghost" onclick="pickPath('pfBrochure')">Pick</button>
                </div>
              </div>
              <div class="col-md-3"><label class="form-label">Map Latitude</label><input type="text" name="map_lat" id="pfLat" class="form-control form-control-sm" placeholder="20.95681319" /></div>
              <div class="col-md-3"><label class="form-label">Map Longitude</label><input type="text" name="map_lng" id="pfLng" class="form-control form-control-sm" placeholder="79.04732431" /></div>
              <div class="col-md-6">
                <label class="form-label">Zoning Map Image</label>
                <div class="input-group input-group-sm">
                  <input type="text" name="zoning_map_image" id="pfZoning" class="form-control" />
                  <button type="button" class="adv-btn-ghost" onclick="pickPath('pfZoning')">Pick</button>
                </div>
              </div>
            </div>

            <!-- 3. Plot Configurations -->
            <div class="d-flex align-items-center justify-content-between mt-4 mb-2">
              <span class="small fw-bold text-uppercase text-warning">3. Plot Configurations</span>
              <button type="button" class="btn btn-sm btn-outline-dark" onclick="addPlotRow()"><i class="fa-solid fa-plus"></i> Add Plot Row</button>
            </div>
            <div id="pfPlotsWrap" class="d-grid gap-2 mb-3"></div>

            <!-- 4. Amenities -->
            <div class="d-flex align-items-center justify-content-between mt-4 mb-2">
              <span class="small fw-bold text-uppercase text-warning">4. Amenities / Infrastructure</span>
              <button type="button" class="btn btn-sm btn-outline-dark" onclick="addIconCardRow('pfAmenitiesWrap', 'amenities')"><i class="fa-solid fa-plus"></i> Add Amenity</button>
            </div>
            <div id="pfAmenitiesWrap" class="d-grid gap-2 mb-3"></div>

            <!-- 5. Growth Highlights -->
            <div class="d-flex align-items-center justify-content-between mt-4 mb-2">
              <span class="small fw-bold text-uppercase text-warning">5. Nearby Growth Highlights</span>
              <button type="button" class="btn btn-sm btn-outline-dark" onclick="addIconCardRow('pfDriversWrap', 'growth_drivers')"><i class="fa-solid fa-plus"></i> Add Highlight</button>
            </div>
            <div id="pfDriversWrap" class="d-grid gap-2 mb-3"></div>

            <!-- 6. Connectivity -->
            <div class="d-flex align-items-center justify-content-between mt-4 mb-2">
              <span class="small fw-bold text-uppercase text-warning">6. Connectivity Access</span>
              <button type="button" class="btn btn-sm btn-outline-dark" onclick="addConnRow()"><i class="fa-solid fa-plus"></i> Add Connectivity</button>
            </div>
            <div id="pfConnWrap" class="d-grid gap-2 mb-3"></div>

            <!-- 7. Gallery Images -->
            <div class="d-flex align-items-center justify-content-between mt-4 mb-2">
              <span class="small fw-bold text-uppercase text-warning">7. Project Gallery</span>
              <button type="button" class="btn btn-sm btn-outline-dark" onclick="addGalleryRow()"><i class="fa-solid fa-plus"></i> Add Gallery Image</button>
            </div>
            <div id="pfGalleryWrap" class="d-grid gap-2"></div>
          </div>

          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Save Project</button>
          </div>
        </form>
      </div>
    </div>
  </div>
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
      '<div class="col-md-3"><input type="text" name="plot_configs[' + i + '][dimension]" class="form-control form-control-sm" placeholder="30 x 40 ft" value="' + (d.dimension || '') + '"></div>' +
      '<div class="col-md-3"><input type="text" name="plot_configs[' + i + '][area]" class="form-control form-control-sm" placeholder="1,200 Sq.Ft" value="' + (d.area || '') + '"></div>' +
      '<div class="col-md-3"><input type="text" name="plot_configs[' + i + '][facing]" class="form-control form-control-sm" placeholder="East / North" value="' + (d.facing || '') + '"></div>' +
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
      '<div class="col-md-4"><input type="text" name="' + prefix + '[' + i + '][title]" class="form-control form-control-sm" placeholder="Title" value="' + (d.title || '') + '"></div>' +
      '<div class="col-md-4"><input type="text" name="' + prefix + '[' + i + '][sub]" class="form-control form-control-sm" placeholder="Subtitle" value="' + (d.sub || '') + '"></div>' +
      '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'.row\').remove()"><i class="fa-solid fa-xmark"></i></button></div>' +
      '</div>';
    document.getElementById(wrapId).insertAdjacentHTML('beforeend', html);
  }

  function addConnRow(d) {
    d = d || {};
    var i = nextIdx();
    var html = '<div class="row g-2 align-items-center p-2 rounded-2 bg-light border">' +
      '<div class="col-md-2">' + iconSelectHtml('connectivity[' + i + '][icon]', d.icon || 'fa-train-subway') + '</div>' +
      '<div class="col-md-2"><input type="text" name="connectivity[' + i + '][time]" class="form-control form-control-sm" placeholder="05 MIN" value="' + (d.time || '') + '"></div>' +
      '<div class="col-md-3"><input type="text" name="connectivity[' + i + '][title]" class="form-control form-control-sm" placeholder="Landmark" value="' + (d.title || '') + '"></div>' +
      '<div class="col-md-4"><input type="text" name="connectivity[' + i + '][desc]" class="form-control form-control-sm" placeholder="Short description" value="' + (d.desc || '') + '"></div>' +
      '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'.row\').remove()"><i class="fa-solid fa-xmark"></i></button></div>' +
      '</div>';
    document.getElementById('pfConnWrap').insertAdjacentHTML('beforeend', html);
  }

  function addGalleryRow(d) {
    d = d || {};
    var i = nextIdx();
    var inpId = 'galImg_' + i;
    var html = '<div class="row g-2 align-items-center p-2 rounded-2 bg-light border">' +
      '<div class="col-md-6"><div class="input-group input-group-sm"><input type="text" id="' + inpId + '" name="gallery_images[' + i + '][image]" class="form-control" placeholder="assets/img/..." value="' + (d.image || '') + '"><button type="button" class="adv-btn-ghost" onclick="pickPath(\'' + inpId + '\')">Pick</button></div></div>' +
      '<div class="col-md-5"><input type="text" name="gallery_images[' + i + '][caption]" class="form-control form-control-sm" placeholder="Caption" value="' + (d.caption || '') + '"></div>' +
      '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'.row\').remove()"><i class="fa-solid fa-xmark"></i></button></div>' +
      '</div>';
    document.getElementById('pfGalleryWrap').insertAdjacentHTML('beforeend', html);
  }

  function resetDynamicContainers() {
    ['pfPlotsWrap', 'pfAmenitiesWrap', 'pfDriversWrap', 'pfConnWrap', 'pfGalleryWrap'].forEach(function (id) {
      document.getElementById(id).innerHTML = '';
    });
  }

  function openAddProjectModal() {
    document.getElementById('projectModalTitle').textContent = 'Add Project';
    document.getElementById('projectMainForm').action = "{{ route('admin.projects.store') }}";
    document.getElementById('projectFormMethod').value = 'POST';
    document.getElementById('projectMainForm').reset();
    document.getElementById('pfImage').value = 'assets/img/hero-layout-1.webp';
    document.getElementById('pfBanks').value = 'SBI, HDFC, ICICI & Axis Bank';
    resetDynamicContainers();
    addPlotRow();
    addIconCardRow('pfAmenitiesWrap', 'amenities');
    addIconCardRow('pfDriversWrap', 'growth_drivers');
    addConnRow();
    addGalleryRow();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('projectFormModal')).show();
  }

  document.querySelectorAll('.edit-proj-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var p = JSON.parse(btn.getAttribute('data-project') || '{}');
      document.getElementById('projectModalTitle').textContent = 'Edit Project — ' + (p.name || '');
      document.getElementById('projectMainForm').action = "{{ url('/admin/projects') }}/" + p.id;
      document.getElementById('projectFormMethod').value = 'PUT';
      document.getElementById('pfName').value = p.name || '';
      document.getElementById('pfCategory').value = p.category || 'ready';
      document.getElementById('pfStatus').value = p.status || '';
      document.getElementById('pfLocation').value = p.location || '';
      document.getElementById('pfPrice').value = p.price || '';
      document.getElementById('pfAcres').value = p.acres || '';
      document.getElementById('pfSizes').value = p.sizes || '';
      document.getElementById('pfApproval').value = p.approval || '';
      document.getElementById('pfRera').value = p.rera || '';
      document.getElementById('pfOverview').value = p.overview || '';
      document.getElementById('pfImage').value = p.image || '';
      document.getElementById('pfLogo').value = p.logo_image || '';
      document.getElementById('pfBrochure').value = p.brochure_path || '';
      document.getElementById('pfBanks').value = p.approved_banks || 'SBI, HDFC, ICICI & Axis Bank';
      document.getElementById('pfLat').value = p.map_lat || '';
      document.getElementById('pfLng').value = p.map_lng || '';
      document.getElementById('pfZoning').value = p.zoning_map_image || '';

      resetDynamicContainers();
      (p.plot_configs || []).forEach(addPlotRow);
      (p.amenities || []).forEach(function (r) { addIconCardRow('pfAmenitiesWrap', 'amenities', r); });
      (p.growth_drivers || []).forEach(function (r) { addIconCardRow('pfDriversWrap', 'growth_drivers', r); });
      (p.connectivity || []).forEach(addConnRow);
      (p.gallery_images || []).forEach(addGalleryRow);

      bootstrap.Modal.getOrCreateInstance(document.getElementById('projectFormModal')).show();
    });
  });
</script>
@endpush
