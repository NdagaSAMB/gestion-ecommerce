<?php

echo "🎨 Mise à jour de l'affichage des prix en XOF\n\n";

// Mettre à jour les vues pour afficher XOF au lieu de EUR
$viewsToUpdate = [
    'resources/views/products/index.blade.php',
    'resources/views/products/show.blade.php',
    'resources/views/products/edit.blade.php',
    'resources/views/products/create.blade.php',
    'resources/views/orders/create.blade.php',
    'resources/views/orders/show.blade.php',
    'resources/views/invoices/create.blade.php',
    'resources/views/invoices/show.blade.php'
];

foreach ($viewsToUpdate as $view) {
    if (file_exists($view)) {
        $content = file_get_contents($view);
        
        // Remplacer les symboles € par XOF
        $content = str_replace('€', ' XOF', $content);
        $content = str_replace('EUR', 'XOF', $content);
        $content = str_replace('euro', 'XOF', $content);
        
        // Mettre à jour les formatages de nombres pour XOF (pas de décimales)
        $content = preg_replace('/number_format\(\s*\$[^,]*,\s*2[^)]*\)/', 'number_format($1, 0, \',\', \' \')', $content);
        
        file_put_contents($view, $content);
        echo "  ✅ $view\n";
    } else {
        echo "  ❌ $view (non trouvé)\n";
    }
}

echo "\n🎯 Affichage mis à jour!\n";
echo "📋 Changements effectués:\n";
echo "  - Symbole € remplacé par XOF\n";
echo "  - Formatage sans décimales pour XOF\n";
echo "  - Séparateur de milliers: espace\n\n";

echo "💰 Exemples d'affichage:\n";
echo "  - Avant: 1 299,99 €\n";
echo "  - Après: 850 000 XOF\n\n";

echo "🌐 Accès à l'application:\n";
echo "  URL: http://127.0.0.1:8000\n";
echo "  Login: nsamb2275@gmail.com / Mbaye2009\n";
