@extends('layouts.app')

@section('title', 'Produits')

@section('content')
<div class="products-blue-animate-in">
    <!-- Header entièrement bleu -->
    <div class="products-blue-header">
        <div class="products-blue-content">
            <h1 class="products-blue-title">
                <i class="fas fa-box me-3"></i>
                CATALOGUE PRODUITS
            </h1>
            <p class="products-blue-subtitle">Gérez votre inventaire avec une interface entièrement bleue</p>
        </div>
    </div>

    <!-- Statistiques entièrement bleues -->
    <div class="products-blue-stats products-blue-animate-in">
        <div class="products-blue-stat-card products-blue-shine">
            <div class="products-blue-stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="products-blue-stat-value">{{ $products->count() }}</div>
            <div class="products-blue-stat-label">Total Produits</div>
        </div>
        
        <div class="products-blue-stat-card products-blue-shine">
            <div class="products-blue-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="products-blue-stat-value">{{ $products->where('is_active', 1)->count() }}</div>
            <div class="products-blue-stat-label">Produits Actifs</div>
        </div>
        
        <div class="products-blue-stat-card products-blue-shine">
            <div class="products-blue-stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="products-blue-stat-value">{{ $products->where('stock', '<', 10)->count() }}</div>
            <div class="products-blue-stat-label">Stock Bas</div>
        </div>
        
        <div class="products-blue-stat-card products-blue-shine">
            <div class="products-blue-stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="products-blue-stat-value">{{ $categories->count() }}</div>
            <div class="products-blue-stat-label">Catégories</div>
        </div>
    </div>

    <!-- Filtres entièrement bleus -->
    <div class="products-blue-filters products-blue-animate-in">
        <form method="GET" action="{{ route('products.index') }}">
            <div class="blue-filter-row">
                <div class="blue-filter-group">
                    <label class="blue-filter-label">
                        <i class="fas fa-search me-2"></i>
                        Recherche
                    </label>
                    <input type="text" name="search" class="blue-filter-control" value="{{ request('search') }}" placeholder="Rechercher un produit...">
                </div>
                
                <div class="blue-filter-group">
                    <label class="blue-filter-label">
                        <i class="fas fa-folder me-2"></i>
                        Catégorie
                    </label>
                    <select name="category" class="blue-filter-control">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="blue-filter-group">
                    <label class="blue-filter-label">
                        <i class="fas fa-toggle-on me-2"></i>
                        Statut
                    </label>
                    <select name="status" class="blue-filter-control">
                        <option value="">Tous les statuts</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Actif</option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>
                
                <div class="blue-filter-group">
                    <label class="blue-filter-label">&nbsp;</label>
                    <button type="submit" class="products-blue-btn products-blue-btn-primary">
                        <i class="fas fa-filter me-2"></i>
                        Filtrer
                    </button>
                    <a href="{{ route('products.index') }}" class="products-blue-btn products-blue-btn-outline">
                        <i class="fas fa-times me-2"></i>
                        Réinitialiser
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Table entièrement bleue -->
    <div class="products-blue-table-container products-blue-animate-in">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="h4 mb-0" style="color: var(--primary-blue);">
                <i class="fas fa-list me-2"></i>
                Liste des Produits
            </h3>
            <a href="{{ route('products.create') }}" class="products-blue-btn products-blue-btn-success">
                <i class="fas fa-plus me-2"></i>
                Ajouter un Produit
            </a>
        </div>
        
        <table class="products-blue-table">
            <thead>
                <tr>
                    <th><i class="fas fa-image me-2"></i> Image</th>
                    <th><i class="fas fa-tag me-2"></i> Nom</th>
                    <th><i class="fas fa-barcode me-2"></i> SKU</th>
                    <th><i class="fas fa-folder me-2"></i> Catégorie</th>
                    <th><i class="fas fa-dollar-sign me-2"></i> Prix</th>
                    <th><i class="fas fa-boxes me-2"></i> Stock</th>
                    <th><i class="fas fa-toggle-on me-2"></i> Statut</th>
                    <th><i class="fas fa-cogs me-2"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="products-blue-image">
                                @if($product->image)
                                    @if(str_starts_with($product->image, 'http'))
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}">
                                    @else
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                    @endif
                                @else
                                    <div style="width: 60px; height: 60px; background: var(--bg-blue-light); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image" style="color: var(--text-medium);"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td>
                            <strong style="color: var(--text-dark);">{{ $product->name }}</strong>
                            @if($product->description)
                                <br><small class="text-muted">{{ Str::limit($product->description, 50) }}...</small>
                            @endif
                        </td>
                        <td><code style="background: var(--bg-blue-light); color: var(--primary-blue); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">{{ $product->sku }}</code></td>
                        <td>{{ $product->category->name ?? 'Non catégorisé' }}</td>
                        <td>
                            <span class="products-blue-price">{{ number_format($product->price, 0, ',', ' ') }} XOF</span>
                        </td>
                        <td>
                            <span class="products-blue-badge {{ $product->stock <= $product->min_stock ? 'products-blue-badge-warning' : ($product->stock > 0 ? 'products-blue-badge-success' : 'products-blue-badge-danger') }}">
                                {{ $product->stock }} unités
                            </span>
                        </td>
                        <td>
                            <span class="products-blue-badge {{ $product->is_active ? 'products-blue-badge-success' : 'products-blue-badge-danger' }}">
                                {{ $product->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('products.show', $product->id) }}" class="products-blue-btn products-blue-btn-accent">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product->id) }}" class="products-blue-btn products-blue-btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('products.destroy', $product->id) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="products-blue-btn products-blue-btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div style="color: var(--text-medium);">
                                <i class="fas fa-inbox fa-4x mb-4" style="color: var(--primary-blue);"></i>
                                <h5>Aucun produit trouvé</h5>
                                <p>Commencez par ajouter votre premier produit</p>
                                <a href="{{ route('products.create') }}" class="products-blue-btn products-blue-btn-primary mt-4">
                                    <i class="fas fa-plus me-2"></i>
                                    Ajouter un Produit
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection