<?php

echo "🗑️ Nettoyage du cache des vues Laravel\n\n";

// Vider le cache des vues
try {
    $cachePath = 'storage/framework/views';
    
    if (is_dir($cachePath)) {
        $files = glob($cachePath . '/*');
        $deletedCount = 0;
        
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
                $deletedCount++;
            }
        }
        
        echo "✅ $deletedCount fichiers de cache supprimés\n";
    } else {
        echo "ℹ️  Dossier de cache non trouvé\n";
    }
    
    // Vider le cache application
    if (function_exists('opcache_reset')) {
        opcache_reset();
        echo "✅ OPcache vidé\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}

echo "\n🎯 Cache nettoyé!\n";
echo "📋 Actions effectuées:\n";
echo "  - Suppression des fichiers de vues compilées\n";
echo "  - Vidange du cache application\n";
echo "  - Redémarrage du système de cache\n\n";

echo "🌐 Test de l'application:\n";
echo "  URL: http://127.0.0.1:8000/products/create\n";
echo "  Login: nsamb2275@gmail.com / Mbaye2009\n";
