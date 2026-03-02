@extends('layouts.global')

@section('title', 'Produits')

@section('content')
<div class="global-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2" style="color: var(--text-dark);">Produits</h1>
            <p class="mb-0" style="color: var(--text-medium);">Gérez votre catalogue de produits moderne</p>
        </div>
        <a href="{{ route('products.create') }}" class="global-btn global-btn-accent">
            <i class="fas fa-plus me-2"></i>
            Ajouter un produit
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="global-card mb-4">
        <div class="global-card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="global-form-group">
                        <input type="text" 
                               class="global-form-control" 
                               placeholder="🔍 Rechercher un produit..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="global-form-group">
                        <select class="global-form-control">
                            <option>Toutes les catégories</option>
                            @foreach($categories as $category)
                                <option>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="global-form-group">
                        <select class="global-form-control">
                            <option>Trier par</option>
                            <option>Nom (A-Z)</option>
                            <option>Nom (Z-A)</option>
                            <option>Prix (croissant)</option>
                            <option>Prix (décroissant)</option>
                            <option>Date (récent)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="global-table-container">
        <table class="global-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                @if(str_starts_with($product->image, 'http'))
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                @endif
                            @else
                                <div style="width: 50px; height: 50px; background: var(--bg-gray); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image" style="color: var(--text-light);"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <small style="color: var(--text-medium);">SKU: {{ $product->sku }}</small>
                            </div>
                        </td>
                        <td>{{ $product->category->name ?? 'Non catégorisé' }}</td>
                        <td>
                            <span class="fw-bold" style="background: linear-gradient(45deg, var(--primary-violet), var(--accent-rose)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                {{ number_format($product->price, 0, ',', ' ') }} XOF
                            </span>
                        </td>
                        <td>
                            <span class="global-badge {{ $product->stock <= $product->min_stock ? 'global-badge-danger' : 'global-badge-success' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            <span class="global-badge {{ $product->is_active ? 'global-badge-success' : 'global-badge-danger' }}">
                                {{ $product->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.3rem; flex-wrap: wrap; align-items: center;">
                                <a href="{{ route('products.show', $product) }}" 
                                   class="global-btn global-btn-sm global-btn-outline" 
                                   title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product) }}" 
                                   class="global-btn global-btn-sm global-btn-primary" 
                                   title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="global-btn global-btn-sm {{ $product->is_active ? 'global-btn-accent' : 'global-btn-outline' }}" 
                                        onclick="toggleStatus({{ $product->id }}, {{ $product->is_active ? 'false' : 'true' }})"
                                        title="{{ $product->is_active ? 'Désactiver' : 'Activer' }}">
                                    <i class="fas {{ $product->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                </button>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="global-btn global-btn-sm global-btn-danger" 
                                            title="Supprimer"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <div class="global-pagination">
                {{ $products->links() }}
            </div>
        </div>
    @endif
</div>

<script>
function toggleStatus(productId, newStatus) {
    if (confirm('Êtes-vous sûr de vouloir ' + (newStatus ? 'activer' : 'désactiver') + ' ce produit ?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/products/${productId}/toggle-status`;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken;
        form.appendChild(csrfInput);
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = newStatus;
        form.appendChild(statusInput);
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection