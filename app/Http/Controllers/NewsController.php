<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('news.index', [
            'posts' => Post::whereNotNull('published_at')->latest('published_at')->paginate(9),
        ]);
    }

    public function show(Post $post): View
    {
        return view('news.show', [
            'post' => $post,
            'latest' => Post::where('id', '!=', $post->id)->latest('published_at')->take(3)->get(),
        ]);
    }
}
