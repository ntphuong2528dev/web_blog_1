@extends('client.layouts.app')

@section('title', 'Search')

@section('content')

<div class="content">
    <div class="section-title">
        Search result: {{ request('keyword') }}
    </div>

    @foreach($posts as $post)
        <div class="post-item">
            <img src="{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('images/no-image.jpg') }}">

            <div>
                <h3>
                    <a href="{{ route('client.post.detail', $post->post_id) }}">
                        {{ $post->title }}
                    </a>
                </h3>

                <p>
                    {{ Str::limit(strip_tags($post->content), 180) }}
                </p>
            </div>
        </div>
    @endforeach

    {{ $posts->links() }}
</div>

@endsection