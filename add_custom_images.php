<?php

echo "📝 Ajout d\'images personnalisées\n\n";

// 1. Afficher les produits actuels et leurs images
echo "📦 État actuel des produits:\n";
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$products = Illuminate\Support\Facades\DB::table('products')->get();
foreach ($products as $product) {
    echo "🆔 ID: {$product->id} - {$product->name}\n";
    if ($product->image) {
        if (str_starts_with($product->image, 'http')) {
            echo "  🖼️  Image: URL externe\n";
        } else {
            echo "  🖼️  Image: {$product->image}\n";
            echo "  🌐 URL: " . asset('storage/' . $product->image) . "\n";
        }
    } else {
        echo "  🖼️  Image: Aucune\n";
    }
    echo "\n";
}

// 2. Instructions pour ajouter vos propres images
echo "📋 Comment ajouter vos propres images:\n\n";

echo "🎯 **Méthode 1: Via l\'interface web (recommandée)**\n";
echo "1. Allez sur: http://127.0.0.1:8000/products\n";
echo "2. Cliquez sur \"Modifier\" pour le produit souhaité\n";
echo "3. Cliquez sur \"Choisir un fichier\" pour sélectionner votre image\n";
echo "4. Cliquez sur \"Mettre à jour\"\n\n";

echo "🎯 **Méthode 2: Manuelle (copier des fichiers)**\n";
echo "1. Copiez vos images dans le dossier: storage/app/public/products/\n";
echo "2. Nommez vos images: product_1.jpg, product_2.jpg, etc.\n";
echo "3. Mettez à jour la base de données avec:\n\n";

echo "   -- Pour le produit 1:\n";
echo "   UPDATE products SET image = \'products/votre_image_1.jpg\' WHERE id = 1;\n\n";

echo "   -- Pour le produit 2:\n";
echo "   UPDATE products SET image = \'products/votre_image_2.jpg\' WHERE id = 2;\n\n";

echo "🎯 **Méthode 3: Script automatique**\n";
echo "1. Placez vos images dans: storage/app/public/products/\n";
echo "2. Exécutez: php auto_assign_images.php\n\n";

// 3. Créer un script pour assigner automatiquement les images
$autoScript = '<?php
/**
 * Script pour assigner automatiquement les images locales aux produits
 */

require_once __DIR__ . \'/vendor/autoload.php\';

$app = require_once __DIR__ . \'/bootstrap/app.php\';
$app->make(\'Illuminate\Contracts\Console\Kernel\')->bootstrap();

echo "🔄 Assignation automatique des images\\n\\n";

// Récupérer tous les fichiers images dans storage/app/public/products/
$imageDir = storage_path(\'app/public/products\');
$imageFiles = glob($imageDir . \'/*.{jpg,jpeg,png,gif,webp}\', GLOB_BRACE);

echo "📁 Images trouvées: " . count($imageFiles) . "\\n";

// Récupérer tous les produits
$products = Illuminate\\Support\\Facades\\DB::table(\'products\')->get();

foreach ($products as $index => $product) {
    if ($index < count($imageFiles)) {
        $imageFile = $imageFiles[$index];
        $imageName = basename($imageFile);
        
        // Mettre à jour le produit avec le chemin de l\'image
        Illuminate\\Support\\Facades\\DB::table(\'products\')
            ->where(\'id\', $product->id)
            ->update([\'image\' => \'products/\' . $imageName]);
        
        echo "✅ {$product->name} -> products/{$imageName}\\n";
    }
}

echo "\\n🎯 Assignation terminée!\\n";
echo "🌐 Vérifiez: http://127.0.0.1:8000/products\\n";
';

file_put_contents('auto_assign_images.php', $autoScript);
echo "✅ Script créé: auto_assign_images.php\n\n";

echo "📂 **Dossier de stockage des images:**\n";
echo "   storage/app/public/products/\n";
echo "   (accessible via: http://127.0.0.1:8000/storage/products/)\n\n";

echo "🎨 **Formats d\'images supportés:**\n";
echo "   - JPG/JPEG\n";
echo "   - PNG\n";
echo "   - GIF\n";
echo "   - WEBP\n\n";

echo "💡 **Conseils:**\n";
echo "   - Utilisez des images carrées (ex: 400x400px)\n";
echo "   - Optimisez les images pour un chargement rapide\n";
echo "   - Nommez vos fichiers de manière descriptive\n\n";

echo "🌐 **Accès rapide:**\n";
echo "   Produits: http://127.0.0.1:8000/products\n";
echo "   Ajouter produit: http://127.0.0.1:8000/products/create\n";
