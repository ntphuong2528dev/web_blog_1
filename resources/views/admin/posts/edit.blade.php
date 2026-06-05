@extends('admin.layouts.app')

@section('title', 'Edit Post')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Edit Post</h3>
        <p class="text-muted mb-0">Update blog post.</p>
    </div>
</div>

<div class="table-box p-4">
    <form action="{{ route('admin.posts.update', $post->post_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Title</label>
            <input
                type="text"
                name="title"
                value="{{ old('title', $post->title) }}"
                class="form-control"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Category</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option
                        value="{{ $category->category_id }}"
                        {{ old('category_id', $post->category_id) == $category->category_id ? 'selected' : '' }}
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
                        {{ collect(old('tags', $post->tags->pluck('tag_id')->toArray()))->contains($tag->tag_id) ? 'selected' : '' }}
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
            <input type="file" name="thumbnail" class="form-control">

            @if($post->thumbnail)
                <div class="mt-3">
                    <p class="mb-2 text-muted">Current image:</p>

                    <img
                        src="{{ asset('storage/' . $post->thumbnail) }}"
                        width="160"
                        height="100"
                        style="object-fit: cover; border-radius: 8px;"
                    >
                </div>
            @else
                <p class="text-muted mt-2">No image uploaded.</p>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Content</label>
            <textarea
                name="content"
                rows="10"
                class="form-control"
                required
            >{{ old('content', $post->content) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option
                    value="published"
                    {{ old('status', $post->status) == 'published' ? 'selected' : '' }}
                >
                    Published
                </option>

                <option
                    value="draft"
                    {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}
                >
                    Draft
                </option>
            </select>
        </div>

        <button class="btn btn-dark-custom">
            Update
        </button>

        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
            Back
        </a>
    </form>
</div>

@endsection