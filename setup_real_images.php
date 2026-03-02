<?php

echo "🖼️  Configuration pour images réelles\n\n";

// 1. Créer les dossiers nécessaires
echo "📁 Création des dossiers:\n";
$dirs = [
    'storage/app/public/products',
    'public/images/products'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        echo "  ✅ Créé: $dir\n";
    } else {
        echo "  ✅ Existe: $dir\n";
    }
}

// 2. Vérifier le lien symbolique
echo "\n🔗 Vérification du lien symbolique:\n";
if (is_link('public/storage')) {
    echo "  ✅ Lien symbolique public/storage existe\n";
} else {
    echo "  🔧 Création du lien symbolique...\n";
    passthru('php artisan storage:link');
}

// 3. Créer un script pour télécharger des images depuis des URLs
echo "\n📝 Création du script de téléchargement:\n";
$downloadScript = '<?php
/**
 * Script pour télécharger des images réelles pour les produits
 * Utilisation: php download_product_images.php
 */

require_once __DIR__ . \'/vendor/autoload.php\';

$app = require_once __DIR__ . \'/bootstrap/app.php\';
$app->make(\'Illuminate\Contracts\Console\Kernel\')->bootstrap();

echo "🖼️  Téléchargement d\'images réelles pour les produits\\n\\n";

// Liste des produits avec leurs URLs d\'images réelles
$productsImages = [
    "Smartphone Pro" => "https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=400&fit=crop",
    "Laptop Ultra" => "https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=400&fit=crop", 
    "T-Shirt Premium" => "https://images.unsplash.com/photo-1521572163474-6814aecc334a?w=400&h=400&fit=crop",
    "Bascket" => "https://images.unsplash.com/photo-1546539785-716bf5b23cf5?w=400&h=400&fit=crop"
];

foreach ($productsImages as $productName => $imageUrl) {
    echo "📦 Traitement: $productName\\n";
    
    // Trouver le produit dans la base de données
    $product = Illuminate\\Support\\Facades\\DB::table(\'products\')
        ->where(\'name\', $productName)
        ->first();
    
    if ($product) {
        // Télécharger l\'image
        $imageName = \'product_\' . $product->id . \'_\' . time() . \'.jpg\';
        $imagePath = storage_path(\'app/public/products/\' . $imageName);
        
        // Télécharger l\'image avec cURL
        $ch = curl_init($imageUrl);
        $fp = fopen($imagePath, \'wb\');
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        if (curl_exec($ch) && curl_getinfo($ch, CURLINFO_HTTP_CODE) == 200) {
            // Mettre à jour la base de données
            Illuminate\\Support\\Facades\\DB::table(\'products\')
                ->where(\'id\', $product->id)
                ->update([\'image\' => \'products/\' . $imageName]);
            
            echo "  ✅ Image téléchargée: $imageName\\n";
            echo "  📂 Chemin: products/$imageName\\n";
            echo "  🌐 URL: " . asset(\'storage/products/\' . $imageName) . "\\n";
        } else {
            echo "  ❌ Erreur de téléchargement\\n";
        }
        
        curl_close($ch);
        fclose($fp);
    } else {
        echo "  ❌ Produit non trouvé: $productName\\n";
    }
    echo "\\n";
}

echo "🎯 Téléchargement terminé!\\n";
echo "📋 Les images sont maintenant disponibles dans storage/app/public/products/\\n";
echo "🌐 Accès aux produits: http://127.0.0.1:8000/products\\n";
';

file_put_contents('download_product_images.php', $downloadScript);
echo "  ✅ Script créé: download_product_images.php\n";

// 4. Créer un guide pour ajouter manuellement des images
echo "\n📋 Guide pour ajouter vos propres images:\n";
echo "1. **Méthode automatique** (recommandée):\n";
echo "   php download_product_images.php\n\n";

echo "2. **Méthode manuelle**:\n";
echo "   - Placez vos images dans: storage/app/public/products/\n";
echo "   - Nommez-les: product_1.jpg, product_2.jpg, etc.\n";
echo "   - Mettez à jour la base de données:\n";
echo "     UPDATE products SET image = \'products/product_1.jpg\' WHERE id = 1;\n\n";

echo "3. **Via l\'interface web**:\n";
echo "   - Allez sur: http://127.0.0.1:8000/products\n";
echo "   - Cliquez sur \"Modifier\" pour un produit\n";
echo "   - Uploadez votre image via le formulaire\n\n";

echo "🎯 Configuration terminée!\n";
echo "📁 Dossiers créés: storage/app/public/products/\n";
echo "🔗 Lien symbolique: public/storage -> storage/app/public\n";
echo "📝 Script prêt: download_product_images.php\n";
