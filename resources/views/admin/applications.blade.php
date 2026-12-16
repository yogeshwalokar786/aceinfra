@extends('admin.layout')

@section('title', 'Job Applications')
@section('page_title', 'Job Applications')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Candidate Applications</h1>
      <p class="text-secondary small mb-0">Review submitted applications, download resumes, and update candidate status.</p>
    </div>
    <a href="{{ route('admin.careers.index') }}" class="adv-btn-ghost">
      <i class="fa-solid fa-briefcase"></i> Manage Job Postings
    </a>
  </div>

  @if (session('success'))
    <div class="alert alert-success py-2 px-3 small mb-4">
      <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
    </div>
  @endif

  <div class="adv-panel">
    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between" style="border-color:#e2e8f0!important;">
      <span class="fw-bold small text-uppercase text-secondary" style="letter-spacing:0.06em;">Received Applications ({{ $applications->count() }})</span>
    </div>
    <div class="table-responsive">
      <table class="adv-table">
        <thead>
          <tr>
            <th>Candidate</th>
            <th>Applied Role</th>
            <th>Contact</th>
            <th>Exp / Resume</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($applications as $app)
            <tr>
              <td>
                <div class="fw-bold">{{ $app->full_name }}</div>
                @if ($app->note)
                  <div class="text-secondary small text-truncate" style="max-width:240px;" title="{{ $app->note }}">{{ $app->note }}</div>
                @endif
              </td>
              <td><span class="fw-semibold">{{ $app->role_title }}</span></td>
              <td>
                <div><a href="tel:{{ $app->phone }}" class="text-decoration-none text-dark">{{ $app->phone }}</a></div>
                <div class="small text-secondary">{{ $app->email }}</div>
              </td>
              <td>
                <div class="small mb-1">{{ $app->experience ?: '—' }}</div>
                @if ($app->resume_path)
                  <a href="{{ asset($app->resume_path) }}" target="_blank" rel="noopener noreferrer" class="badge bg-warning text-dark text-decoration-none">
                    <i class="fa-solid fa-file-arrow-down me-1"></i> Resume
                  </a>
                @endif
              </td>
              <td>
                <form method="POST" action="{{ route('admin.applications.status', $app->id) }}" class="m-0">
                  @csrf
                  @method('PUT')
                  <select name="status" onchange="this.form.submit()" class="form-select form-select-sm" style="min-width:125px;">
                    @foreach (['new' => 'New', 'reviewed' => 'Reviewed', 'shortlisted' => 'Shortlisted', 'rejected' => 'Rejected'] as $val => $lbl)
                      <option value="{{ $val }}" {{ $app->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                  </select>
                </form>
              </td>
              <td class="text-end">
                <form method="POST" action="{{ route('admin.applications.destroy', $app->id) }}" onsubmit="return confirm('Delete this application?');" class="m-0">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger"><i class="fa-regular fa-trash-can"></i></button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-secondary py-5">No candidate applications received yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
