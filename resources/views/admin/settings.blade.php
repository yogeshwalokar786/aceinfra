@extends('admin.layout')

@section('title', 'Site Settings')
@section('page_title', 'Site Settings')

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    .st-hero {
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
      border-radius: 16px;
      padding: 22px 26px;
      color: #fff;
      box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
    }
    .st-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #e5c158; }
    .st-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 22px 24px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .st-card-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding-bottom: 14px;
      margin-bottom: 18px;
      border-bottom: 1px solid #f1f5f9;
    }
    .st-card-title { font-size: 15px; font-weight: 700; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 9px; }
    .st-card-icon {
      width: 30px; height: 30px; border-radius: 8px;
      background: rgba(201, 162, 39, 0.12); color: #b48a14;
      display: inline-flex; align-items: center; justify-content: center; font-size: 13px;
    }
    .st-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
    .st-tabs {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 6px;
      display: inline-flex;
      flex-wrap: wrap;
      gap: 6px;
      box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
    }
    .st-tabs .nav-link {
      color: #475569; font-weight: 600; font-size: 13px; border-radius: 10px;
      padding: 9px 18px; border: none; transition: all 0.15s ease;
    }
    .st-tabs .nav-link:hover { color: #0f172a; background: #f8fafc; }
    .st-tabs .nav-link.active {
      background: #0f172a; color: #ffffff; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16);
    }
    .st-tabs .nav-link.active i { color: #e5c158; }
    .st-preview {
      width: 100%; height: 100px; border-radius: 12px; border: 1px dashed #cbd5e1;
      background: linear-gradient(135deg, #0f172a, #1e293b);
      display: flex; align-items: center; justify-content: center;
      overflow: hidden; margin-bottom: 10px; padding: 12px; color: #94a3b8; font-size: 12px;
    }
    .st-preview img { max-width: 100%; max-height: 100%; object-fit: contain; display: block; }
    #stOfficeMap {
      height: 300px;
      border-radius: 12px;
      border: 1px solid #cbd5e1;
      z-index: 1;
    }
    .seo-rail-btn {
      width: 100%;
      text-align: left;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 11px 14px;
      border-radius: 11px;
      border: 1px solid transparent;
      background: transparent;
      color: #334155;
      font-size: 13px;
      font-weight: 600;
      transition: all 0.15s ease;
    }
    .seo-rail-btn:hover { background: #f8fafc; color: #0f172a; }
    .seo-rail-btn.active {
      background: #0f172a;
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14);
    }
    .seo-dot {
      width: 8px; height: 8px; border-radius: 50%;
      background: #cbd5e1; flex-shrink: 0;
    }
    .seo-dot.is-set { background: #22c55e; }
    .serp-box {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-left: 4px solid #c59b27;
      border-radius: 12px;
      padding: 16px 18px;
    }
    .cnt-pill {
      font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px;
      background: #f1f5f9; color: #64748b;
    }
    .cnt-pill.is-good { background: #dcfce7; color: #15803d; }
    .cnt-pill.is-warn { background: #fef3c7; color: #b45309; }
  </style>
@endpush

@section('content')
  <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Top Banner -->
    <div class="st-hero d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="st-eyebrow mb-1">Workspace Configuration</div>
        <h1 class="h4 fw-bold text-white mb-0">Site Settings, Contact Map &amp; SEO</h1>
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

    <!-- Segmented Tabs -->
    <div class="mb-4">
      <ul class="nav nav-pills st-tabs" id="settingsTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabBrand" type="button" role="tab">
            <i class="fa-solid fa-palette me-2"></i>Brand &amp; Logos
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tabContactBtn" data-bs-toggle="pill" data-bs-target="#tabContact" type="button" role="tab">
            <i class="fa-solid fa-map-location-dot me-2"></i>Contact, Map &amp; Socials
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabSeo" type="button" role="tab">
            <i class="fa-solid fa-magnifying-glass-chart me-2"></i>All Pages SEO
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabCrawlers" type="button" role="tab">
            <i class="fa-solid fa-sitemap me-2"></i>Sitemap, Robots &amp; LLMs
          </button>
        </li>
      </ul>
    </div>

    <div class="tab-content">
      <!-- TAB 1: BRAND & LOGOS -->
      <div class="tab-pane fade show active" id="tabBrand" role="tabpanel">
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="st-card">
              <div class="st-card-head">
                <h2 class="st-card-title"><span class="st-card-icon"><i class="fa-solid fa-building"></i></span> Site Identity &amp; Footer</h2>
              </div>
              <div class="row g-3">
                <div class="col-md-8">
                  <label class="st-label">Site / Company Name</label>
                  <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $settings->site_name ?? 'Ace Infra Private Limited') }}" />
                </div>
                <div class="col-md-4 d-flex align-items-end">
                  <div class="w-100 p-2 px-3 rounded-3 border bg-light d-flex align-items-center justify-content-between">
                    <label class="small fw-semibold mb-0" for="stPreloader">Page Preloader</label>
                    <div class="form-check form-switch m-0">
                      <input class="form-check-input" type="checkbox" id="stPreloader" name="preloader_active" value="1" @checked($settings->preloader_active ?? true) />
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <label class="st-label">Footer About Description</label>
                  <textarea name="footer_about" class="form-control" rows="3">{{ old('footer_about', $settings->footer_about ?? '') }}</textarea>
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
              <div class="st-card-head">
                <h2 class="st-card-title"><span class="st-card-icon"><i class="fa-regular fa-image"></i></span> Header Logo</h2>
              </div>
              <div class="st-preview" id="prev_headerLogo"></div>
              <input type="text" name="header_logo" id="stHeaderLogo" class="form-control form-control-sm mb-2" value="{{ old('header_logo', $settings->header_logo ?? 'assets/img/Ace-logo.webp') }}" oninput="syncLogo('stHeaderLogo','prev_headerLogo')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickImg('stHeaderLogo','prev_headerLogo')"><i class="fa-regular fa-folder-open me-1"></i> Select via File Manager</button>
            </div>

            <div class="st-card">
              <div class="st-card-head">
                <h2 class="st-card-title"><span class="st-card-icon"><i class="fa-regular fa-image"></i></span> Footer Logo</h2>
              </div>
              <div class="st-preview" id="prev_footerLogo"></div>
              <input type="text" name="footer_logo" id="stFooterLogo" class="form-control form-control-sm mb-2" value="{{ old('footer_logo', $settings->footer_logo ?? 'assets/img/Ace-logo.webp') }}" oninput="syncLogo('stFooterLogo','prev_footerLogo')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickImg('stFooterLogo','prev_footerLogo')"><i class="fa-regular fa-folder-open me-1"></i> Select via File Manager</button>
            </div>

            <div class="st-card">
              <div class="st-card-head">
                <h2 class="st-card-title"><span class="st-card-icon"><i class="fa-solid fa-icons"></i></span> Favicon</h2>
                <button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="clearLogo('stFavicon','prev_favicon')">Clear</button>
              </div>
              <div class="st-preview" style="height:72px;" id="prev_favicon"></div>
              <input type="text" name="favicon" id="stFavicon" class="form-control form-control-sm mb-2" value="{{ old('favicon', $settings->favicon ?? '') }}" oninput="syncLogo('stFavicon','prev_favicon')" />
              <button type="button" class="btn btn-sm btn-outline-dark w-100" onclick="pickImg('stFavicon','prev_favicon')"><i class="fa-regular fa-folder-open me-1"></i> Select via File Manager</button>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 2: CONTACT PAGE, MAP & SOCIALS -->
      <div class="tab-pane fade" id="tabContact" role="tabpanel">
        <div class="row g-4">
          <div class="col-lg-6 d-grid gap-4">
            <div class="st-card">
              <div class="st-card-head">
                <h2 class="st-card-title"><span class="st-card-icon"><i class="fa-solid fa-phone"></i></span> Direct Contact Channels</h2>
              </div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="st-label">Primary Phone</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings->phone ?? '+91 84469 15896') }}" />
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="st-label">WhatsApp Number</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fa-brands fa-whatsapp text-success"></i></span>
                    <input type="text" name="whatsapp" class="form-control" placeholder="918446915896" value="{{ old('whatsapp', $settings->whatsapp ?? '918446915896') }}" />
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="st-label">Official Email</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $settings->email ?? '') }}" />
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="st-label">NRI Desk Email</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fa-solid fa-globe"></i></span>
                    <input type="email" name="nri_email" class="form-control" value="{{ old('nri_email', $settings->nri_email ?? '') }}" />
                  </div>
                </div>
                <div class="col-12">
                  <label class="st-label">Office Address</label>
                  <input type="text" name="office_address" class="form-control form-control-sm" value="{{ old('office_address', $settings->office_address ?? '') }}" />
                </div>
                <div class="col-12">
                  <label class="st-label">Visiting Hours</label>
                  <input type="text" name="office_hours" class="form-control form-control-sm" value="{{ old('office_hours', $settings->office_hours ?? '') }}" />
                </div>
              </div>
            </div>

            <!-- Interactive Office Map Pin Picker -->
            <div class="st-card">
              <div class="st-card-head">
                <h2 class="st-card-title"><span class="st-card-icon"><i class="fa-solid fa-location-dot"></i></span> Office Map Pin</h2>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetOfficeNagpur()">Nagpur</button>
                  <a href="#" target="_blank" id="stGmapOpen" class="btn btn-sm btn-outline-primary">Google Maps &rarr;</a>
                </div>
              </div>
              <div class="row g-2 mb-2">
                <div class="col-md-6">
                  <label class="st-label">Latitude</label>
                  <input type="text" name="office_lat" id="stLat" class="form-control form-control-sm" value="{{ old('office_lat', $settings->office_lat ?? '21.114222') }}" oninput="syncOfficePin()" />
                </div>
                <div class="col-md-6">
                  <label class="st-label">Longitude</label>
                  <input type="text" name="office_lng" id="stLng" class="form-control form-control-sm" value="{{ old('office_lng', $settings->office_lng ?? '79.073417') }}" oninput="syncOfficePin()" />
                </div>
                <div class="col-md-6">
                  <div class="input-group input-group-sm">
                    <input type="text" id="stMapSearch" class="form-control" placeholder="Search place or area" onkeydown="if(event.key==='Enter'){event.preventDefault();searchOfficePlace();}" />
                    <button type="button" class="btn btn-dark" onclick="searchOfficePlace()">Find</button>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="input-group input-group-sm">
                    <input type="text" id="stPasteCoords" class="form-control" placeholder="Paste Google Maps link or lat, lng" />
                    <button type="button" class="btn btn-outline-dark" onclick="parseOfficeCoords()">Apply</button>
                  </div>
                </div>
              </div>
              <div class="small text-secondary mb-2">Click on the map or drag the marker to update the Contact page map pin.</div>
              <div id="stOfficeMap"></div>
            </div>
          </div>

          <div class="col-lg-6 d-grid gap-4">
            <div class="st-card">
              <div class="st-card-head">
                <h2 class="st-card-title"><span class="st-card-icon"><i class="fa-solid fa-align-left"></i></span> Contact Page Copy</h2>
              </div>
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
                  <textarea name="contact_intro" class="form-control form-control-sm" rows="3">{{ old('contact_intro', $settings->contact_intro ?? '') }}</textarea>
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
                  <textarea name="direct_intro" class="form-control form-control-sm" rows="3">{{ old('direct_intro', $settings->direct_intro ?? '') }}</textarea>
                </div>
              </div>
            </div>

            <div class="st-card">
              <div class="st-card-head">
                <h2 class="st-card-title"><span class="st-card-icon"><i class="fa-solid fa-share-nodes"></i></span> Social Media Profiles</h2>
              </div>
              <div class="row g-3">
                <div class="col-12">
                  <label class="st-label">Instagram URL</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fa-brands fa-instagram"></i></span>
                    <input type="text" name="instagram_url" class="form-control" placeholder="https://instagram.com/..." value="{{ old('instagram_url', $settings->instagram_url ?? '') }}" />
                  </div>
                </div>
                <div class="col-12">
                  <label class="st-label">LinkedIn URL</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fa-brands fa-linkedin-in"></i></span>
                    <input type="text" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/..." value="{{ old('linkedin_url', $settings->linkedin_url ?? '') }}" />
                  </div>
                </div>
                <div class="col-12">
                  <label class="st-label">YouTube URL</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fa-brands fa-youtube"></i></span>
                    <input type="text" name="youtube_url" class="form-control" placeholder="https://youtube.com/..." value="{{ old('youtube_url', $settings->youtube_url ?? '') }}" />
                  </div>
                </div>
                <div class="col-12">
                  <label class="st-label">Facebook URL</label>
                  <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fa-brands fa-facebook-f"></i></span>
                    <input type="text" name="facebook_url" class="form-control" placeholder="https://facebook.com/..." value="{{ old('facebook_url', $settings->facebook_url ?? '') }}" />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 3: ALL PAGES SEO (Vertical Page Rail + Advanced SEO Card) -->
      <div class="tab-pane fade" id="tabSeo" role="tabpanel">
        <div class="row g-4 align-items-start">
          <div class="col-lg-3">
            <div class="st-card p-3">
              <div class="small fw-bold text-uppercase text-secondary px-2 mb-2" style="font-size:10.5px;letter-spacing:0.08em;">Select Page</div>
              <div class="d-grid gap-1" id="seoPageSubTabs" role="tablist">
                @foreach ($seoPages as $key => $label)
                  @php $hasSeo = !empty(old("pages_seo.$key.meta_title", $settings->seoFor($key)['meta_title'] ?? '')); @endphp
                  <button class="seo-rail-btn {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#seoSub_{{ $key }}" type="button" role="tab" onclick="setActiveSeoTab(this)">
                    <span>{{ $label }}</span>
                    <span class="seo-dot {{ $hasSeo ? 'is-set' : '' }}" title="{{ $hasSeo ? 'Configured' : 'Using default' }}"></span>
                  </button>
                @endforeach
              </div>
            </div>
          </div>

          <div class="col-lg-9">
            <div class="tab-content">
              @foreach ($seoPages as $key => $label)
                @php
                  $seo = old("pages_seo.$key", $settings->seoFor($key));
                  $slugPath = $key === 'home' ? '' : ($key === 'nri' ? 'nri-corner' : $key);
                  $pageUrl = url('/' . $slugPath);
                  $robots = $seo['meta_robots'] ?? 'index, follow';
                @endphp
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="seoSub_{{ $key }}" role="tabpanel">
                  <div class="st-card">
                    <div class="st-card-head">
                      <h2 class="st-card-title">
                        <span class="st-card-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                        {{ $label }} — SEO &amp; Open Graph
                      </h2>
                      <span class="badge bg-light text-secondary border">/{{ $slugPath }}</span>
                    </div>

                    <!-- Live SERP Preview -->
                    <div class="serp-box mb-4">
                      <div class="text-uppercase text-secondary fw-bold mb-1" style="font-size:10px;letter-spacing:0.08em;">Google Search Preview</div>
                      <div class="text-success small mb-1">{{ $pageUrl }}</div>
                      <div class="fw-bold mb-1" style="color:#1a0dab;font-size:16px;" id="serpT_{{ $key }}">{{ !empty($seo['meta_title']) ? $seo['meta_title'] : ($label . ' — Ace Infra Private Limited') }}</div>
                      <div class="text-secondary small" id="serpD_{{ $key }}">{{ !empty($seo['meta_description']) ? $seo['meta_description'] : 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.' }}</div>
                    </div>

                    <div class="row g-3">
                      <div class="col-md-7">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <label class="st-label mb-0">Meta Title</label>
                          <span class="cnt-pill" id="cntT_{{ $key }}">0 / 60</span>
                        </div>
                        <input type="text" id="inpT_{{ $key }}" name="pages_seo[{{ $key }}][meta_title]" class="form-control form-control-sm" placeholder="Recommended 50–60 characters" value="{{ $seo['meta_title'] ?? '' }}" oninput="updatePageSerp('{{ $key }}', '{{ $label }}')" />
                      </div>
                      <div class="col-md-5">
                        <label class="st-label">Search Engine Indexing (Robots)</label>
                        <select name="pages_seo[{{ $key }}][meta_robots]" class="form-select form-select-sm">
                          <option value="index, follow" @selected($robots === 'index, follow')>index, follow (Recommended)</option>
                          <option value="noindex, follow" @selected($robots === 'noindex, follow')>noindex, follow</option>
                          <option value="index, nofollow" @selected($robots === 'index, nofollow')>index, nofollow</option>
                          <option value="noindex, nofollow" @selected($robots === 'noindex, nofollow')>noindex, nofollow</option>
                        </select>
                      </div>
                      <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <label class="st-label mb-0">Meta Description</label>
                          <span class="cnt-pill" id="cntD_{{ $key }}">0 / 160</span>
                        </div>
                        <textarea id="inpD_{{ $key }}" name="pages_seo[{{ $key }}][meta_description]" class="form-control form-control-sm" rows="2" placeholder="Recommended 140–160 characters summarizing this page" oninput="updatePageSerp('{{ $key }}', '{{ $label }}')">{{ $seo['meta_description'] ?? '' }}</textarea>
                      </div>
                      <div class="col-md-6">
                        <label class="st-label">Focus &amp; Meta Keywords</label>
                        <input type="text" name="pages_seo[{{ $key }}][meta_keywords]" class="form-control form-control-sm" placeholder="Comma-separated keywords" value="{{ $seo['meta_keywords'] ?? '' }}" />
                      </div>
                      <div class="col-md-6">
                        <label class="st-label">Canonical URL</label>
                        <input type="text" name="pages_seo[{{ $key }}][canonical_url]" class="form-control form-control-sm" placeholder="{{ $pageUrl }}" value="{{ $seo['canonical_url'] ?? '' }}" />
                      </div>
                      <div class="col-md-6">
                        <label class="st-label">Open Graph (Social) Title</label>
                        <input type="text" name="pages_seo[{{ $key }}][og_title]" class="form-control form-control-sm" placeholder="Defaults to Meta Title if blank" value="{{ $seo['og_title'] ?? '' }}" />
                      </div>
                      <div class="col-md-6">
                        <label class="st-label">Open Graph (Social) Description</label>
                        <input type="text" name="pages_seo[{{ $key }}][og_description]" class="form-control form-control-sm" placeholder="Defaults to Meta Description if blank" value="{{ $seo['og_description'] ?? '' }}" />
                      </div>
                      <div class="col-md-8">
                        <label class="st-label">Open Graph Image</label>
                        <div class="input-group input-group-sm">
                          <input type="text" id="seoOg_{{ $key }}" name="pages_seo[{{ $key }}][og_image]" class="form-control" placeholder="Select image via File Manager" value="{{ $seo['og_image'] ?? '' }}" />
                          <button type="button" class="btn btn-outline-dark" onclick="pickImg('seoOg_{{ $key }}')">File Manager</button>
                        </div>
                      </div>
                      <div class="col-12">
                        <label class="st-label">Custom JSON-LD Schema (Optional)</label>
                        <textarea name="pages_seo[{{ $key }}][schema_json]" class="form-control form-control-sm" rows="3" style="font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px;" placeholder='{"&#64;context":"https://schema.org","&#64;type":"WebPage",...}'>{{ $seo['schema_json'] ?? '' }}</textarea>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>

      <!-- TAB 4: SITEMAP, ROBOTS & LLMS -->
      <div class="tab-pane fade" id="tabCrawlers" role="tabpanel">
        <div class="st-card">
          <div class="st-card-head">
            <h2 class="st-card-title">
              <span class="st-card-icon"><i class="fa-solid fa-sitemap"></i></span>
              Crawler &amp; AI Indexing Files
            </h2>
          </div>

          <div class="row g-4">
            @php
              $crawlerMeta = [
                'sitemap' => ['label' => 'Sitemap XML', 'accept' => '.xml,text/xml,application/xml', 'icon' => 'fa-sitemap'],
                'robots' => ['label' => 'Robots TXT', 'accept' => '.txt,text/plain', 'icon' => 'fa-robot'],
                'llms' => ['label' => 'LLMs TXT', 'accept' => '.txt,.md,text/plain', 'icon' => 'fa-brain'],
              ];
            @endphp
            @foreach ($crawlerMeta as $cKey => $cMeta)
              @php $cInfo = $crawlerFiles[$cKey] ?? ['filename' => $cKey, 'exists' => false, 'size' => 0, 'updated_at' => null, 'url' => '#']; @endphp
              <div class="col-lg-4">
                <div class="border rounded-4 p-4 h-100 bg-light-subtle" style="background:#fafbfc;">
                  <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                      <span class="st-card-icon"><i class="fa-solid {{ $cMeta['icon'] }}"></i></span>
                      <div>
                        <div class="fw-bold text-dark">{{ $cMeta['label'] }}</div>
                        <div class="small text-muted">/{{ $cInfo['filename'] }}</div>
                      </div>
                    </div>
                    @if ($cInfo['exists'])
                      <span class="badge text-bg-success">Uploaded</span>
                    @else
                      <span class="badge bg-light text-dark border">Not Set</span>
                    @endif
                  </div>

                  @if ($cInfo['exists'])
                    <div class="p-3 rounded-3 bg-white border mb-3 small">
                      <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Size</span>
                        <span class="fw-semibold">{{ number_format($cInfo['size'] / 1024, 2) }} KB</span>
                      </div>
                      <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Updated</span>
                        <span class="fw-semibold">{{ $cInfo['updated_at'] }}</span>
                      </div>
                      <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                        <a href="{{ $cInfo['url'] }}" target="_blank" class="btn btn-sm btn-outline-dark">
                          <i class="fa-solid fa-arrow-up-right-from-square"></i> View File
                        </a>
                        <label class="form-check form-check-inline mb-0 small text-danger fw-semibold" style="cursor:pointer;">
                          <input type="checkbox" name="remove_{{ $cKey }}" value="1" class="form-check-input">
                          Delete
                        </label>
                      </div>
                    </div>
                  @endif

                  <label class="form-label">Upload New {{ $cInfo['filename'] }}</label>
                  <input type="file" name="{{ $cKey }}_file" accept="{{ $cMeta['accept'] }}" class="form-control form-control-sm">
                </div>
              </div>
            @endforeach
          </div>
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
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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

  var stMap, stMarker;
  (function initOfficeMap() {
    var lat = parseFloat(document.getElementById('stLat').value) || 21.114222;
    var lng = parseFloat(document.getElementById('stLng').value) || 79.073417;
    stMap = L.map('stOfficeMap').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap'
    }).addTo(stMap);

    stMarker = L.marker([lat, lng], { draggable: true }).addTo(stMap);
    stMarker.on('dragend', function () {
      var pos = stMarker.getLatLng();
      setOfficeCoords(pos.lat, pos.lng, false);
    });
    stMap.on('click', function (e) {
      setOfficeCoords(e.latlng.lat, e.latlng.lng, false);
    });
    updateOfficeGmap(lat, lng);

    var tabBtn = document.getElementById('tabContactBtn');
    if (tabBtn) {
      tabBtn.addEventListener('shown.bs.tab', function () {
        setTimeout(function () { stMap.invalidateSize(); }, 100);
      });
    }
  })();

  function setOfficeCoords(lat, lng, recenter) {
    lat = Number(lat); lng = Number(lng);
    if (isNaN(lat) || isNaN(lng)) return;
    document.getElementById('stLat').value = lat.toFixed(6);
    document.getElementById('stLng').value = lng.toFixed(6);
    stMarker.setLatLng([lat, lng]);
    if (recenter) stMap.setView([lat, lng], 16);
    updateOfficeGmap(lat, lng);
  }

  function syncOfficePin() {
    var lat = parseFloat(document.getElementById('stLat').value);
    var lng = parseFloat(document.getElementById('stLng').value);
    if (!isNaN(lat) && !isNaN(lng)) {
      stMarker.setLatLng([lat, lng]);
      stMap.panTo([lat, lng]);
      updateOfficeGmap(lat, lng);
    }
  }

  function updateOfficeGmap(lat, lng) {
    var btn = document.getElementById('stGmapOpen');
    if (btn) btn.href = 'https://www.google.com/maps?q=' + lat + ',' + lng;
  }

  function resetOfficeNagpur() {
    setOfficeCoords(21.114222, 79.073417, true);
  }

  function parseOfficeCoords() {
    var txt = (document.getElementById('stPasteCoords').value || '').trim();
    if (!txt) return;
    var m = txt.match(/@(-?\d+\.\d+),\s*(-?\d+\.\d+)/) || txt.match(/(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/);
    if (m) setOfficeCoords(parseFloat(m[1]), parseFloat(m[2]), true);
    else alert('Could not find latitude, longitude in pasted text.');
  }

  function searchOfficePlace() {
    var q = (document.getElementById('stMapSearch').value || '').trim();
    if (!q) return;
    fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(q))
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res && res.length) setOfficeCoords(parseFloat(res[0].lat), parseFloat(res[0].lon), true);
        else alert('Location not found.');
      })
      .catch(function () { alert('Place search unavailable offline.'); });
  }

  function setActiveSeoTab(btn) {
    document.querySelectorAll('#seoPageSubTabs .seo-rail-btn').forEach(function (b) {
      b.classList.remove('active');
    });
    btn.classList.add('active');
  }

  function updateCntClass(el, len, minGood, maxGood) {
    el.classList.remove('is-good', 'is-warn');
    if (len >= minGood && len <= maxGood) el.classList.add('is-good');
    else if (len > maxGood) el.classList.add('is-warn');
  }

  function updatePageSerp(key, label) {
    var mt = (document.getElementById('inpT_' + key).value || '').trim();
    var md = (document.getElementById('inpD_' + key).value || '').trim();
    var cntT = document.getElementById('cntT_' + key);
    var cntD = document.getElementById('cntD_' + key);
    cntT.textContent = mt.length + ' / 60';
    cntD.textContent = md.length + ' / 160';
    updateCntClass(cntT, mt.length, 40, 60);
    updateCntClass(cntD, md.length, 120, 160);
    document.getElementById('serpT_' + key).textContent = mt || (label + ' — Ace Infra Private Limited');
    document.getElementById('serpD_' + key).textContent = md || 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.';
  }

  syncLogo('stHeaderLogo', 'prev_headerLogo');
  syncLogo('stFooterLogo', 'prev_footerLogo');
  syncLogo('stFavicon', 'prev_favicon');
  @foreach ($seoPages as $key => $label)
    updatePageSerp('{{ $key }}', '{{ $label }}');
  @endforeach
</script>
@endpush
