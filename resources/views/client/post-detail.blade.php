@extends('client.layouts.app')

@section('title', $post->title)

@section('content')

<div class="content">

    <div class="detail-content">

        <h1 class="detail-title">
            {{ $post->title }}
        </h1>

        <div class="detail-meta">

            <span>
                👤 {{ $post->user->userName ?? 'Admin' }}
            </span>

            <span>
                • {{ $post->category->categoryName ?? 'No category' }}
            </span>

            <span>
                • 👁 {{ $post->viewCount }}
            </span>

            <span>
                • {{ $post->created_at->format('d/m/Y') }}
            </span>

        </div>

        @if($post->thumbnail)

            <img
                src="{{ asset('storage/' . $post->thumbnail) }}"
                alt="{{ $post->title }}"
            >

        @endif

        <div class="post-content">
            {!! nl2br(e($post->content)) !!}
        </div>

    </div>

    <div class="comment-section">

        <h3 class="comment-title">
            Comments ({{ $post->comments->count() }})
        </h3>

        @auth

            <form action="{{ route('client.comment.store', $post->post_id) }}" method="POST">

                @csrf

                <textarea
                    name="content"
                    rows="5"
                    class="form-control"
                    placeholder="Write your comment..."
                    required
                ></textarea>

                <button class="btn-black">
                    Send Comment
                </button>

            </form>

        @else

            <p class="login-comment">
                Bạn cần <a href="{{ route('login') }}">đăng nhập</a> để bình luận.
            </p>

        @endauth

        <div class="comment-list">

            @forelse($post->comments as $comment)

                <div class="comment-card">

                    <div class="comment-avatar">
                        {{ strtoupper(substr($comment->user->userName ?? 'U', 0, 1)) }}
                    </div>

                    <div class="comment-body">

                        <div class="comment-header">

                            <strong>
                                {{ $comment->user->userName ?? 'User' }}
                            </strong>

                            <span class="comment-time">
                                • {{ $comment->created_at->diffForHumans() }}
                            </span>

                        </div>

                        <p class="comment-text">
                            {{ $comment->content }}
                        </p>

                    </div>

                </div>

            @empty

                <p class="no-comment">
                    Chưa có bình luận nào.
                </p>

            @endforelse

        </div>

    </div>

</div>

@endsection