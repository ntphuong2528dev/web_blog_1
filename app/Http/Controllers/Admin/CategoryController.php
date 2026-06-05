<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->keyword) {
            $query->where('categoryName', 'like', '%' . $request->keyword . '%');
        }

        $categories = $query->latest()->paginate(10);

        return view('admin.categories.list', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoryName' => 'required|max:255',
            'description' => 'nullable',
        ]);

        Category::create($request->only('categoryName', 'description'));

        return redirect()->route('admin.categories.index')->with('success', 'Thêm danh mục thành công.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'categoryName' => 'required|max:255',
            'description' => 'nullable',
        ]);

        $category->update($request->only('categoryName', 'description'));

        return redirect()->route('admin.categories.index')->with('success', 'Cập nhật danh mục thành công.');
    }

    public function destroy($id)
    {
        Category::destroy($id);

        return back()->with('success', 'Xóa danh mục thành công.');
    }
}