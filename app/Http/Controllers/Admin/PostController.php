<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['category', 'user', 'tags']);

        if ($request->keyword) {
            $query->where('title', 'like', '%' . $request->keyword . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $posts = $query->latest()->paginate(10);

        return view('admin.posts.list', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('admin.posts.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required',
            'content' => 'required',
            'thumbnail' => 'nullable|image',
            'status' => 'required',
            'tags' => 'nullable|array',
        ]);

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail')->store('posts', 'public');
        }

        $post = Post::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'content' => $request->content,
            'thumbnail' => $thumbnail,
            'viewCount' => 0,
            'status' => $request->status,
        ]);

        $post->tags()->sync($request->tags ?? []);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Thêm bài viết thành công.');
    }

    public function edit($id)
    {
        $post = Post::with('tags')->findOrFail($id);

        $categories = Category::all();
        $tags = Tag::all();

        return view('admin.posts.edit', compact(
            'post',
            'categories',
            'tags'
        ));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required',
            'content' => 'required',
            'thumbnail' => 'nullable|image',
            'status' => 'required',
            'tags' => 'nullable|array',
        ]);

        $thumbnail = $post->thumbnail;

        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }

            $thumbnail = $request->file('thumbnail')->store('posts', 'public');
        }

        $post->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'content' => $request->content,
            'thumbnail' => $thumbnail,
            'status' => $request->status,
        ]);

        $post->tags()->sync($request->tags ?? []);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Cập nhật bài viết thành công.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        $post->tags()->detach();

        $post->delete();

        return back()->with('success', 'Xóa bài viết thành công.');
    }
}