<?php

echo "🔨 Forcer l\'application du design bleu sur toutes les pages\n\n";

// 1. Vérifier si les fichiers existent et forcer leur mise à jour
echo "📄 Vérification et forçage des fichiers de design:\n";

// Vérifier et mettre à jour le layout principal
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $currentLayout = file_get_contents($layoutPath);
    
    // Vérifier si le layout utilise déjà le CSS bleu
    if (strpos($currentLayout, 'global-blue-colors.css') === false) {
        echo "  ⚠️  Le layout n\'utilise pas le CSS bleu, mise à jour forcée...\n";
        
        $forcedLayout = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield(\'title\', \'Gestion E-Commerce\') - Design Moderne</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Global avec couleurs bleues -->
    <link href="{{ asset(\'css/global-blue-colors.css\') }}" rel="stylesheet">
    
    @stack(\'styles\')
</head>
<body>
    <!-- Header global avec bleu foncé -->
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
                
                <!-- Déconnexion visible directement -->
                @auth
                    <li>
                        <a href="{{ route(\'logout\') }}" 
                           onclick="event.preventDefault(); document.getElementById(\'logout-form\').submit();" 
                           class="logout-btn"
                           title="Se déconnecter">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="logout-text">Déconnexion</span>
                        </a>
                    </li>
                @endauth
            </ul>
        </nav>
    </header>

    <!-- Sidebar global avec bleu foncé -->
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
            
            @auth
                <a href="{{ route(\'logout\') }}" 
                   onclick="event.preventDefault(); document.getElementById(\'logout-form\').submit();" 
                   class="global-sidebar-item logout-sidebar-btn" 
                   style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border-left-color: #ef4444; margin-top: 2rem; font-weight: 700;">
                    <i class="fas fa-sign-out-alt"></i>
                    Se déconnecter
                </a>
            @endauth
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

    <!-- Logout form -->
    @auth
        <form id="logout-form" action="{{ route(\'logout\') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth

    <!-- Scripts -->
    <script>
        // Toggle sidebar mobile
        document.getElementById(\'menuToggle\').addEventListener(\'click\', function() {
            document.getElementById(\'sidebar\').classList.toggle(\'open\');
        });
        
        // Toggle menu mobile
        document.getElementById(\'menuToggle\').addEventListener(\'click\', function() {
            const navMenu = document.querySelector(\'.global-nav-menu\');
            navMenu.classList.toggle(\'show\');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener(\'click\', function(e) {
            const sidebar = document.getElementById(\'sidebar\');
            const menuToggle = document.getElementById(\'menuToggle\');
            const navMenu = document.querySelector(\'.global-nav-menu\');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !menuToggle.contains(e.target) &&
                !navMenu.contains(e.target)) {
                sidebar.classList.remove(\'open\');
                navMenu.classList.remove(\'show\');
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
        
        file_put_contents($layoutPath, $forcedLayout);
        echo "  ✅ Layout forcé avec le design bleu\n";
    } else {
        echo "  ✅ Layout utilise déjà le CSS bleu\n";
    }
} else {
    echo "  ❌ Layout principal non trouvé\n";
}

// Vérifier et forcer le CSS bleu
$cssPath = 'public/css/global-blue-colors.css';
if (file_exists($cssPath)) {
    echo "  ✅ CSS bleu trouvé\n";
} else {
    echo "  ❌ CSS bleu non trouvé, recréation...\n";
    
    // Recréer le CSS bleu si manquant
    $blueCSS = '/* Design global avec bleu foncé au lieu de violet */
:root {
    --primary-blue: #1e3a8a;          /* Bleu foncé principal */
    --secondary-blue: #1e40af;        /* Bleu moyen */
    --accent-blue: #3b82f6;           /* Bleu clair accent */
    --accent-cyan: #06b6d4;           /* Cyan accent */
    --text-dark: #1f2937;            /* Gris foncé moderne */
    --text-medium: #6b7280;          /* Gris moyen */
    --text-light: #9ca3af;           /* Gris clair */
    --bg-white: #ffffff;             /* Blanc pur */
    --bg-light: #f8fafc;             /* Fond très clair */
    --bg-gray: #e5e7eb;              /* Gris très clair */
    --border-light: #e5e7eb;         /* Bordure très claire */
    --success-green: #10b981;        /* Vert moderne */
    --danger-red: #ef4444;           /* Rouge moderne */
    --warning-yellow: #f59e0b;       /* Orange moderne */
    --info-blue: #0ea5e9;            /* Bleu info */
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

/* Header global avec bleu foncé */
.global-header {
    background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
    box-shadow: 0 2px 15px rgba(30, 58, 138, 0.2);
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 3px solid var(--accent-blue);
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
    background: linear-gradient(45deg, var(--accent-blue), var(--accent-cyan));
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
    background: linear-gradient(90deg, var(--accent-blue), var(--accent-cyan));
    transition: width 0.3s ease;
}

.global-nav-menu a:hover::after {
    width: 100%;
}

.global-nav-menu a:hover {
    color: var(--accent-blue);
}

/* Sidebar global avec bleu foncé */
.global-sidebar {
    background: var(--bg-white);
    width: 280px;
    min-height: calc(100vh - 80px);
    box-shadow: 2px 0 20px rgba(30, 58, 138, 0.1);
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
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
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
    border-left-color: var(--primary-blue);
    color: var(--primary-blue);
    padding-left: 2rem;
}

.global-sidebar-item.active {
    background: rgba(30, 58, 138, 0.1);
    border-left-color: var(--primary-blue);
    color: var(--primary-blue);
}

.global-sidebar-item i {
    margin-right: 0.75rem;
    width: 20px;
    text-align: center;
    transition: color 0.3s ease;
}

.global-sidebar-item:hover i {
    color: var(--accent-blue);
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
    background: url("data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%231e3a8a\' fill-opacity=\'0.02\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2v-4h4v-2h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2h-4zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    animation: backgroundFloat 30s linear infinite;
    pointer-events: none;
    z-index: -1;
}

@keyframes backgroundFloat {
    0% { transform: translate(0, 0); }
    100% { transform: translate(60px, 60px); }
}

/* Cards globales avec bleu foncé */
.global-card {
    background: var(--bg-white);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(30, 58, 138, 0.08);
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
    background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
}

.global-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(30, 58, 138, 0.15);
}

.global-card-header {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: var(--bg-white);
    padding: 1.5rem 2rem;
    font-weight: 600;
    font-size: 1.1rem;
    border-bottom: 3px solid var(--accent-blue);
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
    box-shadow: 0 4px 20px rgba(30, 58, 138, 0.08);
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
    background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
}

.global-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(30, 58, 138, 0.15);
}

.global-stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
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
    background: linear-gradient(135deg, var(--accent-blue), var(--accent-cyan));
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
    box-shadow: 0 4px 20px rgba(30, 58, 138, 0.08);
    border: 1px solid var(--border-light);
    overflow: hidden;
}

.global-table {
    width: 100%;
    border-collapse: collapse;
}

.global-table thead {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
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

/* Boutons globaux avec bleu foncé */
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
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: var(--bg-white);
}

.global-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(30, 58, 138, 0.3);
}

.global-btn-accent {
    background: linear-gradient(135deg, var(--accent-blue), var(--accent-cyan));
    color: var(--bg-white);
}

.global-btn-accent:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
}

.global-btn-outline {
    background: transparent;
    color: var(--primary-blue);
    border: 2px solid var(--primary-blue);
}

.global-btn-outline:hover {
    background: var(--primary-blue);
    color: var(--bg-white);
    transform: translateY(-2px);
}

.global-btn-success {
    background: var(--success-green);
    color: var(--bg-white);
}

.global-btn-success:hover {
    background: #059669;
    transform: translateY(-2px);
}

.global-btn-danger {
    background: var(--danger-red);
    color: var(--bg-white);
}

.global-btn-danger:hover {
    background: #dc2626;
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
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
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
    background: rgba(16, 185, 129, 0.1);
    color: var(--success-green);
}

.global-badge-danger {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger-red);
}

.global-badge-warning {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning-yellow);
}

.global-badge-info {
    background: rgba(14, 165, 233, 0.1);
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
    box-shadow: 0 4px 20px rgba(30, 58, 138, 0.08);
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
    background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
}

.global-product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(30, 58, 138, 0.15);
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
    background: linear-gradient(45deg, var(--primary-blue), var(--accent-blue));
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
    background: rgba(16, 185, 129, 0.1);
    color: var(--success-green);
    border-left: 4px solid var(--success-green);
}

.global-alert-danger {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger-red);
    border-left: 4px solid var(--danger-red);
}

.global-alert-warning {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning-yellow);
    border-left: 4px solid var(--warning-yellow);
}

.global-alert-info {
    background: rgba(14, 165, 233, 0.1);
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
    color: var(--primary-blue);
    border: 1px solid var(--border-light);
    margin: 0 2px;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.global-pagination .page-link:hover {
    background: var(--primary-blue);
    color: var(--bg-white);
    border-color: var(--primary-blue);
}

.global-pagination .page-item.active .page-link {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    border-color: var(--primary-blue);
}

/* Styles pour le bouton de déconnexion visible */
.logout-btn {
    color: #ef4444 !important;
    background: rgba(239, 68, 68, 0.1) !important;
    border: 2px solid #ef4444 !important;
    padding: 0.5rem 1rem !important;
    border-radius: 6px !important;
    transition: all 0.3s ease !important;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    text-decoration: none;
}

.logout-btn:hover {
    background: #ef4444 !important;
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.logout-text {
    display: inline-block;
}

/* Responsive pour le bouton de déconnexion */
@media (max-width: 768px) {
    .logout-text {
        display: none;
    }
    
    .logout-btn {
        padding: 0.5rem !important;
        justify-content: center;
    }
    
    .global-nav-menu {
        flex-direction: column;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        display: none;
        padding: 1rem 0;
    }
    
    .global-nav-menu.show {
        display: flex;
    }
    
    .global-nav-menu li {
        width: 100%;
    }
    
    .global-nav-menu li a {
        padding: 0.75rem 1.5rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .logout-btn {
        margin: 0.5rem 1rem;
        width: calc(100% - 2rem);
        justify-content: center;
        border-radius: 8px;
    }
}

/* Styles pour le bouton de déconnexion dans le sidebar */
.logout-sidebar-btn {
    background: linear-gradient(135deg, #ef4444, #dc2626) !important;
    color: white !important;
    border-left-color: #ef4444 !important;
    margin-top: 2rem !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2) !important;
    transition: all 0.3s ease !important;
}

.logout-sidebar-btn:hover {
    background: linear-gradient(135deg, #dc2626, #b91c1c) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3) !important;
}

.logout-sidebar-btn i {
    color: white !important;
}';
    
    file_put_contents($cssPath, $blueCSS);
    echo "  ✅ CSS bleu recréé\n";
}

// Vérifier et forcer les vues produits
$viewsToCheck = [
    'resources/views/products/create.blade.php',
    'resources/views/products/edit.blade.php',
    'resources/views/products/show.blade.php',
    'resources/views/products/index.blade.php',
    'resources/views/dashboard.blade.php'
];

foreach ($viewsToCheck as $view) {
    if (file_exists($view)) {
        $content = file_get_contents($view);
        
        // Vérifier si la vue utilise déjà le layout avec design bleu
        if (strpos($content, 'layouts.app') === false) {
            echo "  ⚠️  Vue " . basename($view) . " n\'utilise pas le bon layout, forçage...\n";
            
            // Forcer l\'utilisation du layout principal
            $updatedContent = str_replace("@extends('layouts.shein')", "@extends('layouts.app')", $content);
            $updatedContent = str_replace("@extends('layouts.global')", "@extends('layouts.app')", $updatedContent);
            $updatedContent = str_replace("@extends('layouts.shein-simple')", "@extends('layouts.app')", $updatedContent);
            
            file_put_contents($view, $updatedContent);
            echo "  ✅ Vue " . basename($view) . " forcée avec le layout bleu\n";
        } else {
            echo "  ✅ Vue " . basename($view) . " utilise déjà le bon layout\n";
        }
    } else {
        echo "  ❌ Vue " . basename($view) . " non trouvée\n";
    }
}

// Vérifier et forcer la vue login
$loginView = 'resources/views/auth/login.blade.php';
if (file_exists($loginView)) {
    $loginContent = file_get_contents($loginView);
    
    // Vérifier si le login utilise déjà le design bleu
    if (strpos($loginContent, 'login-blue-colors.css') === false) {
        echo "  ⚠️  Login n\'utilise pas le CSS bleu, forçage...\n";
        
        $forcedLogin = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Commerce</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS avec bleu foncé -->
    <link href="{{ asset(\'css/login-blue-colors.css\') }}" rel="stylesheet">
    
    <style>
        /* Page de login avec bleu foncé */
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); /* Bleu foncé -> Bleu moyen */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Animation de fond subtile */
        .login-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M0 40L40 0H20L0 20M40 40V20L20 40\'/%3E%3C/g%3E%3C/svg%3E") repeat;
            animation: backgroundFloat 25s linear infinite;
        }

        @keyframes backgroundFloat {
            0% { transform: translate(0, 0); }
            100% { transform: translate(40px, 40px); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 420px;
            width: 100%;
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
            position: relative;
            z-index: 10;
            border: 1px solid rgba(255,255,255,0.2);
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

        .login-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); /* Même dégradé que le fond */
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
            position: relative;
        }

        .login-header::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6 0%, #06b6d4 100%); /* Bleu clair -> Cyan */
            border-radius: 2px;
        }

        .login-logo {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #3b82f6, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-body {
            padding: 2.5rem 2rem;
        }

        .login-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1f2937; /* Gris foncé moderne */
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .login-subtitle {
            color: #6b7280; /* Gris moyen */
            margin-bottom: 2rem;
            text-align: center;
            font-size: 0.95rem;
        }

        /* Formulaire avec couleurs bleues */
        .login-form .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .login-form .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #4b5563; /* Gris */
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .login-form .form-label i {
            color: #1e3a8a; /* Bleu foncé principal */
            font-size: 0.9rem;
        }

        .login-form .form-control {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.5rem;
            border: 2px solid #e5e7eb; /* Gris très clair */
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8fafc; /* Gris très très clair */
        }

        .login-form .form-control:focus {
            outline: none;
            border-color: #1e3a8a; /* Bleu foncé principal */
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
            background: white;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 2.7rem;
            color: #9ca3af; /* Gris clair */
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .login-form .form-control:focus + .input-icon {
            color: #1e3a8a; /* Bleu foncé principal */
        }

        /* Options de connexion */
        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #4b5563;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border: 2px solid #e5e7eb;
            cursor: pointer;
            accent-color: #1e3a8a; /* Bleu foncé principal */
        }

        .forgot-password {
            color: #1e3a8a; /* Bleu foncé principal */
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .forgot-password:hover {
            color: #3b82f6; /* Bleu clair */
            text-decoration: underline;
        }

        /* Bouton de connexion avec bleu */
        .login-btn {
            width: 100%;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); /* Bleu foncé -> Bleu moyen */
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 1rem;
        }

        .login-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 58, 138, 0.3);
        }

        .login-btn:hover::before {
            left: 100%;
        }

        .login-btn:active {
            transform: translateY(0);
        }

        /* Footer */
        .login-footer {
            padding: 1.5rem 2rem;
            text-align: center;
            background: #f8fafc; /* Gris très très clair */
            border-top: 1px solid #e5e7eb;
        }

        .login-footer p {
            margin: 0;
            color: #6b7280; /* Gris moyen */
            font-size: 0.85rem;
        }

        .login-footer a {
            color: #1e3a8a; /* Bleu foncé principal */
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #3b82f6; /* Bleu clair */
            text-decoration: underline;
        }

        /* Alertes avec couleurs bleues */
        .login-alert {
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: none;
            font-weight: 500;
            font-size: 0.85rem;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .login-alert-danger {
            background: rgba(239, 68, 68, 0.1); /* Rouge clair */
            color: #dc2626; /* Rouge foncé */
            border-left: 4px solid #ef4444; /* Rouge */
        }

        .login-alert-success {
            background: rgba(16, 185, 129, 0.1); /* Vert clair */
            color: #059669; /* Vert foncé */
            border-left: 4px solid #10b981; /* Vert */
        }

        /* Validation des champs */
        .form-control.is-invalid {
            border-color: #ef4444; /* Rouge */
            background: #fef2f2; /* Rouge très clair */
        }

        .form-control.is-valid {
            border-color: #10b981; /* Vert */
            background: #f0fdf4; /* Vert très clair */
        }

        .invalid-feedback {
            color: #dc2626; /* Rouge foncé */
            font-size: 0.8rem;
            margin-top: 0.5rem;
            display: block;
        }

        .valid-feedback {
            color: #059669; /* Vert foncé */
            font-size: 0.8rem;
            margin-top: 0.5rem;
            display: block;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                margin: 1rem;
                max-width: 100%;
            }
            
            .login-header {
                padding: 2rem 1.5rem;
            }
            
            .login-body {
                padding: 2rem 1.5rem;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
            
            .login-options {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .login-form .form-control {
                padding: 0.8rem 1rem 0.8rem 2.5rem;
            }
            
            .input-icon {
                top: 2.5rem;
            }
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
                
                @if (session(\'success\'))
                    <div class="login-alert login-alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session(\'success\') }}
                    </div>
                @endif
                
                <h2 class="login-title">Connexion</h2>
                <p class="login-subtitle">Accédez à votre espace de gestion</p>
                
                <form method="POST" action="{{ route(\'login\') }}" class="login-form">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            Adresse Email
                        </label>
                        <input type="email" 
                               name="email" 
                               class="form-control @error(\'email\') ? \'is-invalid\' : \'\'" 
                               placeholder="exemple@email.com" 
                               value="{{ old(\'email\') }}" 
                               required 
                               autocomplete="email">
                        <i class="fas fa-envelope input-icon"></i>
                        @error(\'email\')
                            <div class="invalid-feedback">
                                <i class="fas fa-times-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-lock"></i>
                            Mot de passe
                        </label>
                        <input type="password" 
                               name="password" 
                               class="form-control @error(\'password\') ? \'is-invalid\' : \'\'" 
                               placeholder="••••••••••" 
                               required 
                               autocomplete="current-password">
                        <i class="fas fa-lock input-icon"></i>
                        @error(\'password\')
                            <div class="invalid-feedback">
                                <i class="fas fa-times-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    
                    <div class="login-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" {{ old(\'remember\') ? \'checked\' : \'\' }}>
                            <span>Se souvenir de moi</span>
                        </label>
                        
                        <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                    </div>
                    
                    <button type="submit" class="login-btn">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Se connecter
                    </button>
                </form>
            </div>
            
            <div class="login-footer">
                <p class="mb-0">
                    Pas encore de compte ? 
                    <a href="#">Créer un compte</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>';
        
        file_put_contents($loginView, $forcedLogin);
        echo "  ✅ Login forcé avec le design bleu\n";
    } else {
        echo "  ✅ Login utilise déjà le CSS bleu\n";
    }
} else {
    echo "  ❌ Vue login non trouvée\n";
}

// 4. Nettoyer tous les caches de manière agressive
echo "\n🗑️  Nettoyage agressif des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');
passthru('php artisan config:clear');
passthru('php artisan route:clear');
passthru('php artisan optimize:clear');

echo "\n🔨 Forçage du design bleu terminé!\n";
echo "📋 Actions effectuées:\n";
echo "  ✅ Layout: Forcé avec CSS bleu\n";
echo "  ✅ CSS: Recréé si manquant\n";
echo "  ✅ Vues: Forcées avec le bon layout\n";
echo "  ✅ Login: Forcé avec design bleu\n";
echo "  ✅ Caches: Nettoyés de manière agressive\n";

echo "\n🎯 Instructions pour voir les modifications:\n";
echo "  1. Arrêtez le serveur actuel (Ctrl+C)\n";
echo "  2. Relancez: php artisan serve\n";
echo "  3. Faites Ctrl+F5 dans votre navigateur\n";
echo "  4. Videz le cache du navigateur si nécessaire\n";

echo "\n🌐 Accès pour tester:\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard\n";
echo "  📋 Produits: http://127.0.0.1:8000/products\n";
echo "  📦 Ajouter: http://127.0.0.1:8000/products/create\n";
echo "  🔐 Login: http://127.0.0.1:8000/login\n";

echo "\n💡 Si les modifications ne sont toujours pas visibles:\n";
echo "  - Vérifiez que vous utilisez bien les URLs ci-dessus\n";
echo "  - Essayez en mode navigation privée\n";
echo "  - Redémarrez votre navigateur\n";
echo "  - Vérifiez la console du navigateur pour les erreurs\n";
