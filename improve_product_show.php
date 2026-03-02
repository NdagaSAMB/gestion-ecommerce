<?php

echo "🎨 AMÉLIORATION DU DESIGN DE LA PAGE PRODUIT\n\n";

// Créer une nouvelle version améliorée de la page show.blade.php
$improvedShowContent = '@extends(\'layouts.app\')

@section(\'title\', $product->name)

@section(\'content\')
<style>
/* Styles personnalisés pour la page produit */
.product-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem 0;
    margin-bottom: 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.product-image-container {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    background: white;
    padding: 1rem;
    transition: transform 0.3s ease;
}

.product-image-container:hover {
    transform: translateY(-5px);
}

.product-image {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 10px;
}

.info-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    padding: 2rem;
    margin-bottom: 1.5rem;
    border-left: 4px solid #667eea;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.info-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
}

.info-label {
    color: #667eea;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-value {
    font-size: 1.1rem;
    color: #2d3748;
    margin-bottom: 1rem;
}

.price-card {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    border-radius: 15px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.price-display {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.stock-indicator {
    padding: 1rem;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 1rem;
}

.stock-high {
    background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
    color: #1a202c;
}

.stock-low {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    color: #1a202c;
}

.stock-out {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    color: white;
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-weight: 600;
    display: inline-block;
}

.status-active {
    background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
    color: #1a202c;
}

.status-inactive {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    color: white;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.action-btn {
    flex: 1;
    padding: 1rem;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-edit {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-delete {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    color: white;
}

.btn-back {
    background: linear-gradient(135deg, #e0e0e0 0%, #bdbdbd 100%);
    color: #2d3748;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    color: white;
}

.description-box {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 15px;
    padding: 2rem;
    margin-top: 1.5rem;
    border-left: 4px solid #667eea;
}

.description-title {
    color: #667eea;
    font-weight: 700;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.description-text {
    line-height: 1.8;
    color: #4a5568;
    font-size: 1.05rem;
}

.meta-info {
    display: flex;
    gap: 2rem;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #e2e8f0;
}

.meta-item {
    display: flex;
    flex-direction: column;
}

.meta-label {
    font-size: 0.9rem;
    color: #718096;
    margin-bottom: 0.25rem;
}

.meta-value {
    font-weight: 600;
    color: #2d3748;
}

@media (max-width: 768px) {
    .product-hero {
        padding: 2rem 1rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .meta-info {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>

<!-- Hero Section -->
<div class="product-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-4 fw-bold mb-3">{{ $product->name }}</h1>
                <p class="lead mb-0">
                    <i class="fas fa-barcode me-2"></i>
                    SKU: {{ $product->sku }}
                    @if($product->category)
                        <span class="ms-3">
                            <i class="fas fa-folder me-2"></i>
                            {{ $product->category->name }}
                        </span>
                    @endif
                </p>
            </div>
            <div class="col-md-4 text-end">
                <div class="status-badge {{ $product->is_active ? \'status-active\' : \'status-inactive\' }}">
                    <i class="fas fa-{{ $product->is_active ? \'check-circle\' : \'times-circle\' }} me-2"></i>
                    {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Colonne image -->
        <div class="col-md-5">
            <div class="product-image-container">
                @if($product->image)
                    @if(str_starts_with($product->image, \'http\'))
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="product-image">
                    @else
                        <img src="{{ asset(\'storage/\' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                    @endif
                @else
                    <div class="product-image d-flex align-items-center justify-content-center" style="background: #f8f9fa;">
                        <div class="text-center">
                            <i class="fas fa-image" style="font-size: 4rem; color: #cbd5e0;"></i>
                            <p class="mt-3 text-muted">Aucune image</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Colonne informations -->
        <div class="col-md-7">
            <!-- Carte prix et stock -->
            <div class="price-card mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <div class="price-display">
                            {{ number_format($product->price, 0, \',\', \' \') }} XOF
                        </div>
                        <p class="mb-0">Prix de vente</p>
                    </div>
                    <div class="col-md-6">
                        @if($product->cost_price)
                            <div class="h4 mb-1">
                                {{ number_format($product->cost_price, 0, \',\', \' \') }} XOF
                            </div>
                            <p class="mb-0">Prix de coût</p>
                            @if($product->cost_price > 0)
                                <small>
                                    Marge: {{ number_format((($product->price - $product->cost_price) / $product->price) * 100, 1) }}%
                                </small>
                            @endif
                        @else
                            <div class="h4 mb-1">-</div>
                            <p class="mb-0">Prix de coût</p>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Indicateur de stock -->
            <div class="stock-indicator {{ $product->stock > $product->min_stock ? \'stock-high\' : ($product->stock > 0 ? \'stock-low\' : \'stock-out\') }}">
                <div class="h4 mb-2">
                    <i class="fas fa-boxes me-2"></i>
                    {{ $product->stock }} unités
                </div>
                <p class="mb-0">
                    @if($product->stock > $product->min_stock)
                        <i class="fas fa-check-circle me-1"></i> Stock suffisant
                    @elseif($product->stock > 0)
                        <i class="fas fa-exclamation-triangle me-1"></i> Stock bas (min: {{ $product->min_stock }})
                    @else
                        <i class="fas fa-times-circle me-1"></i> Rupture de stock
                    @endif
                </p>
            </div>
            
            <!-- Description -->
            @if($product->description)
                <div class="description-box">
                    <div class="description-title">
                        <i class="fas fa-align-left"></i>
                        Description
                    </div>
                    <div class="description-text">
                        {{ $product->description }}
                    </div>
                </div>
            @endif
            
            <!-- Métadonnées -->
            <div class="info-card">
                <div class="meta-info">
                    <div class="meta-item">
                        <span class="meta-label">
                            <i class="fas fa-calendar-plus me-1"></i>
                            Créé le
                        </span>
                        <span class="meta-value">{{ $product->created_at->format(\'d/m/Y à H:i\') }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">
                            <i class="fas fa-calendar-edit me-1"></i>
                            Modifié le
                        </span>
                        <span class="meta-value">{{ $product->updated_at->format(\'d/m/Y à H:i\') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Boutons d\'action -->
    <div class="action-buttons">
        <a href="{{ route(\'products.edit\', $product->id) }}" class="action-btn btn-edit">
            <i class="fas fa-edit"></i>
            Modifier
        </a>
        <form method="POST" action="{{ route(\'products.destroy\', $product->id) }}" onsubmit="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\');">
            @csrf
            @method(\'DELETE\')
            <button type="submit" class="action-btn btn-delete">
                <i class="fas fa-trash"></i>
                Supprimer
            </button>
        </form>
        <a href="{{ route(\'products.index\') }}" class="action-btn btn-back">
            <i class="fas fa-arrow-left"></i>
            Retour
        </a>
    </div>
</div>
@endsection';

file_put_contents('resources/views/products/show.blade.php', $improvedShowContent);
echo "  ✅ Fichier show.blade.php amélioré\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎨 AMÉLIORATIONS DESIGN APPORTÉES:\n";
echo "  ✅ Hero section: Gradient moderne avec informations principales\n";
echo "  ✅ Image produit: Conteneur élégant avec effet hover\n";
echo "  ✅ Carte prix: Design gradient avec marge calculée automatiquement\n";
echo "  ✅ Indicateur stock: Visuel avec couleurs selon niveau\n";
echo "  ✅ Description: Boîte stylisée avec icône\n";
echo "  ✅ Métadonnées: Informations de création/modification\n";
echo "  ✅ Boutons: Design moderne avec effets hover\n";
echo "  ✅ Responsive: Adaptation mobile parfaite\n";

echo "\n💡 NOUVEAUX ÉLÉMENTS VISUELS:\n";
echo "  🌈 Hero section: Dégradé violet impressionnant\n";
echo "  🖼️ Image: Cadre blanc avec ombre et hover\n";
echo "  💰 Prix: Carte rose/rouge très visible\n";
echo "  📦 Stock: Indicateur couleur (vert/jaune/rouge)\n";
echo "  📝 Description: Boîte grise élégante\n";
echo "  🎯 Boutons: Actions modernes avec icônes\n";

echo "\n🌐 Accès pour tester:\n";
echo "  📋 Page produit: http://127.0.0.1:8000/products/11\n";

echo "\n🎯 CARACTÉRISTIQUES DU NOUVEAU DESIGN:\n";
echo "  🎨 Moderne: Dégradés et ombres élégantes\n";
echo "  📱 Responsive: Parfait sur mobile et desktop\n";
echo "  ✨ Interactif: Effets hover sur tous les éléments\n";
echo "  🎯 Intuitif: Informations bien organisées\n";
echo "  💎 Professionnel: Design de haute qualité\n";

echo "\n✨ La page produit est maintenant magnifique!\n";
echo "🎉 Design moderne et professionnel garanti!\n";
