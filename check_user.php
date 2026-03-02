<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Vérifier si l'utilisateur existe
$user = Illuminate\Support\Facades\DB::table('users')->where('email', 'nsamb2275@gmail.com')->first();

if ($user) {
    echo "Utilisateur trouvé:\n";
    echo "- ID: {$user->id}\n";
    echo "- Email: {$user->email}\n";
    echo "- Nom: {$user->name}\n";
    echo "- Créé le: {$user->created_at}\n";
    
    // Vérifier le mot de passe
    if (Illuminate\Support\Facades\Hash::check('Mbaye2009', $user->password)) {
        echo "\n✅ Le mot de passe correspond !\n";
        echo "L'utilisateur peut se connecter avec ces identifiants.\n";
    } else {
        echo "\n❌ Le mot de passe ne correspond pas.\n";
        echo "Création d'un nouvel utilisateur avec ces identifiants...\n";
        
        // Créer le nouvel utilisateur
        $userId = Illuminate\Support\Facades\DB::table('users')->insertGetId([
            'name' => 'Ndiaga Samb',
            'email' => 'nsamb2275@gmail.com',
            'password' => Illuminate\Support\Facades\Hash::make('Mbaye2009'),
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        echo "✅ Nouvel utilisateur créé avec l'ID: $userId\n";
    }
} else {
    echo "Utilisateur non trouvé. Création d'un nouvel utilisateur...\n";
    
    // Créer le nouvel utilisateur
    $userId = Illuminate\Support\Facades\DB::table('users')->insertGetId([
        'name' => 'Ndiaga Samb',
        'email' => 'nsamb2275@gmail.com',
        'password' => Illuminate\Support\Facades\Hash::make('Mbaye2009'),
        'email_verified_at' => now(),
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    echo "✅ Nouvel utilisateur créé avec l'ID: $userId\n";
}

// Lister tous les utilisateurs
echo "\nListe des utilisateurs existants:\n";
$users = Illuminate\Support\Facades\DB::table('users')->get();
foreach ($users as $u) {
    echo "- ID: {$u->id}, Email: {$u->email}, Nom: {$u->name}\n";
}
