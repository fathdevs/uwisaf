<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Campaign::where('is_featured', true)->latest()->take(4)->get();

        return view('home', [
            'featured' => $featured,
            'campaigns' => Campaign::whereNotIn('id', $featured->pluck('id'))->latest()->take(6)->get(),
            'posts' => Post::whereNotNull('published_at')->latest('published_at')->take(4)->get(),
            'totalWakaf' => Campaign::where('category', 'wakaf')->sum('collected_amount'),
            'totalInfaq' => Campaign::where('category', 'infaq')->sum('collected_amount'),
            'activePrograms' => Campaign::count(),
        ]);
    }
}
