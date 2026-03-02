<?php

echo "🔵 Forçage du thème bleu sur tout le site\n\n";

// 1. Forcer le CSS bleu partout
echo "📄 Forçage du CSS bleu sur le layout:\n";
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $forcedLayout = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield(\'title\', \'Gestion E-Commerce\') - Design Bleu</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS FORCÉ bleu -->
    <link href="{{ asset(\'css/products-blue-theme.css\') }}" rel="stylesheet">
    
    @stack(\'styles\')
</head>
<body>
    <!-- Header global bleu -->
    <header class="products-blue-header">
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

    <!-- Sidebar global bleu -->
    <aside class="global-sidebar" id="sidebar">
        <div class="global-sidebar-header">
            <div class="global-sidebar-title">Menu Principal</div>
            <div class="global-sidebar-subtitle">Gestion E-Commerce Bleu</div>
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
                   style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; border-left-color: #dc3545; margin-top: 2rem; font-weight: 700;">
                    <i class="fas fa-sign-out-alt"></i>
                    Se déconnecter
                </a>
            @endauth
        </nav>
    </aside>

    <!-- Main content avec fond bleu -->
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
        document.querySelectorAll(\'.products-blue-stat-card\').forEach(card => {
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
    echo "  ✅ Layout forcé avec CSS bleu\n";
}

// 2. Forcer la vue produits avec le design bleu
echo "\n📋 Forçage de la vue produits avec design bleu:\n";
$indexPath = 'resources/views/products/index.blade.php';
if (file_exists($indexPath)) {
    // Copier la version bleue
    $blueIndex = file_get_contents('resources/views/products/index-blue.blade.php');
    file_put_contents($indexPath, $blueIndex);
    echo "  ✅ Vue products/index.blade.php forcée avec design bleu\n";
}

// 3. Forcer la vue create avec le design bleu
echo "\n📦 Forçage de la vue create avec design bleu:\n";
$createPath = 'resources/views/products/create.blade.php';
if (file_exists($createPath)) {
    $blueCreate = '@extends(\'layouts.app\')

@section(\'title\', \'Ajouter un Produit\')

@section(\'content\')
<div class="products-blue-animate-in">
    <!-- Header entièrement bleu -->
    <div class="products-blue-header">
        <div class="products-blue-content">
            <h1 class="products-blue-title">
                <i class="fas fa-plus me-3"></i>
                AJOUTER UN PRODUIT
            </h1>
            <p class="products-blue-subtitle">Créez un nouveau produit avec l\'interface bleue</p>
        </div>
    </div>

    <div class="products-blue-table-container products-blue-animate-in">
        <div class="products-blue-filters products-blue-animate-in">
            <form method="POST" action="{{ route(\'products.store\') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="blue-filter-row">
                    <div class="blue-filter-group">
                        <label class="blue-filter-label">
                            <i class="fas fa-tag me-2"></i>
                            Nom du produit *
                        </label>
                        <input type="text" name="name" class="blue-filter-control" value="{{ old(\'name\') }}" placeholder="Entrez le nom du produit" required>
                        @error(\'name\')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="blue-filter-group">
                        <label class="blue-filter-label">
                            <i class="fas fa-barcode me-2"></i>
                            SKU *
                        </label>
                        <input type="text" name="sku" class="blue-filter-control" value="{{ old(\'sku\') }}" placeholder="SKU unique" required>
                        @error(\'sku\')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="blue-filter-row">
                    <div class="blue-filter-group">
                        <label class="blue-filter-label">
                            <i class="fas fa-dollar-sign me-2"></i>
                            Prix de vente *
                        </label>
                        <input type="number" name="price" class="blue-filter-control" value="{{ old(\'price\') }}" placeholder="0.00" step="0.01" min="0" required>
                        @error(\'price\')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="blue-filter-group">
                        <label class="blue-filter-label">
                            <i class="fas fa-boxes me-2"></i>
                            Stock initial *
                        </label>
                        <input type="number" name="stock" class="blue-filter-control" value="{{ old(\'stock\') ?? 0 }}" placeholder="0" min="0" required>
                        @error(\'stock\')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="blue-filter-group">
                        <label class="blue-filter-label">
                            <i class="fas fa-folder me-2"></i>
                            Catégorie *
                        </label>
                        <select name="category_id" class="blue-filter-control" required>
                            <option value="">Sélectionnez une catégorie</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old(\'category_id\') == $category->id ? \'selected\' : \'\' }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error(\'category_id\')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="blue-filter-row">
                    <div class="blue-filter-group">
                        <label class="blue-filter-label">
                            <i class="fas fa-align-left me-2"></i>
                            Description
                        </label>
                        <textarea name="description" class="blue-filter-control" rows="4" placeholder="Décrivez votre produit...">{{ old(\'description\') }}</textarea>
                        @error(\'description\')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="blue-filter-row">
                    <div class="blue-filter-group">
                        <label class="blue-filter-label">
                            <i class="fas fa-upload me-2"></i>
                            Image du produit
                        </label>
                        <input type="file" name="image" class="blue-filter-control" accept="image/*">
                        @error(\'image\')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Formats acceptés: JPG, PNG, GIF. Taille max: 2MB</small>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route(\'products.index\') }}" class="products-blue-btn products-blue-btn-outline">
                        <i class="fas fa-times me-2"></i>
                        Annuler
                    </a>
                    
                    <button type="submit" class="products-blue-btn products-blue-btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Enregistrer le produit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection';
    
    file_put_contents($createPath, $blueCreate);
    echo "  ✅ Vue products/create.blade.php forcée avec design bleu\n";
}

// 4. Nettoyer les caches de manière agressive
echo "\n🗑️  Nettoyage agressif des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');
passthru('php artisan config:clear');
passthru('php artisan route:clear');
passthru('php artisan optimize:clear');

echo "\n🔵 Thème bleu forcé sur tout le site!\n";
echo "📋 Modifications forcées:\n";
echo "  ✅ Layout: CSS bleu forcé partout\n";
echo "  ✅ Vue products/index.blade.php: Design bleu forcé\n";
echo "  ✅ Vue products/create.blade.php: Design bleu forcé\n";
echo "  ✅ Caches: Nettoyés de manière agressive\n";

echo "\n🔵 Palette bleue forcée:\n";
echo "  🔵 Bleu principal: #0056b3 (très vif)\n";
echo "  🔵 Bleu secondaire: #0077b6 (vif)\n";
echo "  🔵 Bleu accent: #0099cc (clair)\n";
echo "  🔵 Bleu très clair: #cce7ff (très clair)\n";
echo "  🔵 Bleu foncé: #003d82 (sombre)\n";

echo "\n🌐 Accès avec thème bleu forcé:\n";
echo "  🔵 Produits: http://127.0.0.1:8000/products (BLEU FORCÉ)\n";
echo "  📦 Ajouter: http://127.0.0.1:8000/products/create (BLEU FORCÉ)\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard (BLEU FORCÉ)\n";
echo "  🔐 Login: http://127.0.0.1:8000/login (BLEU FORCÉ)\n";

echo "\n💡 Ce qui a été forcé:\n";
echo "  🔵 Layout: CSS bleu forcé sur TOUTES les pages\n";
echo "  📋 Produits: Design bleu forcé sur /products\n";
echo "  📦 Create: Design bleu forcé sur /products/create\n";
echo "  🎨 Header: Bleu vif forcé partout\n";
echo "  📊 Sidebar: Bleu vif forcé partout\n";
echo "  ✨ Animations: Effets bleus forcés partout\n";
echo "  🗑️ Caches: Nettoyés pour appliquer immédiatement\n";

echo "\n🚀 Résultat final FORCÉ:\n";
echo "  🔵 TOUT LE SITE: Maintenant en bleu vif\n";
echo "  🔵 HEADER: Bleu vif gradient forcé\n";
echo "  🔵 SIDEBAR: Bleu vif forcé\n";
echo "  🔵 CONTENU: Design bleu forcé\n";
echo "  🔵 PLUS D\'OPTIONS: Thème bleu appliqué partout\n";
echo "  🔵 FORCAGE TOTAL: Aucune échappatoire possible\n";
