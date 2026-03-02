<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🖼️ Correction du système d'images et stockage...\n\n";

// 1. Créer les dossiers de stockage
$storagePaths = [
    'storage/app/public/products',
    'public/storage',
    'public/images/products'
];

foreach ($storagePaths as $path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
        echo "✅ Dossier créé: $path\n";
    } else {
        echo "ℹ️  Dossier existe déjà: $path\n";
    }
}

// 2. Créer le lien symbolique pour le stockage public
if (!file_exists('public/storage')) {
    symlink('../storage/app/public', 'public/storage');
    echo "✅ Lien symbolique créé: public/storage\n";
}

// 3. Télécharger et sauvegarder les images localement
$products = Illuminate\Support\Facades\DB::table('products')->get();

echo "\n📥 Téléchargement des images...\n";

foreach ($products as $product) {
    if ($product->image && str_contains($product->image, 'unsplash.com')) {
        // Générer un nom de fichier unique
        $filename = 'product_' . $product->id . '_' . time() . '.jpg';
        $localPath = 'storage/app/public/products/' . $filename;
        $publicPath = 'storage/products/' . $filename;
        
        // Télécharger l'image
        try {
            $imageContent = file_get_contents($product->image);
            if ($imageContent) {
                file_put_contents($localPath, $imageContent);
                
                // Mettre à jour la base de données avec le chemin local
                Illuminate\Support\Facades\DB::table('products')
                    ->where('id', $product->id)
                    ->update(['image' => $publicPath]);
                
                echo "  ✅ {$product->name} -> $publicPath\n";
            }
        } catch (Exception $e) {
            echo "  ❌ Erreur pour {$product->name}: " . $e->getMessage() . "\n";
        }
    }
}

// 4. Mettre à jour les produits sans images
echo "\n🖼️ Attribution d'images par défaut...\n";
$productsWithoutImages = Illuminate\Support\Facades\DB::table('products')->whereNull('image')->get();

foreach ($productsWithoutImages as $product) {
    $defaultImage = 'https://via.placeholder.com/400x300/cccccc/666666?text=' . urlencode($product->name);
    Illuminate\Support\Facades\DB::table('products')
        ->where('id', $product->id)
        ->update(['image' => $defaultImage]);
    echo "  ✅ {$product->name} -> Image par défaut\n";
}

// 5. Créer le lien de stockage si nécessaire
echo "\n🔗 Configuration du stockage...\n";
if (!file_exists('public/storage')) {
    echo "Création du lien de stockage manuel...\n";
    // Créer le lien manuellement si symlink échoue
    if (is_dir('storage/app/public')) {
        // Copier les fichiers au lieu de symlink (pour Windows)
        recurse_copy('storage/app/public', 'public/storage');
        echo "✅ Fichiers copiés vers public/storage\n";
    }
}

echo "\n🎉 Système d'images configuré !\n";
echo "📊 Résumé:\n";
echo "  - Dossiers créés\n";
echo "  - Images téléchargées localement\n";
echo "  - Base de données mise à jour\n";
echo "  - Stockage configuré\n\n";

// Fonction récursive pour copier les dossiers
function recurse_copy($src, $dst) {
    $dir = opendir($src);
    @mkdir($dst);
    while (false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            if (is_dir($src . '/' . $file)) {
                recurse_copy($src . '/' . $file, $dst . '/' . $file);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
    closedir($dir);
}

echo "🌐 Accès: http://127.0.0.1:8000\n";
echo "👤 Login: nsamb2275@gmail.com / Mbaye2009\n";
