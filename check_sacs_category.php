<?php

echo "🔍 VÉRIFICATION DE LA CATÉGORIE 'SACS'\n\n";

require_once 'vendor/autoload.php';

// Démarrer l'application Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Utiliser le facade DB
use Illuminate\Support\Facades\DB;
use App\Models\Category;

echo "📋 Recherche de la catégorie 'sacs':\n";
echo str_repeat("=", 50) . "\n";

try {
    // Toutes les catégories
    echo "🔹 Toutes les catégories dans la base:\n";
    $categories = Category::orderBy('name')->get();
    
    foreach ($categories as $category) {
        $status = $category->is_active ? '✅' : '❌';
        $highlight = stripos($category->name, 'sac') !== false ? '👉' : '  ';
        echo "{$highlight} {$status} {$category->name} (ID: {$category->id})\n";
    }
    
    echo "\n🔍 Recherche spécifique:\n";
    
    // Recherche exacte
    $exact = Category::where('name', 'sacs')->first();
    if ($exact) {
        echo "✅ Catégorie 'sacs' trouvée - ID: {$exact->id}\n";
    } else {
        echo "❌ Catégorie 'sacs' NON trouvée (exacte)\n";
    }
    
    // Recherche partielle
    $partial = Category::whereRaw('LOWER(name) LIKE ?', ['%sac%'])->get();
    if ($partial->count() > 0) {
        echo "✅ Catégories contenant 'sac':\n";
        foreach ($partial as $cat) {
            echo "   • {$cat->name} (ID: {$cat->id})\n";
        }
    } else {
        echo "❌ Aucune catégorie contenant 'sac'\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}

echo "\n💡 Si la catégorie n'existe pas:\n";
echo "1. Allez sur: http://127.0.0.1:8000/categories/create\n";
echo "2. Nom: \"sacs\"\n";
echo "3. Description: \"Tous types de sacs\"\n";
echo "4. Cochez \"Catégorie active\"\n";
echo "5. Cliquez sur \"Créer la catégorie\"\n";

echo "\n✨ Vérification terminée!\n";
