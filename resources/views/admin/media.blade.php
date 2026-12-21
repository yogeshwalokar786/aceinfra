@extends('admin.layout')

@section('title', 'Media & Press')
@section('page_title', 'Media, Videos & Press Clippings')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Media, Drone Videos &amp; Press Clippings</h1>
      <p class="text-secondary small mb-0">Manage both drone/site videos and press clippings from one unified list.</p>
    </div>
    <a href="{{ route('admin.media.create') }}" class="adv-btn-gold text-decoration-none">
      <i class="fa-solid fa-plus"></i> Add Media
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
            <th>Preview</th>
            <th>Type</th>
            <th>Title</th>
            <th>Details</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($clippings as $clip)
            @php $isVideo = ($clip->media_type ?? 'clipping') === 'video'; @endphp
            <tr>
              <td>
                @if ($isVideo)
                  <div style="width:76px;height:48px;border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;background:#0f172a;display:flex;align-items:center;justify-content:center;color:#e5c158;">
                    @if (!empty($clip->image))
                      <img src="{{ asset($clip->image) }}" alt="{{ strip_tags($clip->title) }}" style="width:100%;height:100%;object-fit:cover;" />
                    @else
                      <i class="fa-solid fa-video"></i>
                    @endif
                  </div>
                @else
                  <img src="{{ asset($clip->image ?: 'assets/img/press-placeholder.svg') }}" alt="{{ $clip->title }}" style="width:76px; height:48px; object-fit:cover; border-radius:8px; border:1px solid #e2e8f0;" />
                @endif
              </td>
              <td>
                @if ($isVideo)
                  <span class="badge bg-dark text-warning"><i class="fa-solid fa-video me-1"></i> Video</span>
                @else
                  <span class="badge bg-light text-dark border"><i class="fa-regular fa-newspaper me-1"></i> Press Clipping</span>
                @endif
              </td>
              <td class="fw-semibold">{!! strip_tags($clip->title) !!}</td>
              <td class="text-secondary small">
                @if ($isVideo)
                  {{ $clip->eyebrow ?: 'Drone Walkthrough' }}
                @else
                  {{ $clip->publication }} &middot; {{ $clip->published_date }}
                @endif
              </td>
              <td>
                @if ($clip->is_active ?? true)
                  <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary border">Hidden</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-2">
                  <a href="{{ route('admin.media.edit', $clip->id) }}" class="adv-btn-ghost px-2 py-1 text-decoration-none">
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                  </a>
                  <form method="POST" action="{{ route('admin.media.destroy', $clip->id) }}" onsubmit="return confirm('Delete this media item?');" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adv-btn-ghost px-2 py-1 text-danger">
                      <i class="fa-regular fa-trash-can"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-secondary py-5">No media items found. Click "Add Media" to create a video or press clipping.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
