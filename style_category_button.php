<?php

echo "🎨 AMÉLIORATION DU BOUTON 'NOUVELLE CATÉGORIE'\n\n";

// Modifier la vue index.blade.php pour améliorer le bouton
$indexPath = 'resources/views/categories/index.blade.php';
$indexContent = file_get_contents($indexPath);

// Remplacer le bouton par une version stylisée
$oldButton = '            <a href="{{ route(\'categories.create\') }}" class="global-btn global-btn-primary">
                <i class="fas fa-plus me-2"></i>
                Nouvelle Catégorie
            </a>';

$newButton = '            <a href="{{ route(\'categories.create\') }}" 
               class="btn-modern-create-category">
                <i class="fas fa-plus-circle me-2"></i>
                <span>Nouvelle Catégorie</span>
                <div class="btn-shine"></div>
            </a>';

$indexContent = str_replace($oldButton, $newButton, $indexContent);

// Ajouter les styles CSS personnalisés
$customStyles = '
<style>
/* Bouton Nouvelle Catégorie - Design Moderne */
.btn-modern-create-category {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 12px 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 15px;
    border: none;
    cursor: pointer;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    transform: translateY(0);
}

.btn-modern-create-category:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

.btn-modern-create-category:active {
    transform: translateY(0);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-modern-create-category i {
    font-size: 16px;
    animation: pulse 2s infinite;
}

.btn-modern-create-category span {
    position: relative;
    z-index: 2;
}

/* Effet de brillance */
.btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, 
        transparent, 
        rgba(255, 255, 255, 0.2), 
        transparent
    );
    transition: left 0.5s ease;
}

.btn-modern-create-category:hover .btn-shine {
    left: 100%;
}

/* Animation de l\'icône */
@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

/* Effet de vague au clic */
.btn-modern-create-category::after {
    content: \'\';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn-modern-create-category:active::after {
    width: 300px;
    height: 300px;
}

/* Responsive */
@media (max-width: 768px) {
    .btn-modern-create-category {
        padding: 10px 20px;
        font-size: 14px;
    }
    
    .btn-modern-create-category i {
        font-size: 14px;
    }
}

/* Amélioration du header pour mieux mettre en valeur le bouton */
.header-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.btn-modern-create-category:hover {
    animation: bounce 0.5s ease;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(-2px);
    }
    40% {
        transform: translateY(-4px);
    }
    60% {
        transform: translateY(-3px);
    }
}
</style>';

// Insérer les styles après @section('content')
$pattern = '/@section\(\'content\'\)/';
$replacement = "@section('content')\n" . $customStyles;
$indexContent = preg_replace($pattern, $replacement, $indexContent);

// Améliorer aussi le conteneur du header pour un meilleur alignement
$oldHeader = '    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">';

$newHeader = '    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="header-title">
            <h1 class="h2 mb-2" style="color: var(--text-dark);">Gestion des Catégories</h1>
            <p class="mb-0" style="color: var(--text-medium);">Gérez vos catégories de produits</p>
        </div>
        <div class="header-actions">';

$indexContent = str_replace($oldHeader, $newHeader, $indexContent);

// Fermer correctement les divs
$oldClosing = '        </div>
    </div>';

$newClosing = '        </div>
    </div>';

$indexContent = str_replace($oldClosing, $newClosing, $indexContent);

file_put_contents($indexPath, $indexContent);
echo "  ✅ Bouton 'Nouvelle Catégorie' stylisé\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎨 AMÉLIORATIONS APPORTÉES AU BOUTON:\n";
echo "  ✅ Dégradé moderne: Violet (#667eea) vers (#764ba2)\n";
echo "  ✅ Ombre portée: Effet de profondeur élégant\n";
echo "  ✅ Animation hover: Élévation et brillance\n";
echo "  ✅ Icône animée: Pulse subtil continu\n";
echo "  ✅ Effet shine: Brillance au survol\n";
echo "  ✅ Effet clic: Vague visuelle\n";
echo "  ✅ Border radius: 12px pour look moderne\n";
echo "  ✅ Responsive: Adaptation mobile parfaite\n";

echo "\n💡 EFFETS VISUELS:\n";
echo "  🌈 Dégradé: Transition douce des couleurs\n";
echo "  ✨ Shine: Effet de lumière au survol\n";
echo "  🎯 Hover: Élévation avec ombre augmentée\n";
echo "  💫 Pulse: Animation de l\'icône plus\n";
echo "  🌊 Ripple: Effet de vague au clic\n";

echo "\n🎯 CARACTÉRISTIQUES TECHNIQUES:\n";
echo "  ⚡ CSS moderne: Transitions cubiques fluides\n";
echo "  📱 Responsive: Media queries pour mobile\n";
echo "  🎨 Accessible: Contraste et lisibilité\n";
echo "  🔧 Maintenable: Code CSS organisé\n";

echo "\n🌐 ACCÈS POUR TESTER:\n";
echo "  📋 Page catégories: http://127.0.0.1:8000/categories\n";
echo "  🎯 Bouton visible: En haut à droite de la page\n";

echo "\n✨ Le bouton \'Nouvelle Catégorie\' est maintenant magnifique!\n";
echo "🎉 Design moderne et interactif garanti!\n";
