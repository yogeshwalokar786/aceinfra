@extends('admin.layout')

@section('title', 'File Manager')
@section('page_title', 'File Manager & Image Studio')

@section('content')
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
      <h1 class="h4 fw-bold mb-1">Media &amp; Image File Manager</h1>
      <p class="text-secondary small mb-0">Upload, crop, edit, copy paths, or delete site images across all modules.</p>
    </div>
    <button type="button" class="adv-btn-gold" onclick="openFileManager({ tab: 'upload' })">
      <i class="fa-solid fa-cloud-arrow-up"></i> Upload &amp; Crop Image
    </button>
  </div>

  <div class="adv-panel p-4">
    <div class="d-flex align-items-center justify-content-end mb-3">
      <input type="text" id="pageFmSearch" class="form-control form-control-sm" style="max-width:280px;" placeholder="Filter by filename..." />
    </div>

    <div id="pageFmGrid" class="row g-3"></div>
  </div>
@endsection

@push('scripts')
<script>
  window.renderPageFileManager = function () {
    var grid = document.getElementById('pageFmGrid');
    if (!grid) return;
    var q = (document.getElementById('pageFmSearch')?.value || '').trim().toLowerCase();

    fetch("{{ route('admin.files.list') }}")
      .then(function (r) { return r.json(); })
      .then(function (res) {
        var files = (res.files || []).filter(function (f) {
          return !q || f.name.toLowerCase().includes(q) || f.path.toLowerCase().includes(q);
        });
        if (!files.length) {
          grid.innerHTML = '<div class="col-12 text-center text-secondary py-5">No images found.</div>';
          return;
        }
        grid.innerHTML = files.map(function (f) {
          var mediaThumb = f.type === 'video'
            ? '<video src="' + f.url + '" muted style="width:100%;height:100%;object-fit:cover;"></video>'
            : (f.type === 'doc'
              ? '<div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary"><i class="fa-regular fa-file-pdf fs-2 text-danger mb-1"></i><span style="font-size:10px;text-transform:uppercase;">' + f.ext + '</span></div>'
              : '<img src="' + f.url + '" alt="' + f.name + '" style="width:100%;height:100%;object-fit:cover;" loading="lazy" />');
          var cropBtn = f.croppable
            ? '<button type="button" class="btn btn-sm btn-warning text-dark fw-bold flex-fill" onclick="openFileManagerCrop(\'' + f.path + '\',\'' + f.url + '\')"><i class="fa-solid fa-crop-simple"></i> Crop</button>'
            : '<a href="' + f.url + '" target="_blank" class="btn btn-sm btn-outline-dark flex-fill"><i class="fa-solid fa-eye"></i> View</a>';
          return '<div class="col-6 col-md-4 col-lg-3">' +
            '<div class="p-2 rounded-3 h-100 d-flex flex-column" style="background:#f8fafc;border:1px solid #e2e8f0;">' +
              '<div class="rounded-2 overflow-hidden mb-2" style="aspect-ratio:16/10;background:#e2e8f0;">' + mediaThumb + '</div>' +
              '<div class="small fw-semibold text-truncate text-dark mb-1" title="' + f.path + '">' + f.name + '</div>' +
              '<div class="text-secondary mb-2" style="font-size:11px;">' + f.folder + ' &middot; ' + f.size + '</div>' +
              '<div class="d-flex gap-1 mt-auto">' +
                cropBtn +
                '<button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard&&navigator.clipboard.writeText(\'' + f.path + '\')" title="Copy path"><i class="fa-regular fa-copy"></i></button>' +
                '<button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteFmFile(\'' + f.path + '\', true)" title="Delete"><i class="fa-regular fa-trash-can"></i></button>' +
              '</div>' +
            '</div>' +
          '</div>';
        }).join('');
      });
  };

  document.querySelectorAll('.page-fm-folder').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.page-fm-folder').forEach(function (b) {
        b.classList.remove('btn-warning', 'text-dark', 'fw-bold');
        b.classList.add('btn-outline-secondary', 'text-white');
      });
      btn.classList.add('btn-warning', 'text-dark', 'fw-bold');
      btn.classList.remove('btn-outline-secondary', 'text-white');
      window.renderPageFileManager();
    });
  });
  document.getElementById('pageFmSearch')?.addEventListener('input', window.renderPageFileManager);
  document.addEventListener('DOMContentLoaded', window.renderPageFileManager);
</script>
@endpush
