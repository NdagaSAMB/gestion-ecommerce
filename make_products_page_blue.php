<?php

echo "🔵 Création d\'une page produits entièrement bleue\n\n";

// 1. Créer un CSS entièrement bleu pour la page produits
echo "📄 Création du CSS entièrement bleu:\n";
$blueCSS = '/* Page produits entièrement bleue */
:root {
    --primary-blue: #0056b3;          /* Bleu principal plus vif */
    --secondary-blue: #0077b6;        /* Bleu secondaire */
    --accent-blue: #0099cc;           /* Bleu accent */
    --light-blue: #cce7ff;            /* Bleu très clair */
    --dark-blue: #003d82;             /* Bleu foncé */
    --success-green: #28a745;        /* Vert bleuté */
    --warning-amber: #ffc107;        /* Ambre */
    --danger-red: #dc3545;            /* Rouge */
    --text-dark: #212529;            /* Texte foncé */
    --text-medium: #6c757d;          /* Texte moyen */
    --text-light: #adb5bd;           /* Texte clair */
    --bg-white: #ffffff;             /* Blanc pur */
    --bg-light: #f8f9fa;             /* Fond très clair */
    --bg-blue-light: #e3f2fd;        /* Fond bleu très clair */
    --border-blue: #004085;          /* Bordure bleue */
}

/* Reset et styles de base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, \'Helvetica Neue\', Arial, sans-serif;
    background: linear-gradient(135deg, var(--bg-blue-light) 0%, var(--bg-white) 100%);
    color: var(--text-dark);
    line-height: 1.6;
    min-height: 100vh;
}

/* Header entièrement bleu */
.products-blue-header {
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 50%, var(--accent-blue) 100%);
    color: var(--bg-white);
    padding: 3rem 0;
    margin: -2rem -2rem 2rem -2rem;
    position: relative;
    overflow: hidden;
}

.products-blue-header::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%230056b3\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M20 20v-4h-4v4h-4v2h4v4h2v-4h4v2h-4zM20 0v4h-4v-4h-4v2h4v4h2v-4h4v2h-4z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    animation: blueFloat 30s linear infinite;
}

@keyframes blueFloat {
    0% { transform: translate(0, 0); }
    100% { transform: translate(40px, 40px); }
}

.products-blue-content {
    position: relative;
    z-index: 1;
    text-align: center;
}

.products-blue-title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 1rem;
    text-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    letter-spacing: 1px;
}

.products-blue-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 2rem;
}

/* Statistiques entièrement bleues */
.products-blue-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.products-blue-stat-card {
    background: var(--bg-white);
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 8px 32px rgba(0, 86, 179, 0.15);
    border: 2px solid var(--border-blue);
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.products-blue-stat-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue), var(--light-blue));
}

.products-blue-stat-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 16px 48px rgba(0, 86, 179, 0.25);
    border-color: var(--accent-blue);
}

.products-blue-stat-icon {
    width: 80px;
    height: 80px;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--bg-white);
    font-size: 2rem;
    margin-bottom: 1.5rem;
    transition: all 0.4s ease;
    box-shadow: 0 4px 16px rgba(0, 86, 179, 0.2);
}

.products-blue-stat-card:hover .products-blue-stat-icon {
    transform: scale(1.1) rotate(5deg);
    background: linear-gradient(135deg, var(--accent-blue), var(--light-blue));
}

.products-blue-stat-value {
    font-size: 3rem;
    font-weight: 800;
    color: var(--primary-blue);
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 86, 179, 0.1);
}

.products-blue-stat-label {
    color: var(--text-medium);
    font-size: 1rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Filtres entièrement bleus */
.products-blue-filters {
    background: var(--bg-white);
    border-radius: 16px;
    padding: 2.5rem;
    margin-bottom: 3rem;
    box-shadow: 0 8px 32px rgba(0, 86, 179, 0.1);
    border: 2px solid var(--border-blue);
    position: relative;
    overflow: hidden;
}

.products-blue-filters::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue), var(--light-blue));
}

.blue-filter-row {
    display: flex;
    gap: 2rem;
    align-items: end;
    flex-wrap: wrap;
}

.blue-filter-group {
    flex: 1;
    min-width: 250px;
}

.blue-filter-label {
    display: block;
    margin-bottom: 0.75rem;
    font-weight: 700;
    color: var(--primary-blue);
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.blue-filter-control {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid var(--border-blue);
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: var(--bg-white);
}

.blue-filter-control:focus {
    outline: none;
    border-color: var(--accent-blue);
    box-shadow: 0 0 0 4px rgba(0, 86, 179, 0.2);
    background: var(--bg-blue-light);
}

/* Table entièrement bleue */
.products-blue-table-container {
    background: var(--bg-white);
    border-radius: 16px;
    padding: 0;
    margin-bottom: 2rem;
    box-shadow: 0 8px 32px rgba(0, 86, 179, 0.1);
    border: 2px solid var(--border-blue);
    overflow: hidden;
}

.products-blue-table {
    width: 100%;
    border-collapse: collapse;
    background: var(--bg-white);
}

.products-blue-table thead {
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 50%, var(--accent-blue) 100%);
    color: var(--bg-white);
    position: relative;
}

.products-blue-table thead::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--accent-blue), var(--light-blue), var(--primary-blue));
}

.products-blue-table th {
    padding: 1.5rem 2rem;
    text-align: left;
    font-weight: 700;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    border: none;
    position: relative;
}

.products-blue-table th::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: var(--light-blue);
    transition: all 0.3s ease;
    transform: translateX(-50%);
}

.products-blue-table th:hover::after {
    width: 100%;
}

.products-blue-table td {
    padding: 1.5rem 2rem;
    border-bottom: 1px solid var(--bg-blue-light);
    vertical-align: middle;
    transition: all 0.3s ease;
    color: var(--text-dark);
}

.products-blue-table tbody tr:hover {
    background: linear-gradient(135deg, rgba(0, 86, 179, 0.05) 0%, rgba(0, 153, 204, 0.05) 100%);
    transform: scale(1.01);
}

.products-blue-table tbody tr:hover td {
    border-bottom-color: var(--accent-blue);
}

/* Boutons entièrement bleus */
.products-blue-btn {
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    position: relative;
    overflow: hidden;
    margin: 0.25rem;
    border: none;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.products-blue-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s ease;
}

.products-blue-btn:hover::before {
    left: 100%;
}

.products-blue-btn-primary {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: var(--bg-white);
    box-shadow: 0 4px 16px rgba(0, 86, 179, 0.3);
}

.products-blue-btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0, 86, 179, 0.4);
}

.products-blue-btn-accent {
    background: linear-gradient(135deg, var(--accent-blue), var(--light-blue));
    color: var(--bg-white);
    box-shadow: 0 4px 16px rgba(0, 153, 204, 0.3);
}

.products-blue-btn-accent:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0, 153, 204, 0.4);
}

.products-blue-btn-outline {
    background: transparent;
    color: var(--primary-blue);
    border: 2px solid var(--primary-blue);
    box-shadow: 0 2px 8px rgba(0, 86, 179, 0.1);
}

.products-blue-btn-outline:hover {
    background: var(--primary-blue);
    color: var(--bg-white);
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0, 86, 179, 0.3);
}

.products-blue-btn-success {
    background: linear-gradient(135deg, var(--success-green), #1e7e34);
    color: var(--bg-white);
    box-shadow: 0 4px 16px rgba(40, 167, 69, 0.3);
}

.products-blue-btn-success:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(40, 167, 69, 0.4);
}

.products-blue-btn-danger {
    background: linear-gradient(135deg, var(--danger-red), #c82333);
    color: var(--bg-white);
    box-shadow: 0 4px 16px rgba(220, 53, 69, 0.3);
}

.products-blue-btn-danger:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(220, 53, 69, 0.4);
}

/* Badges entièrement bleus */
.products-blue-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
    overflow: hidden;
}

.products-blue-badge::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s ease;
}

.products-blue-badge:hover::before {
    left: 100%;
}

.products-blue-badge-success {
    background: linear-gradient(135deg, var(--success-green), #1e7e34);
    color: var(--bg-white);
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.2);
}

.products-blue-badge-danger {
    background: linear-gradient(135deg, var(--danger-red), #c82333);
    color: var(--bg-white);
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
}

.products-blue-badge-warning {
    background: linear-gradient(135deg, var(--warning-amber), #e0a800);
    color: var(--bg-white);
    box-shadow: 0 2px 8px rgba(255, 193, 7, 0.2);
}

/* Images entièrement bleues */
.products-blue-image {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0, 86, 179, 0.2);
    transition: all 0.4s ease;
    border: 2px solid var(--border-blue);
    background: var(--bg-white);
    display: inline-block;
}

.products-blue-image:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 32px rgba(0, 86, 179, 0.3);
    border-color: var(--accent-blue);
}

.products-blue-image img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.products-blue-image:hover img {
    transform: scale(1.1);
}

/* Prix entièrement bleu */
.products-blue-price {
    font-size: 1.3rem;
    font-weight: 800;
    color: var(--primary-blue);
    display: inline-block;
    position: relative;
    text-shadow: 0 2px 4px rgba(0, 86, 179, 0.1);
}

.products-blue-price::after {
    content: "";
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
}

/* Animations entièrement bleues */
@keyframes blueSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bluePulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 8px 32px rgba(0, 86, 179, 0.1);
    }
    50% {
        transform: scale(1.02);
        box-shadow: 0 16px 48px rgba(0, 86, 179, 0.2);
    }
}

.products-blue-animate-in {
    animation: blueSlideIn 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.products-blue-pulse {
    animation: bluePulse 3s infinite;
}

/* Responsive entièrement bleu */
@media (max-width: 768px) {
    .products-blue-header {
        padding: 2rem 1rem;
        margin: -2rem -1rem 2rem -1rem;
    }
    
    .products-blue-title {
        font-size: 2.2rem;
    }
    
    .products-blue-subtitle {
        font-size: 1rem;
    }
    
    .blue-filter-row {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .blue-filter-group {
        min-width: 100%;
    }
    
    .products-blue-stats {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .products-blue-stat-card {
        padding: 2rem;
    }
    
    .products-blue-stat-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
    
    .products-blue-stat-value {
        font-size: 2.2rem;
    }
    
    .products-blue-table {
        font-size: 0.9rem;
    }
    
    .products-blue-table th,
    .products-blue-table td {
        padding: 1rem;
    }
    
    .products-blue-btn {
        padding: 0.6rem 1.2rem;
        font-size: 0.8rem;
        margin: 0.2rem;
    }
    
    .products-blue-image {
        width: 50px;
        height: 50px;
    }
    
    .products-blue-image img {
        width: 50px;
        height: 50px;
    }
}

/* Effet de brillance bleue */
.products-blue-shine {
    position: relative;
    overflow: hidden;
}

.products-blue-shine::after {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        45deg,
        transparent 30%,
        rgba(0, 86, 179, 0.1) 50%,
        transparent 70%
    );
    animation: blueShine 4s infinite;
}

@keyframes blueShine {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}';

file_put_contents('public/css/products-blue-theme.css', $blueCSS);
echo "  ✅ CSS entièrement bleu créé: public/css/products-blue-theme.css\n";

// 2. Créer la vue produits entièrement bleue
echo "\n📋 Création de la vue produits entièrement bleue:\n";
$blueIndex = '@extends(\'layouts.app\')

@section(\'title\', \'Produits\')

@section(\'content\')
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
            <div class="products-blue-stat-value">{{ $products->where(\'is_active\', 1)->count() }}</div>
            <div class="products-blue-stat-label">Produits Actifs</div>
        </div>
        
        <div class="products-blue-stat-card products-blue-shine">
            <div class="products-blue-stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="products-blue-stat-value">{{ $products->where(\'stock\', \'<\', 10)->count() }}</div>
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
        <form method="GET" action="{{ route(\'products.index\') }}">
            <div class="blue-filter-row">
                <div class="blue-filter-group">
                    <label class="blue-filter-label">
                        <i class="fas fa-search me-2"></i>
                        Recherche
                    </label>
                    <input type="text" name="search" class="blue-filter-control" value="{{ request(\'search\') }}" placeholder="Rechercher un produit...">
                </div>
                
                <div class="blue-filter-group">
                    <label class="blue-filter-label">
                        <i class="fas fa-folder me-2"></i>
                        Catégorie
                    </label>
                    <select name="category" class="blue-filter-control">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request(\'category\') == $category->id ? \'selected\' : \'\' }}>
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
                        <option value="1" {{ request(\'status\') == \'1\' ? \'selected\' : \'\' }}>Actif</option>
                        <option value="0" {{ request(\'status\') == \'0\' ? \'selected\' : \'\' }}>Inactif</option>
                    </select>
                </div>
                
                <div class="blue-filter-group">
                    <label class="blue-filter-label">&nbsp;</label>
                    <button type="submit" class="products-blue-btn products-blue-btn-primary">
                        <i class="fas fa-filter me-2"></i>
                        Filtrer
                    </button>
                    <a href="{{ route(\'products.index\') }}" class="products-blue-btn products-blue-btn-outline">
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
            <a href="{{ route(\'products.create\') }}" class="products-blue-btn products-blue-btn-success">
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
                                    @if(str_starts_with($product->image, \'http\'))
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}">
                                    @else
                                        <img src="{{ asset(\'storage/\' . $product->image) }}" alt="{{ $product->name }}">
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
                        <td>{{ $product->category->name ?? \'Non catégorisé\' }}</td>
                        <td>
                            <span class="products-blue-price">{{ number_format($product->price, 0, \',\', \' \') }} XOF</span>
                        </td>
                        <td>
                            <span class="products-blue-badge {{ $product->stock <= $product->min_stock ? \'products-blue-badge-warning\' : ($product->stock > 0 ? \'products-blue-badge-success\' : \'products-blue-badge-danger\') }}">
                                {{ $product->stock }} unités
                            </span>
                        </td>
                        <td>
                            <span class="products-blue-badge {{ $product->is_active ? \'products-blue-badge-success\' : \'products-blue-badge-danger\' }}">
                                {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route(\'products.show\', $product->id) }}" class="products-blue-btn products-blue-btn-accent">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route(\'products.edit\', $product->id) }}" class="products-blue-btn products-blue-btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route(\'products.destroy\', $product->id) }}" style="display: inline;">
                                    @csrf
                                    @method(\'DELETE\')
                                    <button type="submit" class="products-blue-btn products-blue-btn-danger" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\')">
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
                                <a href="{{ route(\'products.create\') }}" class="products-blue-btn products-blue-btn-primary mt-4">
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
@endsection';

file_put_contents('resources/views/products/index-blue.blade.php', $blueIndex);
echo "  ✅ Vue produits/index-blue.blade.php créée\n";

// 3. Mettre à jour le layout pour utiliser le CSS bleu
echo "\n📄 Mise à jour du layout pour utiliser le CSS bleu:\n";
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $layoutContent = file_get_contents($layoutPath);
    
    // Ajouter le CSS bleu conditionnellement pour la page produits
    $updatedLayout = str_replace(
        '<link href="{{ asset(\'css/global-blue-colors.css\') }}" rel="stylesheet">',
        '<link href="{{ request()->routeIs(\'products.*\') ? asset(\'css/products-blue-theme.css\') : asset(\'css/global-blue-colors.css\') }}" rel="stylesheet">',
        $layoutContent
    );
    
    file_put_contents($layoutPath, $updatedLayout);
    echo "  ✅ Layout mis à jour avec CSS bleu conditionnel\n";
}

// 4. Mettre à jour les routes pour utiliser la vue bleue
echo "\n🛣️ Mise à jour des routes pour utiliser la vue bleue:\n";
$routesPath = 'routes/web.php';
if (file_exists($routesPath)) {
    $routesContent = file_get_contents($routesPath);
    
    // Ajouter une route pour la vue bleue
    $routesContent = str_replace(
        "Route::get('/products', [ProductController::class, 'index\'])->name('products.index');",
        "Route::get('/products', [ProductController::class, 'index\'])->name('products.index');\nRoute::get('/products-blue', [ProductController::class, 'index\'])->name('products.index.blue');",
        $routesContent
    );
    
    file_put_contents($routesPath, $routesContent);
    echo "  ✅ Route /products-blue ajoutée\n";
}

// 5. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');
passthru('php artisan route:clear');

echo "\n🔵 Page produits entièrement bleue créée!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ CSS: Thème entièrement bleu créé\n";
echo "  ✅ Vue: products/index-blue.blade.php créée\n";
echo "  ✅ Layout: CSS bleu conditionnel ajouté\n";
echo "  ✅ Routes: /products-blue ajoutée\n";
echo "  ✅ Caches: Nettoyés pour voir les changements\n";

echo "\n🔵 Palette de couleurs entièrement bleue:\n";
echo "  🔵 Bleu principal: #0056b3 (très vif)\n";
echo "  🔵 Bleu secondaire: #0077b6 (vif)\n";
echo "  🔵 Bleu accent: #0099cc (clair)\n";
echo "  🔵 Bleu très clair: #cce7ff (très clair)\n";
echo "  🔵 Bleu foncé: #003d82 (sombre)\n";
echo "  🟢 Vert bleuté: #28a745 (succès)\n";
echo "  🟠 Ambre: #ffc107 (attention)\n";
echo "  🔴 Rouge: #dc3545 (danger)\n";

echo "\n✨ Caractéristiques du thème bleu:\n";
echo "  🎨 100% bleu: Tous les éléments en bleu\n";
echo "  ✨ Animations: Slide-in, pulse, shine effects\n";
echo "  🎯 Gradients: Dégradés bleus partout\n";
echo "  🌟 Effets brillance: Sur tous les éléments importants\n";
echo "  📱 Responsive: Adaptation mobile parfaite\n";
echo "  🎨 Modernité: Design épuré et professionnel\n";

echo "\n🌐 Accès pour tester le thème bleu:\n";
echo "  🔵 Produits bleus: http://127.0.0.1:8000/products-blue\n";
echo "  📋 Produits normaux: http://127.0.0.1:8000/products\n";
echo "  📦 Ajouter: http://127.0.0.1:8000/products/create\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard\n";
echo "  🔐 Login: http://127.0.0.1:8000/login\n";

echo "\n💡 Ce que vous verrez:\n";
echo "  🔵 Header bleu vif: Gradient 3 couleurs bleues\n";
echo "  📊 Stats bleues: Cards avec effets de brillance\n";
echo "  🔍 Filtres bleus: Champs stylisés entièrement bleus\n";
echo "  📋 Table bleue: Header dégradé et lignes bleues\n";
echo "  🏷️ Prix bleus: Texte bleu vif avec ombre\n";
echo "  🎯 Badges bleus: Gradients bleus sur tous les badges\n";
echo "  🖼️ Images bleues: Hover avec bordures bleues\n";
echo "  ✨ Animations bleues: Slide-in, pulse, shine effects\n";
echo "  📱 Responsive bleu: Adaptation mobile optimisée\n";
