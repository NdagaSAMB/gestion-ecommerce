<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🖼️ Correction simple des images...\n\n";

// Mettre à jour tous les produits avec des images placeholder cohérentes
$products = Illuminate\Support\Facades\DB::table('products')->get();

foreach ($products as $product) {
    // Créer une URL placeholder avec le nom du produit
    $placeholderUrl = 'https://via.placeholder.com/400x300/';
    
    // Couleur selon la catégorie
    $categoryColors = [
        1 => '4A90E2', // Informatique - Bleu
        2 => '5CB85C', // Téléphonie - Vert
        3 => 'F0AD4E', // Tablettes - Orange
        4 => '9B59B6', // Accessoires - Violet
        5 => 'F44772'  // Montres - Rose
    ];
    
    $color = $categoryColors[$product->category_id] ?? '6B7280';
    $text = urlencode(substr($product->name, 0, 20));
    
    $imageUrl = $placeholderUrl . $color . '/FFFFFF?text=' . $text;
    
    // Mettre à jour la base de données
    Illuminate\Support\Facades\DB::table('products')
        ->where('id', $product->id)
        ->update(['image' => $imageUrl]);
    
    echo "✅ {$product->name} -> Image placeholder\n";
}

echo "\n🎉 Images mises à jour avec succès !\n";
echo "📊 Résumé:\n";
echo "  - Images placeholder créées\n";
echo "  - Couleurs par catégorie\n";
echo "  - URLs directes (pas de stockage local)\n";
echo "  - Compatible avec la vue actuelle\n\n";

echo "🌐 Accès: http://127.0.0.1:8000\n";
echo "👤 Login: nsamb2275@gmail.com / Mbaye2009\n";
