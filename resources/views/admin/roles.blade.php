@extends('admin.layout')

@section('title', 'Roles & Permissions — Himalaya Infra Admin')
@section('kicker', 'RBAC CONFIGURATION')
@section('heading', 'Manage Roles & Permissions')

@section('content')
  <!-- CREATE NEW ROLE -->
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>Create New Role</h2>
        <p>Define a custom staff or manager role and select its module permissions.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.roles.store') }}" class="admin-role-create-form">
      @csrf
      <div class="admin-form-grid two-col">
        <div class="admin-field">
          <label for="roleName">Role Name</label>
          <input type="text" id="roleName" name="name" required placeholder="e.g., Sales Advisor" />
        </div>
        <div class="admin-field">
          <label for="roleDesc">Description</label>
          <input type="text" id="roleDesc" name="description" placeholder="Short summary of what this role manages" />
        </div>
      </div>

      <div class="admin-perm-groups">
        @foreach ($permissions as $module => $modulePerms)
          <div class="admin-perm-group">
            <h4>{{ $module }}</h4>
            @foreach ($modulePerms as $perm)
              <label class="admin-perm-check">
                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" />
                <span>{{ $perm->name }}</span>
              </label>
            @endforeach
          </div>
        @endforeach
      </div>

      <button type="submit" class="btn btn-gold">Create Role +</button>
    </form>
  </section>

  <!-- EXISTING ROLES & PERMISSION TOGGLES -->
  <div class="admin-roles-list">
    @foreach ($roles as $role)
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div>
            <h2>{{ $role->name }} @if ($role->is_system) <span class="admin-you-badge">System</span> @endif</h2>
            <p>{{ $role->description ?: 'Custom role' }} &middot; {{ $role->admins_count }} assigned</p>
          </div>
          @if (! $role->is_system)
            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete role {{ $role->name }}?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="admin-danger-btn">Delete Role</button>
            </form>
          @endif
        </div>

        <form method="POST" action="{{ route('admin.roles.permissions', $role) }}">
          @csrf
          @method('PUT')
          @php $assignedIds = $role->permissions->pluck('id')->all(); @endphp

          <div class="admin-perm-groups">
            @foreach ($permissions as $module => $modulePerms)
              <div class="admin-perm-group">
                <h4>{{ $module }}</h4>
                @foreach ($modulePerms as $perm)
                  <label class="admin-perm-check">
                    <input
                      type="checkbox"
                      name="permissions[]"
                      value="{{ $perm->id }}"
                      {{ in_array($perm->id, $assignedIds, true) ? 'checked' : '' }}
                    />
                    <span>{{ $perm->name }}</span>
                  </label>
                @endforeach
              </div>
            @endforeach
          </div>

          <button type="submit" class="btn btn-gold btn-sm">Save Permissions</button>
        </form>
      </section>
    @endforeach
  </div>
@endsection
