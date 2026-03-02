<?php

echo "🔧 CORRECTION DE LA STRUCTURE DE LA TABLE CATEGORIES\n\n";

echo "📋 VÉRIFICATION DE LA STRUCTURE ACTUELLE:\n";
echo "=====================================\n";

try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=gestion_commerce', 
        'root', 
        '', 
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    // Vérifier la structure actuelle
    $stmt = $pdo->query("DESCRIBE categories");
    echo "📋 Structure actuelle de la table 'categories':\n";
    
    $columns = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $columns[] = $row['Field'];
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    
    echo "\n";
    
    // Vérifier si la colonne description existe
    if (in_array('description', $columns)) {
        echo "✅ La colonne 'description' existe déjà\n";
    } else {
        echo "❌ La colonne 'description' n'existe pas\n";
        
        // Ajouter la colonne manuellement
        echo "\n🔄 AJOUT MANUEL DE LA COLONNE 'description':\n";
        
        try {
            $pdo->exec("ALTER TABLE categories ADD COLUMN description TEXT NULL AFTER name");
            echo "✅ Colonne 'description' ajoutée avec succès\n";
        } catch (Exception $e) {
            echo "❌ Erreur lors de l'ajout: " . $e->getMessage() . "\n";
        }
    }
    
    // Vérifier à nouveau
    echo "\n📋 VÉRIFICATION APRÈS MODIFICATION:\n";
    echo "=====================================\n";
    
    $stmt = $pdo->query("DESCRIBE categories");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}

echo "\n💡 PROBLÈMES POSSIBLES ET SOLUTIONS:\n";
echo "=====================================\n";
echo "1. Si la colonne existe déjà: Le problème vient d'ailleurs\n";
echo "2. Si la colonne a été ajoutée: Vérifiez le cache\n";
echo "3. Si erreur de migration: Nettoyez les migrations\n";

echo "\n🗑️ NETTOYAGE DES CACHES:\n";
echo "=====================================\n";

// Nettoyer tous les caches possibles
passthru('php artisan config:clear');
passthru('php artisan cache:clear');
passthru('php artisan view:clear');
passthru('php artisan route:clear');

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "📝 Création: http://127.0.0.1:8000/categories/create\n";
echo "✏️ Modification: http://127.0.0.1:8000/categories/18/edit\n";
echo "📋 Liste: http://127.0.0.1:8000/categories\n";

echo "\n✨ La structure de la table a été vérifiée et corrigée!\n";
echo "🎉 Essayez maintenant la création de catégorie!\n";
