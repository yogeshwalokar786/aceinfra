@extends('admin.layout')

@php
  $isEdit = isset($clipping) && $clipping !== null;
  $type = old('media_type', $isEdit ? ($clipping->media_type ?? 'clipping') : 'clipping');
  $isActive = old('is_active', $isEdit ? ($clipping->is_active ?? true) : true);
  $imgPath = old('image_path', $isEdit ? ($clipping->image ?? '') : 'assets/img/press-placeholder.svg');
  $videoPath = old('video_path', $isEdit ? ($clipping->video_path ?? '') : '');
@endphp

@section('title', $isEdit ? 'Edit Media' : 'Add Media')
@section('page_title', $isEdit ? 'Edit Media' : 'Add Media')

@push('styles')
  <style>
    .pf-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #c59b27; }
    .pf-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03); }
    .pf-card-title { font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 16px; }
    .pf-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
    .pf-fm-btn { width: 100%; padding: 9px 14px; border-radius: 8px; border: 1px solid #cbd5e1; background: #f8fafc; color: #0f172a; font-size: 12.5px; font-weight: 600; cursor: pointer; }
    .pf-fm-btn:hover { background: #f1f5f9; }
    .pf-media-preview { width: 100%; height: 170px; border-radius: 10px; border: 1px dashed #cbd5e1; background: #f8fafc; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 12px; color: #94a3b8; font-size: 13px; }
    .pf-media-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
  </style>
@endpush

@section('content')
  <div class="mb-4">
    <div class="pf-eyebrow mb-1">Media &amp; Press</div>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Edit Media Item' : 'Add New Media' }}</h1>
      <a href="{{ route('admin.media.index') }}" class="btn btn-sm btn-outline-secondary px-3">
        &larr; Back to All Media
      </a>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-4">
      <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ $isEdit ? route('admin.media.update', $clipping->id) : route('admin.media.store') }}">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="row g-4 align-items-start">
      <!-- LEFT MAIN COLUMN -->
      <div class="col-lg-8 d-grid gap-4">
        <div class="pf-card">
          <h2 class="pf-card-title" id="mfOverviewTitle">{{ $type === 'video' ? 'Video Overview' : 'Clipping Overview' }}</h2>
          <div class="row g-3">
            <div class="col-12">
              <label class="pf-label">Title / Heading *</label>
              <input type="text" name="title" class="form-control" placeholder="Headline or video heading (supports &lt;span&gt;...&lt;/span&gt;)" required value="{{ old('title', $clipping->title ?? '') }}" />
            </div>

            <!-- Press Clipping Fields -->
            <div class="col-md-7 mf-clipping-field">
              <label class="pf-label">Publication *</label>
              <input type="text" name="publication" id="mfPub" class="form-control" placeholder="e.g., The Times of India" value="{{ old('publication', $clipping->publication ?? '') }}" />
            </div>
            <div class="col-md-5 mf-clipping-field">
              <label class="pf-label">Published Date *</label>
              <input type="text" name="published_date" id="mfDate" class="form-control" placeholder="e.g., 16 December 2026" value="{{ old('published_date', $clipping->published_date ?? '') }}" />
            </div>

            <!-- Video Fields -->
            <div class="col-md-6 mf-video-field">
              <label class="pf-label">Eyebrow Label</label>
              <input type="text" name="eyebrow" class="form-control" placeholder="e.g., Aerial Walkthrough" value="{{ old('eyebrow', $clipping->eyebrow ?? '') }}" />
            </div>
            <div class="col-md-6 mf-video-field">
              <label class="pf-label">Button Text (Optional)</label>
              <input type="text" name="btn_text" class="form-control" placeholder="e.g., Schedule Live Site Tour" value="{{ old('btn_text', $clipping->btn_text ?? '') }}" />
            </div>
            <div class="col-12 mf-video-field">
              <label class="pf-label">Button URL (Optional)</label>
              <input type="text" name="btn_url" class="form-control" placeholder="e.g., /contact" value="{{ old('btn_url', $clipping->btn_url ?? '') }}" />
            </div>
            <div class="col-12 mf-video-field">
              <label class="pf-label">Description</label>
              <textarea name="description" class="form-control" rows="4" placeholder="Describe the drone tour or site progress...">{{ old('description', $clipping->description ?? '') }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT SIDEBAR -->
      <div class="col-lg-4 d-grid gap-4">
        <div class="pf-card">
          <h2 class="pf-card-title">Publishing</h2>
          <div class="mb-3">
            <label class="pf-label">Media Type *</label>
            <select name="media_type" id="mfTypeSelect" class="form-select" onchange="toggleMediaType()">
              <option value="clipping" @selected($type === 'clipping')>Press Clipping</option>
              <option value="video" @selected($type === 'video')>Drone / Site Video</option>
            </select>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="mfActive" name="is_active" value="1" @checked($isActive) />
            <label class="form-check-label small fw-semibold" for="mfActive">Active on Website</label>
          </div>
          <button type="submit" class="adv-btn-gold w-100 justify-content-center">
            {{ $isEdit ? 'Update Media' : 'Save Media' }}
          </button>
        </div>

        <!-- Video File Card -->
        <div class="pf-card mf-video-field">
          <h2 class="pf-card-title">Video File (MP4) *</h2>
          <input type="text" name="video_path" id="mfVideoPath" class="form-control form-control-sm mb-2" placeholder="assets/video/..." value="{{ $videoPath }}" />
          <button type="button" class="pf-fm-btn" onclick="pickPath('mfVideoPath')">
            Select / Upload Video via File Manager
          </button>
        </div>

        <!-- Image / Poster Card -->
        <div class="pf-card">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="pf-card-title mb-0" id="mfImageCardTitle">{{ $type === 'video' ? 'Poster Image (Optional)' : 'Cutout Image' }}</h2>
            <button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="clearImg()">Clear</button>
          </div>
          <div class="pf-media-preview" id="mfImgBox">
            @if (!empty($imgPath))
              <img id="mfPreviewImg" src="{{ asset($imgPath) }}" alt="Preview" />
            @else
              No image selected
            @endif
          </div>
          <input type="text" name="image_path" id="mfImagePath" class="form-control form-control-sm mb-2" value="{{ $imgPath }}" oninput="syncImg()" />
          <button type="button" class="pf-fm-btn" onclick="pickPath('mfImagePath', true)">
            Select / Upload via File Manager
          </button>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  var assetBase = "{{ asset('') }}";

  function toggleMediaType() {
    var isVideo = document.getElementById('mfTypeSelect').value === 'video';
    document.querySelectorAll('.mf-video-field').forEach(function (el) {
      el.classList.toggle('d-none', !isVideo);
    });
    document.querySelectorAll('.mf-clipping-field').forEach(function (el) {
      el.classList.toggle('d-none', isVideo);
    });
    document.getElementById('mfOverviewTitle').textContent = isVideo ? 'Video Overview' : 'Clipping Overview';
    document.getElementById('mfImageCardTitle').textContent = isVideo ? 'Poster Image (Optional)' : 'Cutout Image';
    document.getElementById('mfPub').required = !isVideo;
    document.getElementById('mfDate').required = !isVideo;
    document.getElementById('mfVideoPath').required = isVideo;
  }

  function syncImg() {
    var val = document.getElementById('mfImagePath').value.trim();
    var box = document.getElementById('mfImgBox');
    if (!val) {
      box.innerHTML = 'No image selected';
      return;
    }
    var url = /^https?:\/\//i.test(val) ? val : assetBase.replace(/\/$/, '') + '/' + val.replace(/^\//, '');
    box.innerHTML = '<img id="mfPreviewImg" src="' + url + '" alt="Preview" />';
  }

  function clearImg() {
    document.getElementById('mfImagePath').value = '';
    syncImg();
  }

  function pickPath(inputId, isImg) {
    openFileManager({
      onSelect: function (path) {
        document.getElementById(inputId).value = path;
        if (isImg) syncImg();
      }
    });
  }

  toggleMediaType();
</script>
@endpush
