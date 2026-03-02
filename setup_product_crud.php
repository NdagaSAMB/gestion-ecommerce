<?php

echo "🔧 Configuration du CRUD complet pour les produits\n\n";

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// 1. Vérifier et améliorer la vue d'édition
echo "📝 Création de la vue d'édition (edit.blade.php):\n";
$editView = '@extends(\'layouts.app\')

@section(\'title\', \'Modifier un Produit\')
@section(\'header\', \'Modifier un Produit\')

@section(\'content\')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Modifier un Produit</h1>
        
        <form method="POST" action="{{ route(\'products.update\', $product->id) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method(\'PUT\')
            
            <!-- Messages d\'erreur -->
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <!-- Image actuelle -->
            @if($product->image)
                <div class="mb-4">
                    <label class="form-label">Image actuelle</label>
                    <div class="d-flex align-items-center">
                        @if(str_starts_with($product->image, \'http\'))
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="img-thumbnail me-3" style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                            <img src="{{ asset(\'storage/\' . $product->image) }}" alt="{{ $product->name }}" class="img-thumbnail me-3" style="width: 100px; height: 100px; object-fit: cover;">
                        @endif
                        <div>
                            <small class="text-muted">Image actuelle du produit</small><br>
                            <small class="text-muted">Pour changer, sélectionnez une nouvelle image ci-dessous</small>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom du produit</label>
                        <input type="text" id="name" name="name" required
                               class="form-control"
                               value="{{ $product->name }}">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="sku" class="form-label">SKU</label>
                        <input type="text" id="sku" name="sku" required
                               class="form-control"
                               value="{{ $product->sku }}">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="form-control">{{ $product->description }}</textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="price" class="form-label">Prix (XOF)</label>
                        <input type="number" id="price" name="price" required step="0.01"
                               class="form-control"
                               value="{{ $product->price }}">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="cost_price" class="form-label">Prix de revient (XOF)</label>
                        <input type="number" id="cost_price" name="cost_price" step="0.01"
                               class="form-control"
                               value="{{ $product->cost_price }}">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock actuel</label>
                        <input type="number" id="stock" name="stock" required
                               class="form-control"
                               value="{{ $product->stock }}">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="min_stock" class="form-label">Stock minimum</label>
                        <input type="number" id="min_stock" name="min_stock" required
                               class="form-control"
                               value="{{ $product->min_stock }}">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="category_id" class="form-label">Catégorie</label>
                <select id="category_id" name="category_id" required
                        class="form-control">
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? \'selected\' : \'\' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="image" class="form-label">Nouvelle image (laisser vide pour garder l\'actuelle)</label>
                <input type="file" id="image" name="image"
                       class="form-control"
                       accept="image/*">
                <div class="form-text">Formats acceptés: JPG, PNG, GIF, WEBP</div>
            </div>
            
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" id="is_active" name="is_active" class="form-check-input" value="1" {{ $product->is_active ? \'checked\' : \'\' }}>
                    <label class="form-check-label" for="is_active">
                        Produit actif
                    </label>
                </div>
            </div>
            
            <!-- Informations supplémentaires -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Informations supplémentaires</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="weight" class="form-label">Poids (kg)</label>
                                <input type="number" id="weight" name="weight" step="0.01"
                                       class="form-control"
                                       value="{{ $product->weight ?? \'\' }}">
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="dimensions" class="form-label">Dimensions (L×l×H)</label>
                                <input type="text" id="dimensions" name="dimensions"
                                       class="form-control"
                                       value="{{ $product->dimensions ?? \'\' }}">
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="barcode" class="form-label">Code barres</label>
                                <input type="text" id="barcode" name="barcode"
                                       class="form-control"
                                       value="{{ $product->barcode ?? \'\' }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <div>
                    <form method="POST" action="{{ route(\'products.destroy\', $product->id) }}" class="d-inline">
                        @csrf
                        @method(\'DELETE\')
                        <button type="submit" class="btn btn-danger" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.\')">
                            <i class="fas fa-trash me-2"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
                
                <div>
                    <a href="{{ route(\'products.index\') }}" class="btn btn-secondary me-2">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Mettre à jour
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection';

file_put_contents('resources/views/products/edit.blade.php', $editView);
echo "  ✅ Vue edit.blade.php créée\n";

// 2. Améliorer la vue index avec boutons d'action
echo "\n📋 Amélioration de la vue index.blade.php:\n";
$indexPath = 'resources/views/products/index.blade.php';
if (file_exists($indexPath)) {
    $indexContent = file_get_contents($indexPath);
    
    // Remplacer la section des actions par une version Bootstrap
    $newActions = '                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="btn-group" role="group">
                                <a href="{{ route(\'products.show\', $product) }}" 
                                   class="btn btn-sm btn-info" 
                                   title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route(\'products.edit\', $product) }}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route(\'products.destroy\', $product) }}" class="d-inline">
                                    @csrf
                                    @method(\'DELETE\')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger" 
                                            title="Supprimer"
                                            onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>';
    
    $updatedIndex = preg_replace('/<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">.*?<\/td>/s', $newActions, $indexContent);
    
    file_put_contents($indexPath, $updatedIndex);
    echo "  ✅ Vue index.blade.php améliorée avec boutons Bootstrap\n";
}

// 3. Créer la vue show.blade.php
echo "\n👁️  Création de la vue show.blade.php:\n";
$showView = '@extends(\'layouts.app\')

@section(\'title\', $product->name)
@section(\'header\', $product->name)

@section(\'content\')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- En-tête du produit -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">{{ $product->name }}</h1>
                <div>
                    <a href="{{ route(\'products.edit\', $product) }}" class="btn btn-warning btn-sm me-2">
                        <i class="fas fa-edit me-1"></i>
                        Modifier
                    </a>
                    <form method="POST" action="{{ route(\'products.destroy\', $product) }}" class="d-inline">
                        @csrf
                        @method(\'DELETE\')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\')">
                            <i class="fas fa-trash me-1"></i>
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if($product->image)
                            @if(str_starts_with($product->image, \'http\'))
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="img-fluid rounded">
                            @else
                                <img src="{{ asset(\'storage/\' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded">
                            @endif
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 300px;">
                                <span class="text-muted">Aucune image</span>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>SKU:</strong></td>
                                <td>{{ $product->sku }}</td>
                            </tr>
                            <tr>
                                <td><strong>Catégorie:</strong></td>
                                <td>{{ $product->category->name ?? \'Non catégorisé\' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Prix:</strong></td>
                                <td class="text-success fw-bold">{{ number_format($product->price, 0, \',\', \' \') }} XOF</td>
                            </tr>
                            <tr>
                                <td><strong>Prix de revient:</strong></td>
                                <td>{{ number_format($product->cost_price ?? 0, 0, \',\', \' \') }} XOF</td>
                            </tr>
                            <tr>
                                <td><strong>Marge:</strong></td>
                                <td>
                                    @if($product->cost_price)
                                        {{ number_format($product->price - $product->cost_price, 0, \',\', \' \') }} XOF
                                        ({{ round((($product->price - $product->cost_price) / $product->price) * 100, 1) }}%)
                                    @else
                                        Non calculée
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Stock actuel:</strong></td>
                                <td>
                                    <span class="badge {{ $product->stock <= $product->min_stock ? \'bg-danger\' : \'bg-success\' }}">
                                        {{ $product->stock }}
                                    </span>
                                    @if($product->stock <= $product->min_stock)
                                        <small class="text-danger">(Stock faible)</small>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Stock minimum:</strong></td>
                                <td>{{ $product->min_stock }}</td>
                            </tr>
                            <tr>
                                <td><strong>Statut:</strong></td>
                                <td>
                                    <span class="badge {{ $product->is_active ? \'bg-success\' : \'bg-secondary\' }}">
                                        {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($product->description)
                    <div class="mt-4">
                        <h5>Description</h5>
                        <p>{{ $product->description }}</p>
                    </div>
                @endif
                
                <!-- Informations supplémentaires -->
                @if($product->weight || $product->dimensions || $product->barcode)
                    <div class="mt-4">
                        <h5>Informations supplémentaires</h5>
                        <div class="row">
                            @if($product->weight)
                                <div class="col-md-4">
                                    <strong>Poids:</strong> {{ $product->weight }} kg
                                </div>
                            @endif
                            @if($product->dimensions)
                                <div class="col-md-4">
                                    <strong>Dimensions:</strong> {{ $product->dimensions }}
                                </div>
                            @endif
                            @if($product->barcode)
                                <div class="col-md-4">
                                    <strong>Code barres:</strong> {{ $product->barcode }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Boutons d\'action -->
        <div class="d-flex justify-content-between">
            <a href="{{ route(\'products.index\') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Retour à la liste
            </a>
            <div>
                <a href="{{ route(\'products.edit\', $product) }}" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-2"></i>
                    Modifier
                </a>
                <form method="POST" action="{{ route(\'products.destroy\', $product) }}" class="d-inline">
                    @csrf
                    @method(\'DELETE\')
                    <button type="submit" class="btn btn-danger" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\')">
                        <i class="fas fa-trash me-2"></i>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection';

file_put_contents('resources/views/products/show.blade.php', $showView);
echo "  ✅ Vue show.blade.php créée\n";

// 4. Améliorer la méthode update du ProductController
echo "\n🎮 Amélioration du ProductController (méthode update):\n";
$controllerPath = 'app/Http/Controllers/ProductController.php';
if (file_exists($controllerPath)) {
    $controllerContent = file_get_contents($controllerPath);
    
    // Améliorer la méthode update
    $newUpdateMethod = '    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            \'name\' => \'required|string|max:255\',
            \'description\' => \'nullable|string\',
            \'price\' => \'required|numeric|min:0\',
            \'cost_price\' => \'nullable|numeric|min:0\',
            \'min_stock\' => \'required|integer|min:0\',
            \'sku\' => \'required|string|unique:products,sku,\' . $product->id,
            \'category_id\' => \'nullable|exists:categories,id\',
            \'is_active\' => \'boolean\',
            \'image\' => \'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048\'
        ]);

        $oldStock = $product->stock;
        $product->update($validated);

        // Gérer l\'upload d\'image
        if ($request->hasFile(\'image\')) {
            $image = $request->file(\'image\');
            
            if ($image->isValid()) {
                // Supprimer l\'ancienne image si elle existe
                if ($product->image && !str_starts_with($product->image, \'http\')) {
                    $oldImagePath = storage_path(\'app/public/\' . $product->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                
                // Ajouter la nouvelle image
                $imageName = \'product_\' . $product->id . \'_\' . time() . \'.\' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs(\'products\', $imageName, \'public\');
                $product->update([\'image\' => $imagePath]);
            }
        }

        // Enregistrer le mouvement de stock si nécessaire
        if ($oldStock != $product->stock) {
            \App\Models\StockMovement::create([
                \'product_id\' => $product->id,
                \'type\' => $product->stock > $oldStock ? \'in\' : \'out\',
                \'quantity\' => abs($product->stock - $oldStock),
                \'previous_stock\' => $oldStock,
                \'new_stock\' => $product->stock,
                \'reason\' => \'Ajustement manuel\'
            ]);
        }

        return redirect()->route(\'products.index\')
            ->with(\'success\', \'Produit mis à jour avec succès.\');
    }';
    
    $updatedController = preg_replace('/public function update\(Request \$request, Product \$product\)[^}]*}/s', $newUpdateMethod, $controllerContent);
    file_put_contents($controllerPath, $updatedController);
    echo "  ✅ Méthode update améliorée\n";
}

// 5. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎯 CRUD complet configuré!\n";
echo "📋 Fonctionnalités ajoutées:\n";
echo "  ✅ Vue d\'édition (edit.blade.php)\n";
echo "  ✅ Vue de détail (show.blade.php)\n";
echo "  ✅ Boutons d\'action Bootstrap dans index\n";
echo "  ✅ Méthode update améliorée\n";
echo "  ✅ Gestion des images en modification\n";
echo "  ✅ Confirmation de suppression\n";

echo "\n🌐 Accès aux fonctionnalités:\n";
echo "  📋 Liste: http://127.0.0.1:8000/products\n";
echo "  👁️  Détail: http://127.0.0.1:8000/products/{id}\n";
echo "  ✏️  Modifier: http://127.0.0.1:8000/products/{id}/edit\n";
echo "  ➕ Créer: http://127.0.0.1:8000/products/create\n";
