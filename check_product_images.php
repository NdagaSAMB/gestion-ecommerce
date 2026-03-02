                                                                                <?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🖼️ Vérification des images des produits\n\n";

// 1. Vérifier les produits récents
echo "📦 Produits récents (dernière heure):\n";
$recentProducts = Illuminate\Support\Facades\DB::table('products')
    ->where('created_at', '>=', now()->subHour())
    ->orderBy('created_at', 'desc')
    ->get();

foreach ($recentProducts as $product) {
    echo "  - {$product->name} (ID: {$product->id})\n";
    echo "    Image: " . ($product->image ? $product->image : 'NULL') . "\n";
    echo "    Créé: {$product->created_at}\n\n";
}

// 2. Vérifier les fichiers d'images uploadés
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

// 3. Vérifier le lien symbolique
echo "\n🔗 Vérification du lien symbolique:\n";
if (is_link('public/storage')) {
    echo "  ✅ Lien symbolique public/storage existe\n";
    echo "  Cible: " . readlink('public/storage') . "\n";
} else {
    echo "  ❌ Lien symbolique manquant\n";
}

// 4. Vérifier l'accessibilité web
echo "\n🌐 Test d'accessibilité des images:\n";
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

// 5. Vérifier les permissions
echo "\n🔐 Permissions des dossiers:\n";
$paths = [
    'storage/app/public/products',
    'public/storage',
    'public/storage/products'
];

foreach ($paths as $path) {
    if (is_dir($path)) {
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        $writable = is_writable($path) ? 'OUI' : 'NON';
        echo "  $path: $perms (écriture: $writable)\n";
    } else {
        echo "  $path: (n'existe pas)\n";
    }
}

echo "\n🎯 Diagnostic terminé!\n";
echo "📋 Actions recommandées:\n";
echo "  1. Vérifier que l'image a bien été uploadée\n";
echo "  2. S'assurer que le lien symbolique fonctionne\n";
echo "  3. Tester l'URL de l'image directement\n";
echo "  4. Vérifier les permissions des dossiers\n\n";

echo "🌐 Accès à l'application:\n";
echo "  URL: http://127.0.0.1:8000\n";
echo "  Produits: http://127.0.0.1:8000/products\n";
