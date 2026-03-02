<?php
/**
 * Script pour assigner automatiquement les images locales aux produits
 */

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔄 Assignation automatique des images\n\n";

// Récupérer tous les fichiers images dans storage/app/public/products/
$imageDir = storage_path('app/public/products');
$imageFiles = glob($imageDir . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);

echo "📁 Images trouvées: " . count($imageFiles) . "\n";

// Récupérer tous les produits
$products = Illuminate\Support\Facades\DB::table('products')->get();

foreach ($products as $index => $product) {
    if ($index < count($imageFiles)) {
        $imageFile = $imageFiles[$index];
        $imageName = basename($imageFile);
        
        // Mettre à jour le produit avec le chemin de l'image
        Illuminate\Support\Facades\DB::table('products')
            ->where('id', $product->id)
            ->update(['image' => 'products/' . $imageName]);
        
        echo "✅ {$product->name} -> products/{$imageName}\n";
    }
}

echo "\n🎯 Assignation terminée!\n";
echo "🌐 Vérifiez: http://127.0.0.1:8000/products\n";
