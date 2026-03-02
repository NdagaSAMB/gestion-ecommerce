<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "📦 Produits récents (dernière heure):\n";

$products = Illuminate\Support\Facades\DB::table('products')
    ->where('created_at', '>=', now()->subHour())
    ->orderBy('created_at', 'desc')
    ->get();

foreach ($products as $product) {
    echo "Produit: {$product->name} - Image: " . ($product->image ?? 'NULL') . "\n";
    echo "  ID: {$product->id}\n";
    echo "  SKU: {$product->sku}\n";
    echo "  Prix: {$product->price} XOF\n";
    echo "  Stock: {$product->stock}\n";
    echo "  Créé: {$product->created_at}\n\n";
}

if ($products->count() === 0) {
    echo "Aucun produit créé dans la dernière heure.\n";
    
    // Afficher les 5 produits les plus récents
    echo "\n📦 5 produits les plus récents:\n";
    $recentProducts = Illuminate\Support\Facades\DB::table('products')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
    
    foreach ($recentProducts as $product) {
        echo "Produit: {$product->name} - Image: " . ($product->image ?? 'NULL') . "\n";
        echo "  ID: {$product->id} - Créé: {$product->created_at}\n\n";
    }
}

// Vérifier les fichiers d'images
echo "📁 Fichiers d'images dans storage/app/public/products/:\n";
$storagePath = 'storage/app/public/products';

if (is_dir($storagePath)) {
    $files = scandir($storagePath);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $fullPath = $storagePath . '/' . $file;
            $size = filesize($fullPath);
            echo "  - $file (" . number_format($size / 1024, 2) . " KB)\n";
        }
    }
} else {
    echo "  ❌ Dossier non trouvé\n";
}

// Vérifier le lien symbolique
echo "\n🔗 Vérification du lien symbolique:\n";
if (is_link('public/storage')) {
    echo "  ✅ Lien symbolique public/storage existe\n";
    echo "  Cible: " . readlink('public/storage') . "\n";
} else {
    echo "  ❌ Lien symbolique manquant\n";
}

echo "\n🌐 Test d'accès aux images:\n";
$products = Illuminate\Support\Facades\DB::table('products')->whereNotNull('image')->get();

foreach ($products as $product) {
    if (str_starts_with($product->image, 'storage/')) {
        $publicPath = 'public/' . $product->image;
        
        if (file_exists($publicPath)) {
            $url = asset($product->image);
            echo "  ✅ {$product->name}: $url\n";
        } else {
            echo "  ❌ {$product->name}: Fichier manquant - $publicPath\n";
        }
    } else {
        echo "  ℹ️  {$product->name}: Image externe - {$product->image}\n";
    }
}
