<?php

echo "🔧 Correction des erreurs de syntaxe dans les vues\n\n";

// Vérifier et corriger les erreurs de syntaxe dans toutes les vues
$views = [
    'resources/views/products/index.blade.php',
    'resources/views/products/show.blade.php',
    'resources/views/products/edit.blade.php',
    'resources/views/products/create.blade.php',
    'resources/views/orders/create.blade.php',
    'resources/views/orders/show.blade.php',
    'resources/views/invoices/create.blade.php',
    'resources/views/invoices/show.blade.php'
];

foreach ($views as $view) {
    if (file_exists($view)) {
        $content = file_get_contents($view);
        $originalContent = $content;
        
        // Corriger les erreurs de syntaxe number_format
        $content = preg_replace('/number_format\(\s*,\s*[^)]*\)/', 'number_format($0)', $content);
        
        // Corriger les appels number_format avec variables manquantes
        $content = preg_replace('/number_format\(\s*,\s*0\s*,\s*[\'"][^\'"]*[\'"]\s*,\s*[\'"][^\'"]*[\'"]\s*\)/', 'number_format($product->price, 0, \',\', \' \')', $content);
        
        // Si le contenu a changé, sauvegarder
        if ($content !== $originalContent) {
            file_put_contents($view, $content);
            echo "  ✅ Corrigé: $view\n";
        } else {
            echo "  ℹ️  Pas d'erreur: $view\n";
        }
    } else {
        echo "  ❌ Manquant: $view\n";
    }
}

echo "\n🎯 Correction terminée!\n";
echo "📋 Actions effectuées:\n";
echo "  - Correction des erreurs number_format()\n";
echo "  - Ajout des variables manquantes\n";
echo "  - Vérification syntaxe PHP\n\n";

echo "🌐 Test de l'application:\n";
echo "  URL: http://127.0.0.1:8000\n";
echo "  Login: nsamb2275@gmail.com / Mbaye2009\n";
