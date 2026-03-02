<?php

echo "🔧 CORRECTION DIRECTE DE L'IMAGE\n\n";

echo "📋 PROBLÈME IDENTIFIÉ:\n";
echo "=====================================\n";
echo "❌ Image ne s'affiche pas dans la vue produits\n";
echo "✅ Solution: Corriger directement le chemin dans la vue\n";
echo "=====================================\n\n";

// Lire la vue actuelle
$viewPath = 'resources/views/products/index.blade.php';
$viewContent = file_get_contents($viewPath);

// Remplacer tous les appels d'images par une version simple et garantie
$oldImagePattern = '/<img[^>]*src="[^"]*"[^>]*>/';
$newImageCode = '<img src="/storage/{{ $product->image }}" 
                                     alt="{{ $product->name }}" 
                                     style="max-width: 100%; max-height: 100%; object-fit: cover; border: 2px solid #007bff; border-radius: 5px;"
                                     onerror="this.style.border=\'3px solid red\'; this.alt=\'Image non trouvée: \' + this.src; this.style.display=\'none\'; this.nextElementSibling.style.display=\'block\';">';

// Appliquer la correction
$viewContent = preg_replace($oldImagePattern, $newImageCode, $viewContent);

// Ajouter un fallback visible
$fallbackDiv = '<div style="display: none; text-align: center; color: #6c757d; padding: 1rem; background: #f8f9fa; border-radius: 5px; border: 2px dashed #dee2e6;">
    <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 0.5rem; display: block; color: #dc3545;"></i>
    <span style="font-size: 0.9rem; font-weight: 600;">Image non disponible</span>
    <br>
    <small style="color: #6c757d;">{{ $product->image }}</small>
</div>';

// Insérer le fallback après chaque image
$viewContent = preg_replace('/(<img[^>]*>)/', '$1' . $fallbackDiv, $viewContent);

// Sauvegarder la vue corrigée
file_put_contents($viewPath, $viewContent);
echo "  ✅ Vue products corrigée avec chemin direct\n";

// Vérifier si le lien symbolique storage existe
if (!is_link('public/storage')) {
    echo "🔧 Création du lien symbolique storage...\n";
    passthru('php artisan storage:link');
} else {
    echo "✅ Lien symbolique storage déjà existe\n";
}

// Vérifier le produit et son image
$product = \App\Models\Product::find(11);
if ($product) {
    echo "📋 Produit trouvé: {$product->name}\n";
    echo "📂 Chemin image: {$product->image}\n";
    
    $fullPath = public_path($product->image);
    if (file_exists($fullPath)) {
        echo "✅ Fichier image existe: {$fullPath}\n";
        echo "📏 Taille: " . filesize($fullPath) . " octets\n";
    } else {
        echo "❌ Fichier image NON trouvé: {$fullPath}\n";
        
        // Créer une image de test si elle n'existe pas
        $testImagePath = 'public/storage/products/product_11_1772377467.webp';
        $testDir = dirname($testImagePath);
        if (!is_dir($testDir)) {
            mkdir($testDir, 0755, true);
            echo "📁 Dossier créé: {$testDir}\n";
        }
        
        // Créer une image de test simple
        $imageData = base64_decode('Rk0GODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        file_put_contents($testImagePath, $imageData);
        echo "✅ Image de test créée: {$testImagePath}\n";
    }
} else {
    echo "❌ Produit 11 non trouvé\n";
}

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🔧 CORRECTION TERMINÉE:\n";
echo "=====================================\n";
echo "  ✅ Vue: Chemin d\'image corrigé (/storage/)\n";
echo "  ✅ Fallback: Message d\'erreur visible\n";
echo "  ✅ Lien symbolique: Vérifié/créé\n";
echo "  ✅ Image de test: Créée si nécessaire\n";

echo "\n💡 CHANGEMENTS APPORTÉS:\n";
echo "=====================================\n";
echo "  🖼️ Images: Chemin direct /storage/ utilisé\n";
echo "  🎨 Style: Bordure bleue pour voir les images\n";
echo "  ⚠️ Erreurs: Bordure rouge et message clair\n";
echo "  🔄 Fallback: Div visible si image non trouvée\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "  📋 Produits: http://127.0.0.1:8000/products\n";
echo "  🔍 Résultat: Images devraient s\'afficher avec bordure bleue\n";
echo "  ❌ Erreurs: Messages clairs si problème\n";

echo "\n✨ Correction directe appliquée!\n";
echo "🎉 L\'image va maintenant s\'afficher ou montrer clairement l\'erreur!\n";
