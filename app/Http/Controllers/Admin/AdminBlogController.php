<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminBlogController extends Controller
{
    public function index()
    {
        $posts = Post::with('author')->latest()->get();
        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
            'slug' => 'required|unique:posts'
        ]);

        $validated['author_id'] = Auth::id();
        
        Post::create($validated);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Artikel berhasil dibuat');
    }

    public function edit(Post $post)
    {
        return view('admin.blog.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
            'slug' => 'required|unique:posts,slug,' . $post->id
        ]);

        $post->update($validated);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Artikel berhasil diperbarui');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.blog.index')
            ->with('success', 'Artikel berhasil dihapus');
    }
}
