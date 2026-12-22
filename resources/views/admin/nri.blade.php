@extends('admin.layout')

@php
  $advRows = old('advantages', $nri->advantages ?? [
    ['icon' => 'fa-earth-americas', 'title' => 'FEMA & RBI Compliant', 'desc' => 'Seamless NRE / NRO / FCNR inward remittance guidance with transparent documentation and direct sale deeds.'],
    ['icon' => 'fa-file-signature', 'title' => 'PoA Registration', 'desc' => 'End-to-end assistance for Indian Embassy attested Power of Attorney so your family can register locally.'],
    ['icon' => 'fa-video', 'title' => 'Live Video Walkthroughs', 'desc' => 'Real-time WhatsApp / Zoom site tours showing your exact plot number, boundary pillars, and road width.'],
    ['icon' => 'fa-file-shield', 'title' => '30-Year Legal Dossier', 'desc' => 'Complete digital 7/12 extracts, Town Planning sanction, and mother deeds shared upfront before booking.'],
  ]);
  $stepRows = old('steps', $nri->steps ?? [
    ['tag' => '01 / TOUR', 'title' => 'Live Video Site Visit', 'desc' => "Inspect Amrutsiddhi's roads, open spaces, and available plot dimensions live with our Nagpur advisor."],
    ['tag' => '02 / AUDIT', 'title' => 'Digital Legal Review', 'desc' => 'Receive scanned 30-year title reports, Town Planning sanction, and Khasra extracts for independent review.'],
    ['tag' => '03 / REMIT', 'title' => 'NRE / NRO & PoA', 'desc' => 'Complete booking via NRE/NRO transfer or pre-approved NRI bank loan and share embassy-attested PoA.'],
    ['tag' => '04 / DEED', 'title' => 'Registry & Demarcation', 'desc' => 'Sub-registrar sale deed execution, 7/12 mutation update, and physical plot demarcation with photo proof.'],
  ]);
  $onlineRows = old('online_steps', $nri->online_steps ?? [
    ['icon' => 'fa-laptop-file', 'step_label' => 'STEP 01', 'title' => 'Online Booking & KYC', 'desc' => 'Verify 30-year title deeds, 7/12 extracts, and TP sanctions digitally. Reserve your plot from abroad via NRE/NRO transfer and e-KYC.'],
    ['icon' => 'fa-stamp', 'step_label' => 'STEP 02', 'title' => 'Embassy / Apostille PoA', 'desc' => 'Sign a Special Power of Attorney (SPA) for a trusted representative in India and get it Apostilled (US/UK/EU) or Indian Embassy attested (UAE/Gulf).'],
    ['icon' => 'fa-credit-card', 'step_label' => 'STEP 03', 'title' => 'IGR & GRAS Online Payment', 'desc' => 'Our legal desk handles PoA adjudication, Public Data Entry (PDE) on IGR Maharashtra, online GRAS stamp duty payment, and SRO slot booking.'],
    ['icon' => 'fa-file-circle-check', 'step_label' => 'STEP 04', 'title' => 'Digital Index II & 7/12', 'desc' => 'Your PoA holder completes Sub-Registrar biometrics on your behalf. Receive your registered Sale Deed, online Index II, and 7/12 mutation digitally.'],
  ]);
  $checkRows = old('checklist', $nri->checklist ?? [
    ['label' => 'Valid Passport & Visa / OCI / PIO Card:', 'text' => 'Self-attested copy for KYC & registration.'],
    ['label' => 'Indian PAN Card:', 'text' => 'Mandatory for property registration in Maharashtra.'],
    ['label' => 'NRE / NRO Bank Account:', 'text' => 'For compliant booking payments and stamp duty.'],
    ['label' => 'Power of Attorney (If not visiting):', 'text' => 'Attested by the Indian Embassy / Consulate.'],
  ]);
@endphp

@section('title', 'NRI Corner')
@section('page_title', 'NRI Corner Content')

@push('styles')
  <style>
    .nr-icon-box { width: 34px; height: 34px; border-radius: 9px; background: #0f172a; color: #e5c158; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 13px; }
  </style>
@endpush

@section('content')
  <form method="POST" action="{{ route('admin.nri.update') }}">
    @csrf
    @method('PUT')

    <!-- Hero Banner -->
    <div class="adv-hero d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="adv-eyebrow mb-1">Global Investment Desk</div>
        <h1 class="h4 fw-bold text-white mb-1">NRI Corner Content</h1>
        <p class="small mb-0" style="color:#94a3b8;">Manage NRI advantage cards, remote execution steps, Maharashtra IGR/GRAS online registry timeline, and checklist.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('nri') }}" target="_blank" class="adv-btn-ghost text-decoration-none" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.16);">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live
        </a>
        <button type="submit" class="adv-btn-gold">
          <i class="fa-solid fa-floppy-disk"></i> Save NRI Page
        </button>
      </div>
    </div>

    @if (session('success'))
      <div class="alert alert-success py-2 px-3 small mb-4">
        <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
      </div>
    @endif

    <!-- Segmented Tabs -->
    <div class="mb-4">
      <ul class="nav nav-pills adv-tabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#nrTabAdv" type="button" role="tab">
            <i class="fa-solid fa-earth-americas me-2"></i>NRI Advantage
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#nrTabSteps" type="button" role="tab">
            <i class="fa-solid fa-list-ol me-2"></i>4-Step Execution
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#nrTabOnline" type="button" role="tab">
            <i class="fa-solid fa-laptop-file me-2"></i>Online Registry Process
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#nrTabDocs" type="button" role="tab">
            <i class="fa-solid fa-clipboard-check me-2"></i>Checklist &amp; CTA
          </button>
        </li>
      </ul>
    </div>

    <div class="tab-content">
      <!-- TAB 1: NRI ADVANTAGE -->
      <div class="tab-pane fade show active" id="nrTabAdv" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-earth-americas"></i></span> NRI Advantage Cards</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addAdvRow()">+ Add Card</button>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label">Eyebrow</label><input type="text" name="adv_eyebrow" class="form-control form-control-sm" value="{{ old('adv_eyebrow', $nri->adv_eyebrow ?? 'NRI Advantage') }}" /></div>
            <div class="col-md-4"><label class="form-label">Heading</label><input type="text" name="adv_title" class="form-control form-control-sm" value="{{ old('adv_title', $nri->adv_title ?? 'Built for <span>overseas clarity &amp; trust</span>') }}" /></div>
            <div class="col-md-5"><label class="form-label">Subtitle</label><input type="text" name="adv_subtitle" class="form-control form-control-sm" value="{{ old('adv_subtitle', $nri->adv_subtitle ?? 'Over 400+ NRI families across the UAE, USA, UK, Singapore, and Australia hold clear-title plots across our Nagpur townships.') }}" /></div>
          </div>
          <div id="advWrap" class="d-grid gap-3"></div>
        </div>
      </div>

      <!-- TAB 2: 4-STEP EXECUTION -->
      <div class="tab-pane fade" id="nrTabSteps" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-list-ol"></i></span> Remote Execution Steps</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addStepRow()">+ Add Step</button>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label">Eyebrow</label><input type="text" name="steps_eyebrow" class="form-control form-control-sm" value="{{ old('steps_eyebrow', $nri->steps_eyebrow ?? 'Remote Execution') }}" /></div>
            <div class="col-md-4"><label class="form-label">Heading</label><input type="text" name="steps_title" class="form-control form-control-sm" value="{{ old('steps_title', $nri->steps_title ?? 'How NRIs invest in <span>4 simple steps</span>') }}" /></div>
            <div class="col-md-5"><label class="form-label">Subtitle</label><input type="text" name="steps_subtitle" class="form-control form-control-sm" value="{{ old('steps_subtitle', $nri->steps_subtitle ?? 'A dedicated NRI relationship officer coordinates every legal, banking, and sub-registrar milestone for you.') }}" /></div>
          </div>
          <div id="stepsWrap" class="d-grid gap-3"></div>
        </div>
      </div>

      <!-- TAB 3: ONLINE REGISTRY PROCESS -->
      <div class="tab-pane fade" id="nrTabOnline" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-laptop-file"></i></span> 100% Remote &amp; Online Registry Process</h2>
            <button type="button" class="btn btn-sm btn-outline-dark" onclick="addOnlineRow()">+ Add Timeline Step</button>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label">Eyebrow</label><input type="text" name="online_eyebrow" class="form-control form-control-sm" value="{{ old('online_eyebrow', $nri->online_eyebrow ?? 'No India Visit Required') }}" /></div>
            <div class="col-md-4"><label class="form-label">Heading</label><input type="text" name="online_title" class="form-control form-control-sm" value="{{ old('online_title', $nri->online_title ?? '100% Remote &amp; <span>Online Registry Process</span>') }}" /></div>
            <div class="col-md-5"><label class="form-label">Subtitle</label><input type="text" name="online_subtitle" class="form-control form-control-sm" value="{{ old('online_subtitle', $nri->online_subtitle ?? "Under Maharashtra's IGR & GRAS digital framework, NRIs can legally book, pay stamp duty online, and complete plot registration from abroad without travelling to India.") }}" /></div>
            <div class="col-md-4"><label class="form-label">Highlight Box Tag</label><input type="text" name="online_box_eyebrow" class="form-control form-control-sm" value="{{ old('online_box_eyebrow', $nri->online_box_eyebrow ?? 'Zero-Travel Execution') }}" /></div>
            <div class="col-md-4"><label class="form-label">Badge 1</label><input type="text" name="online_badge1" class="form-control form-control-sm" value="{{ old('online_badge1', $nri->online_badge1 ?? 'IGR & GRAS Portal') }}" /></div>
            <div class="col-md-4"><label class="form-label">Badge 2</label><input type="text" name="online_badge2" class="form-control form-control-sm" value="{{ old('online_badge2', $nri->online_badge2 ?? 'Embassy / Apostille PoA') }}" /></div>
            <div class="col-md-8"><label class="form-label">Highlight Box Description</label><input type="text" name="online_box_desc" class="form-control form-control-sm" value="{{ old('online_box_desc', $nri->online_box_desc ?? 'From digital title audit to online GRAS stamp duty and Index II handover — our Nagpur legal desk handles every step while you stay abroad.') }}" /></div>
            <div class="col-md-4"><label class="form-label">WhatsApp CTA Text</label><input type="text" name="online_btn_text" class="form-control form-control-sm" value="{{ old('online_btn_text', $nri->online_btn_text ?? 'Ask Legal Desk on WhatsApp') }}" /></div>
          </div>
          <div id="onlineWrap" class="d-grid gap-3"></div>
        </div>
      </div>

      <!-- TAB 4: CHECKLIST & CTA -->
      <div class="tab-pane fade" id="nrTabDocs" role="tabpanel">
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="adv-card h-100">
              <div class="adv-card-head">
                <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-clipboard-check"></i></span> Documentation Checklist</h2>
                <button type="button" class="btn btn-sm btn-outline-dark" onclick="addCheckRow()">+ Add Item</button>
              </div>
              <div class="row g-2 mb-3">
                <div class="col-md-5"><label class="form-label">Eyebrow</label><input type="text" name="docs_eyebrow" class="form-control form-control-sm" value="{{ old('docs_eyebrow', $nri->docs_eyebrow ?? 'Required Documents') }}" /></div>
                <div class="col-md-7"><label class="form-label">Heading</label><input type="text" name="docs_title" class="form-control form-control-sm" value="{{ old('docs_title', $nri->docs_title ?? 'NRI <span>Documentation Checklist</span>') }}" /></div>
              </div>
              <div id="checkWrap" class="d-grid gap-2"></div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="adv-card h-100">
              <div class="adv-card-head">
                <h2 class="adv-card-title"><span class="adv-card-icon"><i class="fa-solid fa-headset"></i></span> Direct NRI Advisory Card</h2>
              </div>
              <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Eyebrow</label><input type="text" name="cta_eyebrow" class="form-control form-control-sm" value="{{ old('cta_eyebrow', $nri->cta_eyebrow ?? 'Direct NRI Advisory') }}" /></div>
                <div class="col-md-7"><label class="form-label">Heading</label><input type="text" name="cta_title" class="form-control form-control-sm" value="{{ old('cta_title', $nri->cta_title ?? 'Speak with our <span>NRI Desk</span>') }}" /></div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="cta_desc" class="form-control form-control-sm" rows="3">{{ old('cta_desc', $nri->cta_desc ?? 'Schedule a WhatsApp video tour or request the Town Planning sanction & 30-year legal title pack directly.') }}</textarea></div>
                <div class="col-md-4"><label class="form-label">WhatsApp Button</label><input type="text" name="cta_wa_text" class="form-control form-control-sm" value="{{ old('cta_wa_text', $nri->cta_wa_text ?? 'WhatsApp NRI Desk') }}" /></div>
                <div class="col-md-4"><label class="form-label">Phone Button</label><input type="text" name="cta_phone_text" class="form-control form-control-sm" value="{{ old('cta_phone_text', $nri->cta_phone_text ?? '+91 84469 15896') }}" /></div>
                <div class="col-md-4"><label class="form-label">Email Button</label><input type="text" name="cta_email_text" class="form-control form-control-sm" value="{{ old('cta_email_text', $nri->cta_email_text ?? 'Email Advisory') }}" /></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
      <button type="submit" class="adv-btn-gold">
        <i class="fa-solid fa-floppy-disk"></i> Save NRI Page
      </button>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  var nrIcons = [
    ['fa-earth-americas', 'Global / NRI'],
    ['fa-file-signature', 'PoA / Agreement'],
    ['fa-video', 'Video Tour'],
    ['fa-file-shield', 'Legal Dossier'],
    ['fa-laptop-file', 'Online Booking'],
    ['fa-stamp', 'Apostille / Stamp'],
    ['fa-credit-card', 'Online Payment'],
    ['fa-file-circle-check', 'Digital Index II'],
    ['fa-landmark', 'NRE / NRO Bank'],
    ['fa-shield-halved', 'Compliance']
  ];

  function escHtml(v) {
    return String(v || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  var seq = 0;
  function iconPicker(fieldName, ic, prevId) {
    ic = ic || 'fa-earth-americas';
    var isPreset = nrIcons.some(function (o) { return o[0] === ic; });
    var cusId = prevId + '_c', hidId = prevId + '_h';
    var opts = nrIcons.map(function (o) {
      return '<option value="' + o[0] + '"' + (isPreset && ic === o[0] ? ' selected' : '') + '>' + o[1] + '</option>';
    }).join('') + '<option value="__custom__"' + (!isPreset ? ' selected' : '') + '>Custom Icon...</option>';
    return '<input type="hidden" name="' + fieldName + '" id="' + hidId + '" value="' + escHtml(ic) + '">' +
      '<div class="d-flex align-items-center gap-2">' +
        '<span class="nr-icon-box" id="' + prevId + '"><i class="fa-solid ' + escHtml(ic) + '"></i></span>' +
        '<select class="form-select form-select-sm" onchange="onNrIcon(this,\'' + hidId + '\',\'' + cusId + '\',\'' + prevId + '\')">' + opts + '</select>' +
      '</div>' +
      '<input type="text" id="' + cusId + '" class="form-control form-control-sm mt-1 ' + (!isPreset ? '' : 'd-none') + '" placeholder="e.g. fa-star" value="' + escHtml(!isPreset ? ic : '') + '" oninput="document.getElementById(\'' + hidId + '\').value=this.value;document.getElementById(\'' + prevId + '\').innerHTML=\'<i class=\\\'fa-solid \'+(this.value||\'fa-star\')+\'\\\'></i>\'">';
  }

  function onNrIcon(sel, hidId, cusId, prevId) {
    var cus = document.getElementById(cusId), hid = document.getElementById(hidId), prev = document.getElementById(prevId);
    if (sel.value === '__custom__') {
      cus.classList.remove('d-none'); cus.focus();
      var v = (cus.value || '').trim() || 'fa-star';
      hid.value = v; prev.innerHTML = '<i class="fa-solid ' + escHtml(v) + '"></i>';
    } else {
      cus.classList.add('d-none'); hid.value = sel.value;
      prev.innerHTML = '<i class="fa-solid ' + escHtml(sel.value) + '"></i>';
    }
  }

  function addAdvRow(d) {
    d = d || {}; var i = ++seq;
    var html = '<div class="adv-subcard"><div class="d-flex justify-content-between mb-2"><span class="small fw-bold">Advantage Card</span><button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="this.closest(\'.adv-subcard\').remove()">- Remove</button></div>' +
      '<div class="row g-2"><div class="col-md-4"><label class="form-label">Icon</label>' + iconPicker('advantages[' + i + '][icon]', d.icon || 'fa-earth-americas', 'advP_' + i) + '</div>' +
      '<div class="col-md-4"><label class="form-label">Title</label><input type="text" name="advantages[' + i + '][title]" class="form-control form-control-sm" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-4"><label class="form-label">Description</label><input type="text" name="advantages[' + i + '][desc]" class="form-control form-control-sm" value="' + escHtml(d.desc) + '"></div></div></div>';
    document.getElementById('advWrap').insertAdjacentHTML('beforeend', html);
  }

  function addStepRow(d) {
    d = d || {}; var i = ++seq;
    var html = '<div class="adv-subcard"><div class="d-flex justify-content-between mb-2"><span class="small fw-bold">Execution Step</span><button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="this.closest(\'.adv-subcard\').remove()">- Remove</button></div>' +
      '<div class="row g-2"><div class="col-md-3"><label class="form-label">Step Tag</label><input type="text" name="steps[' + i + '][tag]" class="form-control form-control-sm" placeholder="01 / TOUR" value="' + escHtml(d.tag) + '"></div>' +
      '<div class="col-md-4"><label class="form-label">Title</label><input type="text" name="steps[' + i + '][title]" class="form-control form-control-sm" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-5"><label class="form-label">Description</label><input type="text" name="steps[' + i + '][desc]" class="form-control form-control-sm" value="' + escHtml(d.desc) + '"></div></div></div>';
    document.getElementById('stepsWrap').insertAdjacentHTML('beforeend', html);
  }

  function addOnlineRow(d) {
    d = d || {}; var i = ++seq;
    var html = '<div class="adv-subcard"><div class="d-flex justify-content-between mb-2"><span class="small fw-bold">Online Registry Step</span><button type="button" class="btn btn-link btn-sm text-secondary p-0 text-decoration-none" onclick="this.closest(\'.adv-subcard\').remove()">- Remove</button></div>' +
      '<div class="row g-2"><div class="col-md-3"><label class="form-label">Icon</label>' + iconPicker('online_steps[' + i + '][icon]', d.icon || 'fa-laptop-file', 'onP_' + i) + '</div>' +
      '<div class="col-md-2"><label class="form-label">Step Label</label><input type="text" name="online_steps[' + i + '][step_label]" class="form-control form-control-sm" placeholder="STEP 01" value="' + escHtml(d.step_label) + '"></div>' +
      '<div class="col-md-3"><label class="form-label">Title</label><input type="text" name="online_steps[' + i + '][title]" class="form-control form-control-sm" value="' + escHtml(d.title) + '"></div>' +
      '<div class="col-md-4"><label class="form-label">Description</label><input type="text" name="online_steps[' + i + '][desc]" class="form-control form-control-sm" value="' + escHtml(d.desc) + '"></div></div></div>';
    document.getElementById('onlineWrap').insertAdjacentHTML('beforeend', html);
  }

  function addCheckRow(d) {
    d = d || {}; var i = ++seq;
    var html = '<div class="adv-subcard"><div class="row g-2 align-items-center">' +
      '<div class="col-md-5"><input type="text" name="checklist[' + i + '][label]" class="form-control form-control-sm" placeholder="Document name:" value="' + escHtml(d.label) + '"></div>' +
      '<div class="col-md-6"><input type="text" name="checklist[' + i + '][text]" class="form-control form-control-sm" placeholder="Requirement note" value="' + escHtml(d.text) + '"></div>' +
      '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'.adv-subcard\').remove()"><i class="fa-solid fa-xmark"></i></button></div>' +
      '</div></div>';
    document.getElementById('checkWrap').insertAdjacentHTML('beforeend', html);
  }

  (@json(array_values($advRows))).forEach(addAdvRow);
  (@json(array_values($stepRows))).forEach(addStepRow);
  (@json(array_values($onlineRows))).forEach(addOnlineRow);
  (@json(array_values($checkRows))).forEach(addCheckRow);
</script>
@endpush
