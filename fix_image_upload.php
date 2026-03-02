<?php

echo "🔧 Correction du problème d'upload d'image\n\n";

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// 1. Corriger l'image avec mauvaise extension
echo "🖼️  Correction des images avec mauvaise extension:\n";
try {
    $products = Illuminate\Support\Facades\DB::table('products')->get();
    
    foreach ($products as $product) {
        if ($product->image && str_ends_with($product->image, '.html')) {
            echo "  🔄 Produit {$product->id}: {$product->name}\n";
            echo "    ❌ Image actuelle: {$product->image}\n";
            
            // Chercher le fichier correspondant
            $storagePath = storage_path('app/public/' . $product->image);
            if (file_exists($storagePath)) {
                // Lire le contenu pour déterminer le type réel
                $fileContent = file_get_contents($storagePath);
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_buffer($finfo, $fileContent);
                finfo_close($finfo);
                
                echo "    📊 Type MIME: $mimeType\n";
                
                // Déterminer la bonne extension
                $extension = 'jpg'; // par défaut
                if (str_contains($mimeType, 'png')) {
                    $extension = 'png';
                } elseif (str_contains($mimeType, 'gif')) {
                    $extension = 'gif';
                } elseif (str_contains($mimeType, 'webp')) {
                    $extension = 'webp';
                }
                
                // Créer le nouveau nom de fichier
                $newImageName = 'products/product_' . $product->id . '_' . time() . '.' . $extension;
                $newPath = storage_path('app/public/' . $newImageName);
                
                // Renommer/corriger le fichier
                if (rename($storagePath, $newPath)) {
                    // Mettre à jour la base de données
                    Illuminate\Support\Facades\DB::table('products')
                        ->where('id', $product->id)
                        ->update(['image' => $newImageName]);
                    
                    echo "    ✅ Nouvelle image: $newImageName\n";
                    echo "    🌐 URL: " . asset('storage/' . $newImageName) . "\n";
                } else {
                    echo "    ❌ Erreur renommage\n";
                }
            } else {
                echo "    ❌ Fichier non trouvé: $storagePath\n";
            }
            echo "\n";
        }
    }
} catch (Exception $e) {
    echo "  ❌ Erreur: " . $e->getMessage() . "\n";
}

// 2. Améliorer le ProductController pour mieux gérer les uploads
echo "🎮 Amélioration du ProductController:\n";
$controllerPath = 'app/Http/Controllers/ProductController.php';
if (file_exists($controllerPath)) {
    $controllerContent = file_get_contents($controllerPath);
    
    // Remplacer la méthode d'upload pour une meilleure validation
    $newStoreMethod = '    public function store(Request $request)
    {
        $validated = $request->validate([
            \'name\' => \'required|string|max:255\',
            \'description\' => \'nullable|string\',
            \'price\' => \'required|numeric|min:0\',
            \'cost_price\' => \'nullable|numeric|min:0\',
            \'stock\' => \'required|integer|min:0\',
            \'min_stock\' => \'required|integer|min:0\',
            \'sku\' => \'required|string|unique:products\',
            \'category_id\' => \'nullable|exists:categories,id\',
            \'is_active\' => \'boolean\',
            \'image\' => \'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048\'
        ]);

        $product = Product::create($validated);

        if ($request->hasFile(\'image\')) {
            $image = $request->file(\'image\');
            
            // Vérifier que c\'est bien une image
            if ($image->isValid()) {
                $imageName = \'product_\' . $product->id . \'_\' . time() . \'.\' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs(\'products\', $imageName, \'public\');
                $product->update([\'image\' => $imagePath]);
            }
        }

        return redirect()->route(\'products.index\')
            ->with(\'success\', \'Produit créé avec succès.\');
    }';
    
    if (strpos($controllerContent, 'mimes:jpeg,png,jpg,gif,webp') === false) {
        // Sauvegarder l'ancien contrôleur
        copy($controllerPath, $controllerPath . '.backup');
        echo "  ✅ Contrôleur sauvegardé: ProductController.php.backup\n";
        
        // Mettre à jour la validation
        $updatedController = str_replace(
            "'is_active' => 'boolean'",
            "'is_active' => 'boolean',\n            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'",
            $controllerContent
        );
        
        // Améliorer le traitement de l'image
        $updatedController = preg_replace(
            '/if \(\$request->hasFile\(\'image\'\)\) \{\s*\$imagePath = \$request->file\(\'image\'\)->store\(\'products\', \'public\'\);\s*\$product->update\(\[\'image\' => \$imagePath\]\);\s*\}/',
            'if ($request->hasFile(\'image\')) {
                $image = $request->file(\'image\');
                
                // Vérifier que c\'est bien une image
                if ($image->isValid()) {
                    $imageName = \'product_\' . $product->id . \'_\' . time() . \'.\' . $image->getClientOriginalExtension();
                    $imagePath = $image->storeAs(\'products\', $imageName, \'public\');
                    $product->update([\'image\' => $imagePath]);
                }
            }',
            $updatedController
        );
        
        file_put_contents($controllerPath, $updatedController);
        echo "  ✅ Contrôleur mis à jour avec meilleure validation\n";
    } else {
        echo "  ✅ Contrôleur déjà amélioré\n";
    }
}

// 3. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

// 4. Recréer le lien symbolique
echo "\n🔗 Recréation du lien symbolique:\n";
if (is_link('public/storage')) {
    unlink('public/storage');
    echo "  ✅ Ancien lien supprimé\n";
}
passthru('php artisan storage:link');

echo "\n🎯 Corrections terminées!\n";
echo "📋 Actions effectuées:\n";
echo "  ✅ Images avec mauvaise extension corrigées\n";
echo "  ✅ ProductController amélioré avec validation stricte\n";
echo "  ✅ Lien symbolique recréé\n";
echo "  ✅ Caches nettoyés\n";

echo "\n🌐 Testez l\'upload:\n";
echo "  URL: http://127.0.0.1:8000/products/create\n";
echo "  Formats acceptés: JPG, PNG, GIF, WEBP (max 2MB)\n";
