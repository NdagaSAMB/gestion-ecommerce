@extends('layouts.shein')

@section('title', 'Produits')

@section('content')
<div class="shein-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2">Produits</h1>
            <p class="text-muted">Gérez votre catalogue de produits</p>
        </div>
        <a href="{{ route('products.create') }}" class="shein-btn shein-btn-secondary">
            <i class="fas fa-plus me-2"></i>
            Ajouter un produit
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="shein-card mb-4">
        <div class="shein-card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="shein-form-group">
                        <input type="text" 
                               class="shein-form-control" 
                               placeholder="🔍 Rechercher un produit..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="shein-form-group">
                        <select class="shein-form-control">
                            <option>Toutes les catégories</option>
                            @foreach($categories as $category)
                                <option>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="shein-form-group">
                        <select class="shein-form-control">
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
    <div class="shein-table-container">
        <table class="shein-table">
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
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                @else
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                @endif
                            @else
                                <div style="width: 50px; height: 50px; background: var(--border-light); border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <small class="text-muted">SKU: {{ $product->sku }}</small>
                            </div>
                        </td>
                        <td>{{ $product->category->name ?? 'Non catégorisé' }}</td>
                        <td>
                            <span class="fw-bold" style="color: var(--secondary-color);">
                                {{ number_format($product->price, 0, ',', ' ') }} XOF
                            </span>
                        </td>
                        <td>
                            <span class="shein-badge {{ $product->stock <= $product->min_stock ? 'shein-badge-danger' : 'shein-badge-success' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            <span class="shein-badge {{ $product->is_active ? 'shein-badge-success' : 'shein-badge-danger' }}">
                                {{ $product->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>
                            <!-- BOUTONS CORRIGÉS - PAS DE SUPERPOSITION -->
                            <div style="display: flex; gap: 0.3rem; flex-wrap: wrap; align-items: center;">
                                <a href="{{ route('products.show', $product) }}" 
                                   class="shein-btn shein-btn-sm shein-btn-outline" 
                                   title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product) }}" 
                                   class="shein-btn shein-btn-sm shein-btn-primary" 
                                   title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="shein-btn shein-btn-sm {{ $product->is_active ? 'shein-btn-secondary' : 'shein-btn-outline' }}" 
                                        onclick="toggleStatus({{ $product->id }}, {{ $product->is_active ? 'false' : 'true' }})"
                                        title="{{ $product->is_active ? 'Désactiver' : 'Activer' }}">
                                    <i class="fas {{ $product->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                </button>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="shein-btn shein-btn-sm shein-btn-outline" 
                                            title="Supprimer"
                                            style="color: #dc3545; border-color: #dc3545;"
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
            {{ $products->links() }}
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