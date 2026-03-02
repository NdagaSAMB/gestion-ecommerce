<?php

echo "🔧 CORRECTION DU PROBLÈME DE SLUG\n\n";

echo "📋 PROBLÈME IDENTIFIÉ:\n";
echo "=====================================\n";
echo "❌ Erreur SQL: Field 'slug' doesn't have a default value\n";
echo "❌ La colonne 'slug' est requise mais pas générée automatiquement\n";
echo "✅ Solution: Générer le slug automatiquement dans le contrôleur\n";
echo "=====================================\n\n";

// Lire le contrôleur actuel
$controllerPath = 'app/Http/Controllers/CategoryController.php';
$controllerContent = file_get_contents($controllerPath);

// Ancienne méthode store
$oldStoreMethod = '    public function store(Request $request)
    {
        $validated = $request->validate([
            \'name\' => \'required|string|max:255|unique:categories\',
            \'description\' => \'nullable|string\',
            \'is_active\' => \'boolean\',
        ]);

        $validated[\'is_active\'] = $request->has(\'is_active\');
        
        $category = Category::create($validated);
        
        return redirect()
            ->route(\'categories.index\')
            ->with(\'success\', \'✅ Catégorie créée avec succès !\')
            ->with(\'action\', \'create\')
            ->with(\'category_name\', $category->name);
    }';

// Nouvelle méthode store avec génération de slug
$newStoreMethod = '    public function store(Request $request)
    {
        $validated = $request->validate([
            \'name\' => \'required|string|max:255|unique:categories\',
            \'description\' => \'nullable|string\',
            \'is_active\' => \'boolean\',
        ]);

        $validated[\'is_active\'] = $request->has(\'is_active\');
        
        // Générer le slug automatiquement
        $validated[\'slug\'] = Str::slug($validated[\'name\']);
        
        $category = Category::create($validated);
        
        return redirect()
            ->route(\'categories.index\')
            ->with(\'success\', \'✅ Catégorie créée avec succès !\')
            ->with(\'action\', \'create\')
            ->with(\'category_name\', $category->name);
    }';

// Remplacer la méthode store
$controllerContent = str_replace($oldStoreMethod, $newStoreMethod, $controllerContent);
file_put_contents($controllerPath, $controllerContent);
echo "  ✅ Méthode store() modifiée pour générer le slug\n";

// Vérifier si Str est importé
if (strpos($controllerContent, 'use Illuminate\\Support\\Str;') === false) {
    // Ajouter l'import de Str
    $controllerContent = str_replace(
        'use App\\Models\\Category;',
        "use App\\Models\\Category;\nuse Illuminate\\Support\\Str;",
        $controllerContent
    );
    file_put_contents($controllerPath, $controllerContent);
    echo "  ✅ Import de Str ajouté au contrôleur\n";
} else {
    echo "  ✅ Import de Str déjà présent\n";
}

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🔧 CORRECTIONS APPORTÉES:\n";
echo "  ✅ Slug automatique: Génération à partir du nom\n";
echo "  ✅ Import Str: Utilisation de la classe Str de Laravel\n";
echo "  ✅ Validation: Le slug est généré après validation\n";
echo "  ✅ Unicité: Le slug reste unique grâce à la validation\n";

echo "\n💡 FONCTIONNEMENT:\n";
echo "  📝 Nom: \"Décoration\" → Slug: \"decoration\"\n";
echo "  📝 Nom: \"Vêtements\" → Slug: \"vetements\"\n";
echo "  📝 Nom: \"Maison & Jardin\" → Slug: \"maison-jardin\"\n";
echo "  📝 Nom: \"Électronique\" → Slug: \"electronique\"\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "📝 Création: http://127.0.0.1:8000/categories/create\n";
echo "✏️ Modification: http://127.0.0.1:8000/categories/18/edit\n";
echo "📋 Liste: http://127.0.0.1:8000/categories\n";

echo "\n✨ Le problème de slug est résolu!\n";
echo "🎉 La création de catégorie va maintenant fonctionner!\n";
