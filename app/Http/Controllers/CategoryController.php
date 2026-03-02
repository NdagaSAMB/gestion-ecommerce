<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name', 'asc')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        // Générer le slug automatiquement
        $validated['slug'] = Str::slug($validated['name']);
        
        $category = Category::create($validated);
        
        return redirect()
            ->route('categories.index')
            ->with('success', '✅ Catégorie créée avec succès !')
            ->with('action', 'create')
            ->with('category_name', $category->name);
    }

    public function show(Category $category)
    {
        $products = $category->products()->orderBy('created_at', 'desc')->paginate(10);
        return view('categories.show', compact('category', 'products'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        $category->update($validated);
        
        return redirect()
            ->route('categories.index')
            ->with('success', '✅ Catégorie mise à jour avec succès !')
            ->with('action', 'modify')
            ->with('category_name', $category->name);
    }

    public function destroy(Category $category)
    {
        // Vérifier si des produits sont associés
        if ($category->products()->count() > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle contient des produits.');
        }
        
        $category->delete();
        
        return redirect()
            ->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès !');
    }
}