<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['user', 'post'])->latest()->paginate(10);

        return view('admin.comments.list', compact('comments'));
    }

    public function destroy($id)
    {
        Comment::destroy($id);

        return back()->with('success', 'Xóa bình luận thành công.');
    }
}