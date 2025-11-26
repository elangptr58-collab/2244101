<?php

namespace App\Http\Controllers;

use App\Models\CategoryBlog;
use Illuminate\Http\Request;

class CategoryBlogController extends Controller
{
    public function index()
    {
        $categories = CategoryBlog::latest()->get();
        return view('category_blogs.index', compact('categories'));
    }

    public function create()
    {
        return view('category_blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        CategoryBlog::create($request->all());
        return redirect()->route('category_blogs.index')->with('success', 'Kategori berhasil dibuat.');
    }

    public function edit(CategoryBlog $category_blog)
    {
        return view('category_blogs.edit', compact('category_blog'));
    }

    public function update(Request $request, CategoryBlog $category_blog)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $category_blog->update($request->all());
        return redirect()->route('category_blogs.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(CategoryBlog $category_blog)
    {
        $category_blog->delete();
        return redirect()->route('category_blogs.index')->with('success', 'Kategori dihapus.');
    }
}
