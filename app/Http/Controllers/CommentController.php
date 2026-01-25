<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        // Validasi input
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        // Simpan komentar
        Comment::create([
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'name' => Auth::check() ? (Auth::user()->name ?? Auth::user()->username) : 'Guest',
            'content' => $request->content,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }
}
