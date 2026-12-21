@extends('admin.layout')

@section('title', 'Brand Logos')
@section('page_title', 'Partner & Brand Logos')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Brand &amp; Partner Logos</h1>
      <p class="text-secondary small mb-0">Manage logos displayed in the home page marquee strip.</p>
    </div>
    <button type="button" class="adv-btn-gold" data-bs-toggle="modal" data-bs-target="#addBrandModal">
      <i class="fa-solid fa-plus"></i> Add Brand Logo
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
            <th>Logo</th>
            <th>Brand Name</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($brands as $b)
            <tr>
              <td>
                <div class="p-2 rounded-2 d-inline-flex align-items-center justify-content-center" style="background:#f8fafc;border:1px solid #e2e8f0;width:110px;height:48px;">
                  <img src="{{ asset($b->image) }}" alt="{{ $b->name }}" style="max-width:100%;max-height:100%;object-fit:contain;" />
                </div>
              </td>
              <td class="fw-bold">{{ $b->name }}</td>
              <td>
                @if ($b->is_active)
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <button
                    type="button"
                    class="adv-btn-ghost px-2 py-1 edit-brand-btn"
                    data-id="{{ $b->id }}"
                    data-name="{{ $b->name }}"
                    data-image="{{ $b->image }}"
                    data-url="{{ asset($b->image) }}"
                    data-active="{{ $b->is_active ? '1' : '0' }}"
                    data-bs-toggle="modal"
                    data-bs-target="#editBrandModal"
                  >
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.brands.destroy', $b->id) }}" onsubmit="return confirm('Delete this brand logo?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger"><i class="fa-regular fa-trash-can"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-secondary py-5">No brand logos added yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Modal -->
  <div class="modal fade" id="addBrandModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold">Add Brand Logo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('admin.brands.store') }}">
          @csrf
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label">Brand Name *</label>
              <input type="text" name="name" class="form-control" placeholder="e.g. State Bank of India" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Logo Image *</label>
              <input type="hidden" name="image" id="addBrandPath" value="assets/img/brands/sbi.svg" />
              <div class="d-flex align-items-center gap-3">
                <div style="width:96px;height:48px;border-radius:8px;background:#f8fafc;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;padding:4px;">
                  <img id="addBrandPreview" src="{{ asset('assets/img/brands/sbi.svg') }}" alt="Preview" style="max-width:100%;max-height:100%;object-fit:contain;" />
                </div>
                <button type="button" class="adv-btn-ghost flex-fill justify-content-center" onclick="pickBrandImg('addBrandPath', 'addBrandPreview')">
                  <i class="fa-regular fa-images text-warning"></i> Choose / Crop via File Manager
                </button>
              </div>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="addBrandActive" checked />
              <label class="form-check-label small fw-semibold" for="addBrandActive">Active on Website</label>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Save Logo</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editBrandModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold">Edit Brand Logo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editBrandForm" method="POST" action="">
          @csrf
          @method('PUT')
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label">Brand Name *</label>
              <input type="text" id="ebName" name="name" class="form-control" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Logo Image *</label>
              <input type="hidden" name="image" id="editBrandPath" value="" />
              <div class="d-flex align-items-center gap-3">
                <div style="width:96px;height:48px;border-radius:8px;background:#f8fafc;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;padding:4px;">
                  <img id="editBrandPreview" src="" alt="Preview" style="max-width:100%;max-height:100%;object-fit:contain;" />
                </div>
                <button type="button" class="adv-btn-ghost flex-fill justify-content-center" onclick="pickBrandImg('editBrandPath', 'editBrandPreview')">
                  <i class="fa-regular fa-images text-warning"></i> Choose / Crop via File Manager
                </button>
              </div>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="editBrandActive" />
              <label class="form-check-label small fw-semibold" for="editBrandActive">Active on Website</label>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Update Logo</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function pickBrandImg(inputId, previewId) {
    openFileManager({
      onSelect: function (path, url) {
        var inp = document.getElementById(inputId);
        var img = document.getElementById(previewId);
        if (inp) inp.value = path;
        if (img) img.src = url;
      }
    });
  }

  document.querySelectorAll('.edit-brand-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      document.getElementById('editBrandForm').action = "{{ url('/admin/brands') }}/" + id;
      document.getElementById('ebName').value = btn.getAttribute('data-name') || '';
      document.getElementById('editBrandPath').value = btn.getAttribute('data-image') || '';
      document.getElementById('editBrandPreview').src = btn.getAttribute('data-url') || '';
      document.getElementById('editBrandActive').checked = btn.getAttribute('data-active') === '1';
    });
  });
</script>
@endpush
