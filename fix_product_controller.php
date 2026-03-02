<?php

echo "🔧 Correction du ProductController\n\n";

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Lire le contrôleur actuel
$controllerPath = 'app/Http/Controllers/ProductController.php';
$controllerContent = file_get_contents($controllerPath);

// Corriger la méthode update avec la syntaxe correcte
$correctedController = '<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $search = request('search');
        $category = request('category');
        
        $query = Product::with('category');
        
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
        }
        
        if ($category) {
            $query->where('category_id', $category);
        }
        
        $products = $query->orderBy('created_at', 'desc')->paginate(10);
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        
        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products',
            'category_id' => 'nullable|exists:categories,id',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $product = Product::create($validated);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            
            if ($image->isValid()) {
                $imageName = 'product_' . $product->id . '_' . time() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('products', $imageName, 'public');
                $product->update(['image' => $imagePath]);
            }
        }

        return redirect()->route('products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    public function show(Product $product)
    {
        $product->load('category');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'category_id' => 'nullable|exists:categories,id',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $oldStock = $product->stock;
        $product->update($validated);

        // Gérer l\'upload d\'image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            
            if ($image->isValid()) {
                // Supprimer l\'ancienne image si elle existe
                if ($product->image && !str_starts_with($product->image, 'http')) {
                    $oldImagePath = storage_path('app/public/' . $product->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                
                // Ajouter la nouvelle image
                $imageName = 'product_' . $product->id . '_' . time() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('products', $imageName, 'public');
                $product->update(['image' => $imagePath]);
            }
        }

        // Enregistrer le mouvement de stock si nécessaire
        if ($oldStock != $product->stock) {
            if (class_exists('App\\Models\\StockMovement')) {
                \App\Models\StockMovement::create([
                    'product_id' => $product->id,
                    'type' => $product->stock > $oldStock ? 'in' : 'out',
                    'quantity' => abs($product->stock - $oldStock),
                    'previous_stock' => $oldStock,
                    'new_stock' => $product->stock,
                    'reason' => 'Ajustement manuel'
                ]);
            }
        }

        return redirect()->route('products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(Product $product)
    {
        // Supprimer l\'image si elle existe
        if ($product->image && !str_starts_with($product->image, 'http')) {
            $imagePath = storage_path('app/public/' . $product->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        $product->delete();
        
        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}';

// Sauvegarder l'ancien contrôleur
if (file_exists($controllerPath)) {
    copy($controllerPath, $controllerPath . '.error_backup');
    echo "  ✅ Ancien contrôleur sauvegardé: ProductController.php.error_backup\n";
}

// Écrire le contrôleur corrigé
file_put_contents($controllerPath, $correctedController);
echo "  ✅ ProductController corrigé\n";

// Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🎯 ProductController corrigé!\n";
echo "📋 Corrections apportées:\n";
echo "  ✅ Syntaxe PHP corrigée\n";
echo "  ✅ Accolades manquantes ajoutées\n";
echo "  ✅ Indentation corrigée\n";
echo "  ✅ Gestion des images améliorée\n";
echo "  ✅ Mouvements de stock optionnels\n";

echo "\n🌐 Testez maintenant:\n";
echo "  URL: http://127.0.0.1:8000/products\n";
echo "  Modification: http://127.0.0.1:8000/products/{id}/edit\n";
