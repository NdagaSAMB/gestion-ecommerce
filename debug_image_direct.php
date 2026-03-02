<?php

echo "🔍 DIAGNOSTIC DIRECT DE L'IMAGE\n\n";

echo "📋 VÉRIFICATION COMPLÈTE:\n";
echo "=====================================\n";

// Vérifier si le produit existe
$product = \App\Models\Product::find(11);
if ($product) {
    echo "✅ Produit trouvé: {$product->name}\n";
    echo "📂 Chemin image: {$product->image}\n";
    echo "🌐 URL complète: " . asset($product->image) . "\n";
    
    // Vérifier si le fichier existe physiquement
    $fullPath = public_path($product->image);
    if (file_exists($fullPath)) {
        echo "✅ Fichier existe: {$fullPath}\n";
        echo "📏 Taille: " . filesize($fullPath) . " octets\n";
    } else {
        echo "❌ Fichier NON trouvé: {$fullPath}\n";
        
        // Vérifier d'autres chemins possibles
        $paths = [
            'public/storage/' . $product->image,
            'storage/app/public/' . $product->image,
            'public/' . $product->image,
            $product->image
        ];
        
        foreach ($paths as $path) {
            if (file_exists($path)) {
                echo "🎯 TROUVÉ: {$path}\n";
            } else {
                echo "❌ Non trouvé: {$path}\n";
            }
        }
    }
    
    // Vérifier le lien symbolique
    if (is_link('public/storage')) {
        $target = readlink('public/storage');
        echo "✅ Lien symbolique: public/storage -> {$target}\n";
    } else {
        echo "❌ Lien symbolique manquant\n";
    }
    
    // Vérifier les permissions
    if (is_dir('public/storage')) {
        $perms = substr(sprintf('%o', fileperms('public/storage')), -4);
        echo "📁 Permissions storage: {$perms}\n";
    }
    
} else {
    echo "❌ Produit 11 non trouvé\n";
}

echo "\n🌐 TEST DANS LE NAVIGATEUR:\n";
echo "=====================================\n";
echo "Ouvrez: http://127.0.0.1:8000/test-image-direct\n";
echo "Cette page va tester l'affichage de l'image directement\n";

// Créer une route de test simple
$testRoute = '<?php

use App\Models\Product;

Route::get('/test-image-direct', function () {
    $product = Product::find(11);
    
    if (!$product) {
        return "<h1>❌ Produit non trouvé</h1>";
    }
    
    $html = "<!DOCTYPE html>
    <html>
    <head>
        <title>Test Image Direct</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            .test-section { margin: 20px 0; padding: 20px; border: 2px solid #007bff; border-radius: 10px; }
            .image-container { width: 300px; height: 200px; border: 2px solid #28a745; margin: 10px 0; }
            img { max-width: 100%; max-height: 100%; }
            .debug-info { background: #f8f9fa; padding: 10px; margin: 10px 0; border-radius: 5px; }
        </style>
    </head>
    <body>
        <h1>🔍 Test Direct de l'Image</h1>
        
        <div class=\"test-section\">
            <h2>📋 Informations du produit:</h2>
            <div class=\"debug-info\">
                <strong>ID:</strong> " . $product->id . "<br>
                <strong>Nom:</strong> " . $product->name . "<br>
                <strong>Chemin image:</strong> " . $product->image . "<br>
                <strong>URL asset():</strong> " . asset($product->image) . "<br>
                <strong>URL /storage/:</strong> /storage/" . $product->image . "<br>
            </div>
        </div>
        
        <div class=\"test-section\">
            <h2>🖼️ Test 1: Avec asset()</h2>
            <div class=\"image-container\">
                <img src=\"" . asset($product->image) . "\" alt=\"Test 1\">
            </div>
        </div>
        
        <div class=\"test-section\">
            <h2>🖼️ Test 2: Avec /storage/ direct</h2>
            <div class=\"image-container\">
                <img src=\"/storage/" . $product->image . "\" alt=\"Test 2\">
            </div>
        </div>
        
        <div class=\"test-section\">
            <h2>🖼️ Test 3: Chemin relatif</h2>
            <div class=\"image-container\">
                <img src=\"" . $product->image . "\" alt=\"Test 3\">
            </div>
        </div>
        
        <div class=\"test-section\">
            <h2>🔍 Vérification fichier</h2>
            <div class=\"debug-info\">
                <strong>Fichier existe:</strong> " . (file_exists(public_path($product->image)) ? "OUI" : "NON") . "<br>
                <strong>Chemin complet:</strong> " . public_path($product->image) . "<br>
                <strong>Taille:</strong> " . (file_exists(public_path($product->image)) ? filesize(public_path($product->image)) . " octets" : "N/A") . "<br>
            </div>
        </div>
        
        <div class=\"test-section\">
            <h2>🌐 Retour aux produits</h2>
            <a href=\"/products\" style=\"
                display: inline-block;
                padding: 10px 20px;
                background: #007bff;
                color: white;
                text-decoration: none;
                border-radius: 5px;
            \">📋 Retour aux produits</a>
        </div>
        
        <script>
            // Log des erreurs de chargement d'images
            document.addEventListener(\"DOMContentLoaded\", function() {
                const images = document.querySelectorAll(\"img\");
                images.forEach(function(img, index) {
                    img.onload = function() {
                        console.log(\"Image \" + (index + 1) + \" chargée:\", this.src);
                    };
                    img.onerror = function() {
                        console.error(\"Image \" + (index + 1) + \" erreur:\", this.src);
                        this.style.border = \"3px solid red\";
                        this.alt = \"ERREUR: \" + this.src;
                    };
                });
            });
        </script>
    </body>
    </html>";
    
    return $html;
});';

file_put_contents('routes/test_image_direct.php', $testRoute);

// Ajouter la route au web.php
$webPath = 'routes/web.php';
$webContent = file_get_contents($webPath);
if (strpos($webContent, 'test-image-direct') === false) {
    $webContent .= "\n// Route de test direct pour les images\nrequire __DIR__.'/test_image_direct.php';\n";
    file_put_contents($webPath, $webContent);
    echo "✅ Route de test ajoutée\n";
}

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🔍 DIAGNOSTIC TERMINÉ:\n";
echo "=====================================\n";
echo "✅ Vérification complète du système d'images\n";
echo "✅ Route de test créée: /test-image-direct\n";
echo "✅ Page de diagnostic disponible\n";

echo "\n🌐 ACCÈS POUR TESTER:\n";
echo "=====================================\n";
echo "📋 Produits: http://127.0.0.1:8000/products\n";
echo "🔍 Test direct: http://127.0.0.1:8000/test-image-direct\n";
echo "📝 Console F12: Ouvrez pour voir les logs\n";

echo "\n✨ Diagnostic complet créé!\n";
echo "🎉 Le problème va être identifié précisément!\n";
