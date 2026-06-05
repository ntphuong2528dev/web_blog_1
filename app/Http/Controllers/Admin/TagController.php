<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index(Request $request)
    {
        $query = Tag::query();

        if ($request->keyword) {
            $query->where('tagName', 'like', '%' . $request->keyword . '%');
        }

        $tags = $query->latest()->paginate(10);

        return view('admin.tags.list', compact('tags'));
    }

    public function create()
    {
        return view('admin.tags.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tagName' => 'required|max:255',
            'description' => 'nullable',
        ]);

        Tag::create($request->only('tagName', 'description'));

        return redirect()->route('admin.tags.index')->with('success', 'Thêm tag thành công.');
    }

    public function edit($id)
    {
        $tag = Tag::findOrFail($id);

        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, $id)
    {
        $tag = Tag::findOrFail($id);

        $request->validate([
            'tagName' => 'required|max:255',
            'description' => 'nullable',
        ]);

        $tag->update($request->only('tagName', 'description'));

        return redirect()->route('admin.tags.index')->with('success', 'Cập nhật tag thành công.');
    }

    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);

        $tag->posts()->detach();
        $tag->delete();

        return back()->with('success', 'Xóa tag thành công.');
    }
}