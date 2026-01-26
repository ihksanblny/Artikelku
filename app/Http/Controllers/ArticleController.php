<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the articles.
     */
    public function index()
    {
        $user = Auth::user();

        // Reader (guest atau login tanpa akses khusus)
        if (!$user || $user->role === 'reader') {
            $articles = Article::with('category', 'user')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->latest()
                ->paginate(10);
        }
        // Admin & Editor -> lihat semua
        elseif (in_array($user->role, ['admin', 'editor'])) {
            $articles = Article::with('category', 'user')->latest()->paginate(10);
        }
        // Writer -> hanya artikel miliknya
        else {
            $articles = Article::with('category')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        return view('articles.index', compact('articles', 'user'));
    }

    /**
     * Show the form for creating a new article.
     */
    public function create()
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'editor', 'writer'])) {
            abort(403, 'Unauthorized');
        }

        $categories = Category::all();
        return view('articles.create', compact('categories'));
    }

    /**
     * Store a newly created article in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'editor', 'writer'])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title'        => 'required|string|max:255',
            'excerpt'      => 'nullable|string',
            'content'      => 'required|string',
            'category_id'  => 'nullable|exists:categories,id',
            'thumbnail'    => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->only(['title','excerpt','content','category_id','published_at']);
        $data['user_id'] = $user->id;
        $data['slug'] = Str::slug($request->title) . '-' . uniqid();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Article::create($data);

        return redirect()->route('articles.index')->with('success', 'Article created successfully.');
    }

    /**
     * Display the specified article.
     */
    public function show(Article $article)
    {
        // Reader hanya boleh lihat artikel publish
        if ((!Auth::check() || Auth::user()->role === 'reader') && 
            (!$article->published_at || $article->published_at > now())) {
            abort(403, 'Unauthorized');
        }

        // Eager Load Komentar (supaya tidak query ulang di view)
        $article->load(['comments' => function ($query) {
            $query->latest();
        }]);

        // Ambil artikel terkait (kategori sama, kecuali artikel ini) + Eager Load Category
        $relatedArticles = Article::with('category')
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest()
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }

    /**
     * Preview article for admin/writer (Dashboard Layout).
     */
    public function preview(Article $article)
    {
        $user = Auth::user();

        // Cek hak akses (sama seperti edit)
        if (!(
            in_array($user->role, ['admin', 'editor']) ||
            ($user->role === 'writer' && $article->user_id === $user->id)
        )) {
            abort(403, 'Unauthorized');
        }

        return view('articles.preview', compact('article'));
    }

    /**
     * Show the form for editing the specified article.
     */
    public function edit(Article $article)
    {
        $user = Auth::user();

        // Admin & Editor bisa edit semua
        if (in_array($user->role, ['admin', 'editor'])) {
            $categories = Category::all();
            return view('articles.edit', compact('article', 'categories'));
        }

        // Writer hanya boleh edit miliknya
        if ($user->role === 'writer' && $article->user_id === $user->id) {
            $categories = Category::all();
            return view('articles.edit', compact('article', 'categories'));
        }

        abort(403, 'Unauthorized');
    }

    /**
     * Update the specified article in storage.
     */
    public function update(Request $request, Article $article)
    {
        $user = Auth::user();

        if (!(
            in_array($user->role, ['admin', 'editor']) ||
            ($user->role === 'writer' && $article->user_id === $user->id)
        )) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title'        => 'required|string|max:255',
            'excerpt'      => 'nullable|string',
            'content'      => 'required|string',
            'category_id'  => 'nullable|exists:categories,id',
            'thumbnail'    => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->only(['title','excerpt','content','category_id','published_at']);

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $article->update($data);

        return redirect()->route('articles.index')->with('success', 'Article updated successfully.');
    }

    /**
     * Remove the specified article from storage.
     */
    public function destroy(Article $article)
    {
        $user = Auth::user();

        if (!(
            in_array($user->role, ['admin', 'editor']) ||
            ($user->role === 'writer' && $article->user_id === $user->id)
        )) {
            abort(403, 'Unauthorized');
        }

        if ($article->thumbnail) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Article deleted successfully.');
    }
}
