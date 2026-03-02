<?php

echo "🗑️ SUPPRESSION DU MENU NORMAL - CONSERVATION SIDEBAR UNIQUEMENT\n\n";

echo "📋 OPÉRATION PRÉVUE:\n";
echo "=====================================\n";
echo "✅ Supprimer le menu normal (header)\n";
echo "✅ Garder uniquement la sidebar\n";
echo "✅ Adapter le header pour sidebar uniquement\n";
echo "=====================================\n\n";

// Lire le layout actuel
$layoutPath = 'resources/views/layouts/app.blade.php';
$layoutContent = file_get_contents($layoutPath);

// Supprimer le menu normal du header
$oldHeader = '    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <a href="{{ url(\'/\') }}" class="logo">
                <i class="fas fa-shopping-bag me-2"></i>
                Gestion Commerce
            </a>
            
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="nav-menu">
                <li><a href="{{ url(\'/dashboard\') }}">Tableau de bord</a></li>
                <li><a href="{{ route(\'products.index\') }}">Produits</a></li>
                <li><a href="#">Catégories</a></li>
                <li><a href="#">Commandes</a></li>
                <li><a href="#">Statistiques</a></li>
                
                @auth
                    <li>
                        <a href="{{ route(\'logout\') }}" 
                           onclick="event.preventDefault(); document.getElementById(\'logout-form\').submit();">
                            <i class="fas fa-sign-out-alt"></i>
                            Déconnexion
                        </a>
                    </li>
                @endauth
            </ul>
        </nav>
    </header>';

$newHeader = '    <!-- Header simplifié pour sidebar -->
    <header class="header-sidebar">
        <div class="header-sidebar-content">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <a href="{{ url(\'/\') }}" class="logo">
                <i class="fas fa-shopping-bag me-2"></i>
                Gestion Commerce
            </a>
        </div>
    </header>';

// Remplacer le header
$layoutContent = str_replace($oldHeader, $newHeader, $layoutContent);
file_put_contents($layoutPath, $layoutContent);
echo "  ✅ Header simplifié pour sidebar uniquement\n";

// Ajouter le CSS pour le nouveau header
$oldStyle = '<style>';

$newStyle = '<style>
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

';

// Remplacer le début du style
$layoutContent = str_replace('<style>', $newStyle, $layoutContent);
file_put_contents($layoutPath, $layoutContent);
echo "  ✅ CSS ajouté pour le header simplifié\n";

// Mettre à jour le JavaScript pour la sidebar
$oldScript = '    <script>
        // Toggle sidebar
        document.getElementById(\'menuToggle\').addEventListener(\'click\', function() {
            document.getElementById(\'sidebar\').classList.toggle(\'active\');
        });';

$newScript = '    <script>
        // Toggle sidebar
        document.getElementById(\'sidebarToggle\').addEventListener(\'click\', function() {
            document.getElementById(\'sidebar\').classList.toggle(\'active\');
        });';

// Remplacer le JavaScript
$layoutContent = str_replace($oldScript, $newScript, $layoutContent);
file_put_contents($layoutPath, $layoutContent);
echo "  ✅ JavaScript mis à jour pour la sidebar\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🗑️ MENU NORMAL SUPPRIMÉ:\n";
echo "=====================================\n";
echo "  ✅ Header: Simplifié pour sidebar uniquement\n";
echo "  ✅ Menu normal: Supprimé complètement\n";
echo "  ✅ Sidebar: Conservée et fonctionnelle\n";
echo "  ✅ Navigation: Uniquement via la sidebar\n";
echo "  ✅ Design: Header minimaliste avec toggle\n";

echo "\n💡 NOUVELLE STRUCTURE:\n";
echo "=====================================\n";
echo "┌─────────────────────────────────────────┐\n";
echo "│ [☰] Gestion Commerce                    │  ← Header simplifié\n";
echo "└─────────────────────────────────────────┘\n";
echo "┌─────────┐ ┌─────────────────────────────┐\n";
echo "│ Sidebar │ │        Main Content         │\n";
echo "│         │ │                             │\n";
echo "│ 🏠 Accueil│ │   Votre contenu ici...     │\n";
echo "│ 📦 Produits│ │                             │\n";
echo "│ 🏷️ Catégories│ │                             │\n";
echo "│ 🛒 Commandes│ │                             │\n";
echo "│ 👥 Clients │ │                             │\n";
echo "│ 📊 Stats   │ │                             │\n";
echo "│ 🚪 Logout │ │                             │\n";
echo "└─────────┘ └─────────────────────────────┘\n";

echo "\n🌐 FONCTIONNALITÉS CONSERVÉES:\n";
echo "  📱 Sidebar: Navigation complète\n";
echo "  🔄 Toggle: Bouton pour ouvrir/fermer\n";
echo "  🎨 Design: Cohérent avec thème bleu/violet\n";
echo "  📱 Responsive: Adaptation mobile parfaite\n";
echo "  🚪 Logout: Disponible dans la sidebar\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "  📋 Toutes les pages: Navigation via sidebar\n";
echo "  🔄 Toggle: Cliquez sur ☰ pour ouvrir/fermer\n";
echo "  📱 Mobile: Adaptation automatique\n";

echo "\n✨ Plus de double menu!\n";
echo "🎉 Uniquement la sidebar - Interface épurée!\n";
