<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{

    public function index(Request $request)
    {
        $query = Article::query();
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        $articles = $query->latest()->paginate(9);
        return response()->json($articles);
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->first();
        if (!$article) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($article);
    }

    public function store(Request $request)
{
    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('articles', 'public');
    }
    $article = Article::create([
        'title' => $request->title,
        'slug' => Str::slug($request->title),
        'content' => $request->content,
        'excerpt' => $request->excerpt,
        'status' => $request->status,
        'published_at' => $request->status == 'published' ? now() : null,
        'image' => $imagePath
    ]);
    return response()->json($article, 201);
}


    public function update(Request $request, $id)
{
    $article = Article::find($id);
    if (!$article) {
        return response()->json(['message' => 'Not found'], 404);
    }
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('articles', 'public');
        $article->image = $imagePath;
    }
    $article->update([
        'title' => $request->title,
        'slug' => Str::slug($request->title),
        'content' => $request->content,
        'excerpt' => $request->excerpt,
        'status' => $request->status,
    ]);
    return response()->json($article);
}
    
    public function destroy($id)
    {
        $article = Article::find($id);
        if (!$article) {
            return response()->json(['message' => 'Not found'], 404);
        }
        $article->delete();
        return response()->json(['message' => 'Deleted']);
    }
    public function showById($id)
{
    $article = Article::find($id);
    if (!$article) {
        return response()->json(['message' => 'Not found'], 404);
    }
    return response()->json($article);
}
}