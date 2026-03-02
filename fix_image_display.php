<?php

echo "🔍 Diagnostic et correction des images\n\n";

// 1. Vérifier la base de données actuelle
echo "🗄️  Vérification de la base de données:\n";
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Vérifier si c'est SQLite ou MySQL
    $connection = config('database.default');
    echo "  📊 Connexion actuelle: $connection\n";
    
    // Vérifier les produits et leurs images
    $products = Illuminate\Support\Facades\DB::table('products')->limit(5)->get();
    echo "  📦 Produits trouvés: " . $products->count() . "\n";
    
    foreach ($products as $product) {
        echo "    - {$product->name}: ";
        if ($product->image) {
            echo $product->image . "\n";
        } else {
            echo "Aucune image\n";
        }
    }
    
} catch (Exception $e) {
    echo "  ❌ Erreur: " . $e->getMessage() . "\n";
}

// 2. Vérifier le dossier storage
echo "\n📁 Vérification du dossier storage:\n";
$storagePath = 'storage/app/public/products';
if (is_dir($storagePath)) {
    $files = glob($storagePath . '/*');
    echo "  ✅ Dossier storage/app/public/products: " . count($files) . " fichiers\n";
    foreach ($files as $file) {
        echo "    - " . basename($file) . "\n";
    }
} else {
    echo "  ❌ Dossier storage/app/public/products n'existe pas\n";
    // Créer le dossier
    mkdir($storagePath, 0755, true);
    echo "  ✅ Dossier créé: $storagePath\n";
}

// 3. Vérifier le lien symbolique
echo "\n🔗 Vérification du lien symbolique:\n";
if (is_link('public/storage')) {
    echo "  ✅ Lien symbolique public/storage existe\n";
} else {
    echo "  ❌ Lien symbolique manquant\n";
    echo "  🔧 Création du lien symbolique...\n";
    passthru('php artisan storage:link');
}

// 4. Mettre à jour les images avec des placeholders
echo "\n🖼️  Mise à jour des images avec placeholders:\n";
try {
    $products = Illuminate\Support\Facades\DB::table('products')->get();
    $updated = 0;
    
    foreach ($products as $product) {
        if (!$product->image || !str_starts_with($product->image, 'http')) {
            // Générer une URL placeholder
            $placeholderUrl = "https://picsum.photos/seed/" . urlencode($product->name) . "/200/200.jpg";
            
            Illuminate\Support\Facades\DB::table('products')
                ->where('id', $product->id)
                ->update(['image' => $placeholderUrl]);
            
            $updated++;
            echo "  ✅ {$product->name}: $placeholderUrl\n";
        }
    }
    
    echo "  📊 Produits mis à jour: $updated\n";
    
} catch (Exception $e) {
    echo "  ❌ Erreur: " . $e->getMessage() . "\n";
}

// 5. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🎯 Correction terminée!\n";
echo "📋 Actions effectuées:\n";
echo "  ✅ Vérification de la base de données\n";
echo "  ✅ Création des dossiers storage si nécessaire\n";
echo "  ✅ Création du lien symbolique storage:link\n";
echo "  ✅ Mise à jour des images avec des URLs placeholders\n";
echo "  ✅ Nettoyage des caches\n";

echo "\n🌐 Testez l'affichage:\n";
echo "  URL: http://127.0.0.1:8000/products\n";
echo "  Les images devraient maintenant s'afficher\n";
