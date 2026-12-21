@extends('admin.layout')

@section('title', 'Media & Press')
@section('page_title', 'Media & Press Clippings')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Press &amp; Newspaper Clippings</h1>
      <p class="text-secondary small mb-0">Manage clippings shown live on the public Media page.</p>
    </div>
    <a href="{{ route('admin.media.create') }}" class="adv-btn-gold text-decoration-none">
      <i class="fa-solid fa-plus"></i> Add Clipping
    </a>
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

  @php
    $videoRows = [];
    if ($featured && is_array($featured->videos) && count($featured->videos)) {
      $videoRows = $featured->videos;
    } elseif ($featured && !empty($featured->video_path)) {
      $videoRows = [[
        'video_path' => $featured->video_path,
        'poster_path' => $featured->poster_path,
        'eyebrow' => $featured->eyebrow,
        'title' => $featured->title,
        'description' => $featured->description,
        'btn_text' => $featured->btn_text,
        'btn_url' => $featured->btn_url,
      ]];
    }
  @endphp

  <!-- Featured Drone Videos Section -->
  <div class="adv-panel p-4 mb-4">
    <form method="POST" action="{{ route('admin.media.featured.update') }}">
      @csrf
      @method('PUT')
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="h6 fw-bold mb-0">Drone &amp; Site Walkthrough Videos</h2>
          <div class="text-secondary small">Add one or multiple videos shown on the public Media page.</div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <div class="form-check form-switch m-0 me-2">
            <input class="form-check-input" type="checkbox" id="featActive" name="is_active" value="1" @checked(($featured->is_active ?? true)) />
            <label class="form-check-label small fw-semibold" for="featActive">Active</label>
          </div>
          <button type="button" class="btn btn-sm btn-outline-dark" onclick="addVideoRow()">
            <i class="fa-solid fa-plus"></i> Add Video
          </button>
          <button type="submit" class="adv-btn-gold btn-sm">
            <i class="fa-solid fa-floppy-disk"></i> Save Videos
          </button>
        </div>
      </div>

      <div id="mediaVideosWrap" class="d-grid gap-3"></div>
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
                  <a href="{{ route('admin.media.edit', $clip->id) }}" class="adv-btn-ghost px-2 py-1 text-decoration-none">
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </a>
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

@endsection

@push('scripts')
<script>
  function escHtml(v) {
    return String(v || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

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

  var vidSeq = 0;
  function renumberVideos() {
    document.querySelectorAll('#mediaVideosWrap .vid-card-title').forEach(function (el, idx) {
      el.textContent = 'Video #' + (idx + 1);
    });
  }

  function removeVideoRow(btn) {
    btn.closest('.vid-subcard').remove();
    renumberVideos();
  }

  function addVideoRow(d) {
    d = d || {};
    var i = ++vidSeq;
    var vidId = 'vidPath_' + i;
    var posId = 'posPath_' + i;
    var html = '<div class="vid-subcard border rounded-3 p-3 bg-light">' +
      '<div class="d-flex align-items-center justify-content-between mb-2">' +
        '<span class="vid-card-title small fw-bold">Video #</span>' +
        '<button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="removeVideoRow(this)">- Remove</button>' +
      '</div>' +
      '<div class="row g-2">' +
        '<div class="col-md-6"><label class="form-label small fw-semibold mb-1">Video File (MP4) *</label><div class="input-group input-group-sm"><input type="text" id="' + vidId + '" name="videos[' + i + '][video_path]" class="form-control" value="' + escHtml(d.video_path) + '" placeholder="assets/video/..."><button type="button" class="adv-btn-ghost" onclick="pickForField(\'' + vidId + '\')">File Manager</button></div></div>' +
        '<div class="col-md-6"><label class="form-label small fw-semibold mb-1">Poster Image (Optional)</label><div class="input-group input-group-sm"><input type="text" id="' + posId + '" name="videos[' + i + '][poster_path]" class="form-control" value="' + escHtml(d.poster_path) + '" placeholder="assets/img/..."><button type="button" class="adv-btn-ghost" onclick="pickForField(\'' + posId + '\')">File Manager</button></div></div>' +
        '<div class="col-md-4"><label class="form-label small fw-semibold mb-1">Eyebrow</label><input type="text" name="videos[' + i + '][eyebrow]" class="form-control form-control-sm" value="' + escHtml(d.eyebrow) + '" placeholder="Aerial Walkthrough"></div>' +
        '<div class="col-md-8"><label class="form-label small fw-semibold mb-1">Heading</label><input type="text" name="videos[' + i + '][title]" class="form-control form-control-sm" value="' + escHtml(d.title) + '" placeholder="On-site <span>drone verification</span>"></div>' +
        '<div class="col-12"><label class="form-label small fw-semibold mb-1">Description</label><textarea name="videos[' + i + '][description]" class="form-control form-control-sm" rows="2">' + escHtml(d.description) + '</textarea></div>' +
        '<div class="col-md-6"><label class="form-label small fw-semibold mb-1">Button Text (Optional)</label><input type="text" name="videos[' + i + '][btn_text]" class="form-control form-control-sm" value="' + escHtml(d.btn_text) + '" placeholder="Schedule Live Site Tour"></div>' +
        '<div class="col-md-6"><label class="form-label small fw-semibold mb-1">Button URL</label><input type="text" name="videos[' + i + '][btn_url]" class="form-control form-control-sm" value="' + escHtml(d.btn_url) + '" placeholder="/contact"></div>' +
      '</div></div>';
    document.getElementById('mediaVideosWrap').insertAdjacentHTML('beforeend', html);
    renumberVideos();
  }

  (function initVideos() {
    var rows = @json(array_values($videoRows));
    if (rows.length) rows.forEach(addVideoRow);
    else addVideoRow();
  })();
</script>
@endpush
