<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion E-Commerce') - Design Moderne</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Global avec couleurs de login -->
    <link href="{{ asset('css/global-login-colors.css') }}" rel="stylesheet">
    
    @stack('styles')
</head>
<body>
    <!-- Header global avec couleurs de login -->
    <header class="global-header">
        <nav class="global-navbar">
            <a href="{{ url('/') }}" class="global-logo">
                <i class="fas fa-shopping-bag me-2"></i>
                Gestion Commerce
            </a>
            
            <button class="global-menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="global-nav-menu">
                <li><a href="{{ url('/dashboard') }}">Tableau de bord</a></li>
                <li><a href="{{ route('products.index') }}">Produits</a></li>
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
            <a href="{{ url('/dashboard') }}" class="global-sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                Tableau de bord
            </a>
            <a href="{{ route('products.index') }}" class="global-sidebar-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i>
                Produits
            </a>
            <a href="{{ route('products.create') }}" class="global-sidebar-item">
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
        @if(session('success'))
            <div class="global-alert global-alert-success global-fade-in">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="global-alert global-alert-danger global-fade-in">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif
        
        @if(session('warning'))
            <div class="global-alert global-alert-warning global-fade-in">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('warning') }}
            </div>
        @endif
        
        @if(session('info'))
            <div class="global-alert global-alert-info global-fade-in">
                <i class="fas fa-info-circle me-2"></i>
                {{ session('info') }}
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Scripts -->
    <script>
        // Toggle sidebar mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('open');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menuToggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !menuToggle.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
        
        // Add fade-in animation to cards
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('global-fade-in');
                }
            });
        });
        
        document.querySelectorAll('.global-card').forEach(card => {
            observer.observe(card);
        });
        
        // Add hover effects to stat cards
        document.querySelectorAll('.global-stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>