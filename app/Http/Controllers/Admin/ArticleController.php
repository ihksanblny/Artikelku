<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Approve artikel (Set published_at = now)
    public function approve($id)
    {
        $article = Article::findOrFail($id);
        
        $article->published_at = now();
        $article->save();

        return redirect()->back()->with('success', 'Article approved and published successfully.');
    }
}
