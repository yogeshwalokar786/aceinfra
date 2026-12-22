@extends('admin.layout')

@php
  $isEdit = isset($policy) && $policy !== null;
  $isActive = old('is_active', $isEdit ? ($policy->is_active ?? true) : true);
@endphp

@section('title', $isEdit ? 'Edit Policy Page' : 'Add Policy Page')
@section('page_title', $isEdit ? 'Edit Policy Page' : 'Add Policy Page')

@push('styles')
  <style>
    .pf-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #c59b27; }
    .pf-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03); }
    .pf-card-title { font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 16px; }
    .pf-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
  </style>
@endpush

@section('content')
  <div class="mb-4">
    <div class="pf-eyebrow mb-1">Legal &amp; Compliance</div>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Edit: ' . $policy->title : 'Add Policy Page' }}</h1>
      <a href="{{ route('admin.policies.index') }}" class="btn btn-sm btn-outline-secondary px-3">
        &larr; Back to Policy Pages
      </a>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-4">
      <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ $isEdit ? route('admin.policies.update', $policy->id) : route('admin.policies.store') }}">
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="row g-4 align-items-start">
      <div class="col-lg-8">
        <div class="pf-card">
          <h2 class="pf-card-title">Policy Content</h2>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="pf-label">Policy Title *</label>
              <input type="text" name="title" id="polTitle" class="form-control" placeholder="Add policy title" required value="{{ old('title', $policy->title ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">URL Slug</label>
              <input type="text" name="slug" id="polSlug" class="form-control" placeholder="auto-generated-from-title" value="{{ old('slug', $policy->slug ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Effective / Last Updated Date</label>
              <input type="text" name="effective_date" class="form-control" placeholder="e.g., Updated December 2026" value="{{ old('effective_date', $policy->effective_date ?? '') }}" />
            </div>
            <div class="col-md-6">
              <label class="pf-label">Short Subtitle</label>
              <input type="text" name="subtitle" class="form-control" placeholder="Add brief summary shown in page header" value="{{ old('subtitle', $policy->subtitle ?? '') }}" />
            </div>
            <div class="col-12">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <label class="pf-label mb-0">Content (HTML supported) *</label>
                <div class="btn-group btn-group-sm">
                  <button type="button" class="btn btn-outline-secondary" onclick="insertTag('<h3>Section Heading</h3>')">+ Heading</button>
                  <button type="button" class="btn btn-outline-secondary" onclick="insertTag('<p>Paragraph text here.</p>')">+ Paragraph</button>
                  <button type="button" class="btn btn-outline-secondary" onclick="insertTag('<ul>\n  <li>Item one</li>\n  <li>Item two</li>\n</ul>')">+ List</button>
                </div>
              </div>
              <textarea name="content" id="polContent" class="form-control" rows="14" style="font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px;" required placeholder="<h3>1. Overview</h3><p>Add policy content...</p>">{{ old('content', $policy->content ?? '') }}</textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="pf-card">
          <h2 class="pf-card-title">Publishing</h2>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="polActive" name="is_active" value="1" @checked($isActive) />
            <label class="form-check-label small fw-semibold" for="polActive">Active &amp; Show in Footer</label>
          </div>
          @if ($isEdit)
            <div class="mb-3">
              <a href="{{ route('policy.show', $policy->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary w-100">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Policy
              </a>
            </div>
          @endif
          <button type="submit" class="adv-btn-gold w-100 justify-content-center">
            {{ $isEdit ? 'Update Policy' : 'Save Policy' }}
          </button>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  function insertTag(snippet) {
    var ta = document.getElementById('polContent');
    if (!ta) return;
    var start = ta.selectionStart || ta.value.length;
    var end = ta.selectionEnd || ta.value.length;
    var prefix = ta.value && start > 0 && ta.value[start - 1] !== '\n' ? '\n' : '';
    ta.value = ta.value.slice(0, start) + prefix + snippet + ta.value.slice(end);
    ta.focus();
  }
</script>
@endpush
