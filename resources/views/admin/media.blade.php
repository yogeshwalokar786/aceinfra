@extends('admin.layout')

@section('title', 'Media & Press')
@section('page_title', 'Media & Press Clippings')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Press &amp; Newspaper Clippings</h1>
      <p class="text-secondary small mb-0">Manage clippings shown live on the public Media page.</p>
    </div>
    <button type="button" class="adv-btn-gold" data-bs-toggle="modal" data-bs-target="#addClippingModal">
      <i class="fa-solid fa-plus"></i> Add Clipping
    </button>
  </div>

  @if (session('success'))
    <div class="alert alert-success border-0 py-2 px-3 small mb-4" style="background:rgba(34,197,94,0.14); color:#86efac;">
      <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger border-0 py-2 px-3 small mb-4" style="background:rgba(239,68,68,0.14); color:#fca5a5;">
      {{ $errors->first() }}
    </div>
  @endif

  <!-- Featured Drone Video Section -->
  <div class="adv-panel p-4 mb-4">
    <form method="POST" action="{{ route('admin.media.featured.update') }}">
      @csrf
      @method('PUT')
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="h6 fw-bold mb-0">Featured Drone Video Section</h2>
          <div class="text-secondary small">Controls the top video walkthrough block on the public Media page.</div>
        </div>
        <div class="d-flex align-items-center gap-3">
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" id="featActive" name="is_active" value="1" @checked(($featured->is_active ?? true)) />
            <label class="form-check-label small fw-semibold" for="featActive">Active</label>
          </div>
          <button type="submit" class="adv-btn-gold btn-sm">
            <i class="fa-solid fa-floppy-disk"></i> Save Video Section
          </button>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Video File (MP4)</label>
          <div class="input-group input-group-sm">
            <input type="text" name="video_path" id="featVideoPath" class="form-control" value="{{ $featured->video_path ?? 'assets/video/amrutsiddhi-v1.mp4' }}" placeholder="assets/video/..." />
            <button type="button" class="adv-btn-ghost" onclick="pickForField('featVideoPath')">Pick from File Manager</button>
          </div>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Poster Image (Optional)</label>
          <div class="input-group input-group-sm">
            <input type="text" name="poster_path" id="featPosterPath" class="form-control" value="{{ $featured->poster_path ?? 'assets/img/hero-poster.webp' }}" placeholder="assets/img/..." />
            <button type="button" class="adv-btn-ghost" onclick="pickForField('featPosterPath')">Pick from File Manager</button>
          </div>
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Eyebrow</label>
          <input type="text" name="eyebrow" class="form-control form-control-sm" value="{{ $featured->eyebrow ?? 'Aerial Walkthrough' }}" />
        </div>
        <div class="col-md-8">
          <label class="form-label small fw-semibold">Heading (supports &lt;span&gt;...&lt;/span&gt;)</label>
          <input type="text" name="title" class="form-control form-control-sm" value="{{ $featured->title ?? 'On-site <span>drone verification</span>' }}" />
        </div>
        <div class="col-12">
          <label class="form-label small fw-semibold">Description</label>
          <textarea name="description" class="form-control form-control-sm" rows="2">{{ $featured->description ?? '' }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Button Text (leave blank to hide)</label>
          <input type="text" name="btn_text" class="form-control form-control-sm" value="{{ $featured->btn_text ?? 'Schedule Live Site Tour' }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Button URL</label>
          <input type="text" name="btn_url" class="form-control form-control-sm" value="{{ $featured->btn_url ?? '/contact' }}" />
        </div>
      </div>
    </form>
  </div>

  <div class="adv-panel">
    <div class="table-responsive">
      <table class="adv-table">
        <thead>
          <tr>
            <th>Preview</th>
            <th>Publication</th>
            <th>Title</th>
            <th>Date</th>
            <th>Order</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($clippings as $clip)
            <tr>
              <td>
                <img src="{{ asset($clip->image) }}" alt="{{ $clip->title }}" style="width:72px; height:48px; object-fit:cover; border-radius:8px; border:1px solid rgba(255,255,255,0.1);" />
              </td>
              <td><span class="badge" style="background:rgba(201,162,39,0.14); color:#e5c158;">{{ $clip->publication }}</span></td>
              <td class="fw-semibold">{{ $clip->title }}</td>
              <td class="text-secondary">{{ $clip->published_date }}</td>
              <td>{{ $clip->sort_order }}</td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <button
                    type="button"
                    class="adv-btn-ghost px-2 py-1 edit-clip-btn"
                    data-id="{{ $clip->id }}"
                    data-pub="{{ $clip->publication }}"
                    data-date="{{ $clip->published_date }}"
                    data-title="{{ $clip->title }}"
                    data-order="{{ $clip->sort_order }}"
                    data-image="{{ $clip->image }}"
                    data-image-url="{{ asset($clip->image) }}"
                    data-bs-toggle="modal"
                    data-bs-target="#editClippingModal"
                  >
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.media.destroy', $clip->id) }}" onsubmit="return confirm('Delete this clipping?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger">
                      <i class="fa-regular fa-trash-can"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-secondary py-5">No press clippings found. Click "Add Clipping" to create one.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Modal -->
  <div class="modal fade" id="addClippingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:16px;">
        <div class="modal-header border-bottom" style="border-color:#e2e8f0!important;">
          <h5 class="modal-title fs-6 fw-bold">Add Press Clipping</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('admin.media.store') }}">
          @csrf
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label small text-secondary">Publication *</label>
              <input type="text" name="publication" class="form-control" placeholder="e.g. The Times of India" required />
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-7">
                <label class="form-label small text-secondary">Published Date *</label>
                <input type="text" name="published_date" class="form-control" placeholder="e.g. 16 December 2026" required />
              </div>
              <div class="col-sm-5">
                <label class="form-label small text-secondary">Sort Order</label>
                <input type="number" name="sort_order" value="0" min="0" class="form-control" />
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label small text-secondary">Headline / Title *</label>
              <input type="text" name="title" class="form-control" placeholder="Headline or publication summary" required />
            </div>
            <div class="mb-0">
              <label class="form-label small text-secondary">Cutout Image</label>
              <input type="hidden" name="image_path" id="addImagePath" value="assets/img/press-placeholder.svg" />
              <div class="d-flex align-items-center gap-3">
                <img id="addImagePreview" src="{{ asset('assets/img/press-placeholder.svg') }}" alt="Preview" style="width:76px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" />
                <button type="button" class="adv-btn-ghost flex-fill justify-content-center" onclick="pickForField('addImagePath', 'addImagePreview')">
                  <i class="fa-regular fa-images text-warning"></i> Choose / Crop via File Manager
                </button>
              </div>
            </div>
          </div>
          <div class="modal-footer border-top" style="border-color:#e2e8f0!important;">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Save Clipping</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editClippingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:16px;">
        <div class="modal-header border-bottom" style="border-color:#e2e8f0!important;">
          <h5 class="modal-title fs-6 fw-bold">Edit Press Clipping</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editClippingForm" method="POST" action="">
          @csrf
          @method('PUT')
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label small text-secondary">Publication *</label>
              <input type="text" id="editPub" name="publication" class="form-control" required />
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-7">
                <label class="form-label small text-secondary">Published Date *</label>
                <input type="text" id="editDate" name="published_date" class="form-control" required />
              </div>
              <div class="col-sm-5">
                <label class="form-label small text-secondary">Sort Order</label>
                <input type="number" id="editOrder" name="sort_order" min="0" class="form-control" />
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label small text-secondary">Headline / Title *</label>
              <input type="text" id="editTitle" name="title" class="form-control" required />
            </div>
            <div class="mb-0">
              <label class="form-label small text-secondary">Cutout Image</label>
              <input type="hidden" name="image_path" id="editImagePath" value="" />
              <div class="d-flex align-items-center gap-3">
                <img id="editImagePreview" src="" alt="Preview" style="width:76px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" />
                <button type="button" class="adv-btn-ghost flex-fill justify-content-center" onclick="pickForField('editImagePath', 'editImagePreview')">
                  <i class="fa-regular fa-images text-warning"></i> Choose / Crop via File Manager
                </button>
              </div>
            </div>
          </div>
          <div class="modal-footer border-top" style="border-color:#e2e8f0!important;">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Update Clipping</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function pickForField(inputId, previewId) {
    openFileManager({
      onSelect: function (path, url) {
        var inp = document.getElementById(inputId);
        var img = document.getElementById(previewId);
        if (inp) inp.value = path;
        if (img) img.src = url;
      }
    });
  }

  document.querySelectorAll('.edit-clip-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      document.getElementById('editClippingForm').action = "{{ url('/admin/media') }}/" + id;
      document.getElementById('editPub').value = btn.getAttribute('data-pub') || '';
      document.getElementById('editDate').value = btn.getAttribute('data-date') || '';
      document.getElementById('editTitle').value = btn.getAttribute('data-title') || '';
      document.getElementById('editOrder').value = btn.getAttribute('data-order') || '0';
      document.getElementById('editImagePath').value = btn.getAttribute('data-image') || '';
      document.getElementById('editImagePreview').src = btn.getAttribute('data-image-url') || '';
    });
  });
</script>
@endpush
