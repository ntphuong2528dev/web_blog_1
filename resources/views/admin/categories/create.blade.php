@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Create Category</h3>
        <p class="text-muted mb-0">Add new category.</p>
    </div>
</div>

<div class="table-box p-4">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Category Name</label>
            <input type="text" name="categoryName" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control"></textarea>
        </div>

        <button class="btn btn-dark-custom">Save</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

@endsection