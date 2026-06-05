<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    private function menuCategories()
    {
        return Category::take(4)->get();
    }

    public function index()
    {
        $posts = Post::with(['category', 'user', 'tags'])
            ->where('status', 'published')
            ->latest()
            ->paginate(5);

        $menuCategories = $this->menuCategories();

        return view('client.home', compact('posts', 'menuCategories'));
    }

    public function blog()
    {
        $posts = Post::with(['category', 'user', 'tags'])
            ->where('status', 'published')
            ->latest()
            ->paginate(6);

        $menuCategories = $this->menuCategories();

        return view('client.blog', compact('posts', 'menuCategories'));
    }

    public function category($id)
    {
        $category = Category::findOrFail($id);

        $posts = Post::with(['category', 'user', 'tags'])
            ->where('category_id', $id)
            ->where('status', 'published')
            ->latest()
            ->paginate(5);

        $menuCategories = $this->menuCategories();

        return view('client.category', compact(
            'category',
            'posts',
            'menuCategories'
        ));
    }

    public function detail($id)
    {
        $post = Post::with([
                'user',
                'category',
                'tags',
                'comments.user'
            ])
            ->where('status', 'published')
            ->findOrFail($id);

        $post->increment('viewCount');

        $menuCategories = $this->menuCategories();

        return view('client.post-detail', compact('post', 'menuCategories'));
    }

    public function search(Request $request)
    {
        $posts = Post::with(['category', 'user', 'tags'])
            ->where('status', 'published')
            ->where('title', 'like', '%' . $request->keyword . '%')
            ->latest()
            ->paginate(5);

        $menuCategories = $this->menuCategories();

        return view('client.search', compact('posts', 'menuCategories'));
    }

    public function storeComment(Request $request, $postId)
    {
        $request->validate([
            'content' => 'required'
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $postId,
            'content' => $request->content,
            'likeCount' => 0,
        ]);

        return back()->with('success', 'Bình luận thành công.');
    }
}