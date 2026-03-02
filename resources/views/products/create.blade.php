@extends('layouts.app')

@section('title', 'Ajouter un Produit')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-3" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Succès !</strong>
                <div class="small">{{ session('success') }}</div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle me-3" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Erreur !</strong>
                <div class="small">{{ session('error') }}</div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-info-circle me-3" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Information</strong>
                <div class="small">{{ session('info') }}</div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle me-3" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Attention</strong>
                <div class="small">Veuillez corriger les erreurs suivantes :</div>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="global-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2">Ajouter un Produit</h1>
            <p class="text-muted mb-0">Créez un nouveau produit</p>
        </div>
        <div>
            <a href="{{ route('products.index') }}" class="btn btn-outline">
                <i class="fas fa-arrow-left me-2"></i>
                Retour
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-plus me-2"></i>
            Informations du Produit
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Nom du produit *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Entrez le nom du produit" required>
                            @error('name')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">SKU *</label>
                            <input type="text" name="sku" class="form-control" value="{{ old('sku') }}" placeholder="SKU unique" required>
                            @error('sku')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Décrivez votre produit...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Prix de vente *</label>
                            <input type="number" name="price" class="form-control" value="{{ old('price') }}" placeholder="0.00" step="0.01" min="0" required>
                            @error('price')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Stock initial *</label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock') ?? 0 }}" placeholder="0" min="0" required>
                            @error('stock')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Statut</label>
                            <select name="is_active" class="form-control">
                                <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Actif</option>
                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Catégorie *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Sélectionnez une catégorie</option>
                        @if(isset($categories))
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('category_id')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Stock minimum</label>
                    <input type="number" name="min_stock" class="form-control" value="{{ old('min_stock') ?? 10 }}" placeholder="10" min="0">
                    @error('min_stock')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Alerte stock bas quand le stock atteint cette valeur</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Image du produit</label>
                    <input type="file" name="image" class="form-control" accept="image/*,.webp" required>
                    @error('image')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Formats acceptés: JPG, PNG, GIF, WEBP. Taille max: 2MB</small>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-outline">
                        <i class="fas fa-times me-2"></i>
                        Annuler
                    </a>
                    
                    <div>
                        <button type="reset" class="btn btn-outline me-2">
                            <i class="fas fa-redo me-2"></i>
                            Réinitialiser
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection