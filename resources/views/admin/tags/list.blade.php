@extends('admin.layouts.app')

@section('title', 'Tags')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Tags</h3>
        <p class="text-muted mb-0">Manage blog tags.</p>
    </div>

    <a href="{{ route('admin.tags.create') }}" class="btn btn-dark-custom">
        <i class="bi bi-plus-lg"></i> Add New Tag
    </a>
</div>

<div class="filter-box">
    <form method="GET" class="row g-3">
        <div class="col-md-9">
            <input type="text" name="keyword" class="form-control" placeholder="Search by tag name..." value="{{ request('keyword') }}">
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
                <th>TAG NAME</th>
                <th>DESCRIPTION</th>
                <th>ACTIONS</th>
            </tr>
        </thead>

        <tbody>
            @forelse($tags as $tag)
                <tr>
                    <td>{{ $tag->tag_id }}</td>
                    <td>{{ $tag->tagName }}</td>
                    <td>{{ $tag->description }}</td>
                    <td>
                        <a href="{{ route('admin.tags.edit', $tag->tag_id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.tags.destroy', $tag->tag_id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Delete this tag?')" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                        No tags found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $tags->links() }}
</div>

@endsection