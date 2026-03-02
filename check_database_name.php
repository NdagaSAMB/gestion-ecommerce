<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🔍 Vérification du nom de la base de données\n\n";

// Vérifier si le fichier gestion_commerce.sqlite existe
$databasePath = 'database/gestion_commerce.sqlite';
$oldPath = 'database/database.sqlite';

echo "📁 Fichiers de base de données trouvés:\n";

if (file_exists($databasePath)) {
    $size = filesize($databasePath);
    echo "  ✅ $databasePath (" . number_format($size / 1024, 2) . " KB)\n";
} else {
    echo "  ❌ $databasePath (non trouvé)\n";
}

if (file_exists($oldPath)) {
    $size = filesize($oldPath);
    echo "  ✅ $oldPath (" . number_format($size / 1024, 2) . " KB)\n";
} else {
    echo "  ❌ $oldPath (non trouvé)\n";
}

// Si gestion_commerce.sqlite n'existe pas mais database.sqlite existe, le renommer
if (!file_exists($databasePath) && file_exists($oldPath)) {
    echo "\n🔄 Renommage de database.sqlite vers gestion_commerce.sqlite...\n";
    
    if (rename($oldPath, $databasePath)) {
        echo "  ✅ Fichier renommé avec succès\n";
        
        // Mettre à jour la configuration .env si nécessaire
        $envPath = '.env';
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            
            // Remplacer DB_DATABASE si nécessaire
            if (str_contains($envContent, 'DB_DATABASE=')) {
                $envContent = preg_replace('/DB_DATABASE=.*/', 'DB_DATABASE=gestion_commerce', $envContent);
                file_put_contents($envPath, $envContent);
                echo "  ✅ Configuration .env mise à jour\n";
            }
        }
    } else {
        echo "  ❌ Erreur lors du renommage\n";
    }
}

// Vérifier la configuration actuelle
echo "\n⚙️  Configuration actuelle:\n";
echo "  DB_CONNECTION: " . env('DB_CONNECTION', 'sqlite') . "\n";
echo "  DB_DATABASE: " . env('DB_DATABASE', 'database.sqlite') . "\n";

// Tester la connexion
try {
    $tables = Illuminate\Support\Facades\DB::select("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");
    echo "  ✅ Connexion réussie - " . count($tables) . " tables trouvées\n";
} catch (Exception $e) {
    echo "  ❌ Erreur de connexion: " . $e->getMessage() . "\n";
}

echo "\n🎯 Nom de votre base de données: gestion_commerce.sqlite\n";
echo "📍 Emplacement: database/gestion_commerce.sqlite\n";
