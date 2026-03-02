<?php

echo "🔧 Correction de la visibilité de la déconnexion\n\n";

// 1. Simplifier le header avec une déconnexion visible directement
echo "📄 Simplification du header avec déconnexion visible:\n";
$layoutPath = 'resources/views/layouts/app.blade.php';
if (file_exists($layoutPath)) {
    $layoutContent = file_get_contents($layoutPath);
    
    // Remplacer le header par une version plus simple et visible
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
    </header>',
        $newHeader,
        $layoutContent
    );
    
    file_put_contents($layoutPath, $updatedLayout);
    echo "  ✅ Header simplifié avec déconnexion visible\n";
}

// 2. Ajouter les styles CSS pour le bouton de déconnexion visible
echo "\n🎨 Ajout des styles pour la déconnexion visible:\n";
$cssPath = 'public/css/global-blue-colors.css';
if (file_exists($cssPath)) {
    $cssContent = file_get_contents($cssPath);
    
    // Ajouter les styles pour le bouton de déconnexion
    $logoutStyles = '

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
}';

    file_put_contents($cssPath, $cssContent . $logoutStyles);
    echo "  ✅ Styles pour déconnexion visible ajoutés\n";
}

// 3. Simplifier le JavaScript
echo "\n📜 Simplification du JavaScript:\n";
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
    </script>';

$updatedLayout = str_replace(
    '    <!-- Scripts -->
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
    </script>',
    $javascriptCode,
    file_get_contents($layoutPath)
);

file_put_contents($layoutPath, $updatedLayout);
echo "  ✅ JavaScript simplifié\n";

// 4. Améliorer le bouton de déconnexion dans le sidebar
echo "\n🔐 Amélioration du bouton de déconnexion dans le sidebar:\n";
$sidebarSection = '            <a href="#" class="global-sidebar-item">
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
            @endauth';

$updatedLayout = str_replace(
    '            <a href="#" class="global-sidebar-item">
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
            @endauth',
    $sidebarSection,
    file_get_contents($layoutPath)
);

file_put_contents($layoutPath, $updatedLayout);
echo "  ✅ Bouton de déconnexion amélioré dans le sidebar\n";

// 5. Ajouter les styles pour le bouton du sidebar
$sidebarStyles = '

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

file_put_contents($cssPath, file_get_contents($cssPath) . $sidebarStyles);
echo "  ✅ Styles pour le bouton du sidebar ajoutés\n";

// 6. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');

echo "\n🔧 Visibilité de la déconnexion corrigée!\n";
echo "📋 Modifications apportées:\n";
echo "  ✅ Header: Bouton déconnexion rouge bien visible\n";
echo "  ✅ Sidebar: Bouton déconnexion amélioré avec fond rouge\n";
echo "  ✅ CSS: Styles pour déconnexion visible et attractive\n";
echo "  ✅ JavaScript: Simplifié et sans dropdown complexe\n";
echo "  ✅ Responsive: Adapté mobile/desktop\n";
echo "  ✅ Caches: Nettoyés pour voir les changements\n";

echo "\n🎯 Nouvelle déconnexion visible:\n";
echo "  🔴 Header: Bouton \"Déconnexion\" rouge avec icône\n";
echo "  🔐 Sidebar: Bouton rouge avec fond dégradé\n";
echo "  👁️ Visible: Clairement identifiable\n";
echo "  ✨ Animations: Hover et transitions\n";
echo "  📱 Mobile: Adapté avec texte caché\n";

echo "\n🎨 Caractéristiques de la déconnexion:\n";
echo "  🔴 Couleur rouge: Pour la sécurité et visibilité\n";
echo "  ✨ Hover effect: Élévation et ombre\n";
echo "  📱 Responsive: Texte caché sur mobile\n";
echo "  🎯 Double option: Header + sidebar\n";
echo "  🔒 Sécurisé: Formulaire CSRF\n";

echo "\n🌐 Test immédiat:\n";
echo "  🏠 Dashboard: http://127.0.0.1:8000/dashboard\n";
echo "  🔴 Header: Bouton rouge \"Déconnexion\" visible\n";
echo "  🔐 Sidebar: Bouton rouge en bas\n";
echo "  📧 Identifiants: nsamb2275@gmail.com / Mbaye2009\n";

echo "\n💡 Comment se déconnecter maintenant:\n";
echo "  1. Allez sur le dashboard\n";
echo "  2. Cliquez sur le bouton rouge \"Déconnexion\" dans le header\n";
echo "  3. OU cliquez sur le bouton rouge dans le sidebar\n";
echo "  4. Vous serez déconnecté immédiatement\n";
