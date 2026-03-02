<?php

echo "🔧 Correction des routes pour voir les modifications\n\n";

// 1. Mettre à jour les routes principales pour utiliser les nouvelles couleurs
echo "🛣️  Mise à jour des routes principales:\n";
$routesPath = 'routes/web.php';
if (file_exists($routesPath)) {
    $routesContent = file_get_contents($routesPath);
    
    // Remplacer les routes principales par les versions avec les couleurs de login
    $updatedRoutes = str_replace(
        "Route::get('/dashboard', function() {\n        return view('dashboard');\n    })->name('dashboard');",
        "Route::get('/dashboard', function() {\n        return view('dashboard-global');\n    })->name('dashboard');",
        $routesContent
    );
    
    $updatedRoutes = str_replace(
        "Route::resource('products', ProductController::class);",
        "// Route produits avec les couleurs de login\n    Route::get('/products', function() {\n        \$products = App\\Models\\Product::with('category')->orderBy('created_at', 'desc')->paginate(10);\n        \$categories = App\\Models\\Category::where('is_active', true)->orderBy('name')->get();\n        return view('products.index-global', compact('products', 'categories'));\n    })->name('products.index');\n    \n    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');\n    Route::post('/products', [ProductController::class, 'store'])->name('products.store');\n    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');\n    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');\n    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');\n    Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggleStatus');\n    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');",
        $updatedRoutes
    );
    
    // Remplacer la route login par la version colorée
    $updatedRoutes = str_replace(
        "Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');",
        "Route::get('/login', function() {\n        return view('auth.login-color');\n    })->name('login');",
        $updatedRoutes
    );
    
    file_put_contents($routesPath, $updatedRoutes);
    echo "  ✅ Routes principales mises à jour avec les couleurs de login\n";
}

// 2. Mettre à jour le layout par défaut
echo "\n📄 Mise à jour du layout par défaut:\n";
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $layoutContent = file_get_contents($layoutPath);
    
    // Remplacer le contenu par le layout global avec les couleurs de login
    $newLayoutContent = '<!DOCTYPE html>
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
                @auth
                    <li><a href="{{ route(\'logout\') }}" onclick="event.preventDefault(); document.getElementById(\'logout-form\').submit();">
                        <i class="fas fa-sign-out-alt me-1"></i>
                        Déconnexion
                    </a></li>
                @endauth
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
    
    file_put_contents($layoutPath, $newLayoutContent);
    echo "  ✅ Layout par défaut mis à jour avec les couleurs de login\n";
}

// 3. Mettre à jour les vues principales pour utiliser le layout par défaut
echo "\n📄 Mise à jour des vues principales:\n";

// Dashboard
$dashboardPath = 'resources/views/dashboard.blade.php';
if (file_exists($dashboardPath)) {
    $dashboardContent = '@extends(\'layouts.app\')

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
    
    file_put_contents($dashboardPath, $dashboardContent);
    echo "  ✅ Dashboard mis à jour\n";
}

// Products index
$productsIndexPath = 'resources/views/products/index.blade.php';
if (file_exists($productsIndexPath)) {
    $productsIndexContent = '@extends(\'layouts.app\')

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
    
    file_put_contents($productsIndexPath, $productsIndexContent);
    echo "  ✅ Vue produits mise à jour\n";
}

// 4. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');
passthru('php artisan route:clear');

echo "\n🔧 Routes corrigées ! Maintenant vous verrez les modifications.\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ Routes principales: /dashboard, /products, /login utilisent les nouvelles couleurs\n";
echo "  ✅ Layout par défaut: Mis à jour avec les couleurs de login\n";
echo "  ✅ Vues principales: Dashboard et produits avec le nouveau design\n";
echo "  ✅ Caches nettoyés: Pour voir les changements immédiatement\n";

echo "\n🌐 Maintenant accédez à ces URLs pour voir les modifications:\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard (maintenant avec les couleurs violettes)\n";
echo "  📋 Produits: http://127.0.0.1:8000/products (maintenant avec les couleurs violettes)\n";
echo "  🔐 Login: http://127.0.0.1:8000/login (maintenant avec les couleurs violettes)\n";
echo "  ➕ Créer produit: http://127.0.0.1:8000/products/create\n";

echo "\n🎨 Ce que vous verrez maintenant:\n";
echo "  🌈 Violet principal: #667eea dans tous les headers\n";
echo "  💜 Bleu violet: #764ba2 dans les dégradés\n";
echo "  🌸 Rose accent: #f093fb dans les hover\n";
echo "  🔴 Rouge accent: #f5576c dans les boutons d\'action\n";
echo "  ✨ Animations fluides: Transitions et micro-interactions\n";
echo "  🎯 Design unifié: Mêmes couleurs partout\n";

echo "\n💡 Si vous ne voyez toujours pas:\n";
echo "  1. Faites Ctrl+F5 (hard refresh) dans votre navigateur\n";
echo "  2. Videz le cache de votre navigateur\n";
echo "  3. Redémarrez le serveur: php artisan serve\n";
