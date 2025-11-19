@extends('layouts.admin')
@section('content')

    <div class="edit-user-page">
        <div class="edit-user-card">
            <h2 class="edit-user-title">Edit User</h2>

            <form action="{{ route('users.update', $user->id) }}" method="POST" class="edit-user-form">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="form-group">
                    <label for="userName">Full Name</label>
                    <input type="text" id="userName" name="name" value="{{ $user->name }}" required>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="userEmail">Email Address</label>
                    <input type="email" id="userEmail" name="email" value="{{ $user->email }}" required>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="userPassword">New Password</label>
                    <input type="password" id="userPassword" name="password" placeholder="Leave blank to keep">
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="userPasswordConfirm">Confirm Password</label>
                    <input type="password" id="userPasswordConfirm" name="password_confirmation"
                        placeholder="Confirm New Password">
                </div>

                <!-- Role -->
                <div class="form-group">
                    <label for="userRole">Assign Role</label>
                    <select id="userRole" name="role" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $userRole == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-update-user">Update User</button>
            </form>
        </div>
    </div>

@endsection