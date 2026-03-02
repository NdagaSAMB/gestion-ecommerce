@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('content')
<div class="text-center mb-4">
    <h1 class="h2 mb-2">Tableau de Bord</h1>
    <p class="text-muted mb-0">Vue d'ensemble de votre activité</p>
</div>

<!-- Statistiques -->
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="h3 text-primary mb-1">{{ App\Models\Product::count() }}</h3>
                <p class="text-muted mb-0">Total Produits</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="h3 text-success mb-1">0</h3>
                <p class="text-muted mb-0">Commandes</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="h3 text-info mb-1">{{ App\Models\User::count() }}</h3>
                <p class="text-muted mb-0">Utilisateurs</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="h3 text-warning mb-1">{{ App\Models\Category::count() }}</h3>
                <p class="text-muted mb-0">Catégories</p>
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="card mt-4">
    <div class="card-header">
        <i class="fas fa-bolt me-2"></i>
        Actions Rapides
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <a href="{{ route('products.create') }}" class="btn btn-primary w-100">
                    <i class="fas fa-plus me-2"></i>
                    Nouveau Produit
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline w-100">
                    <i class="fas fa-list me-2"></i>
                    Voir Produits
                </a>
            </div>
            <div class="col-md-3">
                <a href="#" class="btn btn-outline w-100">
                    <i class="fas fa-chart-bar me-2"></i>
                    Statistiques
                </a>
            </div>
            <div class="col-md-3">
                <a href="#" class="btn btn-outline w-100">
                    <i class="fas fa-cog me-2"></i>
                    Paramètres
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Activité récente -->
<div class="card mt-4">
    <div class="card-header">
        <i class="fas fa-clock me-2"></i>
        Activité Récente
    </div>
    <div class="card-body">
        <div class="text-center py-4">
            <i class="fas fa-history fa-3x text-muted mb-3"></i>
            <h4 class="text-muted mb-3">Aucune activité récente</h4>
            <p class="text-muted">Votre activité s'affichera ici dès que vous commencerez à utiliser le système</p>
        </div>
    </div>
</div>
@endsection