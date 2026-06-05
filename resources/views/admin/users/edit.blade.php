@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Edit User</h3>
        <p class="text-muted mb-0">Update user account.</p>
    </div>
</div>

<div class="table-box p-4">
    <form action="{{ route('admin.users.update', $user->user_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="userName" value="{{ $user->userName }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select" required>
                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="password" class="form-control" placeholder="Leave empty if not change">
        </div>

        <button class="btn btn-dark-custom">Update</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

@endsection