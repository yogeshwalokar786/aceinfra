@extends('admin.layout')

@section('title', 'Page Headers')
@section('page_title', 'Dynamic Page Headers')

@section('content')
  <div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Page Header Banners</h1>
    <p class="text-secondary small mb-0">Customize title, subtitle, breadcrumb, and background image for every page. If no image is set, a clean dark header is shown.</p>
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
            <th>Page</th>
            <th>Header Background</th>
            <th>Title &amp; Subtitle</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($headers as $h)
            <tr>
              <td>
                <div class="fw-bold">{{ $h->label }}</div>
                <div class="small text-secondary">/{{ $h->page_key === 'about' ? 'about' : $h->page_key }}</div>
              </td>
              <td>
                @if ($h->bg_image && file_exists(public_path($h->bg_image)))
                  <img src="{{ asset($h->bg_image) }}" alt="{{ $h->label }}" style="width:96px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" />
                @else
                  <span class="badge" style="background:#18191c;color:#c9a227;padding:8px 12px;">Blank Dark (#18191c)</span>
                @endif
              </td>
              <td>
                <div class="fw-semibold mb-1">{!! $h->title !!}</div>
                <div class="small text-secondary text-truncate" style="max-width:420px;">{{ $h->subtitle }}</div>
              </td>
              <td class="text-end">
                <button
                  type="button"
                  class="adv-btn-ghost px-3 py-1 edit-header-btn"
                  data-key="{{ $h->page_key }}"
                  data-label="{{ $h->label }}"
                  data-breadcrumb="{{ $h->breadcrumb_label }}"
                  data-title="{{ $h->title }}"
                  data-subtitle="{{ $h->subtitle }}"
                  data-img="{{ $h->bg_image }}"
                  data-img-url="{{ $h->bg_image ? asset($h->bg_image) : '' }}"
                  data-bs-toggle="modal"
                  data-bs-target="#editHeaderModal"
                >
                  <i class="fa-regular fa-pen-to-square"></i> Edit Header
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- Edit Header Modal -->
  <div class="modal fade" id="editHeaderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold" id="editHeaderModalTitle">Edit Page Header</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editHeaderForm" method="POST" action="">
          @csrf
          @method('PUT')
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label">Breadcrumb Label *</label>
              <input type="text" id="ehBreadcrumb" name="breadcrumb_label" class="form-control" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Hero Title (use &lt;span&gt;...&lt;/span&gt; for gold text) *</label>
              <input type="text" id="ehTitle" name="title" class="form-control" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Subtitle *</label>
              <textarea id="ehSubtitle" name="subtitle" class="form-control" rows="2" required></textarea>
            </div>
            <div class="mb-0">
              <label class="form-label">Background Image (Optional — leave blank for dark #18191c)</label>
              <input type="hidden" id="ehBgInput" name="bg_image" value="" />
              <div class="d-flex align-items-center gap-3 flex-wrap">
                <div id="ehPreviewWrap" style="width:110px;height:62px;border-radius:8px;overflow:hidden;background:#18191c;border:1px solid #cbd5e1;display:flex;align-items:center;justify-content:center;">
                  <img id="ehPreviewImg" src="" alt="" class="d-none" style="width:100%;height:100%;object-fit:cover;" />
                  <span id="ehBlankText" class="small fw-bold" style="color:#c9a227;font-size:10px;">BLANK DARK</span>
                </div>
                <button type="button" class="adv-btn-ghost" onclick="pickHeaderBg()">
                  <i class="fa-regular fa-images text-warning"></i> Choose / Crop via File Manager
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearHeaderBg()">
                  <i class="fa-solid fa-xmark"></i> Clear Image
                </button>
              </div>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Save Header</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function setHeaderPreview(path, url) {
    var inp = document.getElementById('ehBgInput');
    var img = document.getElementById('ehPreviewImg');
    var txt = document.getElementById('ehBlankText');
    inp.value = path || '';
    if (path && url) {
      img.src = url;
      img.classList.remove('d-none');
      txt.classList.add('d-none');
    } else {
      img.src = '';
      img.classList.add('d-none');
      txt.classList.remove('d-none');
    }
  }

  function pickHeaderBg() {
    openFileManager({
      onSelect: function (path, url) {
        setHeaderPreview(path, url);
      }
    });
  }

  function clearHeaderBg() {
    setHeaderPreview('', '');
  }

  document.querySelectorAll('.edit-header-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var key = btn.getAttribute('data-key');
      document.getElementById('editHeaderForm').action = "{{ url('/admin/page-headers') }}/" + key;
      document.getElementById('editHeaderModalTitle').textContent = 'Edit Header — ' + (btn.getAttribute('data-label') || key);
      document.getElementById('ehBreadcrumb').value = btn.getAttribute('data-breadcrumb') || '';
      document.getElementById('ehTitle').value = btn.getAttribute('data-title') || '';
      document.getElementById('ehSubtitle').value = btn.getAttribute('data-subtitle') || '';
      setHeaderPreview(btn.getAttribute('data-img') || '', btn.getAttribute('data-img-url') || '');
    });
  });
</script>
@endpush
