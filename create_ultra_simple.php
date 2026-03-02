@extends('layouts.app')

@section('title', 'Ajouter un Produit')

@section('content')
<div class="global-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2" style="color: var(--text-dark);">Ajouter un Produit</h1>
            <p class="mb-0" style="color: var(--text-medium);">Créez un nouveau produit pour votre catalogue</p>
        </div>
        <div>
            <a href="{{ route('products.index') }}" class="global-btn global-btn-outline">
                <i class="fas fa-arrow-left me-2"></i>
                Retour aux produits
            </a>
        </div>
    </div>

    <div class="global-card">
        <div class="global-card-header">
            <i class="fas fa-plus me-2"></i>
            Informations du Produit
        </div>
        <div class="global-card-body">
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="global-form-group">
                            <label class="global-form-label">Nom du produit *</label>
                            <input type="text" name="name" class="global-form-control" value="{{ old('name') }}" placeholder="Entrez le nom du produit" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="global-form-group">
                            <label class="global-form-label">SKU *</label>
                            <input type="text" name="sku" class="global-form-control" value="{{ old('sku') }}" placeholder="SKU unique" required>
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="global-form-group">
                    <label class="global-form-label">Description</label>
                    <textarea name="description" class="global-form-control" rows="4" placeholder="Décrivez votre produit...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="global-form-group">
                            <label class="global-form-label">Prix de vente *</label>
                            <input type="number" name="price" class="global-form-control" value="{{ old('price') }}" placeholder="0.00" step="0.01" min="0" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="global-form-group">
                            <label class="global-form-label">Prix de coût</label>
                            <input type="number" name="cost_price" class="global-form-control" value="{{ old('cost_price') }}" placeholder="0.00" step="0.01" min="0">
                            @error('cost_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="global-form-group">
                            <label class="global-form-label">Stock initial *</label>
                            <input type="number" name="stock" class="global-form-control" value="{{ old('stock') ?? 0 }}" placeholder="0" min="0" required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="global-form-group">
                            <label class="global-form-label">Stock minimum</label>
                            <input type="number" name="min_stock" class="global-form-control" value="{{ old('min_stock') ?? 10 }}" placeholder="10" min="0">
                            @error('min_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="global-form-group">
                            <label class="global-form-label">Statut</label>
                            <select name="is_active" class="global-form-control">
                                <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Actif</option>
                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="global-form-group">
                            <label class="global-form-label">Catégorie *</label>
                            <select name="category_id" class="global-form-control" required>
                                <option value="">Sélectionnez une catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="global-form-group">
                    <label class="global-form-label">Image du produit</label>
                    <input type="file" name="image" class="global-form-control" accept="image/*">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Formats acceptés: JPG, PNG, GIF. Taille max: 2MB</small>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="global-form-group">
                            <label class="global-form-label">Poids (kg)</label>
                            <input type="number" name="weight" class="global-form-control" value="{{ old('weight') }}" placeholder="0.00" step="0.01" min="0">
                            @error('weight')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="global-form-group">
                            <label class="global-form-label">Longueur (cm)</label>
                            <input type="number" name="length" class="global-form-control" value="{{ old('length') }}" placeholder="0" step="0.1" min="0">
                            @error('length')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="global-form-group">
                            <label class="global-form-label">Largeur (cm)</label>
                            <input type="number" name="width" class="global-form-control" value="{{ old('width') }}" placeholder="0" step="0.1" min="0">
                            @error('width')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="global-form-group">
                    <label class="global-form-label">Hauteur (cm)</label>
                    <input type="number" name="height" class="global-form-control" value="{{ old('height') }}" placeholder="0" step="0.1" min="0">
                    @error('height')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="global-form-group">
                    <label class="global-form-label">Code barre</label>
                    <input type="text" name="barcode" class="global-form-control" value="{{ old('barcode') }}" placeholder="1234567890123">
                    @error('barcode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('products.index') }}" class="global-btn global-btn-outline">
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
@endsection
