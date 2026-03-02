<?php

echo "🔍 Diagnostic du problème d'upload d'images\n\n";

// 1. Vérifier la configuration actuelle
echo "⚙️  Configuration actuelle:\n";
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Vérifier les produits et leurs images
$products = Illuminate\Support\Facades\DB::table('products')->get();
echo "📦 Produits trouvés: " . $products->count() . "\n\n";

foreach ($products as $product) {
    echo "🆔 ID: {$product->id} - {$product->name}\n";
    echo "  🖼️  Image: " . ($product->image ?: 'Aucune') . "\n";
    
    if ($product->image) {
        if (str_starts_with($product->image, 'http')) {
            echo "  🌐 Type: URL externe\n";
            echo "  🔗 Lien: {$product->image}\n";
        } else {
            echo "  📁 Type: Image locale\n";
            $storagePath = storage_path('app/public/' . $product->image);
            $publicPath = public_path('storage/' . $product->image);
            $assetPath = asset('storage/' . $product->image);
            
            echo "  📂 Storage: $storagePath\n";
            echo "  📂 Public: $publicPath\n";
            echo "  🌐 Asset: $assetPath\n";
            
            // Vérifier si le fichier existe
            if (file_exists($storagePath)) {
                echo "  ✅ Fichier storage: Existe\n";
                echo "  📊 Taille: " . filesize($storagePath) . " octets\n";
            } else {
                echo "  ❌ Fichier storage: Manquant\n";
            }
            
            if (file_exists($publicPath)) {
                echo "  ✅ Fichier public: Existe\n";
            } else {
                echo "  ❌ Fichier public: Manquant\n";
            }
            
            // Vérifier le lien symbolique
            if (is_link('public/storage')) {
                echo "  ✅ Lien symbolique: OK\n";
                $target = readlink('public/storage');
                echo "  🎯 Cible: $target\n";
            } else {
                echo "  ❌ Lien symbolique: Manquant\n";
            }
        }
    }
    echo "\n";
}

// 2. Vérifier le lien symbolique
echo "🔗 Vérification du lien symbolique:\n";
if (is_link('public/storage')) {
    echo "  ✅ Lien symbolique existe\n";
    $target = readlink('public/storage');
    echo "  🎯 Cible: $target\n";
    
    if (is_dir('public/storage')) {
        echo "  ✅ Dossier accessible\n";
    } else {
        echo "  ❌ Dossier inaccessible\n";
    }
} else {
    echo "  ❌ Lien symbolique manquant\n";
    echo "  🔧 Création du lien symbolique...\n";
    passthru('php artisan storage:link');
}

// 3. Vérifier les permissions
echo "\n📋 Vérification des permissions:\n";
$storageDir = 'storage/app/public';
if (is_dir($storageDir)) {
    echo "  📁 Dossier storage: $storageDir\n";
    if (is_writable($storageDir)) {
        echo "  ✅ Écriture: Autorisée\n";
    } else {
        echo "  ❌ Écriture: Refusée\n";
    }
} else {
    echo "  ❌ Dossier storage: Manquant\n";
}

// 4. Tester l'upload avec une image test
echo "\n🧪 Test d'upload:\n";
$testImageContent = file_get_contents('https://picsum.photos/seed/test/200/200.jpg');
if ($testImageContent) {
    $testImagePath = storage_path('app/public/test_upload.jpg');
    if (file_put_contents($testImagePath, $testImageContent)) {
        echo "  ✅ Image test créée: test_upload.jpg\n";
        echo "  🌐 URL: " . asset('storage/test_upload.jpg') . "\n";
        
        // Mettre à jour un produit avec l'image test
        Illuminate\Support\Facades\DB::table('products')
            ->where('id', 1)
            ->update(['image' => 'test_upload.jpg']);
        
        echo "  ✅ Produit 1 mis à jour avec image test\n";
    } else {
        echo "  ❌ Erreur création image test\n";
    }
} else {
    echo "  ❌ Erreur téléchargement image test\n";
}

// 5. Vérifier la configuration de l'affichage dans les vues
echo "\n🎨 Vérification des vues:\n";
$productsIndexPath = 'resources/views/products/index.blade.php';
if (file_exists($productsIndexPath)) {
    $viewContent = file_get_contents($productsIndexPath);
    
    if (strpos($viewContent, 'asset(\'storage/') !== false) {
        echo "  ✅ Vue utilise asset('storage/')\n";
    } else {
        echo "  ❌ Vue n'utilise pas asset('storage/')\n";
    }
    
    if (strpos($viewContent, 'str_starts_with') !== false) {
        echo "  ✅ Vue vérifie str_starts_with\n";
    } else {
        echo "  ❌ Vue ne vérifie pas str_starts_with\n";
    }
} else {
    echo "  ❌ Vue products/index.blade.php non trouvée\n";
}

echo "\n🎯 Diagnostic terminé!\n";
echo "📋 Solutions possibles:\n";
echo "  1. Vérifiez que vos images sont dans storage/app/public/\n";
echo "  2. Assurez-vous que le lien symbolique public/storage existe\n";
echo "  3. Utilisez asset('storage/votre_image.jpg') dans les vues\n";
echo "  4. Vérifiez les permissions du dossier storage\n";

echo "\n🌐 Testez l'affichage:\n";
echo "  URL: http://127.0.0.1:8000/products\n";
echo "  Image test: http://127.0.0.1:8000/storage/test_upload.jpg\n";
