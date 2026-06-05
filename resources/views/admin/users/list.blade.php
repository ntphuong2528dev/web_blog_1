@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Users</h3>
        <p class="text-muted mb-0">Manage website users.</p>
    </div>
</div>

<div class="filter-box">
    <form method="GET" class="row g-3">
        <div class="col-md-9">
            <input type="text" name="keyword" class="form-control" placeholder="Search by username or email..." value="{{ request('keyword') }}">
        </div>

        <div class="col-md-3">
            <button class="btn btn-dark-custom w-100">
                <i class="bi bi-funnel"></i> Filter
            </button>
        </div>
    </form>
</div>

<div class="table-box">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>USERNAME</th>
                <th>EMAIL</th>
                <th>ROLE</th>
                <th>ACTIONS</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->user_id }}</td>
                    <td>{{ $user->userName }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'secondary' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user->user_id) }}" class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.users.destroy', $user->user_id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Delete this user?')" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                        No users found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $users->links() }}
</div>

@endsection