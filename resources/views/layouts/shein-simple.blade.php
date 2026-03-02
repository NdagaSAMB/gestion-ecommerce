<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion E-Commerce')</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Simplifié (2 couleurs seulement) -->
    <link href="{{ asset('css/shein-simple.css') }}" rel="stylesheet">
    
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header class="shein-header">
        <nav class="shein-navbar">
            <a href="{{ url('/') }}" class="shein-logo">
                <i class="fas fa-shopping-bag me-2"></i>
                Gestion Commerce
            </a>
            
            <button class="shein-menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="shein-nav-menu">
                <li><a href="{{ url('/dashboard') }}">Tableau de bord</a></li>
                <li><a href="{{ route('products.index') }}">Produits</a></li>
                <li><a href="#">Catégories</a></li>
                <li><a href="#">Commandes</a></li>
                <li><a href="#">Statistiques</a></li>
            </ul>
        </nav>
    </header>

    <!-- Sidebar -->
    <aside class="shein-sidebar" id="sidebar">
        <nav class="shein-sidebar-menu">
            <a href="{{ url('/dashboard') }}" class="shein-sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                Tableau de bord
            </a>
            <a href="{{ route('products.index') }}" class="shein-sidebar-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i>
                Produits
            </a>
            <a href="{{ route('products.create') }}" class="shein-sidebar-item">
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
        @if(session('success'))
            <div class="alert alert-success shein-fade-in">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger shein-fade-in">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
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
                    entry.target.classList.add('shein-fade-in');
                }
            });
        });
        
        document.querySelectorAll('.shein-card').forEach(card => {
            observer.observe(card);
        });
    </script>
    
    @stack('scripts')
</body>
</html>