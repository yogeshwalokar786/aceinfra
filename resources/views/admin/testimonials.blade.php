@extends('admin.layout')

@section('title', 'Testimonials')
@section('page_title', 'Client Testimonials')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Client Testimonials</h1>
      <p class="text-secondary small mb-0">Manage verified plot owner reviews displayed on the home page.</p>
    </div>
    <button type="button" class="adv-btn-gold" data-bs-toggle="modal" data-bs-target="#addTestimonialModal">
      <i class="fa-solid fa-plus"></i> Add Testimonial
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

  <div class="adv-panel">
    <div class="table-responsive">
      <table class="adv-table">
        <thead>
          <tr>
            <th>Client</th>
            <th>Project &amp; Role</th>
            <th>Quote</th>
            <th>Rating</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($testimonials as $t)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="adv-avatar" style="width:34px;height:34px;font-size:11px;">{{ $t->initials }}</span>
                  <strong>{{ $t->name }}</strong>
                </div>
              </td>
              <td>
                <div class="fw-semibold">{{ $t->project_name }}</div>
                <div class="small text-secondary">{{ $t->role }}</div>
              </td>
              <td>
                <div class="small text-secondary text-truncate" style="max-width:340px;" title="{{ $t->quote }}">{{ $t->quote }}</div>
              </td>
              <td>
                <span class="text-warning fw-bold">{{ $t->rating }} <i class="fa-solid fa-star small"></i></span>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <button
                    type="button"
                    class="adv-btn-ghost px-2 py-1 edit-test-btn"
                    data-id="{{ $t->id }}"
                    data-name="{{ $t->name }}"
                    data-role="{{ $t->role }}"
                    data-project="{{ $t->project_name }}"
                    data-initials="{{ $t->initials }}"
                    data-quote="{{ $t->quote }}"
                    data-rating="{{ $t->rating }}"
                    data-order="{{ $t->sort_order }}"
                    data-bs-toggle="modal"
                    data-bs-target="#editTestimonialModal"
                  >
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.testimonials.destroy', $t->id) }}" onsubmit="return confirm('Delete this testimonial?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger"><i class="fa-regular fa-trash-can"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-secondary py-5">No testimonials added yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Modal -->
  <div class="modal fade" id="addTestimonialModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold">Add Testimonial</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('admin.testimonials.store') }}">
          @csrf
          <div class="modal-body p-4">
            <div class="row g-3 mb-3">
              <div class="col-sm-8">
                <label class="form-label">Client Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Rajesh Kulkarni" required />
              </div>
              <div class="col-sm-4">
                <label class="form-label">Initials</label>
                <input type="text" name="initials" class="form-control" maxlength="4" placeholder="Auto" />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Role / Title *</label>
                <input type="text" name="role" class="form-control" placeholder="Plot Owner" required />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Project Name *</label>
                <input type="text" name="project_name" class="form-control" value="Amrutsiddhi" required />
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Quote *</label>
              <textarea name="quote" class="form-control" rows="3" placeholder="Share client review..." required></textarea>
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label class="form-label">Rating (1–5)</label>
                <select name="rating" class="form-select">
                  <option value="5" selected>5 Stars</option>
                  <option value="4">4 Stars</option>
                  <option value="3">3 Stars</option>
                </select>
              </div>
              <div class="col-sm-6">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" value="0" min="0" class="form-control" />
              </div>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Save Testimonial</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editTestimonialModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fs-6 fw-bold">Edit Testimonial</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editTestimonialForm" method="POST" action="">
          @csrf
          @method('PUT')
          <div class="modal-body p-4">
            <div class="row g-3 mb-3">
              <div class="col-sm-8">
                <label class="form-label">Client Name *</label>
                <input type="text" id="etName" name="name" class="form-control" required />
              </div>
              <div class="col-sm-4">
                <label class="form-label">Initials</label>
                <input type="text" id="etInitials" name="initials" class="form-control" maxlength="4" />
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label">Role / Title *</label>
                <input type="text" id="etRole" name="role" class="form-control" required />
              </div>
              <div class="col-sm-6">
                <label class="form-label">Project Name *</label>
                <input type="text" id="etProject" name="project_name" class="form-control" required />
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Quote *</label>
              <textarea id="etQuote" name="quote" class="form-control" rows="3" required></textarea>
            </div>
            <div class="row g-3">
              <div class="col-sm-6">
                <label class="form-label">Rating (1–5)</label>
                <select id="etRating" name="rating" class="form-select">
                  <option value="5">5 Stars</option>
                  <option value="4">4 Stars</option>
                  <option value="3">3 Stars</option>
                </select>
              </div>
              <div class="col-sm-6">
                <label class="form-label">Sort Order</label>
                <input type="number" id="etOrder" name="sort_order" min="0" class="form-control" />
              </div>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="adv-btn-ghost" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="adv-btn-gold">Update Testimonial</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.edit-test-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      document.getElementById('editTestimonialForm').action = "{{ url('/admin/testimonials') }}/" + id;
      document.getElementById('etName').value = btn.getAttribute('data-name') || '';
      document.getElementById('etInitials').value = btn.getAttribute('data-initials') || '';
      document.getElementById('etRole').value = btn.getAttribute('data-role') || '';
      document.getElementById('etProject').value = btn.getAttribute('data-project') || '';
      document.getElementById('etQuote').value = btn.getAttribute('data-quote') || '';
      document.getElementById('etRating').value = btn.getAttribute('data-rating') || '5';
      document.getElementById('etOrder').value = btn.getAttribute('data-order') || '0';
    });
  });
</script>
@endpush
