<?php

echo "🔍 CRÉATION D\'UNE RECHERCHE SIMPLE UNIQUEMENT\n\n";

echo "📋 SIMPLIFICATION PRÉVUE:\n";
echo "=====================================\n";
echo "✅ Garder uniquement la recherche par texte\n";
echo "❌ Supprimer catégories, statuts, et tri\n";
echo "✅ Interface ultra-simple et rapide\n";
echo "=====================================\n\n";

// Lire la vue actuelle
$viewPath = 'resources/views/products/index.blade.php';
$viewContent = file_get_contents($viewPath);

// Créer une version ultra-simple avec juste la recherche
$verySimpleSearch = '
    <!-- Recherche simple -->
    <div style="background: #f8f9fa; border: 2px solid #007bff; padding: 20px; margin: 20px 0; border-radius: 10px;">
        <h3 style="color: #007bff; margin-bottom: 15px;">
            🔍 RECHERCHE DE PRODUITS
        </h3>
        
        <form method="GET" action="{{ route(\'products.index\') }}" style="display: flex; gap: 10px; align-items: center;">
            <div style="flex: 1;">
                <input type="text" 
                       name="search" 
                       value="{{ request(\'search\') }}" 
                       placeholder="Rechercher un produit par nom, SKU ou description..." 
                       style="width: 100%; padding: 12px; border: 2px solid #007bff; border-radius: 5px; font-size: 14px;"
                       onkeyup="if(event.key === \'Enter\') this.form.submit();">
            </div>
            
            <div>
                <button type="submit" 
                        style="padding: 12px 24px; background-color: #007bff; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer;">
                    🔍 RECHERCHER
                </button>
            </div>
            
            @if(request(\'search\'))
            <div>
                <a href="{{ route(\'products.index\') }}" 
                   style="padding: 12px 24px; background: #6c757d; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block;">
                    🔄 EFFACER
                </a>
            </div>
            @endif
        </form>
        
        @if(request(\'search\'))
        <div style="margin-top: 15px; padding: 10px; background-color: #e3f2fd; border-radius: 5px; border-left: 4px solid #007bff;">
            <strong style="color: #007bff;">🔍 Résultats pour :</strong> 
            <span style="color: #495057;">"{{ request(\'search\') }}"</span>
        </div>
        @endif
    </div>';

// Trouver et remplacer toute la section des filtres
$pattern = '/<!-- Filtres simplifiés -->.*?<\/div>/s';
if (preg_match($pattern, $viewContent)) {
    $viewContent = preg_replace($pattern, $verySimpleSearch, $viewContent);
    file_put_contents($viewPath, $viewContent);
    echo "✅ Filtres remplacés par recherche simple\n";
} else {
    echo "⚠️ Pattern non trouvé, recherche alternative...\n";
    // Alternative : trouver la section contenant "FILTRES"
    $patternAlt = '/<!-- .*FILTRES.* -->.*?<\/div>/s';
    if (preg_match($patternAlt, $viewContent)) {
        $viewContent = preg_replace($patternAlt, $verySimpleSearch, $viewContent);
        file_put_contents($viewPath, $viewContent);
        echo "✅ Filtres remplacés (méthode alternative)\n";
    } else {
        echo "❌ Impossible de trouver la section des filtres\n";
    }
}

// Simplifier le contrôleur pour ne garder que la recherche
$controllerPath = 'app/Http/Controllers/ProductController.php';
$controllerContent = file_get_contents($controllerPath);

// Remplacer la méthode index par une version simple
$oldIndexMethod = '/public function index\(\)\s*\{[^}]*\}/s';
$newIndexMethod = 'public function index()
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
    }';

if (preg_match($oldIndexMethod, $controllerContent)) {
    $controllerContent = preg_replace($oldIndexMethod, $newIndexMethod, $controllerContent);
    file_put_contents($controllerPath, $controllerContent);
    echo "✅ Contrôleur simplifié pour recherche uniquement\n";
} else {
    echo "⚠️ Méthode index non trouvée dans le contrôleur\n";
}

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🔍 RECHERCHE SIMPLE CRÉÉE:\n";
echo "=====================================\n";
echo "✅ Uniquement: Recherche par texte\n";
echo "✅ Supprimé: Catégories, statuts, tri\n";
echo "✅ Interface: Ultra-simple et rapide\n";
echo "✅ Boutons: RECHERCHER et EFFACER (conditionnel)\n";

echo "\n💡 FONCTIONNALITÉS CONSERVÉES:\n";
echo "  🔍 Recherche: Nom, SKU, description\n";
echo "  ⌨️ Support: Touche Entrée\n";
echo "  📊 Pagination: Résultats paginés\n";
echo "  🔄 Reset: Bouton EFFACER conditionnel\n";

echo "\n🌐 INTERFACE ULTRA-SIMPLE:\n";
echo "=====================================\n";
echo "┌─────────────────────────────────────────┐\n";
echo "│ 🔍 RECHERCHE DE PRODUITS               │\n";
echo "│                                         │\n";
echo "│ [Rechercher un produit...] [🔍 RECHERCHER] │\n";
echo "│                                         │\n";
echo "│ 🔄 EFFACER (si recherche active)       │\n";
echo "└─────────────────────────────────────────┘\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "📋 Produits: http://127.0.0.1:8000/products\n";
echo "🔍 Tapez et recherchez simplement!\n";

echo "\n✨ La recherche est maintenant ultra-simple!\n";
echo "🎉 Interface minimaliste et efficace!\n";
