@extends('client.layouts.app')

@section('title', $category->categoryName)

@section('content')

<div class="banner">
    <img src="{{ asset('images/category-banner.jpg') }}" alt="Category">
</div>

<div class="content">
    <div class="section-title">
        Category: {{ $category->categoryName }}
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