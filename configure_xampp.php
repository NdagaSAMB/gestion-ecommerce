<?php

echo "🔧 Configuration pour XAMPP (MySQL)\n\n";

// 1. Vérifier si XAMPP est en cours d'exécution
echo "🔍 Vérification de XAMPP...\n";

try {
    // Test de connexion MySQL
    $mysqli = new mysqli('localhost', 'root', '', '');
    if ($mysqli->connect_error) {
        echo "  ❌ MySQL non accessible. Vérifiez que XAMPP est démarré.\n";
        echo "  💡 Démarrez XAMPP et lancez Apache + MySQL\n";
        exit(1);
    }
    echo "  ✅ MySQL accessible via XAMPP\n";
    $mysqli->close();
} catch (Exception $e) {
    echo "  ❌ Erreur: " . $e->getMessage() . "\n";
    echo "  💡 Assurez-vous que XAMPP est installé et démarré\n";
    exit(1);
}

// 2. Créer la base de données gestion_commerce
echo "\n🗄️ Création de la base de données...\n";

try {
    $mysqli = new mysqli('localhost', 'root', '', '');
    
    // Créer la base de données si elle n'existe pas
    $mysqli->query("CREATE DATABASE IF NOT EXISTS gestion_commerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "  ✅ Base de données 'gestion_commerce' créée/prête\n";
    
    $mysqli->close();
} catch (Exception $e) {
    echo "  ❌ Erreur création BDD: " . $e->getMessage() . "\n";
    exit(1);
}

// 3. Mettre à jour le fichier .env
echo "\n⚙️  Mise à jour de la configuration .env...\n";

$envPath = '.env';
if (file_exists($envPath)) {
    $envContent = file_get_contents($envPath);
    
    // Configuration MySQL pour XAMPP
    $newConfig = "DB_CONNECTION=mysql\n";
    $newConfig .= "DB_HOST=127.0.0.1\n";
    $newConfig .= "DB_PORT=3306\n";
    $newConfig .= "DB_DATABASE=gestion_commerce\n";
    $newConfig .= "DB_USERNAME=root\n";
    $newConfig .= "DB_PASSWORD=\n";
    
    // Remplacer les lignes DB_ existantes
    $lines = explode("\n", $envContent);
    $newLines = [];
    $dbSectionAdded = false;
    
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), 'DB_')) {
            if (!$dbSectionAdded) {
                $newLines[] = $newConfig;
                $dbSectionAdded = true;
            }
        } else {
            $newLines[] = $line;
        }
    }
    
    // Si aucune section DB n'existait
    if (!$dbSectionAdded) {
        $newLines[] = $newConfig;
    }
    
    file_put_contents($envPath, implode("\n", $newLines));
    echo "  ✅ Configuration .env mise à jour pour MySQL/XAMPP\n";
    
    echo "\n📋 Nouvelle configuration:\n";
    echo "  DB_CONNECTION=mysql\n";
    echo "  DB_HOST=127.0.0.1\n";
    echo "  DB_PORT=3306\n";
    echo "  DB_DATABASE=gestion_commerce\n";
    echo "  DB_USERNAME=root\n";
    echo "  DB_PASSWORD=\n";
} else {
    echo "  ❌ Fichier .env non trouvé\n";
    exit(1);
}

// 4. Exécuter les migrations pour créer les tables
echo "\n🔄 Exécution des migrations...\n";

// Exécuter les migrations Laravel
echo "  💡 Lancez manuellement: php artisan migrate\n";
echo "  💡 Ou utilisez: php artisan migrate:fresh --seed\n";

echo "\n🎯 Configuration XAMPP terminée!\n";
echo "📋 Étapes suivantes:\n";
echo "  1. Assurez-vous que XAMPP est démarré (Apache + MySQL)\n";
echo "  2. Lancez: php artisan migrate\n";
echo "  3. Redémarrez: php artisan serve\n";
echo "  4. Accédez: http://127.0.0.1:8000\n";

echo "\n🌐 Accès MySQL:\n";
echo "  - phpMyAdmin: http://localhost/phpmyadmin\n";
echo "  - Base: gestion_commerce\n";
echo "  - Utilisateur: root\n";
echo "  - Mot de passe: (vide)\n";
