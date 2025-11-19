@extends('layouts.admin')

@section('content')
<div class="create-role-page">
    <div class="create-role-card">
        <h2 class="create-role-title"> Create New Role</h2>

        <form action="{{ route('roles.store') }}" method="POST" class="create-role-form">
            @csrf

            <!-- Role Name -->
            <div class="form-group">
                <label for="roleName">Role Name</label>
                <input type="text" id="roleName" name="name" value="{{ old('name') }}" required class="form-control-role">
            </div>

            <!-- Permissions -->
            <div class="form-group">
                <label>Permissions</label>
                <div class="permissions-list">
                    @foreach($permissions as $permission)
                        <label class="permission-item">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}">
                            <span>{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-create-role">Create Role</button>
        </form>
    </div>
</div>
@endsection
