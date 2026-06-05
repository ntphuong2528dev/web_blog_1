@extends('admin.layouts.app')

@section('title', 'Comments')

@section('content')

<div class="page-header">
    <div>
        <h3 class="fw-bold mb-1">Comments</h3>
        <p class="text-muted mb-0">Manage user comments.</p>
    </div>
</div>

<div class="table-box">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>USER</th>
                <th>POST</th>
                <th>CONTENT</th>
                <th>LIKES</th>
                <th>ACTIONS</th>
            </tr>
        </thead>

        <tbody>
            @forelse($comments as $comment)
                <tr>
                    <td>{{ $comment->comment_id }}</td>
                    <td>{{ $comment->user->userName ?? 'Unknown' }}</td>
                    <td>{{ $comment->post->title ?? 'Deleted post' }}</td>
                    <td>{{ Str::limit($comment->content, 80) }}</td>
                    <td>{{ $comment->likeCount ?? 0 }}</td>
                    <td>
                        <form action="{{ route('admin.comments.destroy', $comment->comment_id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Delete this comment?')" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                        No comments found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $comments->links() }}
</div>

@endsection