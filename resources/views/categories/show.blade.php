@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="global-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2" style="color: var(--text-dark);">{{ $category->name }}</h1>
            <p class="mb-0" style="color: var(--text-medium);">Détails de la catégorie</p>
        </div>
        <div>
            <a href="{{ route('categories.index') }}" class="global-btn global-btn-outline">
                <i class="fas fa-arrow-left me-2"></i>
                Retour aux catégories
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
                                <strong style="color: var(--primary-blue);">Nom:</strong> {{ $category->name }}
                            </p>
                            <p class="mb-2">
                                <strong style="color: var(--primary-blue);">Statut:</strong> 
                                <span class="global-badge {{ $category->is_active ? 'global-badge-success' : 'global-badge-danger' }}">
                                    {{ $category->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong style="color: var(--primary-blue);">Date de création:</strong> {{ $category->created_at->format('d/m/Y H:i') }}
                            </p>
                            <p class="mb-2">
                                <strong style="color: var(--primary-blue);">Dernière mise à jour:</strong> {{ $category->updated_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                    
                    @if($category->description)
                        <div class="mt-3">
                            <h6 style="color: var(--primary-blue); margin-bottom: 1rem;">Description:</h6>
                            <p style="line-height: 1.6;">{{ $category->description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Produits de la catégorie -->
            <div class="global-card">
                <div class="global-card-header">
                    <i class="fas fa-box me-2"></i>
                    Produits de cette catégorie ({{ $products->count() }})
                </div>
                <div class="global-card-body p-0">
                    @if($products->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>SKU</th>
                                        <th>Prix</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                        <tr>
                                            <td>
                                                <strong>{{ $product->name }}</strong>
                                            </td>
                                            <td>{{ $product->sku }}</td>
                                            <td>{{ number_format($product->price, 0, ',', ' ') }} XOF</td>
                                            <td>
                                                <span class="badge {{ $product->stock > $product->min_stock ? 'bg-success' : 'bg-warning' }}">
                                                    {{ $product->stock }} unités
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('products.show', $product) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="p-3 border-top">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-box-open" style="font-size: 2rem; color: var(--text-light);"></i>
                            <p class="mt-2 text-muted">Aucun produit dans cette catégorie.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Colonne latérale -->
        <div class="col-md-4">
            <!-- Actions -->
            <div class="global-card">
                <div class="global-card-header">
                    <i class="fas fa-cog me-2"></i>
                    Actions
                </div>
                <div class="global-card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('categories.edit', $category) }}" class="global-btn global-btn-primary">
                            <i class="fas fa-edit me-2"></i>
                            Modifier la catégorie
                        </a>
                        
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="global-btn global-btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>
                                Supprimer la catégorie
                            </button>
                        </form>
                        
                        <a href="{{ route('products.create') }}?category_id={{ $category->id }}" class="global-btn global-btn-success">
                            <i class="fas fa-plus me-2"></i>
                            Ajouter un produit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection