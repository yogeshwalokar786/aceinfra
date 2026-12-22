@extends('admin.layout')

@section('title', 'Policy Pages')
@section('page_title', 'Legal & Policy Pages')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Policy &amp; Legal Pages</h1>
      <p class="text-secondary small mb-0">Manage RERA Disclosures, Privacy Policy, Terms of Use, and custom legal pages shown in the website footer.</p>
    </div>
    <a href="{{ route('admin.policies.create') }}" class="adv-btn-gold text-decoration-none">
      <i class="fa-solid fa-plus"></i> Add Policy Page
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
            <th>Title</th>
            <th>URL Slug</th>
            <th>Effective / Updated</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($policies as $pol)
            <tr>
              <td>
                <div class="fw-bold">{{ $pol->title }}</div>
                @if (!empty($pol->subtitle))
                  <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($pol->subtitle, 70) }}</div>
                @endif
              </td>
              <td><code>/policy/{{ $pol->slug }}</code></td>
              <td class="text-secondary small">{{ $pol->effective_date ?: '—' }}</td>
              <td>
                @if ($pol->is_active)
                  <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary border">Hidden</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <a href="{{ route('policy.show', $pol->slug) }}" target="_blank" class="adv-btn-ghost px-2 py-1" title="View Live">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                  </a>
                  <a href="{{ route('admin.policies.edit', $pol->id) }}" class="adv-btn-ghost px-2 py-1 text-decoration-none">
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </a>
                  <form method="POST" action="{{ route('admin.policies.destroy', $pol->id) }}" onsubmit="return confirm('Delete this policy page?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger"><i class="fa-regular fa-trash-can"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-secondary py-5">No policy pages found. Click "Add Policy Page" to create one.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
