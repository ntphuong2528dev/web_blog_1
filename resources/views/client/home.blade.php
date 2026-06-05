@extends('client.layouts.app')

@section('title', 'Home')

@section('content')

<div class="home-menu-wrap">

    <div class="home-menu">

        <a class="active" href="{{ route('home') }}">
            Home
        </a>

        <div class="home-dropdown">

            <button>
                Category
            </button>

            <div class="home-dropdown-content">

                @foreach($menuCategories ?? [] as $category)

                    <a href="{{ route('client.category', $category->category_id) }}">
                        {{ $category->categoryName }}
                    </a>

                @endforeach

            </div>

        </div>

        <a href="{{ route('client.blog') }}">
            Blog
        </a>

        <a href="#">
            About
        </a>

        @auth
            <a href="{{ route('logout') }}">
                Logout
            </a>
        @else
            <a href="{{ route('login') }}">
                Login
            </a>
        @endauth
    </div>

</div>

<div class="banner">

    <img src="{{ asset('storage/posts/technology-banner.jpg') }}" alt="Technology">

</div>

<div class="content">

    <div class="section-title">
        Latest Posts
    </div>

    @foreach($posts as $post)

        <div class="post-item">

            <img
                src="{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('images/no-image.jpg') }}"
                alt="{{ $post->title }}"
            >

            <div class="post-info">

                <h3>
                    <a href="{{ route('client.post.detail', $post->post_id) }}">
                        {{ $post->title }}
                    </a>
                </h3>

                <div class="post-meta">
                    <span>
                        👁 {{ $post->viewCount ?? 0 }} views
                    </span>

                    <span>
                        📅 {{ $post->created_at->format('d/m/Y') }}
                    </span>
                </div>

                <p>
                    {{ Str::limit(strip_tags($post->content), 180) }}
                </p>

            </div>

        </div>

    @endforeach

    {{ $posts->links() }}

</div>

@endsection