<?php

echo "📋 Vérification des logs Laravel\n\n";

$logPath = 'storage/logs/laravel.log';

if (file_exists($logPath)) {
    $logs = file_get_contents($logPath);
    
    // Extraire les 10 dernières lignes de logs
    $lines = explode("\n", $logs);
    $lastLines = array_slice($lines, -10);
    
    echo "📜 Dernières entrées de log:\n";
    foreach ($lastLines as $line) {
        if (!empty(trim($line))) {
            echo "  $line\n";
        }
    }
    
    // Chercher les erreurs récentes
    echo "\n🔍 Erreurs récentes:\n";
    $errorLines = array_filter($lines, function($line) {
        return str_contains(strtolower($line), 'error') || str_contains(strtolower($line), 'exception');
    });
    
    $recentErrors = array_slice($errorLines, -5);
    foreach ($recentErrors as $error) {
        if (!empty(trim($error))) {
            echo "  $error\n";
        }
    }
    
} else {
    echo "  ❌ Fichier de log non trouvé: $logPath\n";
}

echo "\n🎯 Vérification terminée!\n";
echo "📋 Si vous voyez des erreurs ci-dessus:\n";
echo "  1. Notez le message d'erreur exact\n";
echo "  2. Accédez à: http://127.0.0.1:8000/products/create\n";
echo "  3. Essayez de créer un produit simple\n";
echo "  4. Vérifiez la console du navigateur (F12)\n";
