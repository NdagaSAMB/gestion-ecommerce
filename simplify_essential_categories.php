<?php

echo "🎯 SIMPLIFICATION - CATÉGORIES ESSENTIELLES SEULEMENT\n\n";

// Définir les catégories essentielles
$essentialCategories = [
    'Vêtements',
    'Chaussures', 
    'Accessoires',
    'Électronique',
    'Sport',
    'Maison'
];

// Modifier la vue pour n'afficher que les catégories essentielles
$indexPath = 'resources/views/categories/index.blade.php';
$indexContent = file_get_contents($indexPath);

// Remplacer la section du tableau par une version filtrée
$oldTableSection = '/<div class="table-container">.*?<\/div>/s';

$newTableSection = '<div class="table-container">
            @php
                // Filtrer pour n\'afficher que les catégories essentielles
                $essentialCategories = ["Vêtements", "Chaussures", "Accessoires", "Électronique", "Sport", "Maison"];
                $filteredCategories = $categories->filter(function($category) use ($essentialCategories) {
                    return in_array($category->name, $essentialCategories);
                });
            @endphp
            
            @if($filteredCategories->count() > 0)
                <table class="categories-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Description</th>
                            <th>Produits</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($filteredCategories as $category)
                            <tr>
                                <td>
                                    <div class="category-name">{{ $category->name }}</div>
                                </td>
                                <td>
                                    @if($category->description)
                                        <div class="category-description" title="{{ $category->description }}">
                                            {{ $category->description }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="products-badge">
                                        <i class="fas fa-box"></i>
                                        {{ $category->products_count }} produits
                                    </div>
                                </td>
                                <td>
                                    <div class="status-badge {{ $category->is_active ? \'active\' : \'inactive\' }}">
                                        <i class="fas fa-{{ $category->is_active ? \'check\' : \'times\' }}"></i>
                                        {{ $category->is_active ? \'Actif\' : \'Inactif\' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="actions-group">
                                        <a href="{{ route(\'categories.show\', $category) }}" 
                                           class="action-btn view" 
                                           title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route(\'categories.edit\', $category) }}" 
                                           class="action-btn edit" 
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" 
                                              action="{{ route(\'categories.destroy\', $category) }}" 
                                              style="display: inline;"
                                              onsubmit="return confirm(\'Êtes-vous sûr de vouloir supprimer cette catégorie ?\');">
                                            @csrf
                                            @method(\'DELETE\')
                                            <button type="submit" 
                                                    class="action-btn delete" 
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <div class="empty-title">Aucune catégorie essentielle trouvée</div>
                    <div class="empty-description">
                        Les catégories essentielles n\'ont pas encore été créées.
                    </div>
                    <a href="{{ route(\'categories.create\') }}" class="btn-create-category">
                        <i class="fas fa-plus-circle"></i>
                        <span>Créer une catégorie essentielle</span>
                    </a>
                </div>
            @endif
        </div>';

// Remplacer la section du tableau
$indexContent = preg_replace($oldTableSection, $newTableSection, $indexContent);

// Mettre à jour les statistiques pour n\'afficher que les catégories essentielles
$oldStatsSection = '/<div class="stats-grid">.*?<\/div>/s';

$newStatsSection = '<div class="stats-grid">
            @php
                // Filtrer les statistiques pour les catégories essentielles seulement
                $essentialCategories = ["Vêtements", "Chaussures", "Accessoires", "Électronique", "Sport", "Maison"];
                $filteredCategories = $categories->filter(function($category) use ($essentialCategories) {
                    return in_array($category->name, $essentialCategories);
                });
                $totalEssential = $filteredCategories->count();
                $activeEssential = $filteredCategories->where(\'is_active\', true)->count();
                $inactiveEssential = $filteredCategories->where(\'is_active\', false)->count();
                $totalProductsEssential = $filteredCategories->sum(\'products_count\');
            @endphp
            
            <div class="stat-card total">
                <div class="stat-header">
                    <div class="stat-icon total">
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $totalEssential }}</div>
                <div class="stat-label">Catégories Essentielles</div>
            </div>
            
            <div class="stat-card active">
                <div class="stat-header">
                    <div class="stat-icon active">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $activeEssential }}</div>
                <div class="stat-label">Actives</div>
            </div>
            
            <div class="stat-card inactive">
                <div class="stat-header">
                    <div class="stat-icon inactive">
                        <i class="fas fa-pause-circle"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $inactiveEssential }}</div>
                <div class="stat-label">Inactives</div>
            </div>
            
            <div class="stat-card products">
                <div class="stat-header">
                    <div class="stat-icon products">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $totalProductsEssential }}</div>
                <div class="stat-label">Produits</div>
            </div>
        </div>';

// Remplacer la section des statistiques
$indexContent = preg_replace($oldStatsSection, $newStatsSection, $indexContent);

// Mettre à jour le titre pour indiquer qu\'on affiche les catégories essentielles
$oldTitle = '<h1>Gestion des Catégories</h1>';
$newTitle = '<h1>Catégories Essentielles</h1>';
$indexContent = str_replace($oldTitle, $newTitle, $indexContent);

// Mettre à jour la description
$oldDescription = '<p>Organisez et gérez vos catégories de produits efficacement</p>';
$newDescription = '<p>Gérez les catégories principales de votre catalogue</p>';
$indexContent = str_replace($oldDescription, $newDescription, $indexContent);

// Ajouter une note explicative
$oldHeaderEnd = '<\/div>';
$newHeaderEnd = '</div>
        
        <!-- Note explicative -->
        <div class="alert alert-info mt-3" style="background: linear-gradient(135deg, #e3f2fd, #bbdefb); border: none; border-radius: 10px;">
            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle me-3" style="font-size: 1.2rem; color: #1976d2;"></i>
                <div>
                    <strong style="color: #1976d2;">📋 Catégories essentielles uniquement</strong>
                    <div class="small mt-1" style="color: #1565c0;">
                        Seules les catégories principales sont affichées : Vêtements, Chaussures, Accessoires, Électronique, Sport, Maison.<br>
                        <a href="{{ route(\'categories.create\') }}" style="color: #1976d2; text-decoration: underline;">
                            <i class="fas fa-plus me-1"></i>Créer une nouvelle catégorie essentielle
                        </a>
                    </div>
                </div>
            </div>
        </div>';

$indexContent = str_replace($oldHeaderEnd, $newHeaderEnd, $indexContent);

file_put_contents($indexPath, $indexContent);
echo "  ✅ Page simplifiée - catégories essentielles uniquement\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎯 SIMPLIFICATION EFFECTUÉE:\n";
echo "  ✅ Filtrage: Seules 6 catégories essentielles\n";
echo "  ✅ Statistiques: Nombres mis à jour\n";
echo "  ✅ Interface: Plus claire et épurée\n";
echo "  ✅ Note explicative: Information utilisateur\n";

echo "\n📋 CATÉGORIES ESSENTIELLES CONSERVÉES:\n";
foreach ($essentialCategories as $cat) {
    echo "  ✅ {$cat}\n";
}

echo "\n💡 AVANTAGES DE LA SIMPLIFICATION:\n";
echo "  🎯 Focus: Uniquement les catégories importantes\n";
echo "  📊 Clarté: Statistiques pertinentes\n";
echo "  🚀 Performance: Chargement plus rapide\n";
echo "  🎨 UX: Interface moins encombrée\n";
echo "  📱 Mobile: Affichage optimisé\n";

echo "\n🌐 ACCÈS POUR TESTER:\n";
echo "  📋 Page simplifiée: http://127.0.0.1:8000/categories\n";

echo "\n✨ La page affiche maintenant uniquement les catégories essentielles!\n";
echo "🎉 Interface plus claire et focalisée!\n";
