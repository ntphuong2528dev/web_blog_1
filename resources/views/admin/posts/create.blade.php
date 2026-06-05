@extends('admin.layouts.app')

@section('title', 'Create Post')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Create Post</h3>
        <p class="text-muted mb-0">Add new blog post.</p>
    </div>
</div>

<div class="table-box p-4">
    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Title</label>
            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
                class="form-control"
                placeholder="Enter post title"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->category_id }}"
                        {{ old('category_id') == $category->category_id ? 'selected' : '' }}
                    >
                        {{ $category->categoryName }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tags</label>

            <select name="tags[]" class="form-select" multiple size="5">
                @foreach($tags as $tag)
                    <option
                        value="{{ $tag->tag_id }}"
                        {{ collect(old('tags'))->contains($tag->tag_id) ? 'selected' : '' }}
                    >
                        {{ $tag->tagName }}
                    </option>
                @endforeach
            </select>

            <small class="text-muted">
                Giữ phím Ctrl để chọn nhiều tag.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Thumbnail</label>
            <input
                type="file"
                name="thumbnail"
                class="form-control"
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Content</label>
            <textarea
                name="content"
                rows="10"
                class="form-control"
                placeholder="Enter post content"
                required
            >{{ old('content') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option
                    value="published"
                    {{ old('status') == 'published' ? 'selected' : '' }}
                >
                    Published
                </option>

                <option
                    value="draft"
                    {{ old('status') == 'draft' ? 'selected' : '' }}
                >
                    Draft
                </option>
            </select>
        </div>

        <button class="btn btn-dark-custom">
            Save
        </button>

        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
            Back
        </a>
    </form>
</div>

@endsection