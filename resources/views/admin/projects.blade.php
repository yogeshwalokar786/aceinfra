@extends('admin.layout')

@section('title', 'Projects')
@section('page_title', 'Projects & Layouts')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Plotted Layouts &amp; Projects</h1>
      <p class="text-secondary small mb-0">Manage projects and all single-page sections (plots, amenities, growth highlights, connectivity, gallery, map &amp; brochure).</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="adv-btn-gold text-decoration-none">
      <i class="fa-solid fa-plus"></i> Add Project
    </a>
  </div>

  @if (session('success'))
    <div class="alert alert-success py-2 px-3 small mb-4">
      <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
    </div>
  @endif

  <div class="adv-panel">
    <div class="table-responsive">
      <table class="adv-table">
        <thead>
          <tr>
            <th>Image</th>
            <th>Project</th>
            <th>Location &amp; Scale</th>
            <th>Price &amp; Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($projects as $p)
            <tr>
              <td>
                <img src="{{ asset(str_replace('.jpg', '.webp', $p->image)) }}" alt="{{ $p->name }}" style="width:84px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;" />
              </td>
              <td>
                <div class="fw-bold">{{ $p->name }}</div>
                <span class="badge bg-light text-dark border text-uppercase" style="font-size:10px;">{{ $p->category }}</span>
              </td>
              <td>
                <div class="small fw-semibold">{{ $p->location }}</div>
                <div class="small text-secondary">{{ $p->acres }} &middot; {{ $p->sizes }}</div>
              </td>
              <td>
                <div class="fw-bold text-dark">{{ $p->price }}</div>
                <span class="badge bg-warning text-dark">{{ $p->status }}</span>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <a href="{{ route('project.details', $p->slug) }}" target="_blank" class="adv-btn-ghost px-2 py-1" title="View Live">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                  </a>
                  <a href="{{ route('admin.projects.edit', $p->id) }}" class="adv-btn-ghost px-2 py-1 text-decoration-none">
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </a>
                  <form method="POST" action="{{ route('admin.projects.destroy', $p->id) }}" onsubmit="return confirm('Delete this project?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger"><i class="fa-regular fa-trash-can"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-secondary py-5">No projects added yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
