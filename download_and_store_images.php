<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "📥 Téléchargement et stockage local des images...\n\n";

// URLs d'images réelles pour les produits
$productImages = [
    1 => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&h=300&fit=crop', // MacBook Pro
    2 => 'https://images.unsplash.com/photo-1592286115803-a1c3b552ee43?w=400&h=300&fit=crop', // iPhone 15 Pro Max
    3 => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e597?w=400&h=300&fit=crop', // Samsung Galaxy S24 Ultra
    4 => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400&h=300&fit=crop', // iPad Air
    5 => 'https://images.unsplash.com/photo-1606220945770-fa8e08ee2a15?w=400&h=300&fit=crop', // AirPods Pro 2
    6 => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop', // Sony WH-1000XM5
    7 => 'https://images.unsplash.com/photo-1551816230-ef5deaed4a26?w=400&h=300&fit=crop', // Apple Watch Series 9
    8 => 'https://images.unsplash.com/photo-1579316760630-28e2bdc56c71?w=400&h=300&fit=crop', // Samsung Galaxy Watch 6
    9 => 'https://images.unsplash.com/photo-1598928424272-65e0c2447706?w=400&h=300&fit=crop', // Mac Studio M2
    10 => 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?w=400&h=300&fit=crop'  // Magic Keyboard
];

// Créer les dossiers nécessaires
$storagePath = 'storage/app/public/products';
if (!is_dir($storagePath)) {
    mkdir($storagePath, 0755, true);
    echo "✅ Dossier de stockage créé: $storagePath\n";
}

// Créer le lien symbolique pour le stockage public
if (!file_exists('public/storage')) {
    symlink('../storage/app/public', 'public/storage');
    echo "✅ Lien symbolique créé: public/storage\n";
}

$products = Illuminate\Support\Facades\DB::table('products')->get();

foreach ($products as $product) {
    if (isset($productImages[$product->id])) {
        $imageUrl = $productImages[$product->id];
        $filename = 'product_' . $product->id . '_' . time() . '.jpg';
        $localPath = $storagePath . '/' . $filename;
        $publicPath = 'storage/products/' . $filename;
        
        echo "📥 Téléchargement: {$product->name}\n";
        
        try {
            // Télécharger l'image avec cURL pour plus de fiabilité
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $imageUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            
            $imageData = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200 && $imageData) {
                // Sauvegarder l'image localement
                file_put_contents($localPath, $imageData);
                
                // Mettre à jour la base de données avec le chemin local
                Illuminate\Support\Facades\DB::table('products')
                    ->where('id', $product->id)
                    ->update(['image' => $publicPath]);
                
                echo "  ✅ Sauvegardé: $publicPath\n";
            } else {
                echo "  ❌ Erreur HTTP $httpCode\n";
                
                // Utiliser une image de secours
                $fallbackUrl = 'https://via.placeholder.com/400x300/4A90E2/FFFFFF?text=' . urlencode($product->name);
                Illuminate\Support\Facades\DB::table('products')
                    ->where('id', $product->id)
                    ->update(['image' => $fallbackUrl]);
                echo "  🔄 Image de secours utilisée\n";
            }
        } catch (Exception $e) {
            echo "  ❌ Erreur: " . $e->getMessage() . "\n";
        }
    }
}

echo "\n🎉 Téléchargement terminé !\n";
echo "📊 Résumé:\n";
echo "  - Images téléchargées localement\n";
echo "  - Stockage dans: storage/app/public/products/\n";
echo "  - Accès web: public/storage/products/\n";
echo "  - Base de données mise à jour\n\n";

echo "🌐 Accès: http://127.0.0.1:8000\n";
echo "👤 Login: nsamb2275@gmail.com / Mbaye2009\n";
