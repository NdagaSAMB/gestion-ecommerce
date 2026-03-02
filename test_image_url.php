<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🌐 Test des URLs d'images\n\n";

// Test de l'image du produit hermes
$imagePath = 'storage/products/aKle73HUY4InUNCFOy6szWYZHKeekyegRECyT2SG.jpg';
$url = asset($imagePath);

echo "URL de l'image hermes: $url\n";

// Vérifier si le fichier existe
$publicPath = 'public/' . $imagePath;
if (file_exists($publicPath)) {
    echo "✅ Fichier trouvé: $publicPath\n";
    echo "📏 Taille: " . number_format(filesize($publicPath) / 1024, 2) . " KB\n";
} else {
    echo "❌ Fichier non trouvé: $publicPath\n";
}

// Tester d'autres images uploadées
echo "\n📋 Autres images uploadées:\n";
$uploadImages = [
    'product_10_1772202601.jpg',
    'product_11_1772202364.jpg',
    'product_12_1772202365.jpg'
];

foreach ($uploadImages as $image) {
    $path = 'public/storage/products/' . $image;
    if (file_exists($path)) {
        $url = asset('storage/products/' . $image);
        echo "✅ $image: $url\n";
    } else {
        echo "❌ $image: Fichier non trouvé\n";
    }
}

echo "\n🎯 Test terminé!\n";
echo "🌐 Accès à l'application:\n";
echo "  URL: http://127.0.0.1:8000\n";
echo "  Produits: http://127.0.0.1:8000/products\n";
