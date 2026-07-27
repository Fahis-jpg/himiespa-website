<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostCategory;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $categories = PostCategory::all();

        $posts = Post::with('category')
            ->where('status', 'published')
            ->when($request->category, function ($query, $slug) {
                return $query->whereHas('category', fn($q) => $q->where('slug', $slug));
            })
            ->latest()
            ->paginate(9);

        return view('pages.posts.index', compact('posts', 'categories'));
    }

    public function show($slug)
    {
        $post = Post::with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Ambil artikel terkait
        $relatedPosts = Post::where('post_category_id', $post->post_category_id)
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->take(3)
            ->get();

        return view('pages.posts.show', compact('post', 'relatedPosts'));
    }
}
