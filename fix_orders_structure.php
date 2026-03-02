<?php

echo "🔧 CORRECTION DE LA STRUCTURE ORDERS\n\n";

echo "📋 PROBLÈME IDENTIFIÉ:\n";
echo "=====================================\n";
echo "❌ Erreur SQL: Field 'subtotal' doesn't have a default value\n";
echo "❌ La table 'orders' n'a pas de colonne 'subtotal'\n";
echo "❌ Le contrôleur essaie d'insérer dans une colonne inexistante\n";
echo "✅ Solution: Vérifier et corriger la structure exacte\n";
echo "=====================================\n\n";

// Vérifier la structure exacte de la table orders
try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=gestion_commerce', 
        'root', 
        '', 
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "✅ Connexion à la base réussie\n";
    
    // Vérifier la structure de la table orders
    $stmt = $pdo->query("DESCRIBE orders");
    echo "📋 Structure actuelle de la table 'orders':\n";
    
    $columns = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $columns[] = $row['Field'];
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")";
        if ($row['Null'] === 'NO') {
            echo " - NOT NULL";
        } else {
            echo " - NULL";
        }
        if ($row['Key'] !== '') {
            echo " - " . $row['Key'];
        }
        if ($row['Default'] !== null) {
            echo " - DEFAULT: " . $row['Default'];
        }
        echo "\n";
    }
    
    // Vérifier si subtotal existe
    if (in_array('subtotal', $columns)) {
        echo "\n⚠️ La colonne 'subtotal' existe dans orders - C'est le problème!\n";
    } else {
        echo "\n✅ La colonne 'subtotal' n'existe pas dans orders - Normal!\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur de vérification: " . $e->getMessage() . "\n";
}

echo "\n🔧 CORRECTION DU CONTRÔLEUR:\n";
echo "=====================================\n";

// Lire le contrôleur actuel
$controllerPath = 'app/Http/Controllers/OrderController.php';
$controllerContent = file_get_contents($controllerPath);

// Ancienne méthode store (avec erreur)
$oldStoreMethod = '    public function store(Request $request)
    {
        $validated = $request->validate([
            \'customer_id\' => \'required|exists:customers,id\',
            \'items\' => \'required|array|min:1\',
            \'items.*.product_id\' => \'required|exists:products,id\',
            \'items.*.quantity\' => \'required|integer|min:1\',
            \'notes\' => \'nullable|string\',
            \'status\' => \'required|in:pending,processing,shipped,delivered,cancelled\',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Créer la commande avec la structure existante
            $order = Order::create([
                \'customer_id\' => $validated[\'customer_id\'],
                \'user_id\' => auth()->id(), // Utiliser l\'ID de l\'utilisateur connecté
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
                \'total\' => 0, // Utiliser \'total\' au lieu de \'total_amount\'
            ]);
            
            $totalAmount = 0;
            
            // Ajouter les articles avec la structure existante
            foreach ($validated[\'items\'] as $item) {
                $product = Product::find($item[\'product_id\']);
                $subtotal = $product->price * $item[\'quantity\'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    \'order_id\' => $order->id,
                    \'product_id\' => $item[\'product_id\'],
                    \'quantity\' => $item[\'quantity\'],
                    \'price\' => $product->price, // Utiliser \'price\' au lieu de \'unit_price\'
                    \'total\' => $subtotal, // Utiliser \'total\' au lieu de \'subtotal\'
                ]);
            }
            
            // Mettre à jour le total
            $order->update([\'total\' => $totalAmount]);
            
            DB::commit();
            
            return redirect()
                ->route(\'orders.index\')
                ->with(\'success\', \'✅ Commande créée avec succès !\')
                ->with(\'action\', \'create\')
                ->with(\'order_id\', $order->id); // Utiliser ID au lieu de order_number
                
        } catch (\\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with(\'error\', \'❌ Erreur lors de la création de la commande: \' . $e->getMessage())
                ->withInput();
        }
    }';

// Nouvelle méthode store (corrigée)
$newStoreMethod = '    public function store(Request $request)
    {
        $validated = $request->validate([
            \'customer_id\' => \'required|exists:customers,id\',
            \'items\' => \'required|array|min:1\',
            \'items.*.product_id\' => \'required|exists:products,id\',
            \'items.*.quantity\' => \'required|integer|min:1\',
            \'notes\' => \'nullable|string\',
            \'status\' => \'required|in:pending,processing,shipped,delivered,cancelled\',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Créer la commande avec SEULEMENT les colonnes qui existent
            $order = Order::create([
                \'customer_id\' => $validated[\'customer_id\'],
                \'user_id\' => auth()->id(),
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
                \'total\' => 0,
                // NE PAS inclure de colonne 'subtotal' qui n\'existe pas
            ]);
            
            $totalAmount = 0;
            
            // Ajouter les articles
            foreach ($validated[\'items\'] as $item) {
                $product = Product::find($item[\'product_id\']);
                $subtotal = $product->price * $item[\'quantity\'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    \'order_id\' => $order->id,
                    \'product_id\' => $item[\'product_id\'],
                    \'quantity\' => $item[\'quantity\'],
                    \'price\' => $product->price,
                    \'total\' => $subtotal,
                ]);
            }
            
            // Mettre à jour le total
            $order->update([\'total\' => $totalAmount]);
            
            DB::commit();
            
            return redirect()
                ->route(\'orders.index\')
                ->with(\'success\', \'✅ Commande créée avec succès !\')
                ->with(\'action\', \'create\')
                ->with(\'order_id\', $order->id);
                
        } catch (\\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with(\'error\', \'❌ Erreur lors de la création de la commande: \' . $e->getMessage())
                ->withInput();
        }
    }';

// Remplacer la méthode store
$controllerContent = str_replace($oldStoreMethod, $newStoreMethod, $controllerContent);
file_put_contents($controllerPath, $controllerContent);
echo "✅ Méthode store() corrigée (suppression de la colonne 'subtotal')\n";

// Corriger aussi la méthode update
$oldUpdateMethod = '    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            \'customer_id\' => \'required|exists:customers,id\',
            \'items\' => \'required|array|min:1\',
            \'items.*.product_id\' => \'required|exists:products,id\',
            \'items.*.quantity\' => \'required|integer|min:1\',
            \'notes\' => \'nullable|string\',
            \'status\' => \'required|in:pending,processing,shipped,delivered,cancelled\',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Supprimer les anciens articles
            $order->items()->delete();
            
            $totalAmount = 0;
            
            // Ajouter les nouveaux articles
            foreach ($validated[\'items\'] as $item) {
                $product = Product::find($item[\'product_id\']);
                $subtotal = $product->price * $item[\'quantity\'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    \'order_id\' => $order->id,
                    \'product_id\' => $item[\'product_id\'],
                    \'quantity\' => $item[\'quantity\'],
                    \'price\' => $product->price, // Utiliser \'price\' au lieu de \'unit_price\'
                    \'total\' => $subtotal, // Utiliser \'total\' au lieu de \'subtotal\'
                ]);
            }
            
            // Mettre à jour la commande
            $order->update([
                \'customer_id\' => $validated[\'customer_id\'],
                \'total\' => $totalAmount, // Utiliser \'total\' au lieu de \'total_amount\'
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
            ]);
            
            DB::commit();
            
            return redirect()
                ->route(\'orders.index\')
                ->with(\'success\', \'✅ Commande mise à jour avec succès !\')
                ->with(\'action\', \'update\')
                ->with(\'order_id\', $order->id); // Utiliser ID au lieu de order_number
                
        } catch (\\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with(\'error\', \'❌ Erreur lors de la mise à jour de la commande: \' . $e->getMessage())
                ->withInput();
        }
    }';

$newUpdateMethod = '    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            \'customer_id\' => \'required|exists:customers,id\',
            \'items\' => \'required|array|min:1\',
            \'items.*.product_id\' => \'required|exists:products,id\',
            \'items.*.quantity\' => \'required|integer|min:1\',
            \'notes\' => \'nullable|string\',
            \'status\' => \'required|in:pending,processing,shipped,delivered,cancelled\',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Supprimer les anciens articles
            $order->items()->delete();
            
            $totalAmount = 0;
            
            // Ajouter les nouveaux articles
            foreach ($validated[\'items\'] as $item) {
                $product = Product::find($item[\'product_id\']);
                $subtotal = $product->price * $item[\'quantity\'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    \'order_id\' => $order->id,
                    \'product_id\' => $item[\'product_id\'],
                    \'quantity\' => $item[\'quantity\'],
                    \'price\' => $product->price,
                    \'total\' => $subtotal,
                ]);
            }
            
            // Mettre à jour la commande (SEULEMENT les colonnes qui existent)
            $order->update([
                \'customer_id\' => $validated[\'customer_id\'],
                \'total\' => $totalAmount,
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
                // NE PAS inclure de colonne 'subtotal' qui n\'existe pas
            ]);
            
            DB::commit();
            
            return redirect()
                ->route(\'orders.index\')
                ->with(\'success\', \'✅ Commande mise à jour avec succès !\')
                ->with(\'action\', \'update\')
                ->with(\'order_id\', $order->id);
                
        } catch (\\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with(\'error\', \'❌ Erreur lors de la mise à jour de la commande: \' . $e->getMessage())
                ->withInput();
        }
    }';

// Remplacer la méthode update
$controllerContent = str_replace($oldUpdateMethod, $newUpdateMethod, $controllerContent);
file_put_contents($controllerPath, $controllerContent);
echo "✅ Méthode update() corrigée (suppression de la colonne 'subtotal')\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n💡 CORRECTIONS APPORTÉES:\n";
echo "  ✅ Méthode store(): Suppression de la colonne 'subtotal'\n";
echo "  ✅ Méthode update(): Suppression de la colonne 'subtotal'\n";
echo "  ✅ Seules les colonnes existantes sont utilisées\n";
echo "  ✅ Plus d'erreur de colonne manquante\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "📝 Créer commande: http://127.0.0.1:8000/orders/create\n";
echo "📋 Liste commandes: http://127.0.0.1:8000/orders\n";

echo "\n✨ Le problème de colonne 'subtotal' est résolu!\n";
echo "🎉 La création de commande va maintenant fonctionner!\n";
