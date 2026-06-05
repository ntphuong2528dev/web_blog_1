@extends('admin.layouts.app')

@section('title', 'Edit Tag')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Edit Tag</h3>
        <p class="text-muted mb-0">Update tag information.</p>
    </div>
</div>

<div class="table-box p-4">
    <form action="{{ route('admin.tags.update', $tag->tag_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tag Name</label>
            <input type="text" name="tagName" value="{{ $tag->tagName }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control">{{ $tag->description }}</textarea>
        </div>

        <button class="btn btn-dark-custom">Update</button>
        <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

@endsection