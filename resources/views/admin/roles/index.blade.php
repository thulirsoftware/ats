@extends('layouts.admin')

@section('content')
<div class="roles-page">
    <div class="roles-header d-flex justify-content-between align-items-center mb-4">
        <h2 class="roles-title">Roles Management</h2>
        <a href="{{ route('roles.create') }}" class="btn btn-add-role">Add Role</a>
    </div>

    <div class="roles-card">
        <table class="roles-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Permissions</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $role)
                <tr>
                    <td>{{ $role->name }}</td>
                    <td>
                        @foreach($role->permissions as $perm)
                            <span class="badge-permission">{{ $perm->name }}</span>
                        @endforeach
                    </td>
                    <td class="text-center">
                        <a href="{{ route('roles.edit', $role->id) }}" class="btn-action edit">Edit</a>
                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action delete" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
