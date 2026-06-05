@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Dashboard</h3>
        <p class="text-muted mb-0">Welcome to blog management system.</p>
    </div>
</div>

<div class="row g-4">

    <div class="col-md-3">
        <div class="stat-card">
            <h6 class="text-muted">Posts</h6>
            <h2>{{ $postCount }}</h2>
            <i class="bi bi-newspaper fs-2"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <h6 class="text-muted">Categories</h6>
            <h2>{{ $categoryCount }}</h2>
            <i class="bi bi-folder fs-2"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <h6 class="text-muted">Comments</h6>
            <h2>{{ $commentCount }}</h2>
            <i class="bi bi-chat-dots fs-2"></i>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <h6 class="text-muted">Users</h6>
            <h2>{{ $userCount }}</h2>
            <i class="bi bi-people fs-2"></i>
        </div>
    </div>

</div>

@endsection