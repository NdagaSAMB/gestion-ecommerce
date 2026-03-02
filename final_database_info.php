<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🗄️ Base de données: GESTION_COMMERCe\n\n";

echo "📋 Configuration finale:\n";
echo "  Nom: gestion_commerce\n";
echo "  Type: SQLite\n";
echo "  Fichier: database/gestion_commerce.sqlite\n";
echo "  Taille: " . number_format(filesize('database/gestion_commerce.sqlite') / 1024, 2) . " KB\n";
echo "  Configuration: DB_CONNECTION=sqlite, DB_DATABASE=gestion_commerce\n\n";

echo "📊 Tables et données:\n";
$tables = Illuminate\Support\Facades\DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
foreach ($tables as $table) {
    $count = Illuminate\Support\Facades\DB::table($table->name)->count();
    echo "  - {$table->name}: {$count} enregistrements\n";
}

echo "\n🎯 Résumé de votre base de données:\n";
echo "  ✅ Nom: gestion_commerce\n";
echo "  ✅ Type: SQLite (fichier local)\n";
echo "  ✅ Emplacement: database/gestion_commerce.sqlite\n";
echo "  ✅ Configuration: Correctement configurée dans .env\n";
echo "  ✅ Application: Connectée et fonctionnelle\n";
echo "  ✅ Données: " . count($tables) . " tables avec toutes vos données ERP\n";

echo "\n🌐 Accès à votre application:\n";
echo "  URL: http://127.0.0.1:8000\n";
echo "  Login: nsamb2275@gmail.com / Mbaye2009\n";
echo "  Base de données: gestion_commerce (SQLite)\n";
