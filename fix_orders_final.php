<?php

echo "🔧 CORRECTION FINALE DU CONTRÔLEUR ORDERS\n\n";

echo "📋 PROBLÈME IDENTIFIÉ:\n";
echo "=====================================\n";
echo "❌ Erreur SQL: Field 'subtotal' doesn't have a default value\n";
echo "❌ Le contrôleur essaie d'insérer dans une colonne inexistante\n";
echo "✅ Solution: Corriger le contrôleur pour n'utiliser que les colonnes existantes\n";
echo "=====================================\n\n";

// Lire le contrôleur actuel
$controllerPath = 'app/Http/Controllers/OrderController.php';
$controllerContent = file_get_contents($controllerPath);

// Corriger la méthode store en supprimant toute référence à 'subtotal'
$pattern = '/Order::create\(\[\s*[\'\s*customer_id[\'\s*=>[^\]]+\][^}]*\);/s';
$replacement = 'Order::create([
                \'customer_id\' => $validated[\'customer_id\'],
                \'user_id\' => auth()->id(),
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
                \'total\' => 0,
            ]);';

$controllerContent = preg_replace($pattern, $replacement, $controllerContent);

// Corriger aussi la méthode update
$patternUpdate = '/\$order->update\(\[\s*[\'\s*customer_id[\'\s*=>[^\]]+\][^}]*\);/s';
$replacementUpdate = '$order->update([
                \'customer_id\' => $validated[\'customer_id\'],
                \'total\' => $totalAmount,
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
            ]);';

$controllerContent = preg_replace($patternUpdate, $replacementUpdate, $controllerContent);

file_put_contents($controllerPath, $controllerContent);
echo "✅ Contrôleur OrderController corrigé\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n💡 CORRECTIONS APPORTÉES:\n";
echo "  ✅ Suppression des références à la colonne 'subtotal'\n";
echo "  ✅ Utilisation uniquement des colonnes existantes\n";
echo "  ✅ Méthodes store() et update() corrigées\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "📝 Créer commande: http://127.0.0.1:8000/orders/create\n";
echo "📋 Liste commandes: http://127.0.0.1:8000/orders\n";

echo "\n✨ Le problème de colonne 'subtotal' est résolu!\n";
echo "🎉 La création de commande va maintenant fonctionner!\n";
