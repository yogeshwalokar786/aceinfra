@extends('admin.layout')

@section('title', 'Team Members')
@section('page_title', 'Leadership & Team')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Leadership &amp; Core Team</h1>
      <p class="text-secondary small mb-0">Manage team members, roles, education qualifications, and photos shown on the About page.</p>
    </div>
    <a href="{{ route('admin.team.create') }}" class="adv-btn-gold text-decoration-none">
      <i class="fa-solid fa-plus"></i> Add Team Member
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
            <th>Photo</th>
            <th>Name &amp; Education</th>
            <th>Role / Designation</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($members as $m)
            <tr>
              <td>
                <img src="{{ asset($m->photo ?: 'assets/img/director-placeholder.svg') }}" alt="{{ $m->name }}" style="width:52px;height:52px;object-fit:cover;border-radius:10px;border:1px solid #e2e8f0;" />
              </td>
              <td>
                <div class="fw-bold">{{ $m->name }}</div>
                @if (!empty($m->education))
                  <div class="small text-secondary"><i class="fa-solid fa-graduation-cap text-warning me-1"></i> {{ $m->education }}</div>
                @endif
              </td>
              <td><span class="badge bg-light text-dark border">{{ $m->role }}</span></td>
              <td>
                @if ($m->is_active ?? true)
                  <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary border">Hidden</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <a href="{{ route('admin.team.edit', $m->id) }}" class="adv-btn-ghost px-2 py-1 text-decoration-none">
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </a>
                  <form method="POST" action="{{ route('admin.team.destroy', $m->id) }}" onsubmit="return confirm('Delete this team member?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger"><i class="fa-regular fa-trash-can"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-secondary py-5">No team members found. Click "Add Team Member" to create one.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
