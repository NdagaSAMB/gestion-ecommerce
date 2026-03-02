<?php

echo "🔧 Correction de la configuration de session\n\n";

// Lire et corriger le fichier .env
$envPath = '.env';
if (file_exists($envPath)) {
    $envContent = file_get_contents($envPath);
    
    echo "⚙️  Configuration actuelle de session:\n";
    
    // Afficher les lignes de configuration SESSION
    $lines = explode("\n", $envContent);
    foreach ($lines as $line) {
        if (str_starts_with($line, 'SESSION_')) {
            echo "  $line\n";
        }
    }
    
    echo "\n🔄 Correction pour utiliser les sessions en fichiers...\n";
    
    // Corriger la configuration pour utiliser les fichiers
    if (str_contains($envContent, 'SESSION_DRIVER=database')) {
        $envContent = str_replace('SESSION_DRIVER=database', 'SESSION_DRIVER=file', $envContent);
        file_put_contents($envPath, $envContent);
        echo "  ✅ SESSION_DRIVER changé en 'file'\n";
    } else {
        echo "  ℹ️  SESSION_DRIVER déjà configuré\n";
    }
    
    // Ajouter SESSION_LIFETIME si nécessaire
    if (!str_contains($envContent, 'SESSION_LIFETIME=')) {
        $envContent .= "\nSESSION_LIFETIME=120\n";
        file_put_contents($envPath, $envContent);
        echo "  ✅ SESSION_LIFETIME ajouté (120 minutes)\n";
    }
    
    echo "\n📋 Nouvelle configuration:\n";
    $lines = explode("\n", $envContent);
    foreach ($lines as $line) {
        if (str_starts_with($line, 'SESSION_')) {
            echo "  $line\n";
        }
    }
} else {
    echo "❌ Fichier .env non trouvé\n";
}

echo "\n🎯 Configuration terminée!\n";
echo "📋 Étapes suivantes:\n";
echo "  1. Vider le cache: php artisan cache:clear\n";
echo "  2. Vider les sessions: php artisan session:clear\n";
echo "  3. Redémarrer le serveur: php artisan serve\n";
echo "  4. Accéder: http://127.0.0.1:8000/login\n";

echo "\n🔐 Identifiants de connexion:\n";
echo "  Email: nsamb2275@gmail.com\n";
echo "  Mot de passe: Mbaye2009\n";
