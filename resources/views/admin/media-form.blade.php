@extends('admin.layout')

@php
  $isEdit = isset($clipping) && $clipping !== null;
  $imgPath = old('image_path', $isEdit ? ($clipping->image ?: 'assets/img/press-placeholder.svg') : 'assets/img/press-placeholder.svg');
@endphp

@section('title', $isEdit ? 'Edit Press Clipping' : 'Add Press Clipping')
@section('page_title', $isEdit ? 'Edit Press Clipping' : 'Add Press Clipping')

@push('styles')
  <style>
    .pf-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #c59b27; }
    .pf-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03); }
    .pf-card-title { font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 16px; }
    .pf-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
    .pf-fm-btn { width: 100%; padding: 9px 14px; border-radius: 8px; border: 1px solid #cbd5e1; background: #f8fafc; color: #0f172a; font-size: 12.5px; font-weight: 600; cursor: pointer; }
    .pf-fm-btn:hover { background: #f1f5f9; }
    .pf-media-preview { width: 100%; height: 170px; border-radius: 10px; border: 1px dashed #cbd5e1; background: #f8fafc; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 12px; }
    .pf-media-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
  </style>
@endpush

@section('content')
  <div class="mb-4">
    <div class="pf-eyebrow mb-1">Media &amp; Press</div>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Edit Press Clipping' : 'Add Press Clipping' }}</h1>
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
      <div class="col-lg-8">
        <div class="pf-card">
          <h2 class="pf-card-title">Clipping Overview</h2>
          <div class="row g-3">
            <div class="col-md-7">
              <label class="pf-label">Publication *</label>
              <input type="text" name="publication" class="form-control" placeholder="e.g., The Times of India" required value="{{ old('publication', $clipping->publication ?? '') }}" />
            </div>
            <div class="col-md-5">
              <label class="pf-label">Published Date *</label>
              <input type="text" name="published_date" class="form-control" placeholder="e.g., 16 December 2026" required value="{{ old('published_date', $clipping->published_date ?? '') }}" />
            </div>
            <div class="col-12">
              <label class="pf-label">Headline / Title *</label>
              <input type="text" name="title" class="form-control" placeholder="Headline or publication summary" required value="{{ old('title', $clipping->title ?? '') }}" />
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 d-grid gap-4">
        <div class="pf-card">
          <h2 class="pf-card-title">Publishing</h2>
          <button type="submit" class="adv-btn-gold w-100 justify-content-center">
            {{ $isEdit ? 'Update Clipping' : 'Save Clipping' }}
          </button>
        </div>

        <div class="pf-card">
          <h2 class="pf-card-title">Cutout Image</h2>
          <div class="pf-media-preview">
            <img id="clipPreviewImg" src="{{ asset($imgPath) }}" alt="Cutout Preview" />
          </div>
          <input type="text" name="image_path" id="clipImagePath" class="form-control form-control-sm mb-2" value="{{ $imgPath }}" />
          <button type="button" class="pf-fm-btn" onclick="pickClipImage()">
            Select / Upload via File Manager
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
