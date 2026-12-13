<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticlePublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::published()->with('author');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($qb) => $qb->where('judul', 'like', "%$q%")
                ->orWhere('ringkasan', 'like', "%$q%"));
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $articles = $query->latest('published_at')->paginate(9)->withQueryString();

        $kategoris = Article::published()
            ->select('kategori')
            ->distinct()
            ->pluck('kategori');

        return view('public.artikel.index', compact('articles', 'kategoris'));
    }

    public function show(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();
        $article->incrementViews();

        $related = Article::published()
            ->where('id', '!=', $article->id)
            ->where('kategori', $article->kategori)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.artikel.show', compact('article', 'related'));
    }
}