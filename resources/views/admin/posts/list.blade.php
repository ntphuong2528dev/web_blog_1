@extends('admin.layouts.app')

@section('title', 'Posts')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Post Items</h3>
        <p class="text-muted mb-0">Manage blog posts and articles.</p>
    </div>

    <a href="{{ route('admin.posts.create') }}" class="btn btn-dark-custom">
        <i class="bi bi-plus-lg"></i> Add New Post
    </a>
</div>

<div class="filter-box">
    <form method="GET" class="row g-3">

        <div class="col-md-5">
            <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="Search by title..."
                value="{{ request('keyword') }}"
            >
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">

                <option value="">
                    -- All Status --
                </option>

                <option
                    value="published"
                    {{ request('status') == 'published' ? 'selected' : '' }}
                >
                    Published
                </option>

                <option
                    value="draft"
                    {{ request('status') == 'draft' ? 'selected' : '' }}
                >
                    Draft
                </option>

            </select>
        </div>

        <div class="col-md-4">
            <button class="btn btn-dark-custom w-100">
                <i class="bi bi-funnel"></i> Filter
            </button>
        </div>

    </form>
</div>

<div class="table-box">

    <table class="table align-middle mb-0">

        <thead>
            <tr>
                <th>ID</th>
                <th>THUMBNAIL</th>
                <th>TITLE</th>
                <th>CATEGORY</th>
                <th>TAGS</th>
                <th>STATUS</th>
                <th width="180">ACTIONS</th>
            </tr>
        </thead>

        <tbody>

            @forelse($posts as $post)

                <tr>

                    <td>
                        {{ $post->post_id }}
                    </td>

                    <td>

                        @if($post->thumbnail)

                            <img
                                src="{{ asset('storage/' . $post->thumbnail) }}"
                                width="80"
                                height="60"
                                style="object-fit: cover; border-radius: 8px;"
                            >

                        @else

                            <span class="text-muted">
                                No image
                            </span>

                        @endif

                    </td>

                    <td>

                        <div class="fw-semibold">
                            {{ $post->title }}
                        </div>

                    </td>

                    <td>

                        {{ $post->category->categoryName ?? 'No category' }}

                    </td>

                    <td>

                        @forelse($post->tags as $tag)

                            <span class="badge bg-primary me-1 mb-1">
                                {{ $tag->tagName }}
                            </span>

                        @empty

                            <span class="text-muted">
                                No tag
                            </span>

                        @endforelse

                    </td>

                    <td>

                        <span class="badge bg-{{ $post->status == 'published' ? 'success' : 'secondary' }}">
                            {{ ucfirst($post->status) }}
                        </span>

                    </td>

                    <td>

                        <div class="d-flex gap-2">

                            <a
                                href="{{ route('admin.posts.edit', $post->post_id) }}"
                                class="btn btn-sm btn-warning"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.posts.destroy', $post->post_id) }}"
                                method="POST"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete this post?')"
                                    class="btn btn-sm btn-danger"
                                >
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7" class="text-center py-5 text-muted">

                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>

                        No posts found.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-4">
    {{ $posts->links() }}
</div>

@endsection