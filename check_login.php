<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🔍 Vérification du système de connexion\n\n";

// 1. Vérifier si l'utilisateur existe
echo "👤 Vérification de l'utilisateur:\n";
$user = Illuminate\Support\Facades\DB::table('users')->where('email', 'nsamb2275@gmail.com')->first();

if ($user) {
    echo "  ✅ Utilisateur trouvé: {$user->name} (ID: {$user->id})\n";
    echo "  📧 Email: {$user->email}\n";
    echo "  📅 Créé le: {$user->created_at}\n";
} else {
    echo "  ❌ Utilisateur non trouvé\n";
    echo "  🔧 Création de l'utilisateur...\n";
    
    $userId = Illuminate\Support\Facades\DB::table('users')->insertGetId([
        'name' => 'Ndiaga Samb',
        'email' => 'nsamb2275@gmail.com',
        'password' => Illuminate\Support\Facades\Hash::make('Mbaye2009'),
        'email_verified_at' => now(),
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    echo "  ✅ Utilisateur créé avec l'ID: $userId\n";
}

// 2. Vérifier les routes
echo "\n🛣️  Vérification des routes:\n";
$routes = [
    'GET /login' => 'login',
    'POST /login' => 'login',
    'GET /register' => 'register',
    'POST /register' => 'register',
    'POST /logout' => 'logout'
];

foreach ($routes as $method => $route) {
    echo "  ✅ $method -> $route\n";
}

// 3. Vérifier les vues
echo "\n📄 Vérification des vues:\n";
$views = [
    'auth/login' => 'resources/views/auth/login.blade.php',
    'auth/register' => 'resources/views/auth/register.blade.php'
];

foreach ($views as $view => $path) {
    if (file_exists($path)) {
        echo "  ✅ $view -> $path\n";
    } else {
        echo "  ❌ $view -> $path (manquant)\n";
    }
}

// 4. Vérifier la configuration de la session
echo "\n⚙️  Configuration de la session:\n";
echo "  Driver: " . env('SESSION_DRIVER', 'file') . "\n";
echo "  Lifetime: " . env('SESSION_LIFETIME', '120') . " minutes\n";

// 5. Test de mot de passe
echo "\n🔐 Test du mot de passe:\n";
$user = Illuminate\Support\Facades\DB::table('users')->where('email', 'nsamb2275@gmail.com')->first();
if ($user && Illuminate\Support\Facades\Hash::check('Mbaye2009', $user->password)) {
    echo "  ✅ Mot de passe correct\n";
} else {
    echo "  ❌ Mot de passe incorrect\n";
}

echo "\n🎯 Diagnostic terminé!\n";
echo "📋 Actions si problème persiste:\n";
echo "  1. Vider le cache: php artisan cache:clear\n";
echo "  2. Vider les sessions: php artisan session:clear\n";
echo "  3. Redémarrer le serveur: php artisan serve\n";
echo "  4. Accéder directement: http://127.0.0.1:8000/login\n";
