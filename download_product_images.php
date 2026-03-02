<?php
/**
 * Script pour télécharger des images réelles pour les produits
 * Utilisation: php download_product_images.php
 */

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🖼️  Téléchargement d'images réelles pour les produits\n\n";

// Liste des produits avec leurs URLs d'images réelles
$productsImages = [
    "Smartphone Pro" => "https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=400&fit=crop",
    "Laptop Ultra" => "https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=400&fit=crop", 
    "T-Shirt Premium" => "https://images.unsplash.com/photo-1521572163474-6814aecc334a?w=400&h=400&fit=crop",
    "Bascket" => "https://images.unsplash.com/photo-1546539785-716bf5b23cf5?w=400&h=400&fit=crop"
];

foreach ($productsImages as $productName => $imageUrl) {
    echo "📦 Traitement: $productName\n";
    
    // Trouver le produit dans la base de données
    $product = Illuminate\Support\Facades\DB::table('products')
        ->where('name', $productName)
        ->first();
    
    if ($product) {
        // Télécharger l'image
        $imageName = 'product_' . $product->id . '_' . time() . '.jpg';
        $imagePath = storage_path('app/public/products/' . $imageName);
        
        // Télécharger l'image avec cURL
        $ch = curl_init($imageUrl);
        $fp = fopen($imagePath, 'wb');
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        if (curl_exec($ch) && curl_getinfo($ch, CURLINFO_HTTP_CODE) == 200) {
            // Mettre à jour la base de données
            Illuminate\Support\Facades\DB::table('products')
                ->where('id', $product->id)
                ->update(['image' => 'products/' . $imageName]);
            
            echo "  ✅ Image téléchargée: $imageName\n";
            echo "  📂 Chemin: products/$imageName\n";
            echo "  🌐 URL: " . asset('storage/products/' . $imageName) . "\n";
        } else {
            echo "  ❌ Erreur de téléchargement\n";
        }
        
        curl_close($ch);
        fclose($fp);
    } else {
        echo "  ❌ Produit non trouvé: $productName\n";
    }
    echo "\n";
}

echo "🎯 Téléchargement terminé!\n";
echo "📋 Les images sont maintenant disponibles dans storage/app/public/products/\n";
echo "🌐 Accès aux produits: http://127.0.0.1:8000/products\n";
