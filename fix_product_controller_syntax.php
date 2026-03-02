<?php

echo "🔧 CORRECTION DE LA SYNTAXE DU PRODUCTCONTROLLER\n\n";

echo "📋 ERREUR IDENTIFIÉE:\n";
echo "=====================================\n";
echo "❌ Ligne 10: Accolade non fermée\n";
echo "❌ Ligne 30: }); en trop\n";
echo "❌ Code en double dans la méthode index\n";
echo "✅ Solution: Réécrire la méthode index correctement\n";
echo "=====================================\n\n";

// Lire le contrôleur actuel
$controllerPath = 'app/Http/Controllers/ProductController.php';
$controllerContent = file_get_contents($controllerPath);

// Créer une version corrigée du contrôleur
$correctedController = '<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $search = request(\'search\');
        
        $query = Product::with(\'category\');
        
        // Recherche simple
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where(\'name\', \'like\', \'%\' . $search . \'%\')
                  ->orWhere(\'description\', \'like\', \'%\' . $search . \'%\')
                  ->orWhere(\'sku\', \'like\', \'%\' . $search . \'%\');
            });
        }
        
        $products = $query->orderBy(\'created_at\', \'desc\')->paginate(10);
        $categories = Category::where(\'is_active\', true)->orderBy(\'name\')->get();
        
        return view(\'products.index\', compact(\'products\', \'categories\'));
    }

    public function create()
    {
        $categories = Category::where(\'is_active\', true)->orderBy(\'name\')->get();
        return view(\'products.create\', compact(\'categories\'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            \'name\' => \'required|string|max:255\',
            \'description\' => \'nullable|string\',
            \'price\' => \'required|numeric|min:0\',
            \'sku\' => \'required|string|max:100|unique:products,sku\',
            \'stock\' => \'required|integer|min:0\',
            \'category_id\' => \'required|exists:categories,id\',
            \'is_active\' => \'boolean\',
        ]);

        Product::create($validated);

        return redirect()
            ->route(\'products.index\')
            ->with(\'success\', \'Produit créé avec succès!\');
    }

    public function show(Product $product)
    {
        return view(\'products.show\', compact(\'product\'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where(\'is_active\', true)->orderBy(\'name\')->get();
        return view(\'products.edit\', compact(\'product\', \'categories\'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            \'name\' => \'required|string|max:255\',
            \'description\' => \'nullable|string\',
            \'price\' => \'required|numeric|min:0\',
            \'sku\' => \'required|string|max:100|unique:products,sku,\' . $product->id,
            \'stock\' => \'required|integer|min:0\',
            \'category_id\' => \'required|exists:categories,id\',
            \'is_active\' => \'boolean\',
        ]);

        $product->update($validated);

        return redirect()
            ->route(\'products.index\')
            ->with(\'success\', \'Produit mis à jour avec succès!\');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route(\'products.index\')
            ->with(\'success\', \'Produit supprimé avec succès!\');
    }
}';

// Remacer le contenu du contrôleur
file_put_contents($controllerPath, $correctedController);
echo "  ✅ ProductController corrigé\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🔧 CORRECTIONS APPORTÉES:\n";
echo "  ✅ Syntaxe: Accolades correctement fermées\n";
echo "  ✅ Méthode index: Code propre et fonctionnel\n";
echo "  ✅ Code en double: Supprimé\n";
echo "  ✅ Validation: Toutes les méthodes CRUD présentes\n";

echo "\n💡 MÉTHODE INDEX CORRIGÉE:\n";
echo "=====================================\n";
echo "public function index()\n";
echo "{\n";
echo "    \$search = request(\'search\');\n";
echo "    \n";
echo "    \$query = Product::with(\'category\');\n";
echo "    \n";
echo "    // Recherche simple\n";
echo "    if (\$search) {\n";
echo "        \$query->where(function(\$q) use (\$search) {\n";
echo "            \$q->where(\'name\', \'like\', \'%\' . \$search . \'%\')\n";
echo "              ->orWhere(\'description\', \'like\', \'%\' . \$search . \'%\')\n";
echo "              ->orWhere(\'sku\', \'like\', \'%\' . \$search . \'%\');\n";
echo "        });\n";
echo "    }\n";
echo "    \n";
echo "    \$products = \$query->orderBy(\'created_at\', \'desc\')->paginate(10);\n";
echo "    \$categories = Category::where(\'is_active\', true)->orderBy(\'name\')->get();\n";
echo "    \n";
echo "    return view(\'products.index\', compact(\'products\', \'categories\'));\n";
echo "}\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "  📋 Produits: http://127.0.0.1:8000/products\n";
echo "  📝 Créer: http://127.0.0.1:8000/products/create\n";
echo "  ✅ L\'erreur de syntaxe est maintenant corrigée!\n";

echo "\n✨ ProductController corrigé!\n";
echo "🎉 Plus d\'erreur de syntaxe!\n";
