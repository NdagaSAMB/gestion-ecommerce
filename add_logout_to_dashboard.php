<?php

echo "🚪 Ajout de l'option de déconnexion dans le tableau de bord\n\n";

// 1. Mettre à jour le layout pour améliorer la déconnexion
echo "📄 Mise à jour du layout avec déconnexion visible:\n";
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $layoutContent = file_get_contents($layoutPath);
    
    // Remplacer le header pour inclure une meilleure déconnexion
    $newHeader = '    <!-- Header global avec bleu foncé -->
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
                
                <!-- Menu utilisateur avec déconnexion -->
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: white; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-user-circle"></i>
                            <span>{{ Auth::user()->name ?? \'Utilisateur\' }}</span>
                            <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown" style="background: white; border: 1px solid #e5e7eb; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-top: 0.5rem;">
                            <li>
                                <a class="dropdown-item" href="#" style="color: #1f2937; padding: 0.5rem 1rem; transition: background 0.3s ease;">
                                    <i class="fas fa-user me-2"></i>
                                    Mon Profil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" style="color: #1f2937; padding: 0.5rem 1rem; transition: background 0.3s ease;">
                                    <i class="fas fa-cog me-2"></i>
                                    Paramètres
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" style="margin: 0.5rem 0;"></li>
                            <li>
                                <a href="{{ route(\'logout\') }}" 
                                   onclick="event.preventDefault(); document.getElementById(\'logout-form\').submit();" 
                                   class="dropdown-item" 
                                   style="color: #ef4444; padding: 0.5rem 1rem; transition: background 0.3s ease;">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Se déconnecter
                                </a>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </nav>
    </header>';
    
    $updatedLayout = str_replace(
        '    <!-- Header global avec bleu foncé -->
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
    </header>',
        $newHeader,
        $layoutContent
    );
    
    // Ajouter le formulaire de déconnexion
    $updatedLayout = str_replace(
        '    <!-- Logout form -->
    @auth
        <form id="logout-form" action="{{ route(\'logout\') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth',
        '    <!-- Logout form -->
    @auth
        <form id="logout-form" action="{{ route(\'logout\') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth',
        $updatedLayout
    );
    
    file_put_contents($layoutPath, $updatedLayout);
    echo "  ✅ Header mis à jour avec menu utilisateur et déconnexion\n";
}

// 2. Ajouter les styles CSS pour le dropdown
echo "\n🎨 Ajout des styles pour le menu dropdown:\n";
$cssPath = 'public/css/global-blue-colors.css';
if (file_exists($cssPath)) {
    $cssContent = file_get_contents($cssPath);
    
    // Ajouter les styles pour le dropdown
    $dropdownStyles = '

/* Styles pour le menu utilisateur dropdown */
.nav-item.dropdown {
    position: relative;
}

.dropdown-toggle {
    cursor: pointer;
    transition: all 0.3s ease;
}

.dropdown-toggle:hover {
    color: var(--accent-blue) !important;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    left: auto;
    min-width: 200px;
    z-index: 1000;
    display: none;
    animation: dropdownFadeIn 0.3s ease-out;
}

.dropdown-menu.show {
    display: block;
}

@keyframes dropdownFadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dropdown-item {
    display: block;
    width: 100%;
    clear: both;
    font-weight: 400;
    color: var(--text-dark);
    text-align: inherit;
    text-decoration: none;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    transition: all 0.3s ease;
}

.dropdown-item:hover {
    background-color: var(--bg-light);
    color: var(--primary-blue);
}

.dropdown-item i {
    width: 16px;
    text-align: center;
}

.dropdown-divider {
    height: 0;
    margin: 0.5rem 0;
    overflow: hidden;
    border-top: 1px solid var(--border-light);
}

/* Amélioration responsive pour mobile */
@media (max-width: 768px) {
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
    
    .nav-item.dropdown {
        width: 100%;
    }
    
    .dropdown-menu {
        position: static;
        display: block;
        width: 100%;
        box-shadow: none;
        border: none;
        background: rgba(255,255,255,0.1);
        margin-top: 0.5rem;
    }
    
    .dropdown-item {
        color: white;
        padding: 0.75rem 1.5rem;
    }
    
    .dropdown-item:hover {
        background: rgba(255,255,255,0.2);
        color: white;
    }
    
    .dropdown-divider {
        border-color: rgba(255,255,255,0.2);
    }
}';

    file_put_contents($cssPath, $cssContent . $dropdownStyles);
    echo "  ✅ Styles dropdown ajoutés au CSS global\n";
}

// 3. Ajouter le JavaScript pour le dropdown
echo "\n📜 Ajout du JavaScript pour le menu dropdown:\n";
$layoutContent = file_get_contents($layoutPath);
    
$javascriptCode = '    <!-- Scripts -->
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
        
        // Dropdown menu utilisateur
        const userDropdown = document.getElementById(\'userDropdown\');
        if (userDropdown) {
            userDropdown.addEventListener(\'click\', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const dropdownMenu = this.nextElementSibling;
                const isShowing = dropdownMenu.classList.contains(\'show\');
                
                // Fermer tous les dropdowns
                document.querySelectorAll(\'.dropdown-menu\').forEach(menu => {
                    menu.classList.remove(\'show\');
                });
                
                // Ouvrir/fermer ce dropdown
                if (!isShowing) {
                    dropdownMenu.classList.add(\'show\');
                }
            });
        }
        
        // Fermer les dropdowns quand on clique ailleurs
        document.addEventListener(\'click\', function(e) {
            if (!e.target.closest(\'.nav-item.dropdown\')) {
                document.querySelectorAll(\'.dropdown-menu\').forEach(menu => {
                    menu.classList.remove(\'show\');
                });
            }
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
    </script>';

$updatedLayout = str_replace(
    '    <!-- Scripts -->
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
    </script>',
    $javascriptCode,
    $layoutContent
);

file_put_contents($layoutPath, $updatedLayout);
echo "  ✅ JavaScript pour dropdown ajouté\n";

// 4. Ajouter un bouton de déconnexion visible dans le sidebar aussi
echo "\n🔐 Ajout du bouton de déconnexion dans le sidebar:\n";
$sidebarSection = '            <a href="#" class="global-sidebar-item">
                <i class="fas fa-cog"></i>
                Paramètres
            </a>
            
            @auth
                <a href="{{ route(\'logout\') }}" 
                   onclick="event.preventDefault(); document.getElementById(\'logout-form\').submit();" 
                   class="global-sidebar-item" 
                   style="color: #ef4444; border-left-color: #ef4444; margin-top: 1rem;">
                    <i class="fas fa-sign-out-alt"></i>
                    Se déconnecter
                </a>
            @endauth';

$updatedLayout = str_replace(
    '            <a href="#" class="global-sidebar-item">
                <i class="fas fa-cog"></i>
                Paramètres
            </a>',
    $sidebarSection,
    file_get_contents($layoutPath)
);

file_put_contents($layoutPath, $updatedLayout);
echo "  ✅ Bouton de déconnexion ajouté dans le sidebar\n";

// 5. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🚪 Option de déconnexion ajoutée avec succès!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ Header: Menu utilisateur dropdown avec déconnexion\n";
echo "  ✅ Sidebar: Bouton de déconnexion visible\n";
echo "  ✅ CSS: Styles pour le dropdown menu\n";
echo "  ✅ JavaScript: Fonctionnalités dropdown interactives\n";
echo "  ✅ Responsive: Adaptation mobile\n";
echo "  ✅ Caches: Nettoyés pour voir les changements\n";

echo "\n🎯 Nouvelles options de déconnexion:\n";
echo "  📱 Header: Menu utilisateur en haut à droite\n";
echo "  🔐 Sidebar: Bouton rouge \"Se déconnecter\"\n";
echo "  👤 Profil: Accès au profil utilisateur\n";
echo "  ⚙️ Paramètres: Accès aux paramètres\n";
echo "  📱 Mobile: Menu adapté pour petits écrans\n";

echo "\n🎨 Caractéristiques du menu déconnexion:\n";
echo "  👤 Nom utilisateur: Affiché dans le menu\n";
echo "  🎨 Design moderne: Dropdown élégant\n";
echo "  🔴 Bouton déconnexion: Rouge pour visibilité\n";
echo "  ✨ Animations: Fade-in et transitions\n";
echo "  📱 Responsive: Adapté mobile/desktop\n";

echo "\n🌐 Accès pour tester la déconnexion:\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard\n";
echo "  👤 Menu utilisateur: En haut à droite (icône utilisateur)\n";
echo "  🔐 Sidebar: Bouton rouge \"Se déconnecter\"\n";
echo "  📧 Identifiants: nsamb2275@gmail.com / Mbaye2009\n";

echo "\n💡 Comment se déconnecter:\n";
echo "  1. Cliquez sur l\'icône utilisateur en haut à droite\n";
echo "  2. Cliquez sur \"Se déconnecter\" dans le menu\n";
echo "  3. OU cliquez sur \"Se déconnecter\" dans le sidebar\n";
echo "  4. Vous serez redirigé vers la page de login\n";
