<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with('category', 'user')->latest();

        // Filter Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Filter Kategori
        if ($request->has('category') && $request->category != '') {
            $categorySlug = $request->category;
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // Hanya tampilkan yang sudah publish
        $query->whereNotNull('published_at')->where('published_at', '<=', now());

        $articles = $query->paginate(9); // Tampilkan 9 per halaman

        // Top Writers: User dengan jumlah artikel publish terbanyak (kecuali admin)
        $topWriters = \App\Models\User::where('role', '!=', 'admin')
        ->withCount(['articles' => function ($query) {
            $query->whereNotNull('published_at')->where('published_at', '<=', now());
        }])
        ->orderBy('articles_count', 'desc')
        ->take(5)
        ->get();

        // Trending Topics: Kategori dengan jumlah artikel publish terbanyak
        $trendingTopics = Category::withCount(['articles' => function ($query) {
            $query->whereNotNull('published_at')->where('published_at', '<=', now());
        }])
        ->orderBy('articles_count', 'desc')
        ->take(8)
        ->get();

        return view('frontend.index', compact('articles', 'topWriters', 'trendingTopics'));
    }
}
