@extends('admin.layout')

@section('title', 'Analytics, Tags & Pixels')
@section('page_title', 'Marketing & Tracking')

@push('styles')
  <style>
    .tk-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; color: #c59b27; }
    .tk-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03); }
    .tk-item { border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; background: #fafbfc; }
    .tk-badge {
      display: inline-flex; align-items: center; justify-content: center;
      min-width: 44px; height: 28px; padding: 0 8px; border-radius: 7px;
      background: #0f172a; color: #e5c158; font-size: 11px; font-weight: 800; letter-spacing: 0.05em;
    }
    .tk-help { font-size: 11.5px; color: #64748b; margin-top: 6px; }
    .tk-code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12.5px; }
  </style>
@endpush

@section('content')
  <form method="POST" action="{{ route('admin.tracking.update') }}">
    @csrf
    @method('PUT')

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="tk-eyebrow mb-1">Marketing &amp; Tracking</div>
        <h1 class="h4 fw-bold mb-0">Analytics, Tags &amp; Pixels</h1>
      </div>
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> Save All Changes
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

    <!-- Master Switch -->
    <div class="tk-card mb-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
          <h2 class="h6 fw-bold mb-1">Frontend Tracking &amp; Pixels</h2>
          <p class="text-secondary small mb-0">Master switch to enable or pause all analytics scripts &amp; pixels on the live website.</p>
        </div>
        <div class="form-check form-switch m-0">
          <input class="form-check-input" type="checkbox" id="tkMaster" name="is_enabled" value="1" @checked($tracking->is_enabled ?? true) style="width:2.6em;height:1.35em;" />
          <label class="form-check-label fw-bold small ms-2" for="tkMaster">Active</label>
        </div>
      </div>
    </div>

    <!-- 1. Analytics & Ad Pixels -->
    <div class="tk-card mb-4">
      <div class="mb-3">
        <h2 class="h6 fw-bold mb-1">Analytics &amp; Ad Pixels</h2>
        <p class="text-secondary small mb-0">Toggle each integration Active or Inactive independently without losing your saved IDs.</p>
      </div>

      <div class="row g-3">
        <!-- GTM -->
        <div class="col-lg-6">
          <div class="tk-item h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="tk-badge">GTM</span>
                <div>
                  <div class="fw-bold small">Google Tag Manager</div>
                  <div class="text-secondary" style="font-size:11.5px;">Central container for tags &amp; triggers</div>
                </div>
              </div>
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="gtmActive" name="gtm_active" value="1" @checked($tracking->gtm_active) />
                <label class="form-check-label small fw-semibold" for="gtmActive">Active</label>
              </div>
            </div>
            <input type="text" name="gtm_id" class="form-control form-control-sm tk-code" placeholder="GTM-XXXXXXX" value="{{ old('gtm_id', $tracking->gtm_id) }}" />
            <div class="tk-help">Injects GTM <code>&lt;script&gt;</code> in <code>&lt;head&gt;</code> and <code>&lt;noscript&gt;</code> in <code>&lt;body&gt;</code>.</div>
          </div>
        </div>

        <!-- GA4 -->
        <div class="col-lg-6">
          <div class="tk-item h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="tk-badge">GA4</span>
                <div>
                  <div class="fw-bold small">Google Analytics 4</div>
                  <div class="text-secondary" style="font-size:11.5px;">Traffic, user behavior &amp; events</div>
                </div>
              </div>
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="ga4Active" name="ga4_active" value="1" @checked($tracking->ga4_active) />
                <label class="form-check-label small fw-semibold" for="ga4Active">Active</label>
              </div>
            </div>
            <input type="text" name="ga4_id" class="form-control form-control-sm tk-code" placeholder="G-XXXXXXXXXX" value="{{ old('ga4_id', $tracking->ga4_id) }}" />
            <div class="tk-help">Loads <code>gtag.js</code> and tracks page views automatically.</div>
          </div>
        </div>

        <!-- Google Ads -->
        <div class="col-lg-6">
          <div class="tk-item h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="tk-badge">ADS</span>
                <div>
                  <div class="fw-bold small">Google Ads Tag</div>
                  <div class="text-secondary" style="font-size:11.5px;">Remarketing &amp; ad conversion tracking</div>
                </div>
              </div>
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="adsActive" name="ads_active" value="1" @checked($tracking->ads_active) />
                <label class="form-check-label small fw-semibold" for="adsActive">Active</label>
              </div>
            </div>
            <input type="text" name="ads_id" class="form-control form-control-sm tk-code" placeholder="AW-XXXXXXXXX" value="{{ old('ads_id', $tracking->ads_id) }}" />
            <div class="tk-help">Hooks your Google Ads ID into <code>gtag.js</code>.</div>
          </div>
        </div>

        <!-- Microsoft Clarity -->
        <div class="col-lg-6">
          <div class="tk-item h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="tk-badge">CLR</span>
                <div>
                  <div class="fw-bold small">Microsoft Clarity</div>
                  <div class="text-secondary" style="font-size:11.5px;">Heatmaps &amp; session recordings</div>
                </div>
              </div>
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="clarityActive" name="clarity_active" value="1" @checked($tracking->clarity_active) />
                <label class="form-check-label small fw-semibold" for="clarityActive">Active</label>
              </div>
            </div>
            <input type="text" name="clarity_id" class="form-control form-control-sm tk-code" placeholder="e.g. k8x9yz12ab" value="{{ old('clarity_id', $tracking->clarity_id) }}" />
            <div class="tk-help">Project ID from clarity.microsoft.com.</div>
          </div>
        </div>

        <!-- Meta Pixel -->
        <div class="col-12">
          <div class="tk-item">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="tk-badge">FB</span>
                <div>
                  <div class="fw-bold small">Meta (Facebook) Pixel</div>
                  <div class="text-secondary" style="font-size:11.5px;">Instagram &amp; Facebook ad attribution</div>
                </div>
              </div>
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="fbActive" name="fb_active" value="1" @checked($tracking->fb_active) />
                <label class="form-check-label small fw-semibold" for="fbActive">Active</label>
              </div>
            </div>
            <input type="text" name="fb_id" class="form-control form-control-sm tk-code" placeholder="e.g. 123456789012345" value="{{ old('fb_id', $tracking->fb_id) }}" />
            <div class="tk-help">Numeric Pixel ID from Meta Events Manager (fires PageView).</div>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. Search Engine & Domain Verification -->
    <div class="tk-card mb-4">
      <div class="mb-3">
        <h2 class="h6 fw-bold mb-1">Search Engine &amp; Domain Verification</h2>
        <p class="text-secondary small mb-0">Meta verification tags added cleanly to <code>&lt;head&gt;</code> for Search Console, Bing, and Meta Business.</p>
      </div>

      <div class="row g-3">
        <!-- GSC -->
        <div class="col-lg-4">
          <div class="tk-item h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="tk-badge">GSC</span>
                <div>
                  <div class="fw-bold small">Google Search Console</div>
                  <div class="text-secondary" style="font-size:11px;">google-site-verification</div>
                </div>
              </div>
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="gscActive" name="gsc_active" value="1" @checked($tracking->gsc_active) />
                <label class="form-check-label small fw-semibold" for="gscActive">Active</label>
              </div>
            </div>
            <input type="text" name="gsc_code" class="form-control form-control-sm tk-code" placeholder="Paste verification content string" value="{{ old('gsc_code', $tracking->gsc_code) }}" />
            <div class="tk-help">Renders <code>&lt;meta name="google-site-verification" content="..."&gt;</code>.</div>
          </div>
        </div>

        <!-- Bing -->
        <div class="col-lg-4">
          <div class="tk-item h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="tk-badge">BNG</span>
                <div>
                  <div class="fw-bold small">Bing Webmaster Tools</div>
                  <div class="text-secondary" style="font-size:11px;">msvalidate.01</div>
                </div>
              </div>
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="bingActive" name="bing_active" value="1" @checked($tracking->bing_active) />
                <label class="form-check-label small fw-semibold" for="bingActive">Active</label>
              </div>
            </div>
            <input type="text" name="bing_code" class="form-control form-control-sm tk-code" placeholder="Paste verification content string" value="{{ old('bing_code', $tracking->bing_code) }}" />
            <div class="tk-help">Renders <code>&lt;meta name="msvalidate.01" content="..."&gt;</code>.</div>
          </div>
        </div>

        <!-- Meta Domain Verification -->
        <div class="col-lg-4">
          <div class="tk-item h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="tk-badge">DOM</span>
                <div>
                  <div class="fw-bold small">Meta Domain Verification</div>
                  <div class="text-secondary" style="font-size:11px;">facebook-domain-verification</div>
                </div>
              </div>
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="fbDomActive" name="fb_domain_active" value="1" @checked($tracking->fb_domain_active) />
                <label class="form-check-label small fw-semibold" for="fbDomActive">Active</label>
              </div>
            </div>
            <input type="text" name="fb_domain_code" class="form-control form-control-sm tk-code" placeholder="Paste verification content string" value="{{ old('fb_domain_code', $tracking->fb_domain_code) }}" />
            <div class="tk-help">Renders <code>&lt;meta name="facebook-domain-verification" content="..."&gt;</code>.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. Custom Scripts & Third-Party Snippets -->
    <div class="tk-card mb-4">
      <div class="mb-3">
        <h2 class="h6 fw-bold mb-1">Custom Scripts &amp; Third-Party Snippets</h2>
        <p class="text-secondary small mb-0">Paste raw HTML/JS snippets (LinkedIn, Hotjar, chat widgets, custom schema) and toggle each slot independently.</p>
      </div>

      <div class="d-grid gap-3">
        <!-- HEAD -->
        <div class="tk-item">
          <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <div class="d-flex align-items-center gap-2">
              <span class="tk-badge">HEAD</span>
              <div>
                <div class="fw-bold small">Custom &lt;head&gt; Scripts</div>
                <div class="text-secondary" style="font-size:11.5px;">Injected before &lt;/head&gt; (LinkedIn Insight, Hotjar, Schema JSON-LD)</div>
              </div>
            </div>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" id="headActive" name="head_active" value="1" @checked($tracking->head_active) />
              <label class="form-check-label small fw-semibold" for="headActive">Active</label>
            </div>
          </div>
          <textarea name="head_scripts" class="form-control form-control-sm tk-code" rows="3" placeholder="<!-- Paste <script>, <meta>, or JSON-LD tags for <head> -->">{{ old('head_scripts', $tracking->head_scripts) }}</textarea>
        </div>

        <!-- TOP -->
        <div class="tk-item">
          <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <div class="d-flex align-items-center gap-2">
              <span class="tk-badge">TOP</span>
              <div>
                <div class="fw-bold small">Custom &lt;body&gt; Top Scripts</div>
                <div class="text-secondary" style="font-size:11.5px;">Injected immediately after &lt;body&gt; opens</div>
              </div>
            </div>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" id="bodyTopActive" name="body_top_active" value="1" @checked($tracking->body_top_active) />
              <label class="form-check-label small fw-semibold" for="bodyTopActive">Active</label>
            </div>
          </div>
          <textarea name="body_top_scripts" class="form-control form-control-sm tk-code" rows="3" placeholder="<!-- Paste <noscript> or top-of-body tags -->">{{ old('body_top_scripts', $tracking->body_top_scripts) }}</textarea>
        </div>

        <!-- END -->
        <div class="tk-item">
          <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <div class="d-flex align-items-center gap-2">
              <span class="tk-badge">END</span>
              <div>
                <div class="fw-bold small">Custom &lt;body&gt; Footer Scripts</div>
                <div class="text-secondary" style="font-size:11.5px;">Injected right before &lt;/body&gt; (Chat widgets, custom event listeners)</div>
              </div>
            </div>
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" id="bodyEndActive" name="body_end_active" value="1" @checked($tracking->body_end_active) />
              <label class="form-check-label small fw-semibold" for="bodyEndActive">Active</label>
            </div>
          </div>
          <textarea name="body_end_scripts" class="form-control form-control-sm tk-code" rows="3" placeholder="<!-- Paste footer scripts or chat widgets before </body> -->">{{ old('body_end_scripts', $tracking->body_end_scripts) }}</textarea>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end">
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> Save All Changes
      </button>
    </div>
  </form>
@endsection
