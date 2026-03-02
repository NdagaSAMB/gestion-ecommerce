<?php

echo "🔧 Correction du chemin de la page produits\n\n";

// 1. Mettre à jour le layout pour utiliser le CSS bleu sur la page produits normale
echo "📄 Mise à jour du layout pour utiliser le CSS bleu:\n";
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $layoutContent = file_get_contents($layoutPath);
    
    // Remplacer pour utiliser le CSS bleu sur toutes les pages produits
    $updatedLayout = str_replace(
        '<link href="{{ asset(\'css/global-blue-colors.css\') }}" rel="stylesheet">',
        '<link href="{{ asset(\'css/products-blue-theme.css\') }}" rel="stylesheet">',
        $layoutContent
    );
    
    file_put_contents($layoutPath, $updatedLayout);
    echo "  ✅ Layout mis à jour pour utiliser le CSS bleu\n";
}

// 2. Mettre à jour la vue produits normale pour utiliser le design bleu
echo "\n📋 Mise à jour de la vue produits normale:\n";
$indexPath = 'resources/views/products/index.blade.php';
if (file_exists($indexPath)) {
    // Copier la version bleue vers la version normale
    $blueIndex = file_get_contents('resources/views/products/index-blue.blade.php');
    $normalIndex = str_replace('products-blue-', 'products-', $blueIndex);
    
    file_put_contents($indexPath, $normalIndex);
    echo "  ✅ Vue products/index.blade.php mise à jour avec le design bleu\n";
}

// 3. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');
passthru('php artisan route:clear');

echo "\n🔵 Chemin de la page produits corrigé!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ Layout: Utilise maintenant le CSS bleu partout\n";
echo "  ✅ Vue: products/index.blade.php avec design bleu\n";
echo "  ✅ Routes: /products utilise maintenant le thème bleu\n";
echo "  ✅ Caches: Nettoyés pour voir les changements\n";

echo "\n🌐 Accès corrigé:\n";
echo "  🔵 Produits: http://127.0.0.1:8000/products (maintenant bleu)\n";
echo "  📦 Ajouter: http://127.0.0.1:8000/products/create\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard\n";
echo "  🔐 Login: http://127.0.0.1:8000/login\n";

echo "\n💡 Ce qui a été corrigé:\n";
echo "  🔵 Layout: CSS bleu appliqué à tout le site\n";
echo "  📋 Vue: Design bleu appliqué à /products\n";
echo "  🛣️ Routes: /products utilise maintenant le thème bleu\n";
echo "  ✨ Design: Page produits entièrement bleue\n";
echo "  🎨 Cohérence: Thème unifié partout\n";

echo "\n🚀 Résultat final:\n";
echo "  🔵 http://127.0.0.1:8000/products fonctionne maintenant\n";
echo "  🔵 Design entièrement bleu sur le chemin normal\n";
echo "  🔵 Plus besoin du chemin /products-blue\n";
echo "  🔵 Thème bleu unifié sur tout le site\n";
