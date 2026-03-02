<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Supprimer la migration problématique
Illuminate\Support\Facades\DB::table('migrations')
    ->where('migration', '2026_02_12_202529_create_category_table')
    ->delete();

echo "Migration supprimée avec succès\n";
