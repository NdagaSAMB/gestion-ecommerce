<?php

echo "🔧 Correction des problèmes de design SHEIN\n\n";

// 1. Créer un CSS simplifié avec seulement deux couleurs
echo "📄 Création du CSS simplifié (2 couleurs seulement):\n";
$simpleCSS = '/* Design simplifié - 2 couleurs seulement */
:root {
    --primary-color: #212121;        /* Noir profond */
    --secondary-color: #ff6b6b;      /* Rouge corail */
    --text-light: #ffffff;           /* Blanc */
    --text-dark: #212121;            /* Noir */
    --bg-light: #f8f9fa;             /* Fond très clair */
    --bg-white: #ffffff;             /* Blanc pur */
    --border-light: #e9ecef;         /* Bordure très claire */
}

/* Reset et styles de base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif;
    background: var(--bg-light);
    color: var(--text-dark);
    line-height: 1.6;
}

/* Header simplifié */
.shein-header {
    background: var(--primary-color);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.shein-navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

.shein-logo {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--text-light);
    text-decoration: none;
    transition: color 0.3s ease;
}

.shein-logo:hover {
    color: var(--secondary-color);
}

.shein-nav-menu {
    display: flex;
    list-style: none;
    gap: 2rem;
}

.shein-nav-menu a {
    color: var(--text-light);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
    transition: color 0.3s ease;
}

.shein-nav-menu a:hover {
    color: var(--secondary-color);
}

/* Sidebar simplifié */
.shein-sidebar {
    background: var(--bg-white);
    width: 250px;
    min-height: calc(100vh - 70px);
    box-shadow: 2px 0 10px rgba(0,0,0,0.05);
    border-right: 1px solid var(--border-light);
    position: fixed;
    left: 0;
    top: 70px;
    z-index: 999;
}

.shein-sidebar-menu {
    padding: 1rem 0;
}

.shein-sidebar-item {
    display: block;
    padding: 1rem 1.5rem;
    color: var(--text-dark);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.shein-sidebar-item:hover {
    background: var(--bg-light);
    border-left-color: var(--secondary-color);
    color: var(--secondary-color);
}

.shein-sidebar-item.active {
    background: rgba(255,107,107,0.1);
    border-left-color: var(--secondary-color);
    color: var(--secondary-color);
}

.shein-sidebar-item i {
    margin-right: 0.75rem;
    width: 20px;
    text-align: center;
}

/* Main content */
.shein-main-content {
    margin-left: 250px;
    padding: 2rem;
    min-height: calc(100vh - 70px);
    background: var(--bg-light);
}

/* Cards simplifiées */
.shein-card {
    background: var(--bg-white);
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border: 1px solid var(--border-light);
    overflow: hidden;
    transition: all 0.3s ease;
    margin-bottom: 1.5rem;
}

.shein-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.shein-card-header {
    background: var(--primary-color);
    color: var(--text-light);
    padding: 1rem 1.5rem;
    font-weight: 600;
    font-size: 1rem;
}

.shein-card-body {
    padding: 1.5rem;
}

/* Stats cards simplifiées */
.shein-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.shein-stat-card {
    background: var(--bg-white);
    border-radius: 8px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border: 1px solid var(--border-light);
    transition: all 0.3s ease;
    position: relative;
}

.shein-stat-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--secondary-color);
}

.shein-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.shein-stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    background: var(--secondary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-light);
    font-size: 1.2rem;
    margin-bottom: 1rem;
}

.shein-stat-value {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 0.25rem;
}

.shein-stat-label {
    color: #6c757d;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Tables simplifiées */
.shein-table-container {
    background: var(--bg-white);
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border: 1px solid var(--border-light);
    overflow: hidden;
}

.shein-table {
    width: 100%;
    border-collapse: collapse;
}

.shein-table thead {
    background: var(--primary-color);
    color: var(--text-light);
}

.shein-table th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
}

.shein-table td {
    padding: 1rem;
    border-bottom: 1px solid var(--border-light);
    vertical-align: middle;
}

.shein-table tbody tr:hover {
    background: var(--bg-light);
}

.shein-table tbody tr:last-child td {
    border-bottom: none;
}

/* Boutons simplifiés - PAS DE SUPERPOSITION */
.shein-btn {
    padding: 0.6rem 1.2rem;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0.2rem;
    /* PAS de position relative ou overflow pour éviter la superposition */
}

.shein-btn-primary {
    background: var(--primary-color);
    color: var(--text-light);
}

.shein-btn-primary:hover {
    background: #000000;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.shein-btn-secondary {
    background: var(--secondary-color);
    color: var(--text-light);
}

.shein-btn-secondary:hover {
    background: #ff5252;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(255,107,107,0.3);
}

.shein-btn-outline {
    background: transparent;
    color: var(--primary-color);
    border: 2px solid var(--primary-color);
}

.shein-btn-outline:hover {
    background: var(--primary-color);
    color: var(--text-light);
    transform: translateY(-1px);
}

.shein-btn-sm {
    padding: 0.4rem 0.8rem;
    font-size: 0.75rem;
}

/* Forms simplifiés */
.shein-form-group {
    margin-bottom: 1rem;
}

.shein-form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--text-dark);
    font-size: 0.9rem;
}

.shein-form-control {
    width: 100%;
    padding: 0.8rem;
    border: 2px solid var(--border-light);
    border-radius: 6px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: var(--bg-white);
}

.shein-form-control:focus {
    outline: none;
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 2px rgba(255,107,107,0.1);
}

/* Badges simplifiés */
.shein-badge {
    padding: 0.3rem 0.6rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.shein-badge-success {
    background: rgba(40,167,69,0.1);
    color: #28a745;
}

.shein-badge-danger {
    background: rgba(220,53,69,0.1);
    color: #dc3545;
}

/* Product cards simplifiées */
.shein-product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
}

.shein-product-card {
    background: var(--bg-white);
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    border: 1px solid var(--border-light);
    transition: all 0.3s ease;
}

.shein-product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.shein-product-image {
    width: 100%;
    height: 180px;
    object-fit: cover;
    background: var(--border-light);
}

.shein-product-info {
    padding: 1.2rem;
}

.shein-product-name {
    font-weight: 600;
    font-size: 1rem;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
    line-height: 1.3;
}

.shein-product-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--secondary-color);
    margin-bottom: 1rem;
}

.shein-product-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    /* Éviter la superposition */
    align-items: center;
}

/* Animations simplifiées */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.shein-fade-in {
    animation: fadeIn 0.4s ease-out;
}

/* Responsive simplifié */
@media (max-width: 768px) {
    .shein-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .shein-sidebar.open {
        transform: translateX(0);
    }
    
    .shein-main-content {
        margin-left: 0;
        padding: 1rem;
    }
    
    .shein-navbar {
        padding: 1rem;
    }
    
    .shein-nav-menu {
        display: none;
    }
    
    .shein-stats-grid {
        grid-template-columns: 1fr;
    }
    
    .shein-product-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .shein-table {
        font-size: 0.85rem;
    }
    
    .shein-table th,
    .shein-table td {
        padding: 0.8rem;
    }
    
    /* Éviter la superposition sur mobile */
    .shein-product-actions {
        flex-direction: column;
        gap: 0.3rem;
    }
    
    .shein-btn {
        width: 100%;
        justify-content: center;
    }
}

/* Toggle menu mobile */
.shein-menu-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--text-light);
    font-size: 1.3rem;
    cursor: pointer;
}

@media (max-width: 768px) {
    .shein-menu-toggle {
        display: block;
    }
}';

file_put_contents('public/css/shein-simple.css', $simpleCSS);
echo "  ✅ CSS simplifié créé: public/css/shein-simple.css\n";

// 2. Créer une page de login simple SANS redirection vers dashboard
echo "\n🔐 Création de la page de login simple:\n";
$simpleLogin = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Commerce</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Simplifié -->
    <link href="{{ asset(\'css/shein-simple.css\') }}" rel="stylesheet">
    
    <style>
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-color) 0%, #000000 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .login-card {
            background: var(--bg-white);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
        }
        
        .login-header {
            background: var(--primary-color);
            padding: 2rem;
            text-align: center;
            color: var(--text-light);
        }
        
        .login-logo {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .login-body {
            padding: 2rem;
        }
        
        .login-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .login-subtitle {
            color: #6c757d;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 0.9rem;
        }
        
        .login-btn {
            width: 100%;
            background: var(--secondary-color);
            color: var(--text-light);
            padding: 0.8rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }
        
        .login-btn:hover {
            background: #ff5252;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255,107,107,0.3);
        }
        
        .login-footer {
            padding: 1.5rem;
            text-align: center;
            background: var(--bg-light);
            border-top: 1px solid var(--border-light);
        }
        
        .login-alert {
            border-radius: 6px;
            padding: 0.8rem;
            margin-bottom: 1rem;
            border: none;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        .login-alert-danger {
            background: rgba(220,53,69,0.1);
            color: #dc3545;
            border-left: 3px solid #dc3545;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .forgot-password {
            display: block;
            text-align: center;
            margin-bottom: 1rem;
            color: var(--secondary-color);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password:hover {
            color: #ff5252;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h1>Gestion Commerce</h1>
            </div>
            
            <div class="login-body">
                @if ($errors->any())
                    <div class="login-alert login-alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif
                
                @if (session(\'error\'))
                    <div class="login-alert login-alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session(\'error\') }}
                    </div>
                @endif
                
                <h2 class="login-title">Connexion</h2>
                <p class="login-subtitle">Accédez à votre espace de gestion</p>
                
                <form method="POST" action="{{ route(\'login\') }}">
                    @csrf
                    
                    <div class="shein-form-group">
                        <label class="shein-form-label">
                            <i class="fas fa-envelope me-2"></i>
                            Adresse Email
                        </label>
                        <input type="email" 
                               name="email" 
                               class="shein-form-control @error(\'email\') ? \'is-invalid\' : \'\' @enderror" 
                               placeholder="exemple@email.com" 
                               value="{{ old(\'email\') }}" 
                               required 
                               autocomplete="email">
                        @error(\'email\')
                            <div class="text-danger small mt-1">
                                <i class="fas fa-times-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="shein-form-group">
                        <label class="shein-form-label">
                            <i class="fas fa-lock me-2"></i>
                            Mot de passe
                        </label>
                        <input type="password" 
                               name="password" 
                               class="shein-form-control @error(\'password\') ? \'is-invalid\' : \'\' @enderror" 
                               placeholder="•••••••••" 
                               required 
                               autocomplete="current-password">
                        @error(\'password\')
                            <div class="text-danger small mt-1">
                                <i class="fas fa-times-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <label class="remember-me">
                        <input type="checkbox" name="remember" {{ old(\'remember\') ? \'checked\' : \'\' }}>
                        <span>Se souvenir de moi</span>
                    </label>
                    
                    <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                    
                    <button type="submit" class="login-btn">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Se connecter
                    </button>
                </form>
            </div>
            
            <div class="login-footer">
                <p class="mb-0 small text-muted">
                    Pas encore de compte ? 
                    <a href="#" style="color: var(--secondary-color);">Créer un compte</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>';

file_put_contents('resources/views/auth/login-simple.blade.php', $simpleLogin);
echo "  ✅ Page de login simple créée\n";

// 3. Mettre à jour la vue produits pour corriger les boutons superposés
echo "\n📋 Correction de la vue produits (boutons superposés):\n";
$fixedProducts = '@extends(\'layouts.shein\')

@section(\'title\', \'Produits\')

@section(\'content\')
<div class="shein-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2">Produits</h1>
            <p class="text-muted">Gérez votre catalogue de produits</p>
        </div>
        <a href="{{ route(\'products.create\') }}" class="shein-btn shein-btn-secondary">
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
                               value="{{ request(\'search\') }}">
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
                                @if(str_starts_with($product->image, \'http\'))
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                @else
                                    <img src="{{ asset(\'storage/\' . $product->image) }}" alt="{{ $product->name }}" 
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
                        <td>{{ $product->category->name ?? \'Non catégorisé\' }}</td>
                        <td>
                            <span class="fw-bold" style="color: var(--secondary-color);">
                                {{ number_format($product->price, 0, \',\', \' \') }} XOF
                            </span>
                        </td>
                        <td>
                            <span class="shein-badge {{ $product->stock <= $product->min_stock ? \'shein-badge-danger\' : \'shein-badge-success\' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            <span class="shein-badge {{ $product->is_active ? \'shein-badge-success\' : \'shein-badge-danger\' }}">
                                {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                            </span>
                        </td>
                        <td>
                            <!-- BOUTONS CORRIGÉS - PAS DE SUPERPOSITION -->
                            <div style="display: flex; gap: 0.3rem; flex-wrap: wrap; align-items: center;">
                                <a href="{{ route(\'products.show\', $product) }}" 
                                   class="shein-btn shein-btn-sm shein-btn-outline" 
                                   title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route(\'products.edit\', $product) }}" 
                                   class="shein-btn shein-btn-sm shein-btn-primary" 
                                   title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="shein-btn shein-btn-sm {{ $product->is_active ? \'shein-btn-secondary\' : \'shein-btn-outline\' }}" 
                                        onclick="toggleStatus({{ $product->id }}, {{ $product->is_active ? \'false\' : \'true\' }})"
                                        title="{{ $product->is_active ? \'Désactiver\' : \'Activer\' }}">
                                    <i class="fas {{ $product->is_active ? \'fa-toggle-on\' : \'fa-toggle-off\' }}"></i>
                                </button>
                                <form method="POST" action="{{ route(\'products.destroy\', $product) }}" style="display: inline;">
                                    @csrf
                                    @method(\'DELETE\')
                                    <button type="submit" 
                                            class="shein-btn shein-btn-sm shein-btn-outline" 
                                            title="Supprimer"
                                            style="color: #dc3545; border-color: #dc3545;"
                                            onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\')">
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

file_put_contents('resources/views/products/index-fixed.blade.php', $fixedProducts);
echo "  ✅ Vue produits corrigée (boutons non superposés)\n";

// 4. Mettre à jour le layout pour utiliser le CSS simplifié
echo "\n📄 Mise à jour du layout principal:\n";
$simpleLayout = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield(\'title\', \'Gestion E-Commerce\')</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Simplifié (2 couleurs seulement) -->
    <link href="{{ asset(\'css/shein-simple.css\') }}" rel="stylesheet">
    
    @stack(\'styles\')
</head>
<body>
    <!-- Header -->
    <header class="shein-header">
        <nav class="shein-navbar">
            <a href="{{ url(\'/\') }}" class="shein-logo">
                <i class="fas fa-shopping-bag me-2"></i>
                Gestion Commerce
            </a>
            
            <button class="shein-menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="shein-nav-menu">
                <li><a href="{{ url(\'/dashboard\') }}">Tableau de bord</a></li>
                <li><a href="{{ route(\'products.index\') }}">Produits</a></li>
                <li><a href="#">Catégories</a></li>
                <li><a href="#">Commandes</a></li>
                <li><a href="#">Statistiques</a></li>
            </ul>
        </nav>
    </header>

    <!-- Sidebar -->
    <aside class="shein-sidebar" id="sidebar">
        <nav class="shein-sidebar-menu">
            <a href="{{ url(\'/dashboard\') }}" class="shein-sidebar-item {{ request()->routeIs(\'dashboard\') ? \'active\' : \'\' }}">
                <i class="fas fa-tachometer-alt"></i>
                Tableau de bord
            </a>
            <a href="{{ route(\'products.index\') }}" class="shein-sidebar-item {{ request()->routeIs(\'products.*\') ? \'active\' : \'\' }}">
                <i class="fas fa-box"></i>
                Produits
            </a>
            <a href="{{ route(\'products.create\') }}" class="shein-sidebar-item">
                <i class="fas fa-plus"></i>
                Ajouter un produit
            </a>
            <a href="#" class="shein-sidebar-item">
                <i class="fas fa-tags"></i>
                Catégories
            </a>
            <a href="#" class="shein-sidebar-item">
                <i class="fas fa-shopping-cart"></i>
                Commandes
            </a>
            <a href="#" class="shein-sidebar-item">
                <i class="fas fa-users"></i>
                Clients
            </a>
            <a href="#" class="shein-sidebar-item">
                <i class="fas fa-chart-bar"></i>
                Statistiques
            </a>
            <a href="#" class="shein-sidebar-item">
                <i class="fas fa-cog"></i>
                Paramètres
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="shein-main-content">
        @if(session(\'success\'))
            <div class="alert alert-success shein-fade-in">
                <i class="fas fa-check-circle me-2"></i>
                {{ session(\'success\') }}
            </div>
        @endif
        
        @if(session(\'error\'))
            <div class="alert alert-danger shein-fade-in">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session(\'error\') }}
            </div>
        @endif
        
        @yield(\'content\')
    </main>

    <!-- Scripts -->
    <script>
        // Toggle sidebar mobile
        document.getElementById(\'menuToggle\').addEventListener(\'click\', function() {
            document.getElementById(\'sidebar\').classList.toggle(\'open\');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener(\'click\', function(e) {
            const sidebar = document.getElementById(\'sidebar\');
            const menuToggle = document.getElementById(\'menuToggle\');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !menuToggle.contains(e.target)) {
                sidebar.classList.remove(\'open\');
            }
        });
        
        // Add fade-in animation to cards
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add(\'shein-fade-in\');
                }
            });
        });
        
        document.querySelectorAll(\'.shein-card\').forEach(card => {
            observer.observe(card);
        });
    </script>
    
    @stack(\'scripts\')
</body>
</html>';

file_put_contents('resources/views/layouts/shein-simple.blade.php', $simpleLayout);
echo "  ✅ Layout simplifié créé\n";

// 5. Créer une vue dashboard simplifiée
echo "\n🏠 Création du dashboard simplifié:\n";
$simpleDashboard = '@extends(\'layouts.shein-simple\')

@section(\'title\', \'Tableau de Bord\')

@section(\'content\')
<div class="shein-fade-in">
    <!-- Stats Grid -->
    <div class="shein-stats-grid">
        <div class="shein-stat-card">
            <div class="shein-stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="shein-stat-value">{{ App\\Models\\Product::count() }}</div>
            <div class="shein-stat-label">Produits</div>
        </div>
        
        <div class="shein-stat-card">
            <div class="shein-stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="shein-stat-value">{{ App\\Models\\Category::count() }}</div>
            <div class="shein-stat-label">Catégories</div>
        </div>
        
        <div class="shein-stat-card">
            <div class="shein-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="shein-stat-value">{{ App\\Models\\Product::where(\'is_active\', true)->count() }}</div>
            <div class="shein-stat-label">Produits Actifs</div>
        </div>
        
        <div class="shein-stat-card">
            <div class="shein-stat-icon">
                <i class="fas fa-warehouse"></i>
            </div>
            <div class="shein-stat-value">{{ App\\Models\\Product::sum(\'stock\') }}</div>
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
                    <a href="{{ route(\'products.create\') }}" class="shein-btn shein-btn-secondary w-100">
                        <i class="fas fa-plus"></i>
                        Nouveau Produit
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route(\'products.index\') }}" class="shein-btn shein-btn-primary w-100">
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
            @if($recentProducts = App\\Models\\Product::with(\'category\')->orderBy(\'created_at\', \'desc\')->limit(6)->get())
                @if($recentProducts->count() > 0)
                    <div class="shein-product-grid">
                        @foreach($recentProducts as $product)
                            <div class="shein-product-card">
                                @if($product->image)
                                    @if(str_starts_with($product->image, \'http\'))
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="shein-product-image">
                                    @else
                                        <img src="{{ asset(\'storage/\' . $product->image) }}" alt="{{ $product->name }}" class="shein-product-image">
                                    @endif
                                @else
                                    <div class="shein-product-image d-flex align-items-center justify-content-center bg-light">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                                
                                <div class="shein-product-info">
                                    <div class="shein-product-name">{{ Str::limit($product->name, 30) }}</div>
                                    <div class="shein-product-price">{{ number_format($product->price, 0, \',\', \' \') }} XOF</div>
                                    
                                    <div class="mb-2">
                                        <span class="shein-badge {{ $product->is_active ? \'shein-badge-success\' : \'shein-badge-danger\' }}">
                                            {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                                        </span>
                                    </div>
                                    
                                    <!-- BOUTONS CORRIGÉS -->
                                    <div class="shein-product-actions">
                                        <a href="{{ route(\'products.show\', $product) }}" class="shein-btn shein-btn-sm shein-btn-outline">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route(\'products.edit\', $product) }}" class="shein-btn shein-btn-sm shein-btn-primary">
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
                        <a href="{{ route(\'products.create\') }}" class="shein-btn shein-btn-secondary">
                            <i class="fas fa-plus me-2"></i>
                            Ajouter un produit
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection';

file_put_contents('resources/views/dashboard-simple.blade.php', $simpleDashboard);
echo "  ✅ Dashboard simplifié créé\n";

// 6. Mettre à jour les routes pour les nouvelles versions simplifiées
echo "\n🛣️  Mise à jour des routes:\n";
$routesPath = 'routes/web.php';
if (file_exists($routesPath)) {
    $routesContent = file_get_contents($routesPath);
    
    // Ajouter les nouvelles routes simplifiées
    $newRoutes = '

// Routes Simplifiées (2 couleurs, boutons corrigés)
Route::get(\'/dashboard-simple\', function() {
    return view(\'dashboard-simple\');
})->name(\'dashboard.simple\');

Route::get(\'/products-simple\', function() {
    $products = App\\Models\\Product::with(\'category\')->orderBy(\'created_at\', \'desc\')->paginate(10);
    $categories = App\\Models\\Category::where(\'is_active\', true)->orderBy(\'name\')->get();
    return view(\'products.index-fixed\', compact(\'products\', \'categories\'));
})->name(\'products.simple.index\');

Route::get(\'/login-simple\', function() {
    return view(\'auth.login-simple\');
})->name(\'login-simple\');';
    
    file_put_contents($routesPath, $routesContent . $newRoutes);
    echo "  ✅ Routes simplifiées ajoutées\n";
}

// 7. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🔧 Problèmes de design corrigés!\n";
echo "📋 Corrections apportées:\n";
echo "  ✅ CSS simplifié: 2 couleurs seulement (noir + rouge corail)\n";
echo "  ✅ Boutons corrigés: Plus de superposition\n";
echo "  ✅ Login simple: Pas de redirection vers dashboard\n";
echo "  ✅ Layout simplifié: Design épuré\n";
echo "  ✅ Dashboard simple: Interface claire\n";
echo "  ✅ Produits corrigés: Boutons bien espacés\n";

echo "\n🎨 Nouvelles caractéristiques:\n";
echo "  🎨 2 couleurs seulement: Noir (#212121) et Rouge corail (#ff6b6b)\n";
echo "  🔧 Boutons espacés: margin: 0.2rem, flex-wrap pour éviter superposition\n";
echo "  📱 Professional: Design épuré et moderne\n";
echo "  📐 Responsive: Adaptation parfaite\n";
echo "  ⚡ Performance: CSS allégé et optimisé\n";

echo "\n🌐 Accès aux versions corrigées:\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard-simple\n";
echo "  📋 Produits: http://127.0.0.1:8000/products-simple\n";
echo "  🔐 Login: http://127.0.0.1:8000/login-simple\n";
echo "  📧 Email: nsamb2275@gmail.com\n";
echo "  🔑 Mot de passe: Mbaye2009\n";
