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
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
      <div class="d-flex gap-2 flex-wrap">
        <button type="button" class="btn btn-sm btn-warning text-dark fw-bold page-fm-folder" data-folder="all">All Files</button>
        <button type="button" class="btn btn-sm btn-outline-secondary text-white page-fm-folder" data-folder="assets/img/press">Press</button>
        <button type="button" class="btn btn-sm btn-outline-secondary text-white page-fm-folder" data-folder="assets/img">Site Images</button>
        <button type="button" class="btn btn-sm btn-outline-secondary text-white page-fm-folder" data-folder="assets/img/brands">Brands</button>
      </div>
      <input type="text" id="pageFmSearch" class="form-control form-control-sm bg-dark text-white border-secondary" style="max-width:250px;" placeholder="Filter by filename..." />
    </div>

    <div id="pageFmGrid" class="row g-3"></div>
  </div>
@endsection

@push('scripts')
<script>
  window.renderPageFileManager = function () {
    var grid = document.getElementById('pageFmGrid');
    if (!grid) return;
    var activeFolder = document.querySelector('.page-fm-folder.btn-warning')?.getAttribute('data-folder') || 'all';
    var q = (document.getElementById('pageFmSearch')?.value || '').trim().toLowerCase();

    fetch("{{ route('admin.files.list') }}")
      .then(function (r) { return r.json(); })
      .then(function (res) {
        var files = (res.files || []).filter(function (f) {
          var okFolder = activeFolder === 'all' || f.folder === activeFolder;
          var okQ = !q || f.name.toLowerCase().includes(q) || f.path.toLowerCase().includes(q);
          return okFolder && okQ;
        });
        if (!files.length) {
          grid.innerHTML = '<div class="col-12 text-center text-secondary py-5">No images found.</div>';
          return;
        }
        grid.innerHTML = files.map(function (f) {
          return '<div class="col-6 col-md-4 col-lg-3">' +
            '<div class="p-2 rounded-3 h-100 d-flex flex-column" style="background:#18191c;border:1px solid rgba(255,255,255,0.08);">' +
              '<div class="rounded-2 overflow-hidden mb-2" style="aspect-ratio:16/10;background:#0b0c10;">' +
                '<img src="' + f.url + '" alt="' + f.name + '" style="width:100%;height:100%;object-fit:cover;" loading="lazy" />' +
              '</div>' +
              '<div class="small fw-semibold text-truncate mb-1" title="' + f.path + '">' + f.name + '</div>' +
              '<div class="text-secondary mb-2" style="font-size:11px;">' + f.folder + ' &middot; ' + f.size + '</div>' +
              '<div class="d-flex gap-1 mt-auto">' +
                '<button type="button" class="btn btn-sm btn-outline-warning flex-fill" onclick="openFileManagerCrop(\'' + f.path + '\',\'' + f.url + '\')"><i class="fa-solid fa-crop-simple"></i> Crop</button>' +
                '<button type="button" class="btn btn-sm btn-outline-light" onclick="navigator.clipboard&&navigator.clipboard.writeText(\'' + f.path + '\')" title="Copy path"><i class="fa-regular fa-copy"></i></button>' +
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
