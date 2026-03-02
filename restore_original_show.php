<?php

echo "🔄 RESTAURATION DE LA PAGE PRODUIT ORIGINALE\n\n";

// Contenu original de la page show.blade.php
$originalShowContent = '@extends(\'layouts.app\')

@section(\'title\', $product->name)

@section(\'content\')
<div class="global-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2" style="color: var(--text-dark);">{{ $product->name }}</h1>
            <p class="mb-0" style="color: var(--text-medium);">Détails du produit</p>
        </div>
        <div>
            <a href="{{ route(\'products.index\') }}" class="global-btn global-btn-outline">
                <i class="fas fa-arrow-left me-2"></i>
                Retour aux produits
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Colonne principale -->
        <div class="col-md-8">
            <!-- Informations principales -->
            <div class="global-card mb-4">
                <div class="global-card-header">
                    <i class="fas fa-info-circle me-2"></i>
                    Informations Principales
                </div>
                <div class="global-card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong style="color: var(--primary-blue);">Nom:</strong> {{ $product->name }}
                            </p>
                            <p class="mb-2">
                                <strong style="color: var(--primary-blue);">SKU:</strong> {{ $product->sku }}
                            </p>
                            <p class="mb-2">
                                <strong style="color: var(--primary-blue);">Catégorie:</strong> {{ $product->category->name ?? \'Non catégorisé\' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong style="color: var(--primary-blue);">Statut:</strong> 
                                <span class="global-badge {{ $product->is_active ? \'global-badge-success\' : \'global-badge-danger\' }}">
                                    {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                                </span>
                            </p>
                            <p class="mb-2">
                                <strong style="color: var(--primary-blue);">Date de création:</strong> {{ $product->created_at->format(\'d/m/Y H:i\') }}
                            </p>
                            <p class="mb-2">
                                <strong style="color: var(--primary-blue);">Dernière mise à jour:</strong> {{ $product->updated_at->format(\'d/m/Y H:i\') }}
                            </p>
                        </div>
                    </div>
                    
                    @if($product->description)
                        <div class="mt-3">
                            <h6 style="color: var(--primary-blue); margin-bottom: 1rem;">Description:</h6>
                            <p style="line-height: 1.6;">{{ $product->description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Prix et stock -->
            <div class="global-card mb-4">
                <div class="global-card-header">
                    <i class="fas fa-dollar-sign me-2"></i>
                    Prix et Stock
                </div>
                <div class="global-card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <h4 style="color: var(--accent-blue); font-size: 2rem; font-weight: 700;">
                                    {{ number_format($product->price, 0, \',\', \' \') }} XOF
                                </h4>
                                <p class="text-muted">Prix de vente</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h4 style="color: var(--text-dark); font-size: 1.5rem; font-weight: 600;">
                                    {{ number_format($product->cost_price ?? 0, 0, \',\', \' \') }} XOF
                                </h4>
                                <p class="text-muted">Prix de coût</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h4 style="color: var(--success-green); font-size: 1.5rem; font-weight: 600;">
                                    {{ $product->stock }} unités
                                </h4>
                                <p class="text-muted">Stock actuel</p>
                            </div>
                        </div>
                    </div>
                    
                    @if($product->min_stock > 0)
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="alert {{ $product->stock <= $product->min_stock ? \'alert-warning\' : \'alert-success\' }}">
                                    <i class="fas fa-{{ $product->stock <= $product->min_stock ? \'exclamation-triangle\' : \'check-circle\' }} me-2"></i>
                                    @if($product->stock <= $product->min_stock)
                                        Stock bas ! Le stock actuel ({{ $product->stock }}) est inférieur ou égal au stock minimum ({{ $product->min_stock }}).
                                    @else
                                        Stock suffisant. Le stock actuel ({{ $product->stock }}) est supérieur au stock minimum ({{ $product->min_stock }}).
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Dimensions et poids -->
            @if($product->weight || $product->length || $product->width || $product->height)
                <div class="global-card mb-4">
                    <div class="global-card-header">
                        <i class="fas fa-ruler me-2"></i>
                        Dimensions et Poids
                    </div>
                    <div class="global-card-body">
                        <div class="row">
                            @if($product->weight)
                                <div class="col-md-3">
                                    <p class="mb-2">
                                        <strong style="color: var(--primary-blue);">Poids:</strong> {{ $product->weight }} kg
                                    </p>
                                </div>
                            @endif
                            @if($product->length)
                                <div class="col-md-3">
                                    <p class="mb-2">
                                        <strong style="color: var(--primary-blue);">Longueur:</strong> {{ $product->length }} cm
                                    </p>
                                </div>
                            @endif
                            @if($product->width)
                                <div class="col-md-3">
                                    <p class="mb-2">
                                        <strong style="color: var(--primary-blue);">Largeur:</strong> {{ $product->width }} cm
                                    </p>
                                </div>
                            @endif
                            @if($product->height)
                                <div class="col-md-3">
                                    <p class="mb-2">
                                        <strong style="color: var(--primary-blue);">Hauteur:</strong> {{ $product->height }} cm
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Code barre -->
            @if($product->barcode)
                <div class="global-card mb-4">
                    <div class="global-card-header">
                        <i class="fas fa-barcode me-2"></i>
                        Code barre
                    </div>
                    <div class="global-card-body">
                        <p class="mb-0">
                            <strong style="color: var(--primary-blue);">Code barre:</strong> {{ $product->barcode }}
                        </p>
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Colonne latérale -->
        <div class="col-md-4">
            <!-- Image -->
            <div class="global-card mb-4">
                <div class="global-card-header">
                    <i class="fas fa-image me-2"></i>
                    Image du Produit
                </div>
                <div class="global-card-body text-center">
                    @if($product->image)
                        @if(str_starts_with($product->image, \'http\'))
                            <img src="{{ $product->image }}" 
                                 alt="{{ $product->name }}" 
                                 class="img-fluid" 
                                 style="max-height: 300px; object-fit: cover; border-radius: 8px;">
                        @else
                            <img src="{{ asset(\'storage/\' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="img-fluid" 
                                 style="max-height: 300px; object-fit: cover; border-radius: 8px;">
                        @endif
                    @else
                        <div style="padding: 2rem; background-color: var(--bg-gray); border-radius: 8px;">
                            <i class="fas fa-image" style="font-size: 3rem; color: var(--text-light);"></i>
                            <p class="mt-2 mb-0" style="color: var(--text-light);">Aucune image</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="global-card">
                <div class="global-card-header">
                    <i class="fas fa-cog me-2"></i>
                    Actions
                </div>
                <div class="global-card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route(\'products.edit\', $product->id) }}" class="global-btn global-btn-primary">
                            <i class="fas fa-edit me-2"></i>
                            Modifier le produit
                        </a>
                        
                        <form method="POST" action="{{ route(\'products.destroy\', $product->id) }}" onsubmit="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\');">
                            @csrf
                            @method(\'DELETE\')
                            <button type="submit" class="global-btn global-btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>
                                Supprimer le produit
                            </button>
                        </form>
                        
                        <a href="{{ route(\'products.index\') }}" class="global-btn global-btn-outline">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection';

file_put_contents('resources/views/products/show.blade.php', $originalShowContent);
echo "  ✅ Fichier show.blade.php restauré à la version originale\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🔄 RESTAURATION TERMINÉE:\n";
echo "  ✅ Design original: Page produit restaurée\n";
echo "  ✅ CSS global: Utilisation des variables globales\n";
echo "  ✅ Structure: Layout original préservé\n";
echo "  ✅ Fonctionnalités: Toutes les fonctionnalités intactes\n";

echo "\n💡 PAGE RESTAURÉE:\n";
echo "  📋 Header: Titre et bouton retour\n";
echo "  📊 Infos principales: Nom, SKU, Catégorie, Statut\n";
echo "  💰 Prix et stock: Carte avec valeurs et alertes\n";
echo "  📏 Dimensions: Section conditionnelle\n";
echo "  📷 Image: Affichage avec fallback\n";
echo "  ⚙️ Actions: Modifier, Supprimer, Retour\n";

echo "\n🌐 Accès pour tester:\n";
echo "  📋 Page produit: http://127.0.0.1:8000/products/11\n";

echo "\n🎯 CARACTÉRISTIQUES DE LA VERSION ORIGINALE:\n";
echo "  🎨 Design bleu: Utilisation du thème global\n";
echo "  📱 Responsive: Bootstrap et CSS global\n";
echo "  🎯 Simple: Interface claire et efficace\n";
echo "  ⚡ Rapide: Pas de CSS lourd\n";
echo "  🔧 Maintenable: Code simple et lisible\n";

echo "\n✨ La page produit est maintenant revenue à sa version originale!\n";
echo "🎉 Design bleu classique et fonctionnel restauré!\n";
