<!-- Reusable File Manager & Image Cropper Modal -->
<div class="modal fade" id="globalFileManagerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content" style="background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:18px;">
      <div class="modal-header border-bottom py-3 px-4" style="border-color:#e2e8f0!important;">
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <h5 class="modal-title fs-6 fw-bold mb-0"><i class="fa-regular fa-images text-warning me-2"></i>File Manager &amp; Image Cropper</h5>
          <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-dark active" id="fmTabLibraryBtn">Media Library</button>
            <button type="button" class="btn btn-outline-dark" id="fmTabUploadBtn">Upload &amp; Crop</button>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <!-- Tab 1: Library -->
        <div id="fmLibraryPane">
          <div class="d-flex align-items-center justify-content-end mb-3">
            <input type="text" id="fmSearchInput" class="form-control form-control-sm" style="max-width:260px;" placeholder="Search filename..." />
          </div>

          <div id="fmFilesGrid" class="row g-3"></div>
        </div>

        <!-- Tab 2: Upload & Crop -->
        <div id="fmCropPane" class="d-none">
          <div class="row g-4">
            <div class="col-lg-8">
              <div id="fmDropZone" class="p-4 rounded-3 text-center mb-3" style="border:2px dashed #c9a227; background:#f8fafc; cursor:pointer;">
                <input type="file" id="fmFileInput" multiple accept="image/*,video/mp4,video/webm,video/quicktime,.pdf,.doc,.docx" class="d-none" />
                <i class="fa-solid fa-cloud-arrow-up fs-3 text-warning mb-2"></i>
                <div class="fw-semibold small">Click to select single or multiple files (Images, Videos, PDF/Docs)</div>
                <div class="text-secondary" style="font-size:11.5px;">Select 1 image to crop, or multiple images/videos/docs to batch upload (Max 50 MB each)</div>
              </div>

              <div id="fmBatchList" class="d-none p-3 rounded-3 mb-3" style="background:#f8fafc; border:1px solid #e2e8f0;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="small fw-bold text-dark" id="fmBatchCount">0 files ready</span>
                  <button type="button" id="fmUploadBatchBtn" class="adv-btn-gold py-1 px-3">
                    <i class="fa-solid fa-upload"></i> Upload All Files
                  </button>
                </div>
                <div id="fmBatchNames" class="small text-secondary"></div>
              </div>

              <div id="fmCropCanvasWrap" class="d-none rounded-3 overflow-hidden" style="background:#000; max-height:420px;">
                <img id="fmCropTarget" src="" alt="Crop preview" style="max-width:100%; display:block;" />
              </div>
            </div>

            <div class="col-lg-4">
              <div class="p-3 rounded-3" style="background:#f8fafc; border:1px solid #e2e8f0;">
                <div class="small fw-bold text-uppercase mb-3" style="color:#9e7d14; letter-spacing:0.08em;">Crop &amp; Save Options</div>

                <div class="mb-3">
                  <label class="form-label small text-secondary mb-1">Aspect Ratio</label>
                  <div class="d-flex flex-wrap gap-1">
                    <button type="button" class="btn btn-sm btn-outline-dark fm-ratio-btn active" data-ratio="NaN">Free</button>
                    <button type="button" class="btn btn-sm btn-outline-dark fm-ratio-btn" data-ratio="1.7777">16:9</button>
                    <button type="button" class="btn btn-sm btn-outline-dark fm-ratio-btn" data-ratio="1.4285">10:7</button>
                    <button type="button" class="btn btn-sm btn-outline-dark fm-ratio-btn" data-ratio="1">1:1</button>
                    <button type="button" class="btn btn-sm btn-outline-dark fm-ratio-btn" data-ratio="1.3333">4:3</button>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label small text-secondary mb-1">Transform</label>
                  <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary flex-fill" id="fmRotateLeft"><i class="fa-solid fa-rotate-left"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary flex-fill" id="fmRotateRight"><i class="fa-solid fa-rotate-right"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary flex-fill" id="fmFlipX"><i class="fa-solid fa-left-right"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-secondary flex-fill" id="fmResetCrop"><i class="fa-solid fa-arrows-rotate"></i></button>
                  </div>
                </div>

                <div class="mb-3" id="fmFolderSelectWrap">
                  <label class="form-label small text-secondary mb-1">Target Folder</label>
                  <select id="fmTargetFolder" class="form-select form-select-sm">
                    <option value="">Auto (Press / Video / Docs)</option>
                    <option value="assets/img/press">assets/img/press</option>
                    <option value="assets/img">assets/img</option>
                    <option value="assets/img/brands">assets/img/brands</option>
                    <option value="assets/video">assets/video</option>
                    <option value="assets/docs">assets/docs</option>
                  </select>
                </div>

                <div class="d-grid gap-2">
                  <button type="button" id="fmSaveNewBtn" class="adv-btn-gold justify-content-center" disabled>
                    <i class="fa-solid fa-crop-simple"></i> Crop &amp; Save Image
                  </button>
                  <button type="button" id="fmOverwriteBtn" class="adv-btn-ghost justify-content-center d-none">
                    <i class="fa-solid fa-floppy-disk"></i> Overwrite Original
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
