@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Edit Category</h3>
        <p class="text-muted mb-0">Update category information.</p>
    </div>
</div>

<div class="table-box p-4">
    <form action="{{ route('admin.categories.update', $category->category_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Category Name</label>
            <input type="text" name="categoryName" value="{{ $category->categoryName }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control">{{ $category->description }}</textarea>
        </div>

        <button class="btn btn-dark-custom">Update</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

@endsection