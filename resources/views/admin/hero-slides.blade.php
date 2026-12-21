@extends('admin.layout')

@section('title', 'Hero Slider')
@section('page_title', 'Home Hero Slider')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Home Hero Slides &amp; Video</h1>
      <p class="text-secondary small mb-0">Leave any text, button, or counter field blank to hide it on the homepage. 0 active slides hides the entire hero section.</p>
    </div>
    <button type="button" class="adv-btn-gold" data-bs-toggle="modal" data-bs-target="#addSlideModal">
      <i class="fa-solid fa-plus"></i> Add Slide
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
            <th>Media</th>
            <th>Type</th>
            <th>Headline &amp; Eyebrow</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($slides as $slide)
            <tr>
              <td>
                @if ($slide->media_type === 'video')
                  <video src="{{ asset($slide->media_path) }}" muted style="width:96px;height:56px;object-fit:cover;border-radius:8px;background:#0b0c10;"></video>
                @else
                  <img src="{{ asset($slide->media_path) }}" alt="" style="width:96px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" />
                @endif
              </td>
              <td><span class="badge bg-dark text-warning text-uppercase">{{ $slide->media_type }}</span></td>
              <td>
                <div class="small text-secondary">{{ $slide->eyebrow ?: '—' }}</div>
                <div class="fw-bold">{!! $slide->title ?: '<span class="text-secondary fw-normal">No headline</span>' !!}</div>
              </td>
              <td>
                @if ($slide->is_active)
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <button
                    type="button"
                    class="adv-btn-ghost px-2 py-1 edit-slide-btn"
                    data-id="{{ $slide->id }}"
                    data-type="{{ $slide->media_type }}"
                    data-path="{{ $slide->media_path }}"
                    data-eyebrow="{{ $slide->eyebrow }}"
                    data-title="{{ $slide->title }}"
                    data-subtitle="{{ $slide->subtitle }}"
                    data-btn1-text="{{ $slide->btn1_text }}"
                    data-btn1-url="{{ $slide->btn1_url }}"
                    data-btn2-text="{{ $slide->btn2_text }}"
                    data-btn2-url="{{ $slide->btn2_url }}"
                    data-s1v="{{ $slide->stat1_val }}"
                    data-s1l="{{ $slide->stat1_label }}"
                    data-s2v="{{ $slide->stat2_val }}"
                    data-s2l="{{ $slide->stat2_label }}"
                    data-s3v="{{ $slide->stat3_val }}"
                    data-s3l="{{ $slide->stat3_label }}"
                    data-order="{{ $slide->sort_order }}"
                    data-active="{{ $slide->is_active ? '1' : '0' }}"
                    data-bs-toggle="modal"
                    data-bs-target="#editSlideModal"
                  >
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.hero.destroy', $slide->id) }}" onsubmit="return confirm('Delete this slide?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger"><i class="fa-regular fa-trash-can"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-secondary py-5">No slides added yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Slide Modal -->
  <div class="modal fade" id="addSlideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold">Add Hero Slide</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('admin.hero.store') }}">
          @csrf
          <div class="modal-body p-4">
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Media Type *</label>
                <select name="media_type" id="addSlideType" class="form-select" required>
                  <option value="video">Video (MP4/WebM)</option>
                  <option value="image">Image (JPG/PNG/WebP)</option>
                </select>
              </div>
              <div class="col-sm-6">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" value="0" min="0" class="form-control" />
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Media File (Video or Image via File Manager) *</label>
              <div class="input-group">
                <input type="text" name="media_path" id="addSlidePath" class="form-control" value="assets/video/amrutsiddhi-v1.mp4" required />
                <button type="button" class="adv-btn-ghost" onclick="pickSlideMedia('addSlidePath', 'addSlideType')">
                  <i class="fa-regular fa-images text-warning"></i> File Manager
                </button>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Eyebrow (Optional)</label>
              <input type="text" name="eyebrow" class="form-control" value="Residential Land Developer · Nagpur" />
            </div>
            <div class="mb-3">
              <label class="form-label">Hero Title (Optional, HTML &lt;br&gt; &amp; &lt;span&gt; supported)</label>
              <input type="text" name="title" class="form-control" value="Sanctioned Residential <br> <span>Plotted Layouts</span>" />
            </div>
            <div class="mb-3">
              <label class="form-label">Subtitle (Optional)</label>
              <textarea name="subtitle" class="form-control" rows="2">NMRDA &amp; Town Planning sanctioned residential plots in Nagpur with clear 7/12 titles, ready paved roads, boundary demarcation, and bank loan approvals.</textarea>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Button 1 Text (Leave blank to hide)</label>
                <input type="text" name="btn1_text" class="form-control form-control-sm" value="Explore Layouts" />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Button 1 URL</label>
                <input type="text" name="btn1_url" class="form-control form-control-sm" value="/projects" />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Button 2 Text (Leave blank to hide)</label>
                <input type="text" name="btn2_text" class="form-control form-control-sm" value="18+ Years of Legacy" />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Button 2 URL</label>
                <input type="text" name="btn2_url" class="form-control form-control-sm" value="/about" />
              </div>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-6 col-md-4">
                <label class="form-label">Counter 1 Value / Label</label>
                <input type="text" name="stat1_val" class="form-control form-control-sm mb-1" value="24+" placeholder="24+" />
                <input type="text" name="stat1_label" class="form-control form-control-sm" value="Delivered Layouts" placeholder="Label" />
              </div>
              <div class="col-6 col-md-4">
                <label class="form-label">Counter 2 Value / Label</label>
                <input type="text" name="stat2_val" class="form-control form-control-sm mb-1" value="650+" placeholder="650+" />
                <input type="text" name="stat2_label" class="form-control form-control-sm" value="Acres Planned" placeholder="Label" />
              </div>
              <div class="col-12 col-md-4">
                <label class="form-label">Counter 3 Value / Label</label>
                <input type="text" name="stat3_val" class="form-control form-control-sm mb-1" value="100%" placeholder="100%" />
                <input type="text" name="stat3_label" class="form-control form-control-sm" value="Clear Titles" placeholder="Label" />
              </div>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="addSlideActive" checked />
              <label class="form-check-label small fw-semibold" for="addSlideActive">Active on Home Page</label>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Save Slide</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Slide Modal -->
  <div class="modal fade" id="editSlideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold">Edit Hero Slide</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editSlideForm" method="POST" action="">
          @csrf
          @method('PUT')
          <div class="modal-body p-4">
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Media Type *</label>
                <select name="media_type" id="editSlideType" class="form-select" required>
                  <option value="video">Video (MP4/WebM)</option>
                  <option value="image">Image (JPG/PNG/WebP)</option>
                </select>
              </div>
              <div class="col-sm-6">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" id="editSlideOrder" min="0" class="form-control" />
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Media File (Video or Image via File Manager) *</label>
              <div class="input-group">
                <input type="text" name="media_path" id="editSlidePath" class="form-control" required />
                <button type="button" class="adv-btn-ghost" onclick="pickSlideMedia('editSlidePath', 'editSlideType')">
                  <i class="fa-regular fa-images text-warning"></i> File Manager
                </button>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Eyebrow (Optional)</label>
              <input type="text" name="eyebrow" id="editSlideEyebrow" class="form-control" />
            </div>
            <div class="mb-3">
              <label class="form-label">Hero Title (Optional)</label>
              <input type="text" name="title" id="editSlideTitle" class="form-control" />
            </div>
            <div class="mb-3">
              <label class="form-label">Subtitle (Optional)</label>
              <textarea name="subtitle" id="editSlideSubtitle" class="form-control" rows="2"></textarea>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Button 1 Text (Leave blank to hide)</label>
                <input type="text" name="btn1_text" id="editBtn1Text" class="form-control form-control-sm" />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Button 1 URL</label>
                <input type="text" name="btn1_url" id="editBtn1Url" class="form-control form-control-sm" />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Button 2 Text (Leave blank to hide)</label>
                <input type="text" name="btn2_text" id="editBtn2Text" class="form-control form-control-sm" />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Button 2 URL</label>
                <input type="text" name="btn2_url" id="editBtn2Url" class="form-control form-control-sm" />
              </div>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-6 col-md-4">
                <label class="form-label">Counter 1 Value / Label</label>
                <input type="text" name="stat1_val" id="editS1V" class="form-control form-control-sm mb-1" placeholder="Value" />
                <input type="text" name="stat1_label" id="editS1L" class="form-control form-control-sm" placeholder="Label" />
              </div>
              <div class="col-6 col-md-4">
                <label class="form-label">Counter 2 Value / Label</label>
                <input type="text" name="stat2_val" id="editS2V" class="form-control form-control-sm mb-1" placeholder="Value" />
                <input type="text" name="stat2_label" id="editS2L" class="form-control form-control-sm" placeholder="Label" />
              </div>
              <div class="col-12 col-md-4">
                <label class="form-label">Counter 3 Value / Label</label>
                <input type="text" name="stat3_val" id="editS3V" class="form-control form-control-sm mb-1" placeholder="Value" />
                <input type="text" name="stat3_label" id="editS3L" class="form-control form-control-sm" placeholder="Label" />
              </div>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="editSlideActive" />
              <label class="form-check-label small fw-semibold" for="editSlideActive">Active on Home Page</label>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Update Slide</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function pickSlideMedia(pathId, typeId) {
    openFileManager({
      onSelect: function (path) {
        var inp = document.getElementById(pathId);
        var sel = document.getElementById(typeId);
        if (inp) inp.value = path;
        if (sel) sel.value = /\.(mp4|webm|mov)$/i.test(path) ? 'video' : 'image';
      }
    });
  }

  document.querySelectorAll('.edit-slide-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      document.getElementById('editSlideForm').action = "{{ url('/admin/hero-slides') }}/" + id;
      document.getElementById('editSlideType').value = btn.getAttribute('data-type') || 'video';
      document.getElementById('editSlidePath').value = btn.getAttribute('data-path') || '';
      document.getElementById('editSlideEyebrow').value = btn.getAttribute('data-eyebrow') || '';
      document.getElementById('editSlideTitle').value = btn.getAttribute('data-title') || '';
      document.getElementById('editSlideSubtitle').value = btn.getAttribute('data-subtitle') || '';
      document.getElementById('editBtn1Text').value = btn.getAttribute('data-btn1-text') || '';
      document.getElementById('editBtn1Url').value = btn.getAttribute('data-btn1-url') || '';
      document.getElementById('editBtn2Text').value = btn.getAttribute('data-btn2-text') || '';
      document.getElementById('editBtn2Url').value = btn.getAttribute('data-btn2-url') || '';
      document.getElementById('editS1V').value = btn.getAttribute('data-s1v') || '';
      document.getElementById('editS1L').value = btn.getAttribute('data-s1l') || '';
      document.getElementById('editS2V').value = btn.getAttribute('data-s2v') || '';
      document.getElementById('editS2L').value = btn.getAttribute('data-s2l') || '';
      document.getElementById('editS3V').value = btn.getAttribute('data-s3v') || '';
      document.getElementById('editS3L').value = btn.getAttribute('data-s3l') || '';
      document.getElementById('editSlideOrder').value = btn.getAttribute('data-order') || '0';
      document.getElementById('editSlideActive').checked = btn.getAttribute('data-active') === '1';
    });
  });
</script>
@endpush
