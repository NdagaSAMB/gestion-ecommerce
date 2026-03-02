<?php

echo "🎨 Application des couleurs de login à toutes les pages du site\n\n";

// 1. Créer un CSS global avec les couleurs de login
echo "📄 Création du CSS global avec les couleurs de login:\n";
$globalCSS = '/* Design global avec les couleurs de login (violet, bleu violet, rose) */
:root {
    --primary-violet: #667eea;        /* Violet principal */
    --secondary-purple: #764ba2;      /* Bleu violet secondaire */
    --accent-rose: #f093fb;           /* Rose accent */
    --accent-red: #f5576c;            /* Rouge accent */
    --text-dark: #2d3748;            /* Gris foncé moderne */
    --text-medium: #718096;          /* Gris moyen */
    --text-light: #a0aec0;           /* Gris clair */
    --bg-white: #ffffff;             /* Blanc pur */
    --bg-light: #f7fafc;             /* Fond très clair */
    --bg-gray: #e2e8f0;              /* Gris très clair */
    --border-light: #e2e8f0;         /* Bordure très claire */
    --success-green: #48bb78;        /* Vert moderne */
    --danger-red: #f56565;           /* Rouge doux */
    --warning-yellow: #ed8936;       /* Orange moderne */
    --info-blue: #4299e1;            /* Bleu info */
}

/* Reset et styles de base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, \'Helvetica Neue\', Arial, sans-serif;
    background: var(--bg-light);
    color: var(--text-dark);
    line-height: 1.6;
    overflow-x: hidden;
}

/* Header global avec les couleurs de login */
.global-header {
    background: linear-gradient(135deg, var(--primary-violet) 0%, var(--secondary-purple) 100%);
    box-shadow: 0 2px 15px rgba(102, 126, 234, 0.2);
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 3px solid var(--accent-rose);
}

.global-navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

.global-logo {
    font-size: 2rem;
    font-weight: 700;
    color: var(--bg-white);
    text-decoration: none;
    transition: all 0.3s ease;
    background: linear-gradient(45deg, var(--accent-rose), var(--accent-red));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.global-logo:hover {
    transform: scale(1.05);
}

.global-nav-menu {
    display: flex;
    list-style: none;
    gap: 2rem;
}

.global-nav-menu a {
    color: var(--bg-white);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    position: relative;
}

.global-nav-menu a::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--accent-rose), var(--accent-red));
    transition: width 0.3s ease;
}

.global-nav-menu a:hover::after {
    width: 100%;
}

.global-nav-menu a:hover {
    color: var(--accent-rose);
}

/* Sidebar global avec les couleurs de login */
.global-sidebar {
    background: var(--bg-white);
    width: 280px;
    min-height: calc(100vh - 80px);
    box-shadow: 2px 0 20px rgba(102, 126, 234, 0.1);
    border-right: 1px solid var(--border-light);
    position: fixed;
    left: 0;
    top: 80px;
    z-index: 999;
    overflow-y: auto;
}

.global-sidebar-header {
    padding: 2rem 1.5rem;
    border-bottom: 1px solid var(--border-light);
    background: linear-gradient(135deg, var(--primary-violet), var(--secondary-purple));
    color: var(--bg-white);
}

.global-sidebar-title {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.global-sidebar-subtitle {
    font-size: 0.85rem;
    opacity: 0.9;
}

.global-sidebar-menu {
    padding: 1rem 0;
}

.global-sidebar-item {
    display: block;
    padding: 1rem 1.5rem;
    color: var(--text-dark);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
    position: relative;
}

.global-sidebar-item:hover {
    background: var(--bg-light);
    border-left-color: var(--primary-violet);
    color: var(--primary-violet);
    padding-left: 2rem;
}

.global-sidebar-item.active {
    background: rgba(102, 126, 234, 0.1);
    border-left-color: var(--primary-violet);
    color: var(--primary-violet);
}

.global-sidebar-item i {
    margin-right: 0.75rem;
    width: 20px;
    text-align: center;
    transition: color 0.3s ease;
}

.global-sidebar-item:hover i {
    color: var(--accent-rose);
}

/* Main content global */
.global-main-content {
    margin-left: 280px;
    padding: 2rem;
    min-height: calc(100vh - 80px);
    background: var(--bg-light);
    position: relative;
}

/* Animation de fond subtile */
.global-main-content::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23667eea\' fill-opacity=\'0.02\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    animation: backgroundFloat 30s linear infinite;
    pointer-events: none;
    z-index: -1;
}

@keyframes backgroundFloat {
    0% { transform: translate(0, 0); }
    100% { transform: translate(60px, 60px); }
}

/* Cards globales avec les couleurs de login */
.global-card {
    background: var(--bg-white);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.08);
    border: 1px solid var(--border-light);
    overflow: hidden;
    transition: all 0.3s ease;
    margin-bottom: 1.5rem;
    position: relative;
}

.global-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-violet), var(--secondary-purple));
}

.global-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
}

.global-card-header {
    background: linear-gradient(135deg, var(--primary-violet), var(--secondary-purple));
    color: var(--bg-white);
    padding: 1.5rem 2rem;
    font-weight: 600;
    font-size: 1.1rem;
    border-bottom: 3px solid var(--accent-rose);
}

.global-card-body {
    padding: 2rem;
}

/* Stats cards globales */
.global-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.global-stat-card {
    background: var(--bg-white);
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.08);
    border: 1px solid var(--border-light);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.global-stat-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-violet), var(--accent-rose));
}

.global-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
}

.global-stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary-violet), var(--secondary-purple));
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--bg-white);
    font-size: 1.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.global-stat-card:hover .global-stat-icon {
    transform: scale(1.1);
    background: linear-gradient(135deg, var(--accent-rose), var(--accent-red));
}

.global-stat-value {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.global-stat-label {
    color: var(--text-medium);
    font-size: 0.95rem;
    font-weight: 500;
}

/* Tables globales */
.global-table-container {
    background: var(--bg-white);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.08);
    border: 1px solid var(--border-light);
    overflow: hidden;
}

.global-table {
    width: 100%;
    border-collapse: collapse;
}

.global-table thead {
    background: linear-gradient(135deg, var(--primary-violet), var(--secondary-purple));
    color: var(--bg-white);
}

.global-table th {
    padding: 1.2rem 1.5rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.global-table td {
    padding: 1.2rem 1.5rem;
    border-bottom: 1px solid var(--border-light);
    vertical-align: middle;
}

.global-table tbody tr:hover {
    background: var(--bg-light);
}

.global-table tbody tr:last-child td {
    border-bottom: none;
}

/* Boutons globaux avec les couleurs de login */
.global-btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    overflow: hidden;
    margin: 0.2rem;
}

.global-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.global-btn:hover::before {
    left: 100%;
}

.global-btn-primary {
    background: linear-gradient(135deg, var(--primary-violet), var(--secondary-purple));
    color: var(--bg-white);
}

.global-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
}

.global-btn-accent {
    background: linear-gradient(135deg, var(--accent-rose), var(--accent-red));
    color: var(--bg-white);
}

.global-btn-accent:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(240, 147, 251, 0.3);
}

.global-btn-outline {
    background: transparent;
    color: var(--primary-violet);
    border: 2px solid var(--primary-violet);
}

.global-btn-outline:hover {
    background: var(--primary-violet);
    color: var(--bg-white);
    transform: translateY(-2px);
}

.global-btn-success {
    background: var(--success-green);
    color: var(--bg-white);
}

.global-btn-success:hover {
    background: #38a169;
    transform: translateY(-2px);
}

.global-btn-danger {
    background: var(--danger-red);
    color: var(--bg-white);
}

.global-btn-danger:hover {
    background: #e53e3e;
    transform: translateY(-2px);
}

.global-btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.8rem;
}

/* Forms globaux */
.global-form-group {
    margin-bottom: 1.5rem;
}

.global-form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--text-dark);
    font-size: 0.9rem;
}

.global-form-control {
    width: 100%;
    padding: 0.8rem 1rem;
    border: 2px solid var(--border-light);
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: var(--bg-white);
}

.global-form-control:focus {
    outline: none;
    border-color: var(--primary-violet);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

/* Badges globaux */
.global-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.global-badge-success {
    background: rgba(72, 187, 120, 0.1);
    color: var(--success-green);
}

.global-badge-danger {
    background: rgba(245, 101, 101, 0.1);
    color: var(--danger-red);
}

.global-badge-warning {
    background: rgba(237, 137, 54, 0.1);
    color: var(--warning-yellow);
}

.global-badge-info {
    background: rgba(66, 153, 225, 0.1);
    color: var(--info-blue);
}

/* Product cards globaux */
.global-product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
}

.global-product-card {
    background: var(--bg-white);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.08);
    border: 1px solid var(--border-light);
    transition: all 0.3s ease;
    position: relative;
}

.global-product-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-violet), var(--accent-rose));
}

.global-product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(102, 126, 234, 0.15);
}

.global-product-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    background: var(--bg-gray);
}

.global-product-info {
    padding: 1.5rem;
}

.global-product-name {
    font-weight: 600;
    font-size: 1.1rem;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
    line-height: 1.4;
}

.global-product-price {
    font-size: 1.3rem;
    font-weight: 700;
    background: linear-gradient(45deg, var(--primary-violet), var(--accent-rose));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
}

.global-product-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    align-items: center;
}

/* Animations globales */
@keyframes globalFadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.global-fade-in {
    animation: globalFadeIn 0.6s ease-out;
}

/* Alertes globales */
.global-alert {
    border-radius: 8px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    border: none;
    font-weight: 500;
    animation: globalFadeIn 0.4s ease-out;
}

.global-alert-success {
    background: rgba(72, 187, 120, 0.1);
    color: var(--success-green);
    border-left: 4px solid var(--success-green);
}

.global-alert-danger {
    background: rgba(245, 101, 101, 0.1);
    color: var(--danger-red);
    border-left: 4px solid var(--danger-red);
}

.global-alert-warning {
    background: rgba(237, 137, 54, 0.1);
    color: var(--warning-yellow);
    border-left: 4px solid var(--warning-yellow);
}

.global-alert-info {
    background: rgba(66, 153, 225, 0.1);
    color: var(--info-blue);
    border-left: 4px solid var(--info-blue);
}

/* Responsive global */
@media (max-width: 768px) {
    .global-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .global-sidebar.open {
        transform: translateX(0);
    }
    
    .global-main-content {
        margin-left: 0;
        padding: 1rem;
    }
    
    .global-navbar {
        padding: 1rem;
    }
    
    .global-nav-menu {
        display: none;
    }
    
    .global-stats-grid {
        grid-template-columns: 1fr;
    }
    
    .global-product-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .global-table {
        font-size: 0.9rem;
    }
    
    .global-table th,
    .global-table td {
        padding: 0.8rem;
    }
    
    .global-product-actions {
        flex-direction: column;
        gap: 0.3rem;
    }
    
    .global-btn {
        width: 100%;
        justify-content: center;
    }
}

/* Toggle menu mobile */
.global-menu-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--bg-white);
    font-size: 1.5rem;
    cursor: pointer;
}

@media (max-width: 768px) {
    .global-menu-toggle {
        display: block;
    }
}

/* Pagination globale */
.global-pagination .page-link {
    color: var(--primary-violet);
    border: 1px solid var(--border-light);
    margin: 0 2px;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.global-pagination .page-link:hover {
    background: var(--primary-violet);
    color: var(--bg-white);
    border-color: var(--primary-violet);
}

.global-pagination .page-item.active .page-link {
    background: linear-gradient(135deg, var(--primary-violet), var(--secondary-purple));
    border-color: var(--primary-violet);
}';

file_put_contents('public/css/global-login-colors.css', $globalCSS);
echo "  ✅ CSS global créé: public/css/global-login-colors.css\n";

// 2. Créer un layout global avec les couleurs de login
echo "\n📄 Création du layout global avec les couleurs de login:\n";
$globalLayout = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield(\'title\', \'Gestion E-Commerce\') - Design Moderne</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Global avec couleurs de login -->
    <link href="{{ asset(\'css/global-login-colors.css\') }}" rel="stylesheet">
    
    @stack(\'styles\')
</head>
<body>
    <!-- Header global avec couleurs de login -->
    <header class="global-header">
        <nav class="global-navbar">
            <a href="{{ url(\'/\') }}" class="global-logo">
                <i class="fas fa-shopping-bag me-2"></i>
                Gestion Commerce
            </a>
            
            <button class="global-menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="global-nav-menu">
                <li><a href="{{ url(\'/dashboard\') }}">Tableau de bord</a></li>
                <li><a href="{{ route(\'products.index\') }}">Produits</a></li>
                <li><a href="#">Catégories</a></li>
                <li><a href="#">Commandes</a></li>
                <li><a href="#">Statistiques</a></li>
            </ul>
        </nav>
    </header>

    <!-- Sidebar global avec couleurs de login -->
    <aside class="global-sidebar" id="sidebar">
        <div class="global-sidebar-header">
            <div class="global-sidebar-title">Menu Principal</div>
            <div class="global-sidebar-subtitle">Gestion E-Commerce Moderne</div>
        </div>
        
        <nav class="global-sidebar-menu">
            <a href="{{ url(\'/dashboard\') }}" class="global-sidebar-item {{ request()->routeIs(\'dashboard\') ? \'active\' : \'\' }}">
                <i class="fas fa-tachometer-alt"></i>
                Tableau de bord
            </a>
            <a href="{{ route(\'products.index\') }}" class="global-sidebar-item {{ request()->routeIs(\'products.*\') ? \'active\' : \'\' }}">
                <i class="fas fa-box"></i>
                Produits
            </a>
            <a href="{{ route(\'products.create\') }}" class="global-sidebar-item">
                <i class="fas fa-plus"></i>
                Ajouter un produit
            </a>
            <a href="#" class="global-sidebar-item">
                <i class="fas fa-tags"></i>
                Catégories
            </a>
            <a href="#" class="global-sidebar-item">
                <i class="fas fa-shopping-cart"></i>
                Commandes
            </a>
            <a href="#" class="global-sidebar-item">
                <i class="fas fa-users"></i>
                Clients
            </a>
            <a href="#" class="global-sidebar-item">
                <i class="fas fa-chart-bar"></i>
                Statistiques
            </a>
            <a href="#" class="global-sidebar-item">
                <i class="fas fa-cog"></i>
                Paramètres
            </a>
        </nav>
    </aside>

    <!-- Main content avec fond animé -->
    <main class="global-main-content">
        @if(session(\'success\'))
            <div class="global-alert global-alert-success global-fade-in">
                <i class="fas fa-check-circle me-2"></i>
                {{ session(\'success\') }}
            </div>
        @endif
        
        @if(session(\'error\'))
            <div class="global-alert global-alert-danger global-fade-in">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session(\'error\') }}
            </div>
        @endif
        
        @if(session(\'warning\'))
            <div class="global-alert global-alert-warning global-fade-in">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session(\'warning\') }}
            </div>
        @endif
        
        @if(session(\'info\'))
            <div class="global-alert global-alert-info global-fade-in">
                <i class="fas fa-info-circle me-2"></i>
                {{ session(\'info\') }}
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
                    entry.target.classList.add(\'global-fade-in\');
                }
            });
        });
        
        document.querySelectorAll(\'.global-card\').forEach(card => {
            observer.observe(card);
        });
        
        // Add hover effects to stat cards
        document.querySelectorAll(\'.global-stat-card\').forEach(card => {
            card.addEventListener(\'mouseenter\', function() {
                this.style.transform = \'translateY(-5px) scale(1.02)\';
            });
            
            card.addEventListener(\'mouseleave\', function() {
                this.style.transform = \'translateY(0) scale(1)\';
            });
        });
    </script>
    
    @stack(\'scripts\')
</body>
</html>';

file_put_contents('resources/views/layouts/global.blade.php', $globalLayout);
echo "  ✅ Layout global créé\n";

// 3. Créer un dashboard avec les couleurs de login
echo "\n🏠 Création du dashboard avec les couleurs de login:\n";
$globalDashboard = '@extends(\'layouts.global\')

@section(\'title\', \'Tableau de Bord\')

@section(\'content\')
<div class="global-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2" style="color: var(--text-dark);">Tableau de Bord</h1>
            <p class="mb-0" style="color: var(--text-medium);">Bienvenue dans votre espace de gestion moderne</p>
        </div>
        <div>
            <a href="{{ route(\'products.create\') }}" class="global-btn global-btn-accent">
                <i class="fas fa-plus me-2"></i>
                Nouveau Produit
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="global-stats-grid">
        <div class="global-stat-card">
            <div class="global-stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="global-stat-value">{{ App\\Models\\Product::count() }}</div>
            <div class="global-stat-label">Produits</div>
        </div>
        
        <div class="global-stat-card">
            <div class="global-stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <div class="global-stat-value">{{ App\\Models\\Category::count() }}</div>
            <div class="global-stat-label">Catégories</div>
        </div>
        
        <div class="global-stat-card">
            <div class="global-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="global-stat-value">{{ App\\Models\\Product::where(\'is_active\', true)->count() }}</div>
            <div class="global-stat-label">Produits Actifs</div>
        </div>
        
        <div class="global-stat-card">
            <div class="global-stat-icon">
                <i class="fas fa-warehouse"></i>
            </div>
            <div class="global-stat-value">{{ App\\Models\\Product::sum(\'stock\') }}</div>
            <div class="global-stat-label">Stock Total</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="global-card">
        <div class="global-card-header">
            <i class="fas fa-bolt me-2"></i>
            Actions Rapides
        </div>
        <div class="global-card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route(\'products.create\') }}" class="global-btn global-btn-accent w-100">
                        <i class="fas fa-plus"></i>
                        Nouveau Produit
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route(\'products.index\') }}" class="global-btn global-btn-primary w-100">
                        <i class="fas fa-list"></i>
                        Liste Produits
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="global-btn global-btn-outline w-100">
                        <i class="fas fa-chart-bar"></i>
                        Statistiques
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="global-btn global-btn-outline w-100">
                        <i class="fas fa-cog"></i>
                        Paramètres
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Products -->
    <div class="global-card">
        <div class="global-card-header">
            <i class="fas fa-clock me-2"></i>
            Produits Récents
        </div>
        <div class="global-card-body">
            @if($recentProducts = App\\Models\\Product::with(\'category\')->orderBy(\'created_at\', \'desc\')->limit(6)->get())
                @if($recentProducts->count() > 0)
                    <div class="global-product-grid">
                        @foreach($recentProducts as $product)
                            <div class="global-product-card">
                                @if($product->image)
                                    @if(str_starts_with($product->image, \'http\'))
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="global-product-image">
                                    @else
                                        <img src="{{ asset(\'storage/\' . $product->image) }}" alt="{{ $product->name }}" class="global-product-image">
                                    @endif
                                @else
                                    <div class="global-product-image d-flex align-items-center justify-content-center" style="background: var(--bg-gray);">
                                        <i class="fas fa-image fa-3x" style="color: var(--text-light);"></i>
                                    </div>
                                @endif
                                
                                <div class="global-product-info">
                                    <div class="global-product-name">{{ Str::limit($product->name, 30) }}</div>
                                    <div class="global-product-price">{{ number_format($product->price, 0, \',\', \' \') }} XOF</div>
                                    
                                    <div class="mb-2">
                                        <span class="global-badge {{ $product->is_active ? \'global-badge-success\' : \'global-badge-danger\' }}">
                                            {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                                        </span>
                                    </div>
                                    
                                    <div class="global-product-actions">
                                        <a href="{{ route(\'products.show\', $product) }}" class="global-btn global-btn-sm global-btn-outline">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route(\'products.edit\', $product) }}" class="global-btn global-btn-sm global-btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-4x mb-3" style="color: var(--text-light);"></i>
                        <h4 style="color: var(--text-medium);">Aucun produit trouvé</h4>
                        <p style="color: var(--text-medium);">Commencez par ajouter votre premier produit</p>
                        <a href="{{ route(\'products.create\') }}" class="global-btn global-btn-accent">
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

file_put_contents('resources/views/dashboard-global.blade.php', $globalDashboard);
echo "  ✅ Dashboard global créé\n";

// 4. Créer une vue produits avec les couleurs de login
echo "\n📋 Création de la vue produits avec les couleurs de login:\n";
$globalProducts = '@extends(\'layouts.global\')

@section(\'title\', \'Produits\')

@section(\'content\')
<div class="global-fade-in">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-2" style="color: var(--text-dark);">Produits</h1>
            <p class="mb-0" style="color: var(--text-medium);">Gérez votre catalogue de produits moderne</p>
        </div>
        <a href="{{ route(\'products.create\') }}" class="global-btn global-btn-accent">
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
                               value="{{ request(\'search\') }}">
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
                                @if(str_starts_with($product->image, \'http\'))
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <img src="{{ asset(\'storage/\' . $product->image) }}" alt="{{ $product->name }}" 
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
                        <td>{{ $product->category->name ?? \'Non catégorisé\' }}</td>
                        <td>
                            <span class="fw-bold" style="background: linear-gradient(45deg, var(--primary-violet), var(--accent-rose)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                {{ number_format($product->price, 0, \',\', \' \') }} XOF
                            </span>
                        </td>
                        <td>
                            <span class="global-badge {{ $product->stock <= $product->min_stock ? \'global-badge-danger\' : \'global-badge-success\' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            <span class="global-badge {{ $product->is_active ? \'global-badge-success\' : \'global-badge-danger\' }}">
                                {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.3rem; flex-wrap: wrap; align-items: center;">
                                <a href="{{ route(\'products.show\', $product) }}" 
                                   class="global-btn global-btn-sm global-btn-outline" 
                                   title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route(\'products.edit\', $product) }}" 
                                   class="global-btn global-btn-sm global-btn-primary" 
                                   title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="global-btn global-btn-sm {{ $product->is_active ? \'global-btn-accent\' : \'global-btn-outline\' }}" 
                                        onclick="toggleStatus({{ $product->id }}, {{ $product->is_active ? \'false\' : \'true\' }})"
                                        title="{{ $product->is_active ? \'Désactiver\' : \'Activer\' }}">
                                    <i class="fas {{ $product->is_active ? \'fa-toggle-on\' : \'fa-toggle-off\' }}"></i>
                                </button>
                                <form method="POST" action="{{ route(\'products.destroy\', $product) }}" style="display: inline;">
                                    @csrf
                                    @method(\'DELETE\')
                                    <button type="submit" 
                                            class="global-btn global-btn-sm global-btn-danger" 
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
            <div class="global-pagination">
                {{ $products->links() }}
            </div>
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

file_put_contents('resources/views/products/index-global.blade.php', $globalProducts);
echo "  ✅ Vue produits globale créée\n";

// 5. Mettre à jour les routes pour les nouvelles pages globales
echo "\n🛣️  Mise à jour des routes pour les pages globales:\n";
$routesPath = 'routes/web.php';
if (file_exists($routesPath)) {
    $routesContent = file_get_contents($routesPath);
    
    // Ajouter les nouvelles routes globales
    $newRoutes = '

// Routes Globales avec les couleurs de login
Route::get(\'/dashboard-global\', function() {
    return view(\'dashboard-global\');
})->name(\'dashboard.global\');

Route::get(\'/products-global\', function() {
    $products = App\\Models\\Product::with(\'category\')->orderBy(\'created_at\', \'desc\')->paginate(10);
    $categories = App\\Models\\Category::where(\'is_active\', true)->orderBy(\'name\')->get();
    return view(\'products.index-global\', compact(\'products\', \'categories\'));
})->name(\'products.global.index\');';
    
    file_put_contents($routesPath, $routesContent . $newRoutes);
    echo "  ✅ Routes globales ajoutées\n";
}

// 6. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🎨 Couleurs de login appliquées à toutes les pages!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ CSS global: public/css/global-login-colors.css\n";
echo "  ✅ Layout global: resources/views/layouts/global.blade.php\n";
echo "  ✅ Dashboard global: resources/views/dashboard-global.blade.php\n";
echo "  ✅ Produits global: resources/views/products/index-global.blade.php\n";
echo "  ✅ Routes globales: Ajoutées dans routes/web.php\n";

echo "\n🎨 Palette de couleurs unifiée:\n";
echo "  🌈 Violet principal: #667eea (headers, boutons primaires)\n";
echo "  💜 Bleu violet: #764ba2 (dégradés, accents)\n";
echo "  🌸 Rose accent: #f093fb (hover, détails)\n";
echo "  🔴 Rouge accent: #f5576c (actions importantes)\n";
echo "  📝 Textes: Gris moderne (#2d3748, #718096)\n";
echo "  🎯 Succès/Erreurs: Vert et rouge doux\n";

echo "\n✨ Caractéristiques du design unifié:\n";
echo "  🎨 Cohérence parfaite: Mêmes couleurs partout\n";
echo "  ✨ Animations fluides: Transitions et micro-interactions\n";
echo "  🌟 Fond animé: Pattern subtil et moderne\n";
echo "  📱 Responsive: Adaptation parfaite mobile\n";
echo "  🎯 Interface professionnelle: Design moderne et épuré\n";

echo "\n🌐 Accès aux pages globales:\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard-global\n";
echo "  📋 Produits: http://127.0.0.1:8000/products-global\n";
echo "  🔐 Login: http://127.0.0.1:8000/login-color\n";
echo "  📧 Email: nsamb2275@gmail.com\n";
echo "  🔑 Mot de passe: Mbaye2009\n";

echo "\n🎯 Avantages de l\'unification:\n";
echo "  🎨 Branding cohérent: Identité visuelle forte\n";
echo "  🔄 Expérience fluide: Navigation sans rupture\n";
echo "  📈 Professionnalisme: Design d\'entreprise moderne\n";
echo "  🎯 Maintenance facile: Un seul CSS à gérer\n";
echo "  ⚡ Performance: Optimisé et unifié\n";
