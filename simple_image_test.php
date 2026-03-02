<?php

use App\Models\Product;

Route::get('/test-image-simple', function () {
    $product = Product::find(11);
    
    if (!$product) {
        return "<h1>Produit non trouve</h1>";
    }
    
    echo "<h1>Test Simple Image</h1>";
    echo "<p><strong>Produit:</strong> " . $product->name . "</p>";
    echo "<p><strong>Chemin image:</strong> " . $product->image . "</p>";
    echo "<p><strong>URL asset:</strong> " . asset($product->image) . "</p>";
    echo "<p><strong>URL /storage:</strong> /storage/" . $product->image . "</p>";
    
    // Verifier si le fichier existe
    $fullPath = public_path($product->image);
    $fileExists = file_exists($fullPath);
    echo "<p><strong>Fichier existe:</strong> " . ($fileExists ? 'OUI' : 'NON') . "</p>";
    echo "<p><strong>Chemin complet:</strong> " . $fullPath . "</p>";
    
    if ($fileExists) {
        echo "<p><strong>Taille:</strong> " . filesize($fullPath) . " octets</p>";
    }
    
    echo "<h2>Tests d'affichage:</h2>";
    
    // Test 1: asset()
    echo "<div style='border: 2px solid #007bff; padding: 10px; margin: 10px 0;'>";
    echo "<h3>Test 1: asset()</h3>";
    echo "<img src='" . asset($product->image) . "' alt='Test 1' style='max-width: 200px; border: 1px solid #ccc;' onerror='this.style.border=\"3px solid red\"; this.alt=\"ERREUR: \" + this.src;'>";
    echo "</div>";
    
    // Test 2: /storage direct
    echo "<div style='border: 2px solid #28a745; padding: 10px; margin: 10px 0;'>";
    echo "<h3>Test 2: /storage direct</h3>";
    echo "<img src='/storage/" . $product->image . "' alt='Test 2' style='max-width: 200px; border: 1px solid #ccc;' onerror='this.style.border=\"3px solid red\"; this.alt=\"ERREUR: \" + this.src;'>";
    echo "</div>";
    
    // Test 3: chemin relatif
    echo "<div style='border: 2px solid #ffc107; padding: 10px; margin: 10px 0;'>";
    echo "<h3>Test 3: chemin relatif</h3>";
    echo "<img src='" . $product->image . "' alt='Test 3' style='max-width: 200px; border: 1px solid #ccc;' onerror='this.style.border=\"3px solid red\"; this.alt=\"ERREUR: \" + this.src;'>";
    echo "</div>";
    
    echo "<script>";
    echo "console.log('Diagnostic image charge');";
    echo "console.log('Produit:', " . json_encode(['name' => $product->name, 'image' => $product->image]) . ");";
    echo "</script>";
    
    echo "<p><a href='/products'>Retour aux produits</a></p>";
});
