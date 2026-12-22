@extends('admin.layout')

@section('title', 'Site Settings')
@section('page_title', 'Site Settings')

@push('styles')
  <style>
    .st-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #c59b27; }
    .st-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03); }
    .st-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
    .st-tabs .nav-link {
      color: #475569; font-weight: 600; font-size: 13.5px; border-radius: 10px;
      padding: 10px 18px; border: 1px solid transparent;
    }
    .st-tabs .nav-link.active {
      background: #0f172a; color: #ffffff; border-color: #0f172a;
    }
    .st-preview {
      width: 100%; height: 96px; border-radius: 10px; border: 1px dashed #cbd5e1;
      background: #0f172a; display: flex; align-items: center; justify-content: center;
      overflow: hidden; margin-bottom: 10px; padding: 10px; color: #94a3b8; font-size: 12px;
    }
    .st-preview img { max-width: 100%; max-height: 100%; object-fit: contain; display: block; }
  </style>
@endpush

@section('content')
  <form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="st-eyebrow mb-1">Configuration</div>
        <h1 class="h4 fw-bold mb-0">Site Settings, Contact &amp; All Pages SEO</h1>
      </div>
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> Save All Settings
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

    <!-- Tabs -->
    <ul class="nav nav-pills st-tabs gap-2 mb-4" id="settingsTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabBrand" type="button" role="tab">
          <i class="fa-solid fa-palette me-1"></i> Brand &amp; Logos
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabContact" type="button" role="tab">
          <i class="fa-solid fa-address-book me-1"></i> Contact Page &amp; Socials
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabSeo" type="button" role="tab">
          <i class="fa-solid fa-magnifying-glass-chart me-1"></i> All Pages SEO
        </button>
      </li>
    </ul>

    <div class="tab-content">
      <!-- TAB 1: BRAND & LOGOS -->
      <div class="tab-pane fade show active" id="tabBrand" role="tabpanel">
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="st-card mb-4">
              <h2 class="h6 fw-bold mb-3">General &amp; Footer Text</h2>
              <div class="row g-3">
                <div class="col-md-8">
                  <label class="st-label">Site / Company Name</label>
                  <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $settings->site_name ?? 'Ace Infra Private Limited') }}" />
                </div>
                <div class="col-md-4 d-flex align-items-end">
                  <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="stPreloader" name="preloader_active" value="1" @checked($settings->preloader_active ?? true) />
                    <label class="form-check-label small fw-semibold" for="stPreloader">Show Page Preloader</label>
                  </div>
                </div>
                <div class="col-12">
                  <label class="st-label">Footer About Description</label>
                  <textarea name="footer_about" class="form-control" rows="2">{{ old('footer_about', $settings->footer_about ?? '') }}</textarea>
                </div>
                <div class="col-md-6">
                  <label class="st-label">Footer Compliance Badge</label>
                  <input type="text" name="footer_rera_note" class="form-control" value="{{ old('footer_rera_note', $settings->footer_rera_note ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Footer Copyright</label>
                  <input type="text" name="footer_copyright" class="form-control" value="{{ old('footer_copyright', $settings->footer_copyright ?? '') }}" />
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 d-grid gap-4">
            <div class="st-card">
              <h2 class="h6 fw-bold mb-3">Header Logo</h2>
              <div class="st-preview" id="prev_headerLogo"></div>
              <input type="text" name="header_logo" id="stHeaderLogo" class="form-control form-control-sm mb-2" value="{{ old('header_logo', $settings->header_logo ?? 'assets/img/Ace-logo.webp') }}" oninput="syncLogo('stHeaderLogo','prev_headerLogo')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickImg('stHeaderLogo','prev_headerLogo')">Select via File Manager</button>
            </div>

            <div class="st-card">
              <h2 class="h6 fw-bold mb-3">Footer Logo</h2>
              <div class="st-preview" id="prev_footerLogo"></div>
              <input type="text" name="footer_logo" id="stFooterLogo" class="form-control form-control-sm mb-2" value="{{ old('footer_logo', $settings->footer_logo ?? 'assets/img/Ace-logo.webp') }}" oninput="syncLogo('stFooterLogo','prev_footerLogo')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickImg('stFooterLogo','prev_footerLogo')">Select via File Manager</button>
            </div>

            <div class="st-card">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 fw-bold mb-0">Favicon (Optional)</h2>
                <button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="clearLogo('stFavicon','prev_favicon')">Clear</button>
              </div>
              <div class="st-preview" style="height:70px;" id="prev_favicon"></div>
              <input type="text" name="favicon" id="stFavicon" class="form-control form-control-sm mb-2" value="{{ old('favicon', $settings->favicon ?? '') }}" oninput="syncLogo('stFavicon','prev_favicon')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickImg('stFavicon','prev_favicon')">Select via File Manager</button>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 2: CONTACT PAGE & SOCIALS -->
      <div class="tab-pane fade" id="tabContact" role="tabpanel">
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="st-card h-100">
              <h2 class="h6 fw-bold mb-3">Phone, Email, WhatsApp &amp; Office</h2>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="st-label">Primary Phone</label>
                  <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings->phone ?? '+91 84469 15896') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">WhatsApp Number (with country code)</label>
                  <input type="text" name="whatsapp" class="form-control" placeholder="918446915896" value="{{ old('whatsapp', $settings->whatsapp ?? '918446915896') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Official Email</label>
                  <input type="email" name="email" class="form-control" value="{{ old('email', $settings->email ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">NRI Desk Email</label>
                  <input type="email" name="nri_email" class="form-control" value="{{ old('nri_email', $settings->nri_email ?? '') }}" />
                </div>
                <div class="col-12">
                  <label class="st-label">Office Address</label>
                  <input type="text" name="office_address" class="form-control" value="{{ old('office_address', $settings->office_address ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Visiting Hours</label>
                  <input type="text" name="office_hours" class="form-control" value="{{ old('office_hours', $settings->office_hours ?? '') }}" />
                </div>
                <div class="col-md-3">
                  <label class="st-label">Office Latitude</label>
                  <input type="text" name="office_lat" class="form-control" value="{{ old('office_lat', $settings->office_lat ?? '21.114222') }}" />
                </div>
                <div class="col-md-3">
                  <label class="st-label">Office Longitude</label>
                  <input type="text" name="office_lng" class="form-control" value="{{ old('office_lng', $settings->office_lng ?? '79.073417') }}" />
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="st-card mb-4">
              <h2 class="h6 fw-bold mb-3">Contact Page Content</h2>
              <div class="row g-3">
                <div class="col-md-5">
                  <label class="st-label">HQ Eyebrow</label>
                  <input type="text" name="contact_eyebrow" class="form-control form-control-sm" value="{{ old('contact_eyebrow', $settings->contact_eyebrow ?? 'Corporate Headquarters') }}" />
                </div>
                <div class="col-md-7">
                  <label class="st-label">HQ Heading</label>
                  <input type="text" name="contact_heading" class="form-control form-control-sm" value="{{ old('contact_heading', $settings->contact_heading ?? 'Ace Infra Private Limited') }}" />
                </div>
                <div class="col-12">
                  <label class="st-label">HQ Intro Text</label>
                  <textarea name="contact_intro" class="form-control form-control-sm" rows="2">{{ old('contact_intro', $settings->contact_intro ?? '') }}</textarea>
                </div>
                <div class="col-md-5">
                  <label class="st-label">Direct Panel Eyebrow</label>
                  <input type="text" name="direct_eyebrow" class="form-control form-control-sm" value="{{ old('direct_eyebrow', $settings->direct_eyebrow ?? 'Direct Assistance') }}" />
                </div>
                <div class="col-md-7">
                  <label class="st-label">Direct Panel Heading</label>
                  <input type="text" name="direct_heading" class="form-control form-control-sm" value="{{ old('direct_heading', $settings->direct_heading ?? 'Schedule a visit <span>without waiting</span>') }}" />
                </div>
                <div class="col-12">
                  <label class="st-label">Direct Panel Intro</label>
                  <textarea name="direct_intro" class="form-control form-control-sm" rows="2">{{ old('direct_intro', $settings->direct_intro ?? '') }}</textarea>
                </div>
              </div>
            </div>

            <div class="st-card">
              <h2 class="h6 fw-bold mb-3">Social Media Links</h2>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="st-label">Instagram URL</label>
                  <input type="text" name="instagram_url" class="form-control form-control-sm" placeholder="https://instagram.com/..." value="{{ old('instagram_url', $settings->instagram_url ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">LinkedIn URL</label>
                  <input type="text" name="linkedin_url" class="form-control form-control-sm" placeholder="https://linkedin.com/..." value="{{ old('linkedin_url', $settings->linkedin_url ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">YouTube URL</label>
                  <input type="text" name="youtube_url" class="form-control form-control-sm" placeholder="https://youtube.com/..." value="{{ old('youtube_url', $settings->youtube_url ?? '') }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Facebook URL</label>
                  <input type="text" name="facebook_url" class="form-control form-control-sm" placeholder="https://facebook.com/..." value="{{ old('facebook_url', $settings->facebook_url ?? '') }}" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 3: ALL PAGES SEO -->
      <div class="tab-pane fade" id="tabSeo" role="tabpanel">
        <div class="d-grid gap-3">
          @foreach ($seoPages as $key => $label)
            @php $seo = old("pages_seo.$key", $settings->seoFor($key)); @endphp
            <div class="st-card">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="h6 fw-bold mb-0">{{ $label }}</h2>
                <span class="badge bg-light text-secondary border">/{{ $key === 'home' ? '' : ($key === 'nri' ? 'nri-corner' : $key) }}</span>
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="st-label">Meta Title</label>
                  <input type="text" name="pages_seo[{{ $key }}][meta_title]" class="form-control form-control-sm" placeholder="Add SEO title for {{ $label }}" value="{{ $seo['meta_title'] ?? '' }}" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Meta Keywords</label>
                  <input type="text" name="pages_seo[{{ $key }}][meta_keywords]" class="form-control form-control-sm" placeholder="Comma-separated keywords" value="{{ $seo['meta_keywords'] ?? '' }}" />
                </div>
                <div class="col-md-7">
                  <label class="st-label">Meta Description</label>
                  <textarea name="pages_seo[{{ $key }}][meta_description]" class="form-control form-control-sm" rows="2" placeholder="Recommended 140–160 characters">{{ $seo['meta_description'] ?? '' }}</textarea>
                </div>
                <div class="col-md-5">
                  <label class="st-label">Social / OG Image</label>
                  <div class="input-group input-group-sm">
                    <input type="text" id="seoOg_{{ $key }}" name="pages_seo[{{ $key }}][og_image]" class="form-control" placeholder="Select image via File Manager" value="{{ $seo['og_image'] ?? '' }}" />
                    <button type="button" class="btn btn-outline-dark" onclick="pickImg('seoOg_{{ $key }}')">File Manager</button>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> Save All Settings
      </button>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  var assetBase = "{{ asset('') }}";

  function syncLogo(inputId, boxId) {
    var val = (document.getElementById(inputId).value || '').trim();
    var box = document.getElementById(boxId);
    if (!box) return;
    if (!val) {
      box.innerHTML = 'No image selected';
      return;
    }
    var url = /^https?:\/\//i.test(val) ? val : assetBase.replace(/\/$/, '') + '/' + val.replace(/^\//, '');
    box.innerHTML = '<img src="' + url + '" alt="Logo Preview" />';
  }

  function clearLogo(inputId, boxId) {
    document.getElementById(inputId).value = '';
    syncLogo(inputId, boxId);
  }

  function pickImg(inputId, boxId) {
    openFileManager({
      onSelect: function (path) {
        document.getElementById(inputId).value = path;
        if (boxId) syncLogo(inputId, boxId);
      }
    });
  }

  syncLogo('stHeaderLogo', 'prev_headerLogo');
  syncLogo('stFooterLogo', 'prev_footerLogo');
  syncLogo('stFavicon', 'prev_favicon');
</script>
@endpush
