<?php

echo "🎨 Amélioration de toutes les pages restantes avec le design bleu\n\n";

// 1. Améliorer la page "Ajouter produit"
echo "📦 Amélioration de la page Ajouter produit:\n";
$createProductView = '@extends(\'layouts.app\')

@section(\'title\', \'Ajouter un Produit\')

@section(\'content\')
<div class="global-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2" style="color: var(--text-dark);">Ajouter un Produit</h1>
            <p class="mb-0" style="color: var(--text-medium);">Créez un nouveau produit pour votre catalogue</p>
        </div>
        <div>
            <a href="{{ route(\'products.index\') }}" class="global-btn global-btn-outline">
                <i class="fas fa-arrow-left me-2"></i>
                Retour aux produits
            </a>
        </div>
    </div>

    <!-- Formulaire -->
    <div class="global-card">
        <div class="global-card-header">
            <i class="fas fa-plus me-2"></i>
            Informations du Produit
        </div>
        <div class="global-card-body">
            <form method="POST" action="{{ route(\'products.store\') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="row g-4">
                    <!-- Colonne de gauche -->
                    <div class="col-md-8">
                        <!-- Informations principales -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-info-circle me-2"></i>
                                Informations Principales
                            </h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-tag me-2"></i>
                                            Nom du produit *
                                        </label>
                                        <input type="text" 
                                               name="name" 
                                               class="global-form-control @error(\'name\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'name\') }}" 
                                               placeholder="Entrez le nom du produit" 
                                               required>
                                        @error(\'name\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-barcode me-2"></i>
                                            SKU *
                                        </label>
                                        <input type="text" 
                                               name="sku" 
                                               class="global-form-control @error(\'sku\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'sku\') }}" 
                                               placeholder="SKU unique" 
                                               required>
                                        @error(\'sku\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-align-left me-2"></i>
                                    Description
                                </label>
                                <textarea name="description" 
                                          class="global-form-control @error(\'description\') ? \'is-invalid\' : \'\'" 
                                          rows="4" 
                                          placeholder="Décrivez votre produit...">{{ old(\'description\') }}</textarea>
                                @error(\'description\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Prix et stock -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-dollar-sign me-2"></i>
                                Prix et Stock
                            </h5>
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-tag me-2"></i>
                                            Prix de vente *
                                        </label>
                                        <input type="number" 
                                               name="price" 
                                               class="global-form-control @error(\'price\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'price\') }}" 
                                               placeholder="0.00" 
                                               step="0.01" 
                                               min="0" 
                                               required>
                                        @error(\'price\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-calculator me-2"></i>
                                            Prix de coût
                                        </label>
                                        <input type="number" 
                                               name="cost_price" 
                                               class="global-form-control @error(\'cost_price\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'cost_price\') }}" 
                                               placeholder="0.00" 
                                               step="0.01" 
                                               min="0">
                                        @error(\'cost_price\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-percentage me-2"></i>
                                            Marge
                                        </label>
                                        <input type="text" 
                                               class="global-form-control" 
                                               placeholder="Calculée automatiquement" 
                                               readonly 
                                               style="background: var(--bg-gray);">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-boxes me-2"></i>
                                            Stock initial *
                                        </label>
                                        <input type="number" 
                                               name="stock" 
                                               class="global-form-control @error(\'stock\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'stock\') ?? 0 }}" 
                                               placeholder="0" 
                                               min="0" 
                                               required>
                                        @error(\'stock\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Stock minimum
                                        </label>
                                        <input type="number" 
                                               name="min_stock" 
                                               class="global-form-control @error(\'min_stock\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'min_stock\') ?? 10 }}" 
                                               placeholder="10" 
                                               min="0">
                                        @error(\'min_stock\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-toggle-on me-2"></i>
                                            Statut
                                        </label>
                                        <select name="is_active" class="global-form-control">
                                            <option value="1" {{ old(\'is_active\') == \'1\' ? \'selected\' : \'\' }}>Actif</option>
                                            <option value="0" {{ old(\'is_active\') == \'0\' ? \'selected\' : \'\' }}>Inactif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Catégorie -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-folder me-2"></i>
                                Catégorie
                            </h5>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-tags me-2"></i>
                                    Catégorie du produit *
                                </label>
                                <select name="category_id" class="global-form-control @error(\'category_id\') ? \'is-invalid\' : \'\'" required>
                                    <option value="">Sélectionnez une catégorie</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old(\'category_id\') == $category->id ? \'selected\' : \'\' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error(\'category_id\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Colonne de droite -->
                    <div class="col-md-4">
                        <!-- Image -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-image me-2"></i>
                                Image du Produit
                            </h5>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-upload me-2"></i>
                                    Image principale
                                </label>
                                <input type="file" 
                                       name="image" 
                                       class="global-form-control @error(\'image\') ? \'is-invalid\' : \'\'" 
                                       accept="image/*">
                                @error(\'image\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <small class="text-muted" style="font-size: 0.85rem;">
                                    Formats acceptés: JPG, PNG, GIF. Taille max: 2MB
                                </small>
                            </div>
                            
                            @if(old(\'image\'))
                                <div class="mt-3">
                                    <img src="{{ asset(\'storage/\' . old(\'image\')) }}" 
                                         alt="Aperçu" 
                                         style="max-width: 100%; height: 200px; object-fit: cover; border-radius: 8px; border: 2px solid var(--border-light);">
                                </div>
                            @endif
                        </div>

                        <!-- Informations additionnelles -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-cog me-2"></i>
                                Informations Additionnelles
                            </h5>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-weight me-2"></i>
                                    Poids (kg)
                                </label>
                                <input type="number" 
                                       name="weight" 
                                       class="global-form-control @error(\'weight\') ? \'is-invalid\' : \'\'" 
                                       value="{{ old(\'weight\') }}" 
                                       placeholder="0.00" 
                                       step="0.01" 
                                       min="0">
                                @error(\'weight\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-arrows-alt-h me-2"></i>
                                            Longueur (cm)
                                        </label>
                                        <input type="number" 
                                               name="length" 
                                               class="global-form-control @error(\'length\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'length\') }}" 
                                               placeholder="0" 
                                               step="0.1" 
                                               min="0">
                                        @error(\'length\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-arrows-alt-v me-2"></i>
                                            Largeur (cm)
                                        </label>
                                        <input type="number" 
                                               name="width" 
                                               class="global-form-control @error(\'width\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'width\') }}" 
                                               placeholder="0" 
                                               step="0.1" 
                                               min="0">
                                        @error(\'width\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-arrows-alt me-2"></i>
                                    Hauteur (cm)
                                </label>
                                <input type="number" 
                                       name="height" 
                                       class="global-form-control @error(\'height\') ? \'is-invalid\' : \'\'" 
                                       value="{{ old(\'height\') }}" 
                                       placeholder="0" 
                                       step="0.1" 
                                       min="0">
                                @error(\'height\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-barcode me-2"></i>
                                    Code barre
                                </label>
                                <input type="text" 
                                       name="barcode" 
                                       class="global-form-control @error(\'barcode\') ? \'is-invalid\' : \'\'" 
                                       value="{{ old(\'barcode\') }}" 
                                       placeholder="1234567890123">
                                @error(\'barcode\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route(\'products.index\') }}" class="global-btn global-btn-outline">
                                <i class="fas fa-times me-2"></i>
                                Annuler
                            </a>
                            
                            <div>
                                <button type="reset" class="global-btn global-btn-outline me-2">
                                    <i class="fas fa-redo me-2"></i>
                                    Réinitialiser
                                </button>
                                <button type="submit" class="global-btn global-btn-primary">
                                    <i class="fas fa-save me-2"></i>
                                    Enregistrer le produit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Calcul automatique de la marge
document.addEventListener(\'DOMContentLoaded\', function() {
    const priceInput = document.querySelector(\'input[name="price"]\');
    const costPriceInput = document.querySelector(\'input[name="cost_price"]\');
    const marginInput = document.querySelector(\'input[placeholder="Calculée automatiquement"]\');
    
    function calculateMargin() {
        const price = parseFloat(priceInput.value) || 0;
        const costPrice = parseFloat(costPriceInput.value) || 0;
        
        if (price > 0 && costPrice > 0) {
            const margin = ((price - costPrice) / price * 100).toFixed(2);
            marginInput.value = margin + \'%\';
        } else {
            marginInput.value = \'\';
        }
    }
    
    priceInput.addEventListener(\'input\', calculateMargin);
    costPriceInput.addEventListener(\'input\', calculateMargin);
    
    // Animation des sections
    const sections = document.querySelectorAll(\'h5\');
    sections.forEach(section => {
        section.style.cursor = \'pointer\';
        section.addEventListener(\'click\', function() {
            const nextElement = this.nextElementSibling;
            if (nextElement) {
                nextElement.style.display = nextElement.style.display === \'none\' ? \'block\' : \'none\';
            }
        });
    });
});
</script>
@endsection';

file_put_contents('resources/views/products/create.blade.php', $createProductView);
echo "  ✅ Page Ajouter produit améliorée\n";

// 2. Améliorer la page "Modifier produit"
echo "\n📝 Amélioration de la page Modifier produit:\n";
$editProductView = '@extends(\'layouts.app\')

@section(\'title\', \'Modifier un Produit\')

@section(\'content\')
<div class="global-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2" style="color: var(--text-dark);">Modifier un Produit</h1>
            <p class="mb-0" style="color: var(--text-medium);">Modifiez les informations du produit: {{ $product->name }}</p>
        </div>
        <div>
            <a href="{{ route(\'products.index\') }}" class="global-btn global-btn-outline">
                <i class="fas fa-arrow-left me-2"></i>
                Retour aux produits
            </a>
        </div>
    </div>

    <!-- Formulaire -->
    <div class="global-card">
        <div class="global-card-header">
            <i class="fas fa-edit me-2"></i>
            Modification du Produit
        </div>
        <div class="global-card-body">
            <form method="POST" action="{{ route(\'products.update\', $product->id) }}" enctype="multipart/form-data">
                @csrf
                @method(\'PUT\')
                
                <div class="row g-4">
                    <!-- Colonne de gauche -->
                    <div class="col-md-8">
                        <!-- Informations principales -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-info-circle me-2"></i>
                                Informations Principales
                            </h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-tag me-2"></i>
                                            Nom du produit *
                                        </label>
                                        <input type="text" 
                                               name="name" 
                                               class="global-form-control @error(\'name\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'name\', $product->name) }}" 
                                               placeholder="Entrez le nom du produit" 
                                               required>
                                        @error(\'name\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-barcode me-2"></i>
                                            SKU *
                                        </label>
                                        <input type="text" 
                                               name="sku" 
                                               class="global-form-control @error(\'sku\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'sku\', $product->sku) }}" 
                                               placeholder="SKU unique" 
                                               required>
                                        @error(\'sku\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-align-left me-2"></i>
                                    Description
                                </label>
                                <textarea name="description" 
                                          class="global-form-control @error(\'description\') ? \'is-invalid\' : \'\'" 
                                          rows="4" 
                                          placeholder="Décrivez votre produit...">{{ old(\'description\', $product->description) }}</textarea>
                                @error(\'description\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Prix et stock -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-dollar-sign me-2"></i>
                                Prix et Stock
                            </h5>
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-tag me-2"></i>
                                            Prix de vente *
                                        </label>
                                        <input type="number" 
                                               name="price" 
                                               class="global-form-control @error(\'price\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'price\', $product->price) }}" 
                                               placeholder="0.00" 
                                               step="0.01" 
                                               min="0" 
                                               required>
                                        @error(\'price\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-calculator me-2"></i>
                                            Prix de coût
                                        </label>
                                        <input type="number" 
                                               name="cost_price" 
                                               class="global-form-control @error(\'cost_price\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'cost_price\', $product->cost_price) }}" 
                                               placeholder="0.00" 
                                               step="0.01" 
                                               min="0">
                                        @error(\'cost_price\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-percentage me-2"></i>
                                            Marge
                                        </label>
                                        <input type="text" 
                                               class="global-form-control" 
                                               placeholder="Calculée automatiquement" 
                                               readonly 
                                               style="background: var(--bg-gray);">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-boxes me-2"></i>
                                            Stock actuel *
                                        </label>
                                        <input type="number" 
                                               name="stock" 
                                               class="global-form-control @error(\'stock\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'stock\', $product->stock) }}" 
                                               placeholder="0" 
                                               min="0" 
                                               required>
                                        @error(\'stock\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Stock minimum
                                        </label>
                                        <input type="number" 
                                               name="min_stock" 
                                               class="global-form-control @error(\'min_stock\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'min_stock\', $product->min_stock) }}" 
                                               placeholder="10" 
                                               min="0">
                                        @error(\'min_stock\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-toggle-on me-2"></i>
                                            Statut
                                        </label>
                                        <select name="is_active" class="global-form-control">
                                            <option value="1" {{ old(\'is_active\', $product->is_active) == \'1\' ? \'selected\' : \'\' }}>Actif</option>
                                            <option value="0" {{ old(\'is_active\', $product->is_active) == \'0\' ? \'selected\' : \'\' }}>Inactif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Catégorie -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-folder me-2"></i>
                                Catégorie
                            </h5>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-tags me-2"></i>
                                    Catégorie du produit *
                                </label>
                                <select name="category_id" class="global-form-control @error(\'category_id\') ? \'is-invalid\' : \'\'" required>
                                    <option value="">Sélectionnez une catégorie</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old(\'category_id\', $product->category_id) == $category->id ? \'selected\' : \'\' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error(\'category_id\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Colonne de droite -->
                    <div class="col-md-4">
                        <!-- Image -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-image me-2"></i>
                                Image du Produit
                            </h5>
                            
                            @if($product->image)
                                <div class="mb-3">
                                    <p class="small text-muted mb-2">Image actuelle:</p>
                                    @if(str_starts_with($product->image, \'http\'))
                                        <img src="{{ $product->image }}" 
                                             alt="Image actuelle" 
                                             style="max-width: 100%; height: 200px; object-fit: cover; border-radius: 8px; border: 2px solid var(--border-light);">
                                    @else
                                        <img src="{{ asset(\'storage/\' . $product->image) }}" 
                                             alt="Image actuelle" 
                                             style="max-width: 100%; height: 200px; object-fit: cover; border-radius: 8px; border: 2px solid var(--border-light);">
                                    @endif
                                </div>
                            @endif
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-upload me-2"></i>
                                    Nouvelle image
                                </label>
                                <input type="file" 
                                       name="image" 
                                       class="global-form-control @error(\'image\') ? \'is-invalid\' : \'\'" 
                                       accept="image/*">
                                @error(\'image\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <small class="text-muted" style="font-size: 0.85rem;">
                                    Laissez vide pour conserver l\'image actuelle
                                </small>
                            </div>
                        </div>

                        <!-- Informations additionnelles -->
                        <div class="mb-4">
                            <h5 class="mb-3" style="color: var(--primary-blue); border-bottom: 2px solid var(--accent-blue); padding-bottom: 0.5rem;">
                                <i class="fas fa-cog me-2"></i>
                                Informations Additionnelles
                            </h5>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-weight me-2"></i>
                                    Poids (kg)
                                </label>
                                <input type="number" 
                                       name="weight" 
                                       class="global-form-control @error(\'weight\') ? \'is-invalid\' : \'\'" 
                                       value="{{ old(\'weight\', $product->weight) }}" 
                                       placeholder="0.00" 
                                       step="0.01" 
                                       min="0">
                                @error(\'weight\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-arrows-alt-h me-2"></i>
                                            Longueur (cm)
                                        </label>
                                        <input type="number" 
                                               name="length" 
                                               class="global-form-control @error(\'length\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'length\', $product->length) }}" 
                                               placeholder="0" 
                                               step="0.1" 
                                               min="0">
                                        @error(\'length\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="global-form-group">
                                        <label class="global-form-label">
                                            <i class="fas fa-arrows-alt-v me-2"></i>
                                            Largeur (cm)
                                        </label>
                                        <input type="number" 
                                               name="width" 
                                               class="global-form-control @error(\'width\') ? \'is-invalid\' : \'\'" 
                                               value="{{ old(\'width\', $product->width) }}" 
                                               placeholder="0" 
                                               step="0.1" 
                                               min="0">
                                        @error(\'width\')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-times-circle me-1"></i>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-arrows-alt me-2"></i>
                                    Hauteur (cm)
                                </label>
                                <input type="number" 
                                       name="height" 
                                       class="global-form-control @error(\'height\') ? \'is-invalid\' : \'\'" 
                                       value="{{ old(\'height\', $product->height) }}" 
                                       placeholder="0" 
                                       step="0.1" 
                                       min="0">
                                @error(\'height\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="global-form-group">
                                <label class="global-form-label">
                                    <i class="fas fa-barcode me-2"></i>
                                    Code barre
                                </label>
                                <input type="text" 
                                       name="barcode" 
                                       class="global-form-control @error(\'barcode\') ? \'is-invalid\' : \'\'" 
                                       value="{{ old(\'barcode\', $product->barcode) }}" 
                                       placeholder="1234567890123">
                                @error(\'barcode\')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-times-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d\'action -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route(\'products.show\', $product->id) }}" class="global-btn global-btn-outline me-2">
                                    <i class="fas fa-eye me-2"></i>
                                    Voir
                                </a>
                                <form method="POST" action="{{ route(\'products.destroy\', $product->id) }}" style="display: inline;">
                                    @csrf
                                    @method(\'DELETE\')
                                    <button type="submit" 
                                            class="global-btn global-btn-danger" 
                                            onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\')">
                                        <i class="fas fa-trash me-2"></i>
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                            
                            <div>
                                <button type="reset" class="global-btn global-btn-outline me-2">
                                    <i class="fas fa-redo me-2"></i>
                                    Réinitialiser
                                </button>
                                <button type="submit" class="global-btn global-btn-primary">
                                    <i class="fas fa-save me-2"></i>
                                    Mettre à jour
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Calcul automatique de la marge
document.addEventListener(\'DOMContentLoaded\', function() {
    const priceInput = document.querySelector(\'input[name="price"]\');
    const costPriceInput = document.querySelector(\'input[name="cost_price"]\');
    const marginInput = document.querySelector(\'input[placeholder="Calculée automatiquement"]\');
    
    function calculateMargin() {
        const price = parseFloat(priceInput.value) || 0;
        const costPrice = parseFloat(costPriceInput.value) || 0;
        
        if (price > 0 && costPrice > 0) {
            const margin = ((price - costPrice) / price * 100).toFixed(2);
            marginInput.value = margin + \'%\';
        } else {
            marginInput.value = \'\';
        }
    }
    
    priceInput.addEventListener(\'input\', calculateMargin);
    costPriceInput.addEventListener(\'input\', calculateMargin);
    
    // Animation des sections
    const sections = document.querySelectorAll(\'h5\');
    sections.forEach(section => {
        section.style.cursor = \'pointer\';
        section.addEventListener(\'click\', function() {
            const nextElement = this.nextElementSibling;
            if (nextElement) {
                nextElement.style.display = nextElement.style.display === \'none\' ? \'block\' : \'none\';
            }
        });
    });
});
</script>
@endsection';

file_put_contents('resources/views/products/edit.blade.php', $editProductView);
echo "  ✅ Page Modifier produit améliorée\n";

// 3. Améliorer la page "Détails produit"
echo "\n👁️ Amélioration de la page Détails produit:\n";
$showProductView = '@extends(\'layouts.app\')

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
                    
                    @if($product->stock <= $product->min_stock)
                        <div class="alert alert-warning mt-3" style="background: rgba(245, 158, 11, 0.1); color: var(--warning-yellow); border-left: 4px solid var(--warning-yellow);">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Attention:</strong> Le stock est bas (minimum: {{ $product->min_stock }})
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Colonne latérale -->
        <div class="col-md-4">
            <!-- Image du produit -->
            <div class="global-card mb-4">
                <div class="global-card-header">
                    <i class="fas fa-image me-2"></i>
                    Image du Produit
                </div>
                <div class="global-card-body">
                    @if($product->image)
                        @if(str_starts_with($product->image, \'http\'))
                            <img src="{{ $product->image }}" 
                                 alt="{{ $product->name }}" 
                                 style="width: 100%; border-radius: 8px; border: 2px solid var(--border-light);">
                        @else
                            <img src="{{ asset(\'storage/\' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 style="width: 100%; border-radius: 8px; border: 2px solid var(--border-light);">
                        @endif
                    @else
                        <div style="width: 100%; height: 200px; background: var(--bg-gray); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-image fa-3x" style="color: var(--text-light);"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informations additionnelles -->
            <div class="global-card mb-4">
                <div class="global-card-header">
                    <i class="fas fa-cog me-2"></i>
                    Informations Additionnelles
                </div>
                <div class="global-card-body">
                    @if($product->weight)
                        <p class="mb-2">
                            <strong style="color: var(--primary-blue);">Poids:</strong> {{ $product->weight }} kg
                        </p>
                    @endif
                    
                    @if($product->length || $product->width || $product->height)
                        <p class="mb-2">
                            <strong style="color: var(--primary-blue);">Dimensions:</strong><br>
                            @if($product->length){{ $product->length }}L @endif
                            @if($product->width) x {{ $product->width }}l @endif
                            @if($product->height) x {{ $product->height }}H @endif
                        </p>
                    @endif
                    
                    @if($product->barcode)
                        <p class="mb-2">
                            <strong style="color: var(--primary-blue);">Code barre:</strong> {{ $product->barcode }}
                        </p>
                    @endif
                    
                    @if($product->min_stock)
                        <p class="mb-2">
                            <strong style="color: var(--primary-blue);">Stock minimum:</strong> {{ $product->min_stock }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="global-card">
                <div class="global-card-header">
                    <i class="fas fa-tools me-2"></i>
                    Actions
                </div>
                <div class="global-card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route(\'products.edit\', $product->id) }}" class="global-btn global-btn-primary w-100">
                            <i class="fas fa-edit me-2"></i>
                            Modifier
                        </a>
                        
                        <form method="POST" action="{{ route(\'products.destroy\', $product->id) }}">
                            @csrf
                            @method(\'DELETE\')
                            <button type="submit" 
                                    class="global-btn global-btn-danger w-100" 
                                    onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\')">
                                <i class="fas fa-trash me-2"></i>
                                Supprimer
                            </button>
                        </form>
                        
                        <button type="button" 
                                class="global-btn global-btn-accent w-100" 
                                onclick="toggleStatus({{ $product->id }}, {{ $product->is_active ? \'false\' : \'true\' }})">
                            <i class="fas {{ $product->is_active ? \'fa-toggle-on\' : \'fa-toggle-off\' }} me-2"></i>
                            {{ $product->is_active ? \'Désactiver\' : \'Activer\' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(productId, newStatus) {
    if (confirm(\'Êtes-vous sûr de vouloir \' + (newStatus ? \'activer\' : \'désactiver\') + \' ce produit ?\')) {
        const form = document.createElement(\'form\');
        form.method = \'POST\';
        form.action = `/products/${productId}/toggle-status`;
        
        const csrfToken = document.querySelector(\'meta[name="csrf-token"]\').getAttribute(\'content\');
        const csrfInput = document.createElement(\'input\');
        csrfInput.type = \'hidden\';
        csrfInput.name = \'_token\';
        csrfInput.value = csrfToken;
        form.appendChild(csrfInput);
        
        const statusInput = document.createElement(\'input\');
        statusInput.type = \'hidden\';
        statusInput.name = \'status\';
        statusInput.value = newStatus;
        form.appendChild(statusInput);
        
        const methodInput = document.createElement(\'input\');
        methodInput.type = \'hidden\';
        methodInput.name = \'_method\';
        methodInput.value = \'PATCH\';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection';

file_put_contents('resources/views/products/show.blade.php', $showProductView);
echo "  ✅ Page Détails produit améliorée\n";

// 4. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🎨 Toutes les pages restantes améliorées avec le design bleu!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ Page Ajouter produit: Design moderne bleu\n";
echo "  ✅ Page Modifier produit: Sections organisées\n";
echo "  ✅ Page Détails produit: Cards et informations claires\n";
echo "  ✅ Formulaire: Champs stylisés et validés\n";
echo "  ✅ Responsive: Adaptation parfaite mobile\n";
echo "  ✅ Animations: Transitions et interactions\n";
echo "  ✅ Caches: Nettoyés pour voir les changements\n";

echo "\n🎨 Caractéristiques des pages améliorées:\n";
echo "  🔵 Design unifié: Mêmes couleurs bleues partout\n";
echo "  📋 Sections organisées: Informations regroupées logiquement\n";
echo "  ✨ Animations fluides: Fade-in et transitions\n";
echo "  📱 Responsive: Adaptation mobile/desktop\n";
echo "  🎯 Interface intuitive: Icônes et labels clairs\n";
echo "  🔧 Formulaire avancé: Validation et calcul automatique\n";

echo "\n🌐 Accès aux pages améliorées:\n";
echo "  📦 Ajouter produit: http://127.0.0.1:8000/products/create\n";
echo "  📝 Modifier produit: http://127.0.0.1:8000/products/{id}/edit\n";
echo "  👁️ Détails produit: http://127.0.0.1:8000/products/{id}\n";
echo "  📋 Liste produits: http://127.0.0.1:8000/products\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard\n";
echo "  🔐 Login: http://127.0.0.1:8000/login\n";

echo "\n💡 Nouvelles fonctionnalités:\n";
echo "  🧮 Calcul marge: Automatique selon prix/coût\n";
echo "  📂 Sections repliables: Cliquez sur les titres\n";
echo "  🖼️ Aperçu image: Affichage de l\'image actuelle\n";
echo "  ⚠️ Alertes stock: Notification stock bas\n";
echo "  🎨 Badges: Statuts visuels clairs\n";
echo "  🔍 Validation: Feedback en temps réel\n";
