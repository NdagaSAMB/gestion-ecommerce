<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion E-Commerce')</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS -->
    <link href="{{ asset('css/global-blue-colors.css') }}" rel="stylesheet">
    
    @stack('styles')
</head>
<body>
    <!-- Header simplifié pour sidebar -->
    <header class="header-sidebar">
        <div class="header-sidebar-content">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <a href="{{ url('/') }}" class="logo">
                <i class="fas fa-shopping-bag me-2"></i>
                Gestion Commerce
            </a>
        </div>
    </header>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">Menu Principal</div>
            <div class="sidebar-subtitle">Gestion E-Commerce</div>
        </div>
        
        <nav class="sidebar-menu">
            <a href="{{ url('/dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt me-2"></i>
                Tableau de bord
            </a>
            <a href="{{ route('products.index') }}" class="sidebar-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fas fa-box me-2"></i>
                Produits
            </a>
            <a href="{{ route('products.create') }}" class="sidebar-item">
                <i class="fas fa-plus me-2"></i>
                Ajouter un produit
            </a>
            <a href="{{ route('categories.index') }}" class="sidebar-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags me-2"></i>
                Catégories
            </a>
            <a href="{{ route('orders.index') }}" class="sidebar-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart me-2"></i>
                Commandes
            </a>
            <a href="{{ route('customers.index') }}" class="sidebar-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="fas fa-users me-2"></i>
                Clients
            </a>
            <a href="#" class="sidebar-item">
                <i class="fas fa-chart-bar me-2"></i>
                Statistiques
            </a>
            <a href="#" class="sidebar-item">
                <i class="fas fa-cog me-2"></i>
                Paramètres
            </a>
            
            @auth
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                   class="sidebar-item" 
                   style="background: #dc3545; margin-top: 2rem;">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Se déconnecter
                </a>
            @endauth
        </nav>
    </aside>

    <!-- Main content -->
    <main class="main-content">
        @if(session('success'))
            <div class="success-message" style="
                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                color: white;
                padding: 1.5rem 2rem;
                border-radius: 15px;
                margin-bottom: 2rem;
                box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
                position: relative;
                overflow: hidden;
                animation: slideInRight 0.5s ease-out;
                display: flex;
                justify-content: space-between;
                align-items: center;
            ">
                <div style="
                    display: flex;
                    align-items: center;
                    gap: 1rem;
                ">
                    @if(session('action') == 'create')
                        <i class="fas fa-user-plus" style="font-size: 1.5rem;"></i>
                    @elseif(session('action') == 'update')
                        <i class="fas fa-user-edit" style="font-size: 1.5rem;"></i>
                    @elseif(session('action') == 'delete')
                        <i class="fas fa-user-times" style="font-size: 1.5rem;"></i>
                    @endif
                </div>
                
                <div>
                    <div style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">
                        {{ session('success') }}
                    </div>
                    
                    @if(session('customer_name'))
                        <div style="opacity: 0.9; font-size: 1rem;">
                            Client: <strong>{{ session('customer_name') }}</strong>
                        </div>
                    @endif
                    
                    @if(session('order_number'))
                        <div style="opacity: 0.9; font-size: 1rem;">
                            Commande: <strong>{{ session('order_number') }}</strong>
                        </div>
                    @endif
                    
                    @if(session('category_name'))
                        <div style="opacity: 0.9; font-size: 1rem;">
                            Catégorie: <strong>{{ session('category_name') }}</strong>
                        </div>
                    @endif
                </div>
                
                <button type="button" 
                        onclick="this.parentElement.remove()" 
                        style="
                            position: absolute;
                            top: 1rem;
                            right: 1rem;
                            background: rgba(255, 255, 255, 0.2);
                            color: white;
                            border: none;
                            border-radius: 50%;
                            width: 30px;
                            height: 30px;
                            cursor: pointer;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            transition: all 0.3s ease;
                        "
                        onmouseover="this.style.background='rgba(255, 255, 255, 0.3)'"
                        onmouseout="this.style.background='rgba(255, 255, 255, 0.2)'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <style>
/* Header simplifié pour sidebar */
.header-sidebar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 1rem 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
}

.header-sidebar-content {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.sidebar-toggle {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    border-radius: 8px;
    color: white;
    padding: 0.75rem;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1.2rem;
}

.sidebar-toggle:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.05);
}

.header-sidebar .logo {
    color: white;
    text-decoration: none;
    font-size: 1.5rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
}

.header-sidebar .logo:hover {
    transform: translateX(5px);
}

/* Ajuster le main content pour le nouveau header */
.main-content {
    margin-top: 80px !important;
}

/* Responsive */
@media (max-width: 768px) {
    .header-sidebar {
        padding: 0.75rem 1rem;
    }
    
    .header-sidebar .logo {
        font-size: 1.2rem;
    }
    
    .sidebar-toggle {
        padding: 0.5rem;
        font-size: 1rem;
    }
}


            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            </style>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Logout form -->
    @auth
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth

    <!-- Scripts -->
    <script>
        // Toggle sidebar mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('open');
        });
    </script>
    
    @stack('scripts')
</body>
</html>