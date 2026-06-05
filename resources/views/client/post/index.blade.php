<!DOCTYPE html>
<html>
<head>
    <title>Tech Pulse Blog</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h1>Danh sách bài viết</h1>

    @foreach($posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h3>{{ $post->title }}</h3>
                <p>{{ $post->content }}</p>
                <small>
                    Tác giả: {{ $post->user->username ?? 'N/A' }} |
                    Danh mục: {{ $post->category->name ?? 'N/A' }}
                </small>
            </div>
        </div>
    @endforeach
</div>

</body>
</html>
