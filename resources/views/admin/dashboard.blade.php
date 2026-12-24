@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
  <style>
    .dash-kpi {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 20px;
      transition: all 0.2s ease;
      text-decoration: none;
      display: block;
      color: inherit;
    }
    .dash-kpi:hover {
      border-color: #c9a227;
      box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
      transform: translateY(-2px);
      color: inherit;
    }
    .dash-kpi-icon {
      width: 42px;
      height: 42px;
      border-radius: 11px;
      background: #0f172a;
      color: #e5c158;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
    }
    .dash-kpi-num {
      font-size: 28px;
      font-weight: 800;
      color: #0f172a;
      line-height: 1.1;
      letter-spacing: -0.02em;
    }
    .dash-shortcut {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 14px;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      background: #f8fafc;
      color: #0f172a;
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      transition: all 0.15s ease;
    }
    .dash-shortcut:hover {
      background: #ffffff;
      border-color: #c9a227;
      color: #0f172a;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    }
    .dash-shortcut i.sc-ico {
      width: 30px;
      height: 30px;
      border-radius: 8px;
      background: rgba(201, 162, 39, 0.14);
      color: #9a7412;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      flex-shrink: 0;
    }
  </style>
@endpush

@section('content')
  <!-- Welcome Hero -->
  <div class="adv-hero d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <div class="adv-eyebrow mb-1">ACE Infra CMS Workspace</div>
      <h1 class="h4 fw-bold text-white mb-1">Welcome back, {{ session('admin_name', 'Admin') }}</h1>
      <p class="small mb-0" style="color:#94a3b8;">Manage projects, job applications, media press, landing pages, and site settings from one place.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('home') }}" target="_blank" class="adv-btn-ghost text-decoration-none" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.16);">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Site
      </a>
      <a href="{{ route('admin.projects.create') }}" class="adv-btn-gold text-decoration-none">
        <i class="fa-solid fa-plus"></i> Add Project
      </a>
    </div>
  </div>

  <!-- KPI Row -->
  <div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
      <a href="{{ route('admin.projects.index') }}" class="dash-kpi h-100">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="dash-kpi-icon"><i class="fa-solid fa-building"></i></span>
          <span class="badge bg-light text-dark border">{{ $stats['projects_ongoing'] ?? 0 }} Ongoing</span>
        </div>
        <div class="dash-kpi-num mb-1">{{ $stats['projects_total'] ?? 0 }}</div>
        <div class="small fw-semibold text-muted">Total Projects</div>
      </a>
    </div>

    <div class="col-xl-3 col-sm-6">
      <a href="{{ route('admin.applications.index') }}" class="dash-kpi h-100">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="dash-kpi-icon"><i class="fa-solid fa-user-tie"></i></span>
          <span class="badge text-bg-warning">{{ $stats['applications_new'] ?? 0 }} New</span>
        </div>
        <div class="dash-kpi-num mb-1">{{ $stats['applications_total'] ?? 0 }}</div>
        <div class="small fw-semibold text-muted">Job Applications</div>
      </a>
    </div>

    <div class="col-xl-3 col-sm-6">
      <a href="{{ route('admin.careers.index') }}" class="dash-kpi h-100">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="dash-kpi-icon"><i class="fa-solid fa-briefcase"></i></span>
          <span class="badge bg-light text-dark border">{{ $stats['careers_total'] ?? 0 }} Total</span>
        </div>
        <div class="dash-kpi-num mb-1">{{ $stats['careers_active'] ?? 0 }}</div>
        <div class="small fw-semibold text-muted">Active Job Openings</div>
      </a>
    </div>

    <div class="col-xl-3 col-sm-6">
      <a href="{{ route('admin.media.index') }}" class="dash-kpi h-100">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="dash-kpi-icon"><i class="fa-solid fa-newspaper"></i></span>
          <span class="badge bg-light text-dark border">{{ $stats['team_total'] ?? 0 }} Team</span>
        </div>
        <div class="dash-kpi-num mb-1">{{ $stats['media_total'] ?? 0 }}</div>
        <div class="small fw-semibold text-muted">Media &amp; Press Items</div>
      </a>
    </div>
  </div>

  <!-- Main Workspace -->
  <div class="row g-4">
    <!-- Left Column: Recent Projects & Applications -->
    <div class="col-lg-8">
      <div class="adv-card mb-4">
        <div class="adv-card-head">
          <div class="d-flex align-items-center gap-3">
            <div class="adv-card-icon"><i class="fa-solid fa-layer-group"></i></div>
            <div>
              <h2 class="h6 fw-bold mb-0">Recent Projects</h2>
              <div class="small text-muted">Latest updated layouts &amp; developments</div>
            </div>
          </div>
          <a href="{{ route('admin.projects.index') }}" class="adv-btn-ghost text-decoration-none">View All</a>
        </div>

        @if ($recentProjects->isEmpty())
          <div class="text-center py-4 text-muted small">
            No projects found yet. <a href="{{ route('admin.projects.create') }}" class="fw-semibold">Create your first project</a>.
          </div>
        @else
          <div class="table-responsive">
            <table class="table align-middle mb-0 small">
              <thead class="table-light">
                <tr>
                  <th>Project</th>
                  <th>Category / Status</th>
                  <th>Location</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($recentProjects as $proj)
                  <tr>
                    <td class="fw-bold text-dark">{{ $proj->name }}</td>
                    <td>
                      <span class="badge bg-light text-dark border">{{ $proj->category ?: 'Project' }}</span>
                      @if ($proj->status)
                        <span class="badge text-bg-dark ms-1">{{ $proj->status }}</span>
                      @endif
                    </td>
                    <td class="text-muted">{{ $proj->location ?: '—' }}</td>
                    <td class="text-end">
                      <a href="{{ route('project.details', $proj->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="View Live">
                        <i class="fa-solid fa-eye"></i>
                      </a>
                      <a href="{{ route('admin.projects.edit', $proj->id) }}" class="btn btn-sm btn-outline-dark py-1 px-2 ms-1" title="Edit">
                        <i class="fa-solid fa-pen"></i>
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>

      <div class="adv-card">
        <div class="adv-card-head">
          <div class="d-flex align-items-center gap-3">
            <div class="adv-card-icon"><i class="fa-solid fa-inbox"></i></div>
            <div>
              <h2 class="h6 fw-bold mb-0">Recent Job Applications</h2>
              <div class="small text-muted">Latest candidate submissions from Careers page</div>
            </div>
          </div>
          <a href="{{ route('admin.applications.index') }}" class="adv-btn-ghost text-decoration-none">Manage All</a>
        </div>

        @if ($recentApplications->isEmpty())
          <div class="text-center py-4 text-muted small">
            No job applications received yet.
          </div>
        @else
          <div class="table-responsive">
            <table class="table align-middle mb-0 small">
              <thead class="table-light">
                <tr>
                  <th>Candidate</th>
                  <th>Role Applied</th>
                  <th>Contact</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($recentApplications as $app)
                  <tr>
                    <td class="fw-bold text-dark">{{ $app->full_name }}</td>
                    <td>{{ $app->role_title ?: '—' }}</td>
                    <td class="text-muted">{{ $app->phone ?: $app->email }}</td>
                    <td>
                      <span class="badge bg-light text-dark border text-capitalize">{{ $app->status ?: 'new' }}</span>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

    <!-- Right Column: Quick Shortcuts & Status -->
    <div class="col-lg-4">
      <div class="adv-card mb-4">
        <div class="adv-card-head">
          <div class="d-flex align-items-center gap-3">
            <div class="adv-card-icon"><i class="fa-solid fa-bolt"></i></div>
            <div>
              <h2 class="h6 fw-bold mb-0">Quick Shortcuts</h2>
              <div class="small text-muted">Jump directly to any page editor</div>
            </div>
          </div>
        </div>

        <div class="d-grid gap-2">
          <a href="{{ route('admin.home.index') }}" class="dash-shortcut">
            <i class="fa-solid fa-house sc-ico"></i>
            <span class="flex-fill">Home Page Sections</span>
            <i class="fa-solid fa-chevron-right text-muted small"></i>
          </a>
          <a href="{{ route('admin.acee.index') }}" class="dash-shortcut">
            <i class="fa-solid fa-mobile-screen-button sc-ico"></i>
            <span class="flex-fill">ACEE Inclusive App Page</span>
            <i class="fa-solid fa-chevron-right text-muted small"></i>
          </a>
          <a href="{{ route('admin.nri.index') }}" class="dash-shortcut">
            <i class="fa-solid fa-earth-americas sc-ico"></i>
            <span class="flex-fill">NRI Corner Page</span>
            <i class="fa-solid fa-chevron-right text-muted small"></i>
          </a>
          <a href="{{ route('admin.about.index') }}" class="dash-shortcut">
            <i class="fa-solid fa-circle-info sc-ico"></i>
            <span class="flex-fill">About Page &amp; Story</span>
            <i class="fa-solid fa-chevron-right text-muted small"></i>
          </a>
          <a href="{{ route('admin.team.index') }}" class="dash-shortcut">
            <i class="fa-solid fa-users sc-ico"></i>
            <span class="flex-fill">Leadership &amp; Team</span>
            <i class="fa-solid fa-chevron-right text-muted small"></i>
          </a>
          <a href="{{ route('admin.files.index') }}" class="dash-shortcut">
            <i class="fa-solid fa-folder-open sc-ico"></i>
            <span class="flex-fill">File Manager</span>
            <i class="fa-solid fa-chevron-right text-muted small"></i>
          </a>
          <a href="{{ route('admin.settings.index') }}" class="dash-shortcut">
            <i class="fa-solid fa-gear sc-ico"></i>
            <span class="flex-fill">Site Settings &amp; SEO</span>
            <i class="fa-solid fa-chevron-right text-muted small"></i>
          </a>
        </div>
      </div>

      <div class="adv-card">
        <div class="adv-card-head">
          <div class="d-flex align-items-center gap-3">
            <div class="adv-card-icon"><i class="fa-solid fa-sliders"></i></div>
            <div>
              <h2 class="h6 fw-bold mb-0">Site Modules Status</h2>
              <div class="small text-muted">Active content &amp; tracking overview</div>
            </div>
          </div>
        </div>

        <div class="d-grid gap-2 small">
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted">Active Hero Slides</span>
            <a href="{{ route('admin.hero.index') }}" class="fw-bold text-dark text-decoration-none">{{ $stats['hero_active'] ?? 0 }}</a>
          </div>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted">Active Testimonials</span>
            <a href="{{ route('admin.testimonials.index') }}" class="fw-bold text-dark text-decoration-none">{{ $stats['testimonials_total'] ?? 0 }}</a>
          </div>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted">Brand &amp; Bank Logos</span>
            <a href="{{ route('admin.brands.index') }}" class="fw-bold text-dark text-decoration-none">{{ $stats['brands_total'] ?? 0 }}</a>
          </div>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <span class="text-muted">Policy Pages</span>
            <a href="{{ route('admin.policies.index') }}" class="fw-bold text-dark text-decoration-none">{{ $stats['policies_total'] ?? 0 }}</a>
          </div>
          <div class="d-flex justify-content-between align-items-center pt-2">
            <span class="text-muted">Tracking &amp; Pixels</span>
            <a href="{{ route('admin.tracking.index') }}" class="text-decoration-none">
              @if ($trackingEnabled)
                <span class="badge text-bg-success">Active</span>
              @else
                <span class="badge bg-light text-dark border">Paused</span>
              @endif
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
