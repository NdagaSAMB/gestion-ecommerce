@extends('layouts.shein-simple')

@section('title', 'Tableau de Bord')

@section('content')
<div class="shein-fade-in">
    <!-- Stats Grid -->
    <div class="shein-stats-grid">
        <div class="shein-stat-card">
            <div class="shein-stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="shein-stat-value">{{ App\Models\Product::count() }}</div>
            <div class="shein-stat-label">Produits</div>
        </div>
        
        <div class="shein-stat-card">
            <div class="shein-stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="shein-stat-value">{{ App\Models\Category::count() }}</div>
            <div class="shein-stat-label">Catégories</div>
        </div>
        
        <div class="shein-stat-card">
            <div class="shein-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="shein-stat-value">{{ App\Models\Product::where('is_active', true)->count() }}</div>
            <div class="shein-stat-label">Produits Actifs</div>
        </div>
        
        <div class="shein-stat-card">
            <div class="shein-stat-icon">
                <i class="fas fa-warehouse"></i>
            </div>
            <div class="shein-stat-value">{{ App\Models\Product::sum('stock') }}</div>
            <div class="shein-stat-label">Stock Total</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="shein-card">
        <div class="shein-card-header">
            <i class="fas fa-bolt me-2"></i>
            Actions Rapides
        </div>
        <div class="shein-card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('products.create') }}" class="shein-btn shein-btn-secondary w-100">
                        <i class="fas fa-plus"></i>
                        Nouveau Produit
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('products.index') }}" class="shein-btn shein-btn-primary w-100">
                        <i class="fas fa-list"></i>
                        Liste Produits
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="shein-btn shein-btn-outline w-100">
                        <i class="fas fa-chart-bar"></i>
                        Statistiques
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="shein-btn shein-btn-outline w-100">
                        <i class="fas fa-cog"></i>
                        Paramètres
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Products -->
    <div class="shein-card">
        <div class="shein-card-header">
            <i class="fas fa-clock me-2"></i>
            Produits Récents
        </div>
        <div class="shein-card-body">
            @if($recentProducts = App\Models\Product::with('category')->orderBy('created_at', 'desc')->limit(6)->get())
                @if($recentProducts->count() > 0)
                    <div class="shein-product-grid">
                        @foreach($recentProducts as $product)
                            <div class="shein-product-card">
                                @if($product->image)
                                    @if(str_starts_with($product->image, 'http'))
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="shein-product-image">
                                    @else
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="shein-product-image">
                                    @endif
                                @else
                                    <div class="shein-product-image d-flex align-items-center justify-content-center bg-light">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                                
                                <div class="shein-product-info">
                                    <div class="shein-product-name">{{ Str::limit($product->name, 30) }}</div>
                                    <div class="shein-product-price">{{ number_format($product->price, 0, ',', ' ') }} XOF</div>
                                    
                                    <div class="mb-2">
                                        <span class="shein-badge {{ $product->is_active ? 'shein-badge-success' : 'shein-badge-danger' }}">
                                            {{ $product->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </div>
                                    
                                    <!-- BOUTONS CORRIGÉS -->
                                    <div class="shein-product-actions">
                                        <a href="{{ route('products.show', $product) }}" class="shein-btn shein-btn-sm shein-btn-outline">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}" class="shein-btn shein-btn-sm shein-btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Aucun produit trouvé</h4>
                        <p class="text-muted">Commencez par ajouter votre premier produit</p>
                        <a href="{{ route('products.create') }}" class="shein-btn shein-btn-secondary">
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