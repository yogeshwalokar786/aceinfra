@extends('admin.layout')

@section('title', 'Careers & Applications')
@section('page_title', 'Careers & Applications')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Job Postings &amp; Applications</h1>
      <p class="text-secondary small mb-0">Manage open positions and review candidate applications.</p>
    </div>
    <button type="button" class="adv-btn-gold" data-bs-toggle="modal" data-bs-target="#addJobModal">
      <i class="fa-solid fa-plus"></i> Post New Job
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

  <!-- Job Postings Table -->
  <div class="adv-panel mb-4">
    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between" style="border-color:#e2e8f0!important;">
      <span class="fw-bold small text-uppercase text-secondary" style="letter-spacing:0.06em;">Open Job Postings ({{ $careers->count() }})</span>
    </div>
    <div class="table-responsive">
      <table class="adv-table">
        <thead>
          <tr>
            <th>Role Title</th>
            <th>Department</th>
            <th>Location</th>
            <th>Experience</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($careers as $job)
            <tr>
              <td>
                <div class="fw-bold">{{ $job->title }}</div>
                <div class="text-secondary small">{{ $job->employment_type }}</div>
              </td>
              <td><span class="badge bg-light text-dark border">{{ $job->department_label }}</span></td>
              <td>{{ $job->location }}</td>
              <td>{{ $job->experience }}</td>
              <td>
                @if ($job->is_active)
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <button
                    type="button"
                    class="adv-btn-ghost px-2 py-1 edit-job-btn"
                    data-id="{{ $job->id }}"
                    data-title="{{ $job->title }}"
                    data-dept="{{ $job->department }}"
                    data-desc="{{ $job->description }}"
                    data-type="{{ $job->employment_type }}"
                    data-loc="{{ $job->location }}"
                    data-exp="{{ $job->experience }}"
                    data-order="{{ $job->sort_order }}"
                    data-active="{{ $job->is_active ? '1' : '0' }}"
                    data-bs-toggle="modal"
                    data-bs-target="#editJobModal"
                  >
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.careers.destroy', $job->id) }}" onsubmit="return confirm('Delete this job posting?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger"><i class="fa-regular fa-trash-can"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-secondary py-4">No job postings yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Job Modal -->
  <div class="modal fade" id="addJobModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:16px;">
        <div class="modal-header border-bottom" style="border-color:#e2e8f0!important;">
          <h5 class="modal-title fs-6 fw-bold">Post New Job</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('admin.careers.store') }}">
          @csrf
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label small text-secondary">Role Title *</label>
              <input type="text" name="title" class="form-control" placeholder="e.g. Senior Civil Site Engineer" required />
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label small text-secondary">Department *</label>
                <select name="department" class="form-select dept-select" data-custom-target="addCustomDeptWrap" required>
                  @foreach ($departments as $k => $lbl)
                    <option value="{{ $k }}">{{ $lbl }}</option>
                  @endforeach
                  <option value="__custom__">+ Add New Department...</option>
                </select>
                <div id="addCustomDeptWrap" class="mt-2 d-none">
                  <input type="text" name="custom_department" class="form-control form-control-sm" placeholder="Enter new department name" />
                </div>
              </div>
              <div class="col-sm-6">
                <label class="form-label small text-secondary">Employment Type *</label>
                <input type="text" name="employment_type" class="form-control" value="Full-Time" required />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label small text-secondary">Location *</label>
                <input type="text" name="location" class="form-control" placeholder="Nagpur" required />
              </div>
              <div class="col-sm-6">
                <label class="form-label small text-secondary">Experience *</label>
                <input type="text" name="experience" class="form-control" placeholder="3+ Years Exp" required />
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label small text-secondary">Description *</label>
              <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <input type="hidden" name="sort_order" value="0" />
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="addJobActive" checked />
              <label class="form-check-label small fw-semibold" for="addJobActive">Active on Website</label>
            </div>
          </div>
          <div class="modal-footer border-top" style="border-color:#e2e8f0!important;">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Publish Job</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Job Modal -->
  <div class="modal fade" id="editJobModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:16px;">
        <div class="modal-header border-bottom" style="border-color:#e2e8f0!important;">
          <h5 class="modal-title fs-6 fw-bold">Edit Job Posting</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editJobForm" method="POST" action="">
          @csrf
          @method('PUT')
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label small text-secondary">Role Title *</label>
              <input type="text" id="editJobTitle" name="title" class="form-control" required />
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label small text-secondary">Department *</label>
                <select id="editJobDept" name="department" class="form-select dept-select" data-custom-target="editCustomDeptWrap" required>
                  @foreach ($departments as $k => $lbl)
                    <option value="{{ $k }}">{{ $lbl }}</option>
                  @endforeach
                  <option value="__custom__">+ Add New Department...</option>
                </select>
                <div id="editCustomDeptWrap" class="mt-2 d-none">
                  <input type="text" name="custom_department" class="form-control form-control-sm" placeholder="Enter new department name" />
                </div>
              </div>
              <div class="col-sm-6">
                <label class="form-label small text-secondary">Employment Type *</label>
                <input type="text" id="editJobType" name="employment_type" class="form-control" required />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label small text-secondary">Location *</label>
                <input type="text" id="editJobLoc" name="location" class="form-control" required />
              </div>
              <div class="col-sm-6">
                <label class="form-label small text-secondary">Experience *</label>
                <input type="text" id="editJobExp" name="experience" class="form-control" required />
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label small text-secondary">Description *</label>
              <textarea id="editJobDesc" name="description" class="form-control" rows="3" required></textarea>
            </div>
            <input type="hidden" id="editJobOrder" name="sort_order" value="0" />
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="editJobActive" />
              <label class="form-check-label small fw-semibold" for="editJobActive">Active on Website</label>
            </div>
          </div>
          <div class="modal-footer border-top" style="border-color:#e2e8f0!important;">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Update Job</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.dept-select').forEach(function (sel) {
    sel.addEventListener('change', function () {
      var wrap = document.getElementById(sel.getAttribute('data-custom-target'));
      if (!wrap) return;
      var inp = wrap.querySelector('input');
      if (sel.value === '__custom__') {
        wrap.classList.remove('d-none');
        if (inp) { inp.required = true; inp.focus(); }
      } else {
        wrap.classList.add('d-none');
        if (inp) { inp.required = false; inp.value = ''; }
      }
    });
  });

  document.querySelectorAll('.edit-job-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      document.getElementById('editJobForm').action = "{{ url('/admin/careers') }}/" + id;
      document.getElementById('editJobTitle').value = btn.getAttribute('data-title') || '';
      var deptSel = document.getElementById('editJobDept');
      deptSel.value = btn.getAttribute('data-dept') || 'engineering';
      deptSel.dispatchEvent(new Event('change'));
      document.getElementById('editJobDesc').value = btn.getAttribute('data-desc') || '';
      document.getElementById('editJobType').value = btn.getAttribute('data-type') || 'Full-Time';
      document.getElementById('editJobLoc').value = btn.getAttribute('data-loc') || '';
      document.getElementById('editJobExp').value = btn.getAttribute('data-exp') || '';
      document.getElementById('editJobOrder').value = btn.getAttribute('data-order') || '0';
      document.getElementById('editJobActive').checked = btn.getAttribute('data-active') === '1';
    });
  });
</script>
@endpush
