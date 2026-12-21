@extends('admin.layout')

@php
  $isEdit = isset($clipping) && $clipping !== null;
  $imgPath = old('image_path', $isEdit ? ($clipping->image ?: 'assets/img/press-placeholder.svg') : 'assets/img/press-placeholder.svg');
@endphp

@section('title', $isEdit ? 'Edit Press Clipping' : 'Add Press Clipping')
@section('page_title', $isEdit ? 'Edit Press Clipping' : 'Add Press Clipping')

@section('content')
  <div class="mb-4">
    <div style="font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#c59b27;" class="mb-1">Media &amp; Press</div>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Edit Press Clipping' : 'Add Press Clipping' }}</h1>
      <a href="{{ route('admin.media.index') }}" class="btn btn-sm btn-outline-secondary px-3">
        &larr; Back to Media &amp; Press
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
      <div class="col-lg-8">
        <div class="adv-panel p-4">
          <h2 class="h6 fw-bold mb-3">Clipping Details</h2>
          <div class="row g-3">
            <div class="col-md-7">
              <label class="form-label small fw-semibold">Publication *</label>
              <input type="text" name="publication" class="form-control" placeholder="e.g. The Times of India" required value="{{ old('publication', $clipping->publication ?? '') }}" />
            </div>
            <div class="col-md-5">
              <label class="form-label small fw-semibold">Published Date *</label>
              <input type="text" name="published_date" class="form-control" placeholder="e.g. 16 December 2026" required value="{{ old('published_date', $clipping->published_date ?? '') }}" />
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Headline / Title *</label>
              <input type="text" name="title" class="form-control" placeholder="Headline or publication summary" required value="{{ old('title', $clipping->title ?? '') }}" />
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 d-grid gap-4">
        <div class="adv-panel p-4">
          <h2 class="h6 fw-bold mb-3">Publishing</h2>
          <button type="submit" class="adv-btn-gold w-100 justify-content-center">
            <i class="fa-solid fa-floppy-disk"></i> {{ $isEdit ? 'Update Clipping' : 'Save Clipping' }}
          </button>
        </div>

        <div class="adv-panel p-4">
          <h2 class="h6 fw-bold mb-3">Cutout Image</h2>
          <div class="mb-3 rounded-3 overflow-hidden border bg-light d-flex align-items-center justify-content-center" style="height:170px;">
            <img id="clipPreviewImg" src="{{ asset($imgPath) }}" alt="Cutout Preview" style="width:100%;height:100%;object-fit:cover;" />
          </div>
          <input type="text" name="image_path" id="clipImagePath" class="form-control form-control-sm mb-2" value="{{ $imgPath }}" />
          <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickClipImage()">
            <i class="fa-regular fa-images me-1"></i> Select / Crop via File Manager
          </button>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  function pickClipImage() {
    openFileManager({
      onSelect: function (path, url) {
        document.getElementById('clipImagePath').value = path;
        document.getElementById('clipPreviewImg').src = url;
      }
    });
  }
</script>
@endpush
