<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::with('author')->latest()->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.article.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'ringkasan' => 'nullable|string|max:500',
            'konten' => 'required|string',
             'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'kategori' => 'required|string|max:50',
            'status' => 'required|in:draft,published',

        ]);

        $data['slug'] = Str::slug($data['judul']);
        $data['author_id'] = auth()->id();

        if($data['status'] === 'published'){
            $data['published_at'] = now();
        }

        if($request->hasFile('thumbnail')){
            $data['thumbnail'] = $request->file('thumbnail')->store('articles','public');
        }
        Article::create($data);

        return redirec()->route('admin.articles.index')->with('success','Article berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'ringkasan' => 'nullable|string|max:500',
            'konten' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'kategori' => 'required|string|max:50',
            'status' => 'required|in:draft,published',
        ]);

        $data['slug'] = Str::slug($data['judul']);

        if($data['status'] === 'published' && !$article->published_at){
            $data['published_at'] = now();
        }

        if($request->hasFile('thumbnail')){
            if($article->thumbnail) Storage::disk('public')->delete($article->thumbnail);

            $data['thumbnail'] = $request->file('thumbnail')->store('article','public');
        }

        $article->update($data);

        return redirec()->route('admin.article.index')->with('success','artikel berhasil di perbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(article $article)
    {
        if($article->thumbnail) Storage::disk('public')->delete($articel->thumbnail);

        $article->delete();
        return redirec()->route('admin.articles.index')->with('success','artikel berhasil di hapus');
    }
}
