@extends('admin.layout')

@section('title', 'Projects')
@section('page_title', 'Projects & Layouts')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Plotted Layouts &amp; Projects</h1>
      <p class="text-secondary small mb-0">Manage projects shown on the Home page, Projects page, and Project Details page.</p>
    </div>
    <button type="button" class="adv-btn-gold" data-bs-toggle="modal" data-bs-target="#addProjectModal">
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
                    data-id="{{ $p->id }}"
                    data-name="{{ $p->name }}"
                    data-category="{{ $p->category }}"
                    data-status="{{ $p->status }}"
                    data-location="{{ $p->location }}"
                    data-price="{{ $p->price }}"
                    data-acres="{{ $p->acres }}"
                    data-sizes="{{ $p->sizes }}"
                    data-approval="{{ $p->approval }}"
                    data-rera="{{ $p->rera }}"
                    data-image="{{ $p->image }}"
                    data-image-url="{{ asset(str_replace('.jpg', '.webp', $p->image)) }}"
                    data-overview="{{ $p->overview }}"
                    data-bs-toggle="modal"
                    data-bs-target="#editProjectModal"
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

  <!-- Add Modal -->
  <div class="modal fade" id="addProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold">Add Project</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('admin.projects.store') }}">
          @csrf
          <div class="modal-body p-4">
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Project Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Amrutsiddhi" required />
              </div>
              <div class="col-sm-3">
                <label class="form-label">Category *</label>
                <select name="category" class="form-select" required>
                  <option value="ready">Ready</option>
                  <option value="ongoing">Ongoing</option>
                  <option value="upcoming">Upcoming</option>
                </select>
              </div>
              <div class="col-sm-3">
                <label class="form-label">Status Badge *</label>
                <input type="text" name="status" class="form-control" value="Flagship Township" required />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-8">
                <label class="form-label">Location *</label>
                <input type="text" name="location" class="form-control" placeholder="Mouza Deoli (Nistane), Nagpur" required />
              </div>
              <div class="col-sm-4">
                <label class="form-label">Starting Price *</label>
                <input type="text" name="price" class="form-control" value="On Request" required />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Total Scale / Acres *</label>
                <input type="text" name="acres" class="form-control" placeholder="47 Acres · 463 Plots" required />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Plot Sizes *</label>
                <input type="text" name="sizes" class="form-control" placeholder="1,440 – 6,000+ Sq.Ft" required />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Sanction / Approval *</label>
                <input type="text" name="approval" class="form-control" placeholder="Town Planning Sanctioned" required />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Khasra / RERA No. *</label>
                <input type="text" name="rera" class="form-control" placeholder="Kh. No. 21/1, 21/4, 21/5" required />
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Project Cover Image *</label>
              <input type="hidden" name="image" id="addProjPath" value="assets/img/hero-layout-1.webp" />
              <div class="d-flex align-items-center gap-3">
                <img id="addProjPreview" src="{{ asset('assets/img/hero-layout-1.webp') }}" alt="Preview" style="width:84px;height:54px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" />
                <button type="button" class="adv-btn-ghost flex-fill justify-content-center" onclick="pickProjImg('addProjPath', 'addProjPreview')">
                  <i class="fa-regular fa-images text-warning"></i> Choose / Crop via File Manager
                </button>
              </div>
            </div>
            <div class="mb-0">
              <label class="form-label">Project Overview *</label>
              <textarea name="overview" class="form-control" rows="3" required></textarea>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Save Project</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold">Edit Project</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editProjectForm" method="POST" action="">
          @csrf
          @method('PUT')
          <div class="modal-body p-4">
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Project Name *</label>
                <input type="text" id="epName" name="name" class="form-control" required />
              </div>
              <div class="col-sm-3">
                <label class="form-label">Category *</label>
                <select id="epCategory" name="category" class="form-select" required>
                  <option value="ready">Ready</option>
                  <option value="ongoing">Ongoing</option>
                  <option value="upcoming">Upcoming</option>
                </select>
              </div>
              <div class="col-sm-3">
                <label class="form-label">Status Badge *</label>
                <input type="text" id="epStatus" name="status" class="form-control" required />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-8">
                <label class="form-label">Location *</label>
                <input type="text" id="epLocation" name="location" class="form-control" required />
              </div>
              <div class="col-sm-4">
                <label class="form-label">Starting Price *</label>
                <input type="text" id="epPrice" name="price" class="form-control" required />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Total Scale / Acres *</label>
                <input type="text" id="epAcres" name="acres" class="form-control" required />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Plot Sizes *</label>
                <input type="text" id="epSizes" name="sizes" class="form-control" required />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Sanction / Approval *</label>
                <input type="text" id="epApproval" name="approval" class="form-control" required />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Khasra / RERA No. *</label>
                <input type="text" id="epRera" name="rera" class="form-control" required />
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Project Cover Image *</label>
              <input type="hidden" name="image" id="editProjPath" value="" />
              <div class="d-flex align-items-center gap-3">
                <img id="editProjPreview" src="" alt="Preview" style="width:84px;height:54px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" />
                <button type="button" class="adv-btn-ghost flex-fill justify-content-center" onclick="pickProjImg('editProjPath', 'editProjPreview')">
                  <i class="fa-regular fa-images text-warning"></i> Choose / Crop via File Manager
                </button>
              </div>
            </div>
            <div class="mb-0">
              <label class="form-label">Project Overview *</label>
              <textarea id="epOverview" name="overview" class="form-control" rows="3" required></textarea>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Update Project</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function pickProjImg(inputId, previewId) {
    openFileManager({
      onSelect: function (path, url) {
        var inp = document.getElementById(inputId);
        var img = document.getElementById(previewId);
        if (inp) inp.value = path;
        if (img) img.src = url;
      }
    });
  }

  document.querySelectorAll('.edit-proj-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      document.getElementById('editProjectForm').action = "{{ url('/admin/projects') }}/" + id;
      document.getElementById('epName').value = btn.getAttribute('data-name') || '';
      document.getElementById('epCategory').value = btn.getAttribute('data-category') || 'ready';
      document.getElementById('epStatus').value = btn.getAttribute('data-status') || '';
      document.getElementById('epLocation').value = btn.getAttribute('data-location') || '';
      document.getElementById('epPrice').value = btn.getAttribute('data-price') || '';
      document.getElementById('epAcres').value = btn.getAttribute('data-acres') || '';
      document.getElementById('epSizes').value = btn.getAttribute('data-sizes') || '';
      document.getElementById('epApproval').value = btn.getAttribute('data-approval') || '';
      document.getElementById('epRera').value = btn.getAttribute('data-rera') || '';
      document.getElementById('editProjPath').value = btn.getAttribute('data-image') || '';
      document.getElementById('editProjPreview').src = btn.getAttribute('data-image-url') || '';
      document.getElementById('epOverview').value = btn.getAttribute('data-overview') || '';
    });
  });
</script>
@endpush
