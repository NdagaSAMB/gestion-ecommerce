<?php

echo "🎨 Amélioration du design avec deux couleurs principales\n\n";

// 1. Créer un fichier CSS personnalisé avec deux couleurs
echo "📄 Création du CSS personnalisé:\n";
$customCSS = '/* Design moderne avec deux couleurs principales */
:root {
    --primary-color: #2c3e50;      /* Bleu marine foncé */
    --secondary-color: #3498db;    /* Bleu clair */
    --primary-dark: #1a252f;       /* Version plus foncée */
    --secondary-light: #5dade2;     /* Version plus claire */
    --text-light: #ecf0f1;         /* Texte clair */
    --text-dark: #2c3e50;          /* Texte foncé */
    --bg-light: #ffffff;            /* Fond blanc */
    --bg-gray: #f8f9fa;           /* Fond gris très clair */
}

/* Styles globaux */
body {
    font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, var(--bg-gray) 0%, var(--bg-light) 100%);
    color: var(--text-dark);
    min-height: 100vh;
}

/* Header */
.navbar {
    background: var(--primary-color) !important;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-bottom: 3px solid var(--secondary-color);
}

.navbar-brand {
    color: var(--text-light) !important;
    font-weight: 600;
    font-size: 1.5rem;
}

.navbar-nav .nav-link {
    color: var(--text-light) !important;
    transition: all 0.3s ease;
    border-radius: 5px;
    margin: 0 5px;
}

.navbar-nav .nav-link:hover {
    background: var(--secondary-color);
    color: var(--text-light) !important;
    transform: translateY(-2px);
}

/* Sidebar */
.sidebar {
    background: var(--primary-color);
    min-height: calc(100vh - 70px);
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar .nav-link {
    color: var(--text-light);
    padding: 15px 20px;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    background: var(--secondary-color);
    border-left-color: var(--text-light);
    color: var(--text-light);
}

/* Cartes */
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.card-header {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--text-light);
    border: none;
    font-weight: 600;
    padding: 20px;
}

/* Boutons */
.btn-primary {
    background: var(--primary-color);
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.btn-secondary {
    background: var(--secondary-color);
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    color: var(--text-light);
    transition: all 0.3s ease;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.btn-secondary:hover {
    background: var(--secondary-light);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    color: var(--text-light);
}

.btn-success {
    background: #27ae60;
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-success:hover {
    background: #229954;
    transform: translateY(-2px);
}

.btn-warning {
    background: #f39c12;
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    color: var(--text-light);
    transition: all 0.3s ease;
}

.btn-warning:hover {
    background: #e67e22;
    transform: translateY(-2px);
    color: var(--text-light);
}

.btn-danger {
    background: #e74c3c;
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    color: var(--text-light);
    transition: all 0.3s ease;
}

.btn-danger:hover {
    background: #c0392b;
    transform: translateY(-2px);
    color: var(--text-light);
}

.btn-info {
    background: var(--secondary-color);
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 500;
    color: var(--text-light);
    transition: all 0.3s ease;
}

.btn-info:hover {
    background: var(--secondary-light);
    transform: translateY(-2px);
    color: var(--text-light);
}

/* Boutons petits */
.btn-sm {
    padding: 6px 12px;
    font-size: 0.875rem;
    border-radius: 6px;
}

/* Formulaires */
.form-control {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 15px;
    transition: all 0.3s ease;
    background: var(--bg-light);
}

.form-control:focus {
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    background: var(--bg-light);
}

.form-label {
    color: var(--text-dark);
    font-weight: 600;
    margin-bottom: 8px;
}

/* Tables */
.table {
    background: var(--bg-light);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.table thead th {
    background: var(--primary-color);
    color: var(--text-light);
    border: none;
    padding: 15px;
    font-weight: 600;
}

.table tbody td {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.table tbody tr:hover {
    background: var(--bg-gray);
}

/* Badges */
.badge {
    border-radius: 20px;
    padding: 6px 12px;
    font-weight: 500;
}

.badge.bg-success {
    background: #27ae60 !important;
}

.badge.bg-danger {
    background: #e74c3c !important;
}

.badge.bg-secondary {
    background: #95a5a6 !important;
}

/* Alertes */
.alert {
    border: none;
    border-radius: 10px;
    padding: 15px 20px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-left: 4px solid #27ae60;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border-left: 4px solid #e74c3c;
}

.alert-warning {
    background: #fff3cd;
    color: #856404;
    border-left: 4px solid #f39c12;
}

/* Pagination */
.pagination .page-link {
    color: var(--primary-color);
    border: 1px solid #dee2e6;
    margin: 0 2px;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.pagination .page-link:hover {
    background: var(--secondary-color);
    color: var(--text-light);
    border-color: var(--secondary-color);
}

.pagination .page-item.active .page-link {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

/* Footer */
footer {
    background: var(--primary-color);
    color: var(--text-light);
    padding: 30px 0;
    margin-top: 50px;
    border-top: 3px solid var(--secondary-color);
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-in {
    animation: fadeIn 0.5s ease-out;
}

/* Responsive */
@media (max-width: 768px) {
    .card {
        margin-bottom: 20px;
    }
    
    .btn-sm {
        padding: 8px 10px;
        font-size: 0.75rem;
    }
    
    .table {
        font-size: 0.875rem;
    }
    
    .navbar-brand {
        font-size: 1.2rem;
    }
}

/* Effets spéciaux */
.glass-effect {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.gradient-text {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Cards spécifiques */
.stats-card {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--text-light);
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
}

.stats-card h3 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.stats-card p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.1rem;
}';

file_put_contents('public/css/custom-design.css', $customCSS);
echo "  ✅ Fichier CSS personnalisé créé: public/css/custom-design.css\n";

// 2. Mettre à jour le layout principal pour inclure le nouveau CSS
echo "\n📄 Mise à jour du layout principal:\n";
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $layoutContent = file_get_contents($layoutPath);
    
    // Ajouter le lien vers notre CSS personnalisé
    $newCSSLink = '    <!-- Custom Design CSS -->
    <link href="{{ asset(\'css/custom-design.css\') }}" rel="stylesheet">';
    
    if (strpos($layoutContent, 'custom-design.css') === false) {
        $updatedLayout = str_replace('</head>', $newCSSLink . "\n</head>", $layoutContent);
        file_put_contents($layoutPath, $updatedLayout);
        echo "  ✅ Layout mis à jour avec le CSS personnalisé\n";
    } else {
        echo "  ✅ Layout contient déjà le CSS personnalisé\n";
    }
}

// 3. Créer une page d'accueil améliorée
echo "\n🏠 Création d\'une page d\'accueil améliorée:\n";
$homeView = '@extends(\'layouts.app\')

@section(\'title\', \'Tableau de Bord\')
@section(\'header\', \'Tableau de Bord\')

@section(\'content\')
<div class="container-fluid py-4">
    <!-- Statistiques -->
    <div class="row mb-4 fade-in">
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <h3>{{ App\\Models\\Product::count() }}</h3>
                <p>Produits</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <h3>{{ App\\Models\\Category::count() }}</h3>
                <p>Catégories</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <h3>{{ App\\Models\\Product::where(\'is_active\', true)->count() }}</h3>
                <p>Produits Actifs</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <h3>{{ App\\Models\\Product::sum(\'stock\') }}</h3>
                <p>Stock Total</p>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card fade-in">
                <div class="card-header">
                    <h5 class="mb-0">Actions Rapides</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route(\'products.create\') }}" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-plus me-2"></i>
                                Nouveau Produit
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route(\'products.index\') }}" class="btn btn-secondary btn-lg w-100">
                                <i class="fas fa-list me-2"></i>
                                Liste des Produits
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-info btn-lg w-100">
                                <i class="fas fa-chart-bar me-2"></i>
                                Statistiques
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-warning btn-lg w-100">
                                <i class="fas fa-cog me-2"></i>
                                Paramètres
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Produits récents -->
    <div class="row">
        <div class="col-12">
            <div class="card fade-in">
                <div class="card-header">
                    <h5 class="mb-0">Produits Récents</h5>
                </div>
                <div class="card-body">
                    @if($recentProducts = App\\Models\\Product::with(\'category\')->orderBy(\'created_at\', \'desc\')->limit(5)->get())
                        @if($recentProducts->count() > 0)
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Nom</th>
                                            <th>Catégorie</th>
                                            <th>Prix</th>
                                            <th>Stock</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentProducts as $product)
                                            <tr>
                                                <td>
                                                    <strong>{{ $product->name }}</strong>
                                                </td>
                                                <td>{{ $product->category->name ?? \'Non catégorisé\' }}</td>
                                                <td class="text-success fw-bold">{{ number_format($product->price, 0, \',\', \' \') }} XOF</td>
                                                <td>
                                                    <span class="badge {{ $product->stock <= $product->min_stock ? \'bg-danger\' : \'bg-success\' }}">
                                                        {{ $product->stock }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge {{ $product->is_active ? \'bg-success\' : \'bg-secondary\' }}">
                                                        {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        <a href="{{ route(\'products.show\', $product) }}" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route(\'products.edit\', $product) }}" class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Aucun produit trouvé</h5>
                                <p class="text-muted">Commencez par ajouter votre premier produit</p>
                                <a href="{{ route(\'products.create\') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>
                                    Ajouter un produit
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection';

file_put_contents('resources/views/dashboard.blade.php', $homeView);
echo "  ✅ Page d\'accueil améliorée créée\n";

// 4. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🎨 Design amélioré avec succès!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ Palette de couleurs: Bleu marine (#2c3e50) et Bleu clair (#3498db)\n";
echo "  ✅ CSS personnalisé: public/css/custom-design.css\n";
echo "  ✅ Layout mis à jour: Inclusion du CSS personnalisé\n";
echo "  ✅ Page d\'accueil: Tableau de bord moderne\n";
echo "  ✅ Animations: Effets fade-in et hover\n";
echo "  ✅ Responsive: Adaptation mobile/desktop\n";

echo "\n🎨 Caractéristiques du design:\n";
echo "  🎨 Deux couleurs principales: Bleu marine et Bleu clair\n";
echo "  📐 Design moderne: Coins arrondis, ombres, dégradés\n";
echo "  ✨ Animations fluides: Transitions et effets hover\n";
echo "  📱 Responsive: Adaptation parfaite mobile/desktop\n";
echo "  🎯 Interface cohérente: Style uniforme partout\n";

echo "\n🌐 Accès au nouveau design:\n";
echo "  🏠 Accueil: http://127.0.0.1:8000/dashboard\n";
echo "  📋 Produits: http://127.0.0.1:8000/products\n";
echo "  ➕ Créer: http://127.0.0.1:8000/products/create\n";
