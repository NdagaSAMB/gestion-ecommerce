<?php

echo "🔧 Correction de la configuration de la base de données\n\n";

// Lire et corriger le fichier .env
$envPath = '.env';
if (file_exists($envPath)) {
    $envContent = file_get_contents($envPath);
    
    echo "⚙️  Configuration actuelle trouvée dans .env:\n";
    
    // Afficher les lignes de configuration DB
    $lines = explode("\n", $envContent);
    foreach ($lines as $line) {
        if (str_starts_with($line, 'DB_')) {
            echo "  $line\n";
        }
    }
    
    echo "\n🔄 Correction de la configuration...\n";
    
    // Corriger la configuration pour SQLite
    $envContent = preg_replace('/DB_CONNECTION=.*/', 'DB_CONNECTION=sqlite', $envContent);
    $envContent = preg_replace('/DB_DATABASE=.*/', 'DB_DATABASE=gestion_commerce', $envContent);
    
    // Supprimer les autres lignes DB si elles existent
    $envContent = preg_replace('/DB_HOST=.*/', '', $envContent);
    $envContent = preg_replace('/DB_PORT=.*/', '', $envContent);
    $envContent = preg_replace('/DB_USERNAME=.*/', '', $envContent);
    $envContent = preg_replace('/DB_PASSWORD=.*/', '', $envContent);
    
    // Nettoyer les lignes vides multiples
    $envContent = preg_replace("/\n\s*\n\s*\n/", "\n\n", $envContent);
    
    file_put_contents($envPath, $envContent);
    echo "  ✅ Configuration .env corrigée\n";
    
    echo "\n📋 Nouvelle configuration:\n";
    $lines = explode("\n", $envContent);
    foreach ($lines as $line) {
        if (str_starts_with($line, 'DB_')) {
            echo "  $line\n";
        }
    }
} else {
    echo "❌ Fichier .env non trouvé\n";
}

echo "\n🎯 Configuration terminée:\n";
echo "  - Type: SQLite\n";
echo "  - Base de données: gestion_commerce\n";
echo "  - Fichier: database/gestion_commerce.sqlite\n";
echo "\n🔄 Redémarrez le serveur pour appliquer les changements:\n";
echo "  php artisan serve\n";
