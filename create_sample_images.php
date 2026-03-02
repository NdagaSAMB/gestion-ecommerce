<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🎨 Création d'exemples d'images locales...\n\n";

// Créer des images de démonstration avec des couleurs et textes
$products = Illuminate\Support\Facades\DB::table('products')->get();

foreach ($products as $product) {
    $filename = 'product_' . $product->id . '.png';
    $localPath = 'storage/app/public/products/' . $filename;
    $publicPath = 'storage/products/' . $filename;
    
    // Créer une image simple avec GD
    $width = 400;
    $height = 300;
    
    $image = imagecreatetruecolor($width, $height);
    
    // Couleur de fond selon la catégorie
    $categoryColors = [
        1 => [52, 152, 219],   // Informatique - Bleu
        2 => [46, 204, 113],   // Téléphonie - Vert
        3 => [237, 137, 54],   // Tablettes - Orange
        4 => [156, 39, 176],   // Accessoires - Violet
        5 => [244, 63, 94]    // Montres - Rose
    ];
    
    $color = $categoryColors[$product->category_id] ?? [107, 114, 128];
    $bgColor = imagecolorallocate($image, $color[0], $color[1], $color[2]);
    $textColor = imagecolorallocate($image, 255, 255, 255);
    
    // Remplir le fond
    imagefill($image, 0, 0, $bgColor);
    
    // Ajouter un cercle au centre
    $circleColor = imagecolorallocatealpha($image, 255, 255, 255, 80);
    imagefilledellipse($image, $width/2, $height/2, 150, 150, $circleColor);
    
    // Ajouter le texte du produit
    $fontSize = 5;
    $text = strtoupper(substr($product->name, 0, 15));
    $textBox = imagettfbbox($fontSize, 0, 'arial.ttf', $text);
    $textWidth = $textBox[2] - $textBox[0];
    $textHeight = $textBox[1] - $textBox[7];
    
    $x = ($width - $textWidth) / 2;
    $y = ($height + $textHeight) / 2;
    
    // Si la police n'existe pas, utiliser une alternative
    if (!file_exists('arial.ttf')) {
        imagestring($image, 5, $x - 20, $y - 10, $text, $textColor);
    } else {
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, 'arial.ttf', $text);
    }
    
    // Sauvegarder l'image
    imagepng($image, $localPath);
    imagedestroy($image);
    
    // Mettre à jour la base de données
    Illuminate\Support\Facades\DB::table('products')
        ->where('id', $product->id)
        ->update(['image' => $publicPath]);
    
    echo "✅ {$product->name} -> $publicPath\n";
}

echo "\n🎉 Images locales créées avec succès !\n";
echo "📊 Résumé:\n";
echo "  - Images PNG créées: " . $products->count() . "\n";
echo "  - Stockage local: storage/app/public/products/\n";
echo "  - Accès web: public/storage/products/\n";
echo "  - Couleurs par catégorie\n\n";

echo "🌐 Accès: http://127.0.0.1:8000\n";
echo "👤 Login: nsamb2275@gmail.com / Mbaye2009\n";
