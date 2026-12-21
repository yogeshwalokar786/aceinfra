@extends('admin.layout')

@php
  $isEdit = isset($member) && $member !== null;
  $isActive = old('is_active', $isEdit ? ($member->is_active ?? true) : true);
  $photoPath = old('photo', $isEdit ? ($member->photo ?? '') : '');
@endphp

@section('title', $isEdit ? 'Edit Team Member' : 'Add Team Member')
@section('page_title', $isEdit ? 'Edit Team Member' : 'Add Team Member')

@push('styles')
  <style>
    .pf-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #c59b27; }
    .pf-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03); }
    .pf-card-title { font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 16px; }
    .pf-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
    .pf-fm-btn { width: 100%; padding: 9px 14px; border-radius: 8px; border: 1px solid #cbd5e1; background: #f8fafc; color: #0f172a; font-size: 12.5px; font-weight: 600; cursor: pointer; }
    .pf-fm-btn:hover { background: #f1f5f9; }
    .pf-media-preview { width: 100%; height: 190px; border-radius: 10px; border: 1px dashed #cbd5e1; background: #f8fafc; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 12px; color: #94a3b8; font-size: 13px; }
    .pf-media-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
  </style>
@endpush

@section('content')
  <div class="mb-4">
    <div class="pf-eyebrow mb-1">Leadership &amp; Team</div>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Edit Team Member' : 'Add Team Member' }}</h1>
      <a href="{{ route('admin.team.index') }}" class="btn btn-sm btn-outline-secondary px-3">
        &larr; Back to Team
      </a>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-4">
      <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ $isEdit ? route('admin.team.update', $member->id) : route('admin.team.store') }}">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="row g-4 align-items-start">
      <div class="col-lg-8">
        <div class="pf-card">
          <h2 class="pf-card-title">Member Details</h2>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="pf-label">Full Name *</label>
              <input type="text" name="name" class="form-control" placeholder="Add member name" required value="{{ old('name', $member->name ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Role / Designation *</label>
              <input type="text" name="role" class="form-control" placeholder="Add role or designation" required value="{{ old('role', $member->role ?? '') }}" />
            </div>
            <div class="col-12">
              <label class="pf-label">Education / Qualification</label>
              <input type="text" name="education" class="form-control" placeholder="Add education or qualification (e.g., B.E. Civil, MBA)" value="{{ old('education', $member->education ?? '') }}" />
            </div>
            <div class="col-12">
              <label class="pf-label">Short Bio / Experience</label>
              <textarea name="bio" class="form-control" rows="4" placeholder="Add member bio and expertise...">{{ old('bio', $member->bio ?? '') }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 d-grid gap-4">
        <div class="pf-card">
          <h2 class="pf-card-title">Publishing</h2>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="tmActive" name="is_active" value="1" @checked($isActive) />
            <label class="form-check-label small fw-semibold" for="tmActive">Active on Website</label>
          </div>
          <button type="submit" class="adv-btn-gold w-100 justify-content-center">
            {{ $isEdit ? 'Update Member' : 'Save Member' }}
          </button>
        </div>

        <div class="pf-card">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="pf-card-title mb-0">Profile Photo</h2>
            <button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="clearPhoto()">Clear</button>
          </div>
          <div class="pf-media-preview" id="tmPhotoBox">
            @if (!empty($photoPath))
              <img src="{{ asset($photoPath) }}" alt="Preview" />
            @else
              No photo selected
            @endif
          </div>
          <input type="text" name="photo" id="tmPhotoPath" class="form-control form-control-sm mb-2" placeholder="Select photo via File Manager" value="{{ $photoPath }}" oninput="syncPhoto()" />
          <button type="button" class="pf-fm-btn" onclick="pickPhoto()">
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

  function syncPhoto() {
    var val = document.getElementById('tmPhotoPath').value.trim();
    var box = document.getElementById('tmPhotoBox');
    if (!val) {
      box.innerHTML = 'No photo selected';
      return;
    }
    var url = /^https?:\/\//i.test(val) ? val : assetBase.replace(/\/$/, '') + '/' + val.replace(/^\//, '');
    box.innerHTML = '<img src="' + url + '" alt="Preview" />';
  }

  function clearPhoto() {
    document.getElementById('tmPhotoPath').value = '';
    syncPhoto();
  }

  function pickPhoto() {
    openFileManager({
      onSelect: function (path) {
        document.getElementById('tmPhotoPath').value = path;
        syncPhoto();
      }
    });
  }
</script>
@endpush
