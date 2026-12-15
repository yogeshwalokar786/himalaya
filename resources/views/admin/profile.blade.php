@extends('admin.layout')

@section('title', 'My Profile & Password — Himalaya Infra Admin')
@section('kicker', 'ACCOUNT')
@section('heading', 'Profile & Password')

@section('content')
  @php
    $initials = collect(explode(' ', trim($admin->name)))
      ->filter()
      ->take(2)
      ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
      ->implode('');
  @endphp

  <div class="admin-editor-layout">
    <div class="admin-editor-main" style="display: grid; gap: 1.25rem;">
      <!-- PROFILE DETAILS -->
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div>
            <h2>Profile Details</h2>
            <p class="admin-hint">Update your display name, login email address, and phone number.</p>
          </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}">
          @csrf
          @method('PUT')
          <div class="admin-form-grid">
            <div class="admin-field">
              <label for="profName">Full Name *</label>
              <input type="text" id="profName" name="name" value="{{ old('name', $admin->name) }}" required />
            </div>

            <div class="admin-field">
              <label for="profEmail">Email Address *</label>
              <input type="email" id="profEmail" name="email" value="{{ old('email', $admin->email) }}" required />
            </div>

            <div class="admin-field">
              <label for="profPhone">Phone Number</label>
              <input type="text" id="profPhone" name="phone" value="{{ old('phone', $admin->phone) }}" placeholder="+91 98XXX XXXXX" />
            </div>

            <div class="admin-field">
              <label>Assigned Role</label>
              <input type="text" value="{{ $admin->role?->name ?? 'Administrator' }}" disabled />
            </div>
          </div>

          <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-gold">Update Profile</button>
          </div>
        </form>
      </section>

      <!-- CHANGE PASSWORD -->
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div>
            <h2>Change Password</h2>
            <p class="admin-hint">Use a strong password with at least 6 characters.</p>
          </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.password') }}">
          @csrf
          @method('PUT')
          <div class="admin-form-grid">
            <div class="admin-field admin-field-span-full">
              <label for="profCurPass">Current Password *</label>
              <input type="password" id="profCurPass" name="current_password" required autocomplete="current-password" />
            </div>

            <div class="admin-field">
              <label for="profNewPass">New Password *</label>
              <input type="password" id="profNewPass" name="password" required minlength="6" autocomplete="new-password" />
            </div>

            <div class="admin-field">
              <label for="profConfPass">Confirm New Password *</label>
              <input type="password" id="profConfPass" name="password_confirmation" required minlength="6" autocomplete="new-password" />
            </div>
          </div>

          <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-dark">Update Password</button>
          </div>
        </form>
      </section>
    </div>

    <!-- ACCOUNT SUMMARY SIDEBAR -->
    <aside class="admin-editor-side">
      <section class="admin-panel">
        <div style="display: flex; align-items: center; gap: 0.9rem; margin-bottom: 1rem;">
          <span class="admin-user-avatar" style="width: 48px; height: 48px; font-size: 1rem;">{{ $initials ?: 'AD' }}</span>
          <div>
            <strong style="display: block; font-size: 1rem; color: #111318;">{{ $admin->name }}</strong>
            <span class="admin-hint">{{ $admin->email }}</span>
          </div>
        </div>

        <div style="display: grid; gap: 0.55rem;">
          <div class="dash-team-stat">
            <span>Role</span>
            <strong>{{ $admin->role?->name ?? 'Administrator' }}</strong>
          </div>
          <div class="dash-team-stat">
            <span>Status</span>
            <span class="admin-badge {{ $admin->is_active ? 'badge-success' : 'badge-muted' }}">
              {{ $admin->is_active ? 'Active' : 'Inactive' }}
            </span>
          </div>
          <div class="dash-team-stat">
            <span>Last Login</span>
            <strong>{{ $admin->last_login_at ? $admin->last_login_at->diffForHumans() : 'Current session' }}</strong>
          </div>
        </div>
      </section>
    </aside>
  </div>
@endsection
