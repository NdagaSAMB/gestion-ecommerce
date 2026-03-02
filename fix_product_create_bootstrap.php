<?php

echo "🔧 Adaptation du formulaire de création pour Bootstrap\n\n";

// 1. Sauvegarder l'ancienne vue
echo "📄 Sauvegarde de l'ancienne vue:\n";
$oldView = 'resources/views/products/create.blade.php';
$backupView = 'resources/views/products/create_backup.blade.php';

if (file_exists($oldView)) {
    copy($oldView, $backupView);
    echo "  ✅ Ancienne vue sauvegardée: create_backup.blade.php\n";
}

// 2. Créer la nouvelle vue compatible Bootstrap
$newBootstrapView = '@extends(\'layouts.app\')

@section(\'title\', \'Créer un Produit\')
@section(\'header\', \'Créer un Produit\')

@section(\'content\')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Créer un Produit</h1>
        
        <form method="POST" action="{{ route(\'products.store\') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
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
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom du produit</label>
                        <input type="text" id="name" name="name" required
                               class="form-control"
                               placeholder="Nom du produit"
                               value="{{ old(\'name\') }}">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="sku" class="form-label">SKU</label>
                        <input type="text" id="sku" name="sku" required
                               class="form-control"
                               placeholder="SKU unique"
                               value="{{ old(\'sku\') }}">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="form-control"
                          placeholder="Description du produit...">{{ old(\'description\') }}</textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="price" class="form-label">Prix (XOF)</label>
                        <input type="number" id="price" name="price" required step="0.01"
                               class="form-control"
                               placeholder="0.00"
                               value="{{ old(\'price\') }}">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="cost_price" class="form-label">Prix de revient (XOF)</label>
                        <input type="number" id="cost_price" name="cost_price" step="0.01"
                               class="form-control"
                               placeholder="0.00"
                               value="{{ old(\'cost_price\') }}">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock initial</label>
                        <input type="number" id="stock" name="stock" required
                               class="form-control"
                               placeholder="0"
                               value="{{ old(\'stock\') }}">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="min_stock" class="form-label">Stock minimum</label>
                        <input type="number" id="min_stock" name="min_stock" required
                               class="form-control"
                               placeholder="0"
                               value="{{ old(\'min_stock\') }}">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="category_id" class="form-label">Catégorie</label>
                <select id="category_id" name="category_id" required
                        class="form-control">
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old(\'category_id\') == $category->id ? \'selected\' : \'\' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="image" class="form-label">Image du produit</label>
                <input type="file" id="image" name="image"
                       class="form-control"
                       accept="image/*">
                <div class="form-text">Formats acceptés: JPG, PNG, GIF, WEBP</div>
            </div>
            
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" id="is_active" name="is_active" class="form-check-input" value="1" {{ old(\'is_active\') ? \'checked\' : \'\' }}>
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
                                       placeholder="0.00"
                                       value="{{ old(\'weight\') }}">
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="dimensions" class="form-label">Dimensions (L×l×H)</label>
                                <input type="text" id="dimensions" name="dimensions"
                                       class="form-control"
                                       placeholder="0×0×0"
                                       value="{{ old(\'dimensions\') }}">
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="barcode" class="form-label">Code barres</label>
                                <input type="text" id="barcode" name="barcode"
                                       class="form-control"
                                       placeholder="123456789"
                                       value="{{ old(\'barcode\') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end">
                <a href="{{ route(\'products.index\') }}" class="btn btn-secondary me-2">
                    Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Créer le produit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection';

file_put_contents($oldView, $newBootstrapView);
echo "  ✅ Vue Bootstrap créée: create.blade.php\n";

// 3. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎯 Formulaire adapté pour Bootstrap!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ Classes Tailwind remplacées par Bootstrap\n";
echo "  ✅ Formulaire responsive avec grid system\n";
echo "  ✅ Messages d\'erreur intégrés\n";
echo "  ✅ Icônes Font Awesome ajoutées\n";
echo "  ✅ Boutons stylisés Bootstrap\n";

echo "\n🌐 Testez la création:\n";
echo "  URL: http://127.0.0.1:8000/products/create\n";
echo "  Formulaire: http://127.0.0.1:8000/products/create\n";

echo "\n💡 Le formulaire utilise maintenant:\n";
echo "  - Bootstrap 5 pour le style\n";
echo "  - Grid system pour la responsivité\n";
echo "  - Classes form-control pour les inputs\n";
echo "  - Classes btn pour les boutons\n";
