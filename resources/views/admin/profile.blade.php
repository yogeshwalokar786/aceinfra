@extends('admin.layout')

@section('title', 'Profile & Security')
@section('page_title', 'Profile & Password Settings')

@section('content')
  <div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Admin Profile &amp; Security</h1>
    <p class="text-secondary small mb-0">Update your administrator details and account password.</p>
  </div>

  <div class="row g-4">
    <!-- Profile Information -->
    <div class="col-lg-6">
      <div class="adv-panel p-4 h-100">
        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
          <span class="adv-avatar" style="width:48px;height:48px;font-size:16px;">{{ strtoupper(substr($admin->name ?? 'AI', 0, 2)) }}</span>
          <div>
            <h2 class="h6 fw-bold mb-0">{{ $admin->name }}</h2>
            <span class="text-secondary small">{{ $admin->role }} &middot; Last login: {{ $admin->last_login_at ?: 'Just now' }}</span>
          </div>
        </div>

        @if (session('success_profile'))
          <div class="alert alert-success py-2 px-3 small mb-3">
            <i class="fa-solid fa-circle-check me-1"></i> {{ session('success_profile') }}
          </div>
        @endif

        @if ($errors->has('name') || $errors->has('email'))
          <div class="alert alert-danger py-2 px-3 small mb-3">
            {{ $errors->first('name') ?: $errors->first('email') }}
          </div>
        @endif

        <form method="POST" action="{{ route('admin.profile.update') }}">
          @csrf
          @method('PUT')
          <div class="mb-3">
            <label for="adminName" class="form-label small fw-semibold text-secondary">Full Name *</label>
            <input type="text" id="adminName" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required />
          </div>

          <div class="mb-4">
            <label for="adminEmail" class="form-label small fw-semibold text-secondary">Email Address *</label>
            <input type="email" id="adminEmail" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required />
          </div>

          <button type="submit" class="adv-btn-gold">
            <i class="fa-solid fa-floppy-disk"></i> Save Profile
          </button>
        </form>
      </div>
    </div>

    <!-- Change Password -->
    <div class="col-lg-6">
      <div class="adv-panel p-4 h-100">
        <div class="mb-4 pb-3 border-bottom">
          <h2 class="h6 fw-bold mb-1"><i class="fa-solid fa-shield-halved text-warning me-2"></i>Change Password</h2>
          <span class="text-secondary small">Minimum 6 characters required.</span>
        </div>

        @if (session('success_password'))
          <div class="alert alert-success py-2 px-3 small mb-3">
            <i class="fa-solid fa-circle-check me-1"></i> {{ session('success_password') }}
          </div>
        @endif

        @if ($errors->has('current_password') || $errors->has('password'))
          <div class="alert alert-danger py-2 px-3 small mb-3">
            {{ $errors->first('current_password') ?: $errors->first('password') }}
          </div>
        @endif

        <form method="POST" action="{{ route('admin.password.update') }}">
          @csrf
          @method('PUT')
          <div class="mb-3">
            <label for="currentPassword" class="form-label small fw-semibold text-secondary">Current Password *</label>
            <input type="password" id="currentPassword" name="current_password" class="form-control" required />
          </div>

          <div class="mb-3">
            <label for="newPassword" class="form-label small fw-semibold text-secondary">New Password *</label>
            <input type="password" id="newPassword" name="password" class="form-control" minlength="6" required />
          </div>

          <div class="mb-4">
            <label for="confirmPassword" class="form-label small fw-semibold text-secondary">Confirm New Password *</label>
            <input type="password" id="confirmPassword" name="password_confirmation" class="form-control" minlength="6" required />
          </div>

          <button type="submit" class="adv-btn-gold">
            <i class="fa-solid fa-key"></i> Update Password
          </button>
        </form>
      </div>
    </div>
  </div>
@endsection
