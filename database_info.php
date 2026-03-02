<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🗄️ Informations sur la base de données\n\n";

// Configuration de la base de données
echo "📋 Configuration:\n";
echo "  Type: SQLite\n";
echo "  Fichier: database/database.sqlite\n";
echo "  Taille: " . number_format(filesize('database/database.sqlite') / 1024, 2) . " KB\n";
echo "  Chemin complet: " . realpath('database/database.sqlite') . "\n\n";

// Tables dans la base de données
echo "📊 Tables présentes:\n";
$tables = Illuminate\Support\Facades\DB::select("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");
foreach ($tables as $table) {
    $count = Illuminate\Support\Facades\DB::table($table->name)->count();
    echo "  - {$table->name}: {$count} enregistrements\n";
}

echo "\n📈 Statistiques détaillées:\n";

// Compter les enregistrements par table
$stats = [
    'users' => Illuminate\Support\Facades\DB::table('users')->count(),
    'products' => Illuminate\Support\Facades\DB::table('products')->count(),
    'categories' => Illuminate\Support\Facades\DB::table('categories')->count(),
    'customers' => Illuminate\Support\Facades\DB::table('customers')->count(),
    'orders' => Illuminate\Support\Facades\DB::table('orders')->count(),
    'order_items' => Illuminate\Support\Facades\DB::table('order_items')->count(),
    'invoices' => Illuminate\Support\Facades\DB::table('invoices')->count(),
    'stock_movements' => Illuminate\Support\Facades\DB::table('stock_movements')->count(),
];

foreach ($stats as $table => $count) {
    echo "  $table: $count\n";
}

echo "\n🔍 Structure des principales tables:\n";

// Structure de la table products
echo "\n📦 Products:\n";
$products = Illuminate\Support\Facades\DB::table('products')->get();
echo "  - Total: {$products->count()} produits\n";
if ($products->count() > 0) {
    $withImages = $products->filter(fn($p) => !empty($p->image))->count();
    echo "  - Avec images: $withImages\n";
    echo "  - Prix moyen: " . number_format($products->avg('price'), 2) . " €\n";
}

// Structure de la table customers
echo "\n👥 Customers:\n";
$customers = Illuminate\Support\Facades\DB::table('customers')->get();
echo "  - Total: {$customers->count()} clients\n";
if ($customers->count() > 0) {
    $individuals = $customers->where('type', 'individual')->count();
    $companies = $customers->where('type', 'company')->count();
    echo "  - Particuliers: $individuals\n";
    echo "  - Entreprises: $companies\n";
}

// Structure de la table orders
echo "\n🛒 Orders:\n";
$orders = Illuminate\Support\Facades\DB::table('orders')->get();
echo "  - Total: {$orders->count()} commandes\n";
if ($orders->count() > 0) {
    $totalRevenue = $orders->sum('total');
    echo "  - Chiffre d'affaires total: " . number_format($totalRevenue, 2) . " €\n";
    echo "  - Panier moyen: " . number_format($totalRevenue / $orders->count(), 2) . " €\n";
}

echo "\n🎯 Base de données: 'database.sqlite'\n";
echo "📍 Emplacement: /database/database.sqlite\n";
echo "💾 Type: Fichier SQLite (base de données locale)\n";
echo "🔒 Pas de mot de passe requis (fichier local)\n";
echo "🌐 Accès via l'application Laravel\n";
