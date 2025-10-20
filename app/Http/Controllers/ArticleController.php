<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
  
       
    public function index(Request $request)
    {
        $query = Article::with('user')
            ->whereIn('status', ['disponible', 'troqué']) 
            ->orderBy('created_at', 'desc');              
        
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category);
        }

        return $query->get();
    }


     public function myArticles()
    {
        $userId = auth()->id();
        return Article::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->get();
    }

    




    // POST /articles
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'title' => 'required|string|max:255',
    //         'description' => 'nullable|string',
    //         'price' => 'nullable|numeric',
    //         'category' => 'nullable|string',
    //         'status' => 'nullable|in:disponible,vendu,troqué',
    //         'images.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048', 
    //     ]);

    //     $validated['user_id'] = auth()->id(); // associer l'article au user connecté

    //     // Gestion des images
    //     $images = [];
    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $image) {
    //             $path = $image->store('articles', 'public');
    //             $images[] = $path;
    //         }
    //     }
    //     $validated['images'] = json_encode($images);

    //     $article = Article::create($validated);

    //     return response()->json($article, 201);
    // }


   public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'nullable|numeric',
        'category' => 'nullable|string',
        'status' => 'nullable|in:disponible,vendu,troqué',
        'images.*' => 'image|mimes:jpg,webp,jpeg,png,gif|max:2048',
    ]);

    $validated['user_id'] = auth()->id();

    $imagePaths = [];
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('articles', 'public');
            $imagePaths[] = $path;
        }
    }

    $validated['images'] = json_encode($imagePaths); 
    $article = Article::create($validated);

    
    $article->images = $imagePaths;

    return response()->json($article, 201);
}


    // GET /articles/{id}
    public function show($id)
    {
        return Article::with('user')->findOrFail($id);
    }

    // PUT /articles/{id}
    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        // Vérification : seul le propriétaire peut modifier
        if ($article->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'category' => 'nullable|string',
            'status' => 'nullable|in:disponible,vendu,troqué',
            'images.*' => 'image|mimes:jpg,webp,jpeg,png,gif|max:2048',
        ]);

        // Gestion des nouvelles images si envoyées
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('articles', 'public');
                $images[] = $path;
            }
            $validated['images'] = json_encode($images);
        }

        $article->update($validated);

        return response()->json($article);
    }

    // DELETE /articles/{id}
    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        if ($article->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Supprimer les images associées
        if ($article->images) {
            $images = json_decode($article->images, true);
            foreach ($images as $img) {
                if (Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        $article->delete();

        return response()->json(['message' => 'Article deleted successfully']);
    }
}
