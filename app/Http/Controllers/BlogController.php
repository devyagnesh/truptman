<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->publishedVisible()
            ->with(['author:id,name', 'category:id,name', 'tags:id,name,slug'])
            ->latest('published_at')
            ->paginate(9);

        return view('pages.blog.index', compact('posts'));
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->publishedVisible()
            ->where('slug', $slug)
            ->with(['author:id,name', 'category:id,name', 'tags:id,name,slug'])
            ->firstOrFail();

        return view('pages.blog.show', compact('post'));
    }
}
