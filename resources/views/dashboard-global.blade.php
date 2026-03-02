@extends('layouts.global')

@section('title', 'Tableau de Bord')

@section('content')
<div class="global-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2" style="color: var(--text-dark);">Tableau de Bord</h1>
            <p class="mb-0" style="color: var(--text-medium);">Bienvenue dans votre espace de gestion moderne</p>
        </div>
        <div>
            <a href="{{ route('products.create') }}" class="global-btn global-btn-accent">
                <i class="fas fa-plus me-2"></i>
                Nouveau Produit
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="global-stats-grid">
        <div class="global-stat-card">
            <div class="global-stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="global-stat-value">{{ App\Models\Product::count() }}</div>
            <div class="global-stat-label">Produits</div>
        </div>
        
        <div class="global-stat-card">
            <div class="global-stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="global-stat-value">{{ App\Models\Category::count() }}</div>
            <div class="global-stat-label">Catégories</div>
        </div>
        
        <div class="global-stat-card">
            <div class="global-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="global-stat-value">{{ App\Models\Product::where('is_active', true)->count() }}</div>
            <div class="global-stat-label">Produits Actifs</div>
        </div>
        
        <div class="global-stat-card">
            <div class="global-stat-icon">
                <i class="fas fa-warehouse"></i>
            </div>
            <div class="global-stat-value">{{ App\Models\Product::sum('stock') }}</div>
            <div class="global-stat-label">Stock Total</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="global-card">
        <div class="global-card-header">
            <i class="fas fa-bolt me-2"></i>
            Actions Rapides
        </div>
        <div class="global-card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('products.create') }}" class="global-btn global-btn-accent w-100">
                        <i class="fas fa-plus"></i>
                        Nouveau Produit
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('products.index') }}" class="global-btn global-btn-primary w-100">
                        <i class="fas fa-list"></i>
                        Liste Produits
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="global-btn global-btn-outline w-100">
                        <i class="fas fa-chart-bar"></i>
                        Statistiques
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="global-btn global-btn-outline w-100">
                        <i class="fas fa-cog"></i>
                        Paramètres
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Products -->
    <div class="global-card">
        <div class="global-card-header">
            <i class="fas fa-clock me-2"></i>
            Produits Récents
        </div>
        <div class="global-card-body">
            @if($recentProducts = App\Models\Product::with('category')->orderBy('created_at', 'desc')->limit(6)->get())
                @if($recentProducts->count() > 0)
                    <div class="global-product-grid">
                        @foreach($recentProducts as $product)
                            <div class="global-product-card">
                                @if($product->image)
                                    @if(str_starts_with($product->image, 'http'))
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="global-product-image">
                                    @else
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="global-product-image">
                                    @endif
                                @else
                                    <div class="global-product-image d-flex align-items-center justify-content-center" style="background: var(--bg-gray);">
                                        <i class="fas fa-image fa-3x" style="color: var(--text-light);"></i>
                                    </div>
                                @endif
                                
                                <div class="global-product-info">
                                    <div class="global-product-name">{{ Str::limit($product->name, 30) }}</div>
                                    <div class="global-product-price">{{ number_format($product->price, 0, ',', ' ') }} XOF</div>
                                    
                                    <div class="mb-2">
                                        <span class="global-badge {{ $product->is_active ? 'global-badge-success' : 'global-badge-danger' }}">
                                            {{ $product->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </div>
                                    
                                    <div class="global-product-actions">
                                        <a href="{{ route('products.show', $product) }}" class="global-btn global-btn-sm global-btn-outline">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}" class="global-btn global-btn-sm global-btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-4x mb-3" style="color: var(--text-light);"></i>
                        <h4 style="color: var(--text-medium);">Aucun produit trouvé</h4>
                        <p style="color: var(--text-medium);">Commencez par ajouter votre premier produit</p>
                        <a href="{{ route('products.create') }}" class="global-btn global-btn-accent">
                            <i class="fas fa-plus me-2"></i>
                            Ajouter un produit
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection