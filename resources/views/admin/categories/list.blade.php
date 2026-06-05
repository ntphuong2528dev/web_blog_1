@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Categories</h3>
        <p class="text-muted mb-0">Manage blog categories.</p>
    </div>

    <a href="{{ route('admin.categories.create') }}" class="btn btn-dark-custom">
        <i class="bi bi-plus-lg"></i> Add New Category
    </a>
</div>

<div class="filter-box">
    <form method="GET" class="row g-3">
        <div class="col-md-9">
            <input type="text" name="keyword" class="form-control" placeholder="Search by category name..." value="{{ request('keyword') }}">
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
                <th>CATEGORY NAME</th>
                <th>DESCRIPTION</th>
                <th>ACTIONS</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->category_id }}</td>
                    <td>{{ $category->categoryName }}</td>
                    <td>{{ $category->description }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category->category_id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.categories.destroy', $category->category_id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Delete this category?')" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                        No categories found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $categories->links() }}
</div>

@endsection