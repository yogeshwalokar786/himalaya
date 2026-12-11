@extends('admin.layout')

@section('title', 'Admins & Staff — Himalaya Infra Admin')
@section('kicker', 'ACCESS CONTROL')
@section('heading', 'Manage Admins & Staff')

@section('content')
  <!-- ADD NEW ADMIN / STAFF -->
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>Add New Admin or Staff Member</h2>
        <p>Create a new account and assign its role permissions.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.staff.store') }}" class="admin-form-grid">
      @csrf
      <div class="admin-field">
        <label for="staffName">Full Name</label>
        <input type="text" id="staffName" name="name" value="{{ old('name') }}" required placeholder="e.g., Rahul Sharma" />
      </div>
      <div class="admin-field">
        <label for="staffEmail">Email Address</label>
        <input type="email" id="staffEmail" name="email" value="{{ old('email') }}" required placeholder="rahul@himalayainfra.com" />
      </div>
      <div class="admin-field">
        <label for="staffPhone">Phone (Optional)</label>
        <input type="text" id="staffPhone" name="phone" value="{{ old('phone') }}" placeholder="+91 98XXX XXXXX" />
      </div>
      <div class="admin-field">
        <label for="staffPassword">Password</label>
        <input type="password" id="staffPassword" name="password" required minlength="6" placeholder="Min 6 characters" />
      </div>
      <div class="admin-field">
        <label for="staffRole">Assign Role</label>
        <select id="staffRole" name="role_id" required>
          @foreach ($roles as $role)
            <option value="{{ $role->id }}">{{ $role->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="admin-field admin-field-submit">
        <input type="hidden" name="is_active" value="1" />
        <button type="submit" class="btn btn-gold btn-full">Create Account +</button>
      </div>
    </form>
  </section>

  <!-- TEAM DIRECTORY -->
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Admins &amp; Staff ({{ $staffMembers->count() }})</h2>
        <p>Update assigned roles, toggle active status, or remove accounts.</p>
      </div>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email &amp; Phone</th>
            <th>Role &amp; Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($staffMembers as $member)
            <tr>
              <td>
                <strong>{{ $member->name }}</strong>
                @if ($member->id === $admin->id)
                  <span class="admin-you-badge">You</span>
                @endif
              </td>
              <td>
                <div>{{ $member->email }}</div>
                @if ($member->phone)
                  <small class="admin-muted">{{ $member->phone }}</small>
                @endif
              </td>
              <td>
                <form method="POST" action="{{ route('admin.staff.update', $member) }}" class="admin-inline-form">
                  @csrf
                  @method('PATCH')
                  <select name="role_id" class="admin-inline-select" aria-label="Role for {{ $member->name }}">
                    @foreach ($roles as $role)
                      <option value="{{ $role->id }}" {{ $member->role_id === $role->id ? 'selected' : '' }}>
                        {{ $role->name }}
                      </option>
                    @endforeach
                  </select>
                  <label class="admin-inline-check">
                    <input type="checkbox" name="is_active" value="1" {{ $member->is_active ? 'checked' : '' }} />
                    <span>Active</span>
                  </label>
                  <button type="submit" class="btn btn-gold btn-sm">Save</button>
                </form>
              </td>
              <td>
                @if ($member->id !== $admin->id)
                  <form method="POST" action="{{ route('admin.staff.destroy', $member) }}" onsubmit="return confirm('Remove {{ $member->name }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="admin-danger-btn">Remove</button>
                  </form>
                @else
                  <span class="admin-muted">Active Session</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection
