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

  <!-- Director's Desk (Independent of Team Members list) -->
  <div class="adv-panel p-4 mb-4">
    <form method="POST" action="{{ route('admin.team.director.update') }}">
      @csrf
      @method('PUT')
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
          <h2 class="h6 fw-bold mb-0">Director's Desk Section (Home &amp; About)</h2>
          <div class="text-secondary small">Managed independently so deleting a team member never removes the Director's Desk section.</div>
        </div>
        <div class="d-flex align-items-center gap-3">
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" id="dirActive" name="is_active" value="1" @checked($director->is_active ?? true) />
            <label class="form-check-label small fw-semibold" for="dirActive">Active</label>
          </div>
          <button type="submit" class="adv-btn-gold btn-sm">
            <i class="fa-solid fa-floppy-disk"></i> Save Director's Desk
          </button>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Director Name *</label>
          <input type="text" name="name" class="form-control form-control-sm" required value="{{ $director->name ?? 'Mr. Mahesh Balpande' }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Designation *</label>
          <input type="text" name="role" class="form-control form-control-sm" required value="{{ $director->role ?? 'Managing Director' }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Education (Optional)</label>
          <input type="text" name="education" class="form-control form-control-sm" placeholder="e.g., B.E. Civil, MBA" value="{{ $director->education ?? '' }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Eyebrow</label>
          <input type="text" name="eyebrow" class="form-control form-control-sm" value="{{ $director->eyebrow ?? "From The Director's Desk" }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Heading</label>
          <input type="text" name="title" class="form-control form-control-sm" value="{{ $director->title ?? 'Building land assets with <span>integrity &amp; clarity</span>' }}" />
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Portrait Photo</label>
          <div class="input-group input-group-sm">
            <input type="text" name="photo" id="dirPhotoPath" class="form-control" value="{{ $director->photo ?? 'assets/img/director-placeholder.svg' }}" />
            <button type="button" class="adv-btn-ghost" onclick="pickDirPhoto()">File Manager</button>
          </div>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Quote</label>
          <textarea name="quote" class="form-control form-control-sm" rows="2">{{ $director->quote ?? '' }}</textarea>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Supporting Note</label>
          <textarea name="note" class="form-control form-control-sm" rows="2">{{ $director->note ?? '' }}</textarea>
        </div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Stat 1 Value</label><input type="text" name="stat1_val" class="form-control form-control-sm" value="{{ $director->stat1_val ?? '18+ Years' }}" /></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Stat 1 Label</label><input type="text" name="stat1_label" class="form-control form-control-sm" value="{{ $director->stat1_label ?? 'Land & Infra Leadership' }}" /></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Stat 2 Value</label><input type="text" name="stat2_val" class="form-control form-control-sm" value="{{ $director->stat2_val ?? '24+ Layouts' }}" /></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Stat 2 Label</label><input type="text" name="stat2_label" class="form-control form-control-sm" value="{{ $director->stat2_label ?? 'Zero-Dispute Handover' }}" /></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Stat 3 Value</label><input type="text" name="stat3_val" class="form-control form-control-sm" value="{{ $director->stat3_val ?? '650+ Acres' }}" /></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Stat 3 Label</label><input type="text" name="stat3_label" class="form-control form-control-sm" value="{{ $director->stat3_label ?? 'Master-Planned' }}" /></div>
      </div>
    </form>
  </div>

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

@push('scripts')
<script>
  function pickDirPhoto() {
    openFileManager({
      onSelect: function (path) {
        document.getElementById('dirPhotoPath').value = path;
      }
    });
  }
</script>
@endpush
