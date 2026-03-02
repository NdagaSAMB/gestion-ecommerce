<?php

echo "🛍️ Création d\'un design inspiré de SHEIN\n\n";

// 1. Créer un CSS inspiré du design SHEIN
echo "📄 Création du CSS inspiré SHEIN:\n";
$sheinCSS = '/* Design inspiré de SHEIN - Moderne et tendance */
:root {
    --shein-primary: #212121;        /* Noir profond SHEIN */
    --shein-accent: #ff6b6b;          /* Rouge corail tendance */
    --shein-secondary: #f8f9fa;       /* Blanc cassé */
    --shein-gray: #6c757d;           /* Gris doux */
    --shein-light: #e9ecef;          /* Gris très clair */
    --shein-success: #28a745;        /* Vert succès */
    --shein-warning: #ffc107;        /* Jaune ambre */
    --shein-info: #17a2b8;           /* Bleu info */
}

/* Reset et styles de base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, \'Helvetica Neue\', Arial, sans-serif;
    background: var(--shein-secondary);
    color: var(--shein-primary);
    line-height: 1.6;
    overflow-x: hidden;
}

/* Header style SHEIN */
.shein-header {
    background: var(--shein-primary);
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 3px solid var(--shein-accent);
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
    font-size: 2rem;
    font-weight: 800;
    color: white;
    text-decoration: none;
    letter-spacing: -1px;
    transition: all 0.3s ease;
}

.shein-logo:hover {
    color: var(--shein-accent);
    transform: scale(1.05);
}

.shein-nav-menu {
    display: flex;
    list-style: none;
    gap: 2rem;
}

.shein-nav-menu a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    position: relative;
}

.shein-nav-menu a::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--shein-accent);
    transition: width 0.3s ease;
}

.shein-nav-menu a:hover::after {
    width: 100%;
}

.shein-nav-menu a:hover {
    color: var(--shein-accent);
}

/* Sidebar style SHEIN */
.shein-sidebar {
    background: white;
    width: 280px;
    min-height: calc(100vh - 80px);
    box-shadow: 2px 0 20px rgba(0,0,0,0.08);
    border-right: 1px solid var(--shein-light);
    position: fixed;
    left: 0;
    top: 80px;
    z-index: 999;
    overflow-y: auto;
}

.shein-sidebar-header {
    padding: 2rem 1.5rem;
    border-bottom: 1px solid var(--shein-light);
    background: linear-gradient(135deg, var(--shein-primary), #333);
}

.shein-sidebar-title {
    color: white;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.shein-sidebar-subtitle {
    color: rgba(255,255,255,0.7);
    font-size: 0.85rem;
}

.shein-sidebar-menu {
    padding: 1rem 0;
}

.shein-sidebar-item {
    display: block;
    padding: 1rem 1.5rem;
    color: var(--shein-primary);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
    position: relative;
}

.shein-sidebar-item:hover {
    background: var(--shein-light);
    border-left-color: var(--shein-accent);
    color: var(--shein-accent);
    padding-left: 2rem;
}

.shein-sidebar-item.active {
    background: rgba(255,107,107,0.1);
    border-left-color: var(--shein-accent);
    color: var(--shein-accent);
}

.shein-sidebar-item i {
    margin-right: 0.75rem;
    width: 20px;
    text-align: center;
}

/* Main content style SHEIN */
.shein-main-content {
    margin-left: 280px;
    padding: 2rem;
    min-height: calc(100vh - 80px);
    background: var(--shein-secondary);
}

/* Cards style SHEIN */
.shein-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid var(--shein-light);
    overflow: hidden;
    transition: all 0.3s ease;
    margin-bottom: 2rem;
}

.shein-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.shein-card-header {
    background: linear-gradient(135deg, var(--shein-primary), #333);
    color: white;
    padding: 1.5rem 2rem;
    font-weight: 600;
    font-size: 1.1rem;
    border-bottom: 3px solid var(--shein-accent);
}

.shein-card-body {
    padding: 2rem;
}

/* Stats cards style SHEIN */
.shein-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.shein-stat-card {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid var(--shein-light);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.shein-stat-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--shein-accent), var(--shein-info));
}

.shein-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.shein-stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--shein-accent), var(--shein-info));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.shein-stat-value {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--shein-primary);
    margin-bottom: 0.5rem;
}

.shein-stat-label {
    color: var(--shein-gray);
    font-size: 0.95rem;
    font-weight: 500;
}

/* Tables style SHEIN */
.shein-table-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid var(--shein-light);
    overflow: hidden;
}

.shein-table {
    width: 100%;
    border-collapse: collapse;
}

.shein-table thead {
    background: var(--shein-primary);
    color: white;
}

.shein-table th {
    padding: 1.2rem 1.5rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.shein-table td {
    padding: 1.2rem 1.5rem;
    border-bottom: 1px solid var(--shein-light);
    vertical-align: middle;
}

.shein-table tbody tr:hover {
    background: var(--shein-light);
}

.shein-table tbody tr:last-child td {
    border-bottom: none;
}

/* Buttons style SHEIN */
.shein-btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    overflow: hidden;
}

.shein-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.shein-btn:hover::before {
    left: 100%;
}

.shein-btn-primary {
    background: var(--shein-primary);
    color: white;
}

.shein-btn-primary:hover {
    background: #000;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}

.shein-btn-accent {
    background: var(--shein-accent);
    color: white;
}

.shein-btn-accent:hover {
    background: #ff5252;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255,107,107,0.3);
}

.shein-btn-outline {
    background: transparent;
    color: var(--shein-primary);
    border: 2px solid var(--shein-primary);
}

.shein-btn-outline:hover {
    background: var(--shein-primary);
    color: white;
    transform: translateY(-2px);
}

.shein-btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.8rem;
}

/* Forms style SHEIN */
.shein-form-group {
    margin-bottom: 1.5rem;
}

.shein-form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--shein-primary);
    font-size: 0.9rem;
}

.shein-form-control {
    width: 100%;
    padding: 1rem;
    border: 2px solid var(--shein-light);
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
}

.shein-form-control:focus {
    outline: none;
    border-color: var(--shein-accent);
    box-shadow: 0 0 0 3px rgba(255,107,107,0.1);
}

/* Badges style SHEIN */
.shein-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.shein-badge-success {
    background: rgba(40,167,69,0.1);
    color: var(--shein-success);
}

.shein-badge-danger {
    background: rgba(220,53,69,0.1);
    color: #dc3545;
}

.shein-badge-warning {
    background: rgba(255,193,7,0.1);
    color: var(--shein-warning);
}

/* Product cards style SHEIN */
.shein-product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
}

.shein-product-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid var(--shein-light);
    transition: all 0.3s ease;
    position: relative;
}

.shein-product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
}

.shein-product-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    background: var(--shein-light);
}

.shein-product-info {
    padding: 1.5rem;
}

.shein-product-name {
    font-weight: 600;
    font-size: 1.1rem;
    color: var(--shein-primary);
    margin-bottom: 0.5rem;
    line-height: 1.4;
}

.shein-product-price {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--shein-accent);
    margin-bottom: 1rem;
}

.shein-product-actions {
    display: flex;
    gap: 0.5rem;
}

/* Animations SHEIN */
@keyframes sheinFadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.shein-fade-in {
    animation: sheinFadeIn 0.6s ease-out;
}

/* Responsive SHEIN */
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
        font-size: 0.9rem;
    }
    
    .shein-table th,
    .shein-table td {
        padding: 0.8rem;
    }
}

/* Loading animation SHEIN */
.shein-loading {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: sheinSpin 1s linear infinite;
}

@keyframes sheinSpin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Toggle menu mobile */
.shein-menu-toggle {
    display: none;
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
}

@media (max-width: 768px) {
    .shein-menu-toggle {
        display: block;
    }
}';

file_put_contents('public/css/shein-design.css', $sheinCSS);
echo "  ✅ CSS SHEIN créé: public/css/shein-design.css\n";

// 2. Créer un layout principal inspiré SHEIN
echo "\n📄 Création du layout principal SHEIN:\n";
$sheinLayout = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield(\'title\', \'Gestion E-Commerce\') - SHEIN Style</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap CSS (minimal) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- SHEIN Design CSS -->
    <link href="{{ asset(\'css/shein-design.css\') }}" rel="stylesheet">
    
    @stack(\'styles\')
</head>
<body>
    <!-- Header SHEIN -->
    <header class="shein-header">
        <nav class="shein-navbar">
            <a href="{{ url(\'/\') }}" class="shein-logo">
                <i class="fas fa-shopping-bag me-2"></i>
                SHEIN Commerce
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

    <!-- Sidebar SHEIN -->
    <aside class="shein-sidebar" id="sidebar">
        <div class="shein-sidebar-header">
            <div class="shein-sidebar-title">Menu Principal</div>
            <div class="shein-sidebar-subtitle">Gestion E-Commerce</div>
        </div>
        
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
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

file_put_contents('resources/views/layouts/shein.blade.php', $sheinLayout);
echo "  ✅ Layout SHEIN créé: resources/views/layouts/shein.blade.php\n";

// 3. Créer une page d'accueil inspirée SHEIN
echo "\n🏠 Création de la page d\'accueil SHEIN:\n";
$sheinHome = '@extends(\'layouts.shein\')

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
                    <a href="{{ route(\'products.create\') }}" class="shein-btn shein-btn-accent w-100">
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
                        <a href="{{ route(\'products.create\') }}" class="shein-btn shein-btn-accent">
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

file_put_contents('resources/views/dashboard-shein.blade.php', $sheinHome);
echo "  ✅ Page d\'accueil SHEIN créée\n";

// 4. Créer une vue liste produits inspirée SHEIN
echo "\n📋 Création de la vue liste produits SHEIN:\n";
$sheinProducts = '@extends(\'layouts.shein\')

@section(\'title\', \'Produits\')

@section(\'content\')
<div class="shein-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2">Produits</h1>
            <p class="text-muted">Gérez votre catalogue de produits</p>
        </div>
        <a href="{{ route(\'products.create\') }}" class="shein-btn shein-btn-accent">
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
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <img src="{{ asset(\'storage/\' . $product->image) }}" alt="{{ $product->name }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                @endif
                            @else
                                <div style="width: 50px; height: 50px; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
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
                            <span class="fw-bold text-primary">{{ number_format($product->price, 0, \',\', \' \') }} XOF</span>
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
                            <div class="d-flex gap-1">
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
                                        class="shein-btn shein-btn-sm {{ $product->is_active ? \'shein-btn-accent\' : \'shein-btn-outline\' }}" 
                                        onclick="toggleStatus({{ $product->id }}, {{ $product->is_active ? \'false\' : \'true\' }})"
                                        title="{{ $product->is_active ? \'Désactiver\' : \'Activer\' }}">
                                    <i class="fas {{ $product->is_active ? \'fa-toggle-on\' : \'fa-toggle-off\' }}"></i>
                                </button>
                                <form method="POST" action="{{ route(\'products.destroy\', $product) }}" class="d-inline">
                                    @csrf
                                    @method(\'DELETE\')
                                    <button type="submit" 
                                            class="shein-btn shein-btn-sm shein-btn-danger" 
                                            title="Supprimer"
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

file_put_contents('resources/views/products/index-shein.blade.php', $sheinProducts);
echo "  ✅ Vue liste produits SHEIN créée\n";

// 5. Créer une page de login inspirée SHEIN
echo "\n🔐 Création de la page de login SHEIN:\n";
$sheinLogin = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SHEIN Commerce</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SHEIN Design CSS -->
    <link href="{{ asset(\'css/shein-design.css\') }}" rel="stylesheet">
    
    <style>
        .shein-login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--shein-primary) 0%, #333 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .shein-login-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            animation: backgroundMove 30s linear infinite;
        }
        
        @keyframes backgroundMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }
        
        .shein-login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 420px;
            width: 100%;
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
            position: relative;
            z-index: 10;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .shein-login-header {
            background: linear-gradient(135deg, var(--shein-accent), #ff5252);
            padding: 3rem 2rem;
            text-align: center;
            color: white;
        }
        
        .shein-login-logo {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }
        
        .shein-login-body {
            padding: 3rem 2rem;
        }
        
        .shein-login-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--shein-primary);
            margin-bottom: 0.5rem;
        }
        
        .shein-login-subtitle {
            color: var(--shein-gray);
            margin-bottom: 2rem;
        }
        
        .shein-login-form .shein-form-group {
            margin-bottom: 1.5rem;
        }
        
        .shein-login-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--shein-accent), #ff5252);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .shein-login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,107,107,0.3);
        }
        
        .shein-login-footer {
            padding: 2rem;
            text-align: center;
            background: var(--shein-light);
            border-top: 1px solid var(--shein-light);
        }
        
        .shein-alert {
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: none;
            font-weight: 500;
        }
        
        .shein-alert-danger {
            background: rgba(220,53,69,0.1);
            color: #dc3545;
            border-left: 4px solid #dc3545;
        }
    </style>
</head>
<body>
    <div class="shein-login-container">
        <div class="shein-login-card">
            <div class="shein-login-header">
                <div class="shein-login-logo">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h1>SHEIN Commerce</h1>
                <p class="mb-0">Plateforme E-Commerce Moderne</p>
            </div>
            
            <div class="shein-login-body">
                @if ($errors->any())
                    <div class="shein-alert shein-alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif
                
                @if (session(\'error\'))
                    <div class="shein-alert shein-alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session(\'error\') }}
                    </div>
                @endif
                
                <h2 class="shein-login-title">Connexion</h2>
                <p class="shein-login-subtitle">Accédez à votre espace de gestion</p>
                
                <form method="POST" action="{{ route(\'login\') }}" class="shein-login-form">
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
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label class="d-flex align-items-center">
                            <input type="checkbox" name="remember" {{ old(\'remember\') ? \'checked\' : \'\' }} class="me-2">
                            <span class="small">Se souvenir de moi</span>
                        </label>
                        
                        <a href="#" class="small text-decoration-none" style="color: var(--shein-accent);">
                            Mot de passe oublié ?
                        </a>
                    </div>
                    
                    <button type="submit" class="shein-login-btn">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Se connecter
                    </button>
                </form>
            </div>
            
            <div class="shein-login-footer">
                <p class="mb-0 small text-muted">
                    Pas encore de compte ? 
                    <a href="#" style="color: var(--shein-accent);">Créer un compte</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>';

file_put_contents('resources/views/auth/login-shein.blade.php', $sheinLogin);
echo "  ✅ Page de login SHEIN créée\n";

// 6. Mettre à jour les routes pour utiliser les nouvelles vues
echo "\n🛣️  Mise à jour des routes:\n";
$routesPath = 'routes/web.php';
if (file_exists($routesPath)) {
    $routesContent = file_get_contents($routesPath);
    
    // Ajouter les nouvelles routes SHEIN
    $newRoutes = '
// Routes SHEIN Style
Route::get(\'/dashboard-shein\', function() {
    return view(\'dashboard-shein\');
})->name(\'dashboard.shein\');

Route::get(\'/products-shein\', function() {
    $products = App\\Models\\Product::with(\'category\')->orderBy(\'created_at\', \'desc\')->paginate(10);
    $categories = App\\Models\\Category::where(\'is_active\', true)->orderBy(\'name\')->get();
    return view(\'products.index-shein\', compact(\'products\', \'categories\'));
})->name(\'products.shein.index\');

Route::get(\'/login-shein\', function() {
    return view(\'auth.login-shein\');
})->name(\'login-shein\');';
    
    file_put_contents($routesPath, $routesContent . $newRoutes);
    echo "  ✅ Routes SHEIN ajoutées\n";
}

// 7. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🛍️ Design SHEIN inspiré créé avec succès!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ CSS SHEIN: public/css/shein-design.css\n";
echo "  ✅ Layout SHEIN: resources/views/layouts/shein.blade.php\n";
echo "  ✅ Dashboard SHEIN: resources/views/dashboard-shein.blade.php\n";
echo "  ✅ Produits SHEIN: resources/views/products/index-shein.blade.php\n";
echo "  ✅ Login SHEIN: resources/views/auth/login-shein.blade.php\n";
echo "  ✅ Routes SHEIN: Ajoutées dans routes/web.php\n";

echo "\n🎨 Caractéristiques du design SHEIN:\n";
echo "  🎨 Palette: Noir profond (#212121) et Rouge corail (#ff6b6b)\n";
echo "  ✨ Animations: Fluides et modernes\n";
echo "  📱 Responsive: Parfaitement adapté\n";
echo "  🛍️ Style E-Commerce: Inspiré des meilleures plateformes\n";
echo "  🎯 Interface: Claire et intuitive\n";

echo "\n🌐 Accès aux nouvelles pages SHEIN:\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard-shein\n";
echo "  📋 Produits: http://127.0.0.1:8000/products-shein\n";
echo "  🔐 Login: http://127.0.0.1:8000/login-shein\n";
echo "  📧 Email: nsamb2275@gmail.com\n";
echo "  🔑 Mot de passe: Mbaye2009\n";
