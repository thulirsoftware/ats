@extends('layouts.admin')

@section('content')
<div class="edit-role-page">
    <div class="edit-role-card">
        <h2 class="edit-role-title">Edit Role</h2>

        <form action="{{ route('roles.update', $role->id) }}" method="POST" class="edit-role-form">
            @csrf
            @method('PUT')

            <!-- Role Name -->
            <div class="form-group">
                <label for="roleName">Role Name</label>
                <input type="text" id="roleName" name="name" 
                       value="{{ $role->name }}" required class="form-control-role">
            </div>

            <!-- Permissions -->
            <div class="form-group">
                <label>Permissions</label>
                <div class="permissions-list">
                    @foreach($permissions as $permission)
                        <label class="permission-item">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                   {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                            <span>{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-update-role">Update Role</button>
        </form>
    </div>
</div>
@endsection
