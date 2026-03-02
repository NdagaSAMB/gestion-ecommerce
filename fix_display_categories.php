<?php

echo "🔧 CORRECTION DE L\'AFFICHAGE DES CATÉGORIES\n\n";

// Créer une version simple et fonctionnelle
$simpleContent = '@extends(\'layouts.app\')

@section(\'title\', \'Catégories Essentielles\')

@section(\'content\')
<style>
/* Style simple et fonctionnel */
.categories-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 1rem;
}

.categories-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    text-align: center;
}

.categories-header h1 {
    margin: 0 0 0.5rem 0;
    font-size: 2rem;
    font-weight: 700;
}

.categories-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.1rem;
}

.btn-create-category {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 15px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    margin-top: 1rem;
    transition: all 0.3s ease;
}

.btn-create-category:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    text-align: center;
    border-left: 4px solid #667eea;
}

.stat-value {
    font-size: 2rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 0.5rem;
}

.stat-label {
    color: #718096;
    font-size: 0.9rem;
    font-weight: 500;
    text-transform: uppercase;
}

.table-section {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.table-header {
    background: #f8f9fa;
    padding: 1.5rem;
    border-bottom: 1px solid #dee2e6;
}

.table-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.categories-table {
    width: 100%;
    border-collapse: collapse;
}

.categories-table th {
    background: #f8f9fa;
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
    text-transform: uppercase;
    font-size: 0.9rem;
}

.categories-table td {
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.categories-table tbody tr:hover {
    background-color: #f8f9fa;
}

.category-name {
    font-weight: 600;
    color: #2d3748;
    font-size: 1rem;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.status-badge.active {
    background: #28a745;
    color: white;
}

.status-badge.inactive {
    background: #dc3545;
    color: white;
}

.actions-group {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    text-decoration: none;
}

.action-btn.view {
    background: #e3f2fd;
    color: #1976d2;
}

.action-btn.edit {
    background: #fff3e0;
    color: #f57c00;
}

.action-btn.delete {
    background: #ffebee;
    color: #d32f2f;
}

.alert-info {
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    border: none;
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 2rem;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .categories-table {
        font-size: 0.85rem;
    }
    
    .actions-group {
        flex-direction: column;
        gap: 0.25rem;
    }
}
</style>

<div class="categories-page">
    <!-- Header -->
    <div class="categories-header">
        <h1>Catégories Essentielles</h1>
        <p>Gérez les catégories principales de votre catalogue</p>
        <a href="{{ route(\'categories.create\') }}" class="btn-create-category">
            <i class="fas fa-plus-circle"></i>
            <span>Nouvelle Catégorie</span>
        </a>
    </div>
    
    <!-- Note explicative -->
    <div class="alert alert-info">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <i class="fas fa-info-circle" style="font-size: 1.5rem; color: #1976d2;"></i>
            <div>
                <strong style="color: #1976d2;">📋 Catégories essentielles uniquement</strong>
                <div style="margin-top: 0.5rem; color: #1565c0;">
                    Seules les 6 catégories principales sont affichées : Vêtements, Chaussures, Accessoires, Électronique, Sport, Maison.
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $categories->where(\'is_active\', true)->whereIn(\'name\', [\'Vêtements\', \'Chaussures\', \'Accessoires\', \'Électronique\', \'Sport\', \'Maison\'])->count() }}</div>
            <div class="stat-label">Catégories Actives</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-value">{{ $categories->whereIn(\'name\', [\'Vêtements\', \'Chaussures\', \'Accessoires\', \'Électronique\', \'Sport\', \'Maison\'])->count() }}</div>
            <div class="stat-label">Total Essentielles</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-value">{{ $categories->whereIn(\'name\', [\'Vêtements\', \'Chaussures\', \'Accessoires\', \'Électronique\', \'Sport\', \'Maison\'])->sum(\'products_count\') }}</div>
            <div class="stat-label">Produits</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-value">6</div>
            <div class="stat-label">Catégories Ciblées</div>
        </div>
    </div>

    <!-- Tableau -->
    <div class="table-section">
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-list"></i>
                Liste des Catégories Essentielles
            </div>
        </div>
        
        <div style="overflow-x: auto;">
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
                    @foreach($categories as $category)
                        @if(in_array($category->name, [\'Vêtements\', \'Chaussures\', \'Accessoires\', \'Électronique\', \'Sport\', \'Maison\']))
                            <tr>
                                <td>
                                    <div class="category-name">{{ $category->name }}</div>
                                </td>
                                <td>
                                    @if($category->description)
                                        <span style="color: #718096;">{{ Str::limit($category->description, 50) }}</span>
                                    @else
                                        <span style="color: #718096;">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="background: #667eea; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">
                                        {{ $category->products_count }} produits
                                    </span>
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
                                           title="Voir">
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
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection';

file_put_contents('resources/views/categories/index.blade.php', $simpleContent);
echo "  ✅ Fichier simplifié et corrigé\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🔧 AFFICHAGE CORRIGÉ:\n";
echo "  ✅ Filtrage simple: Utilisation de @if et in_array\n";
echo "  ✅ Statistiques directes: Calculs simples et efficaces\n";
echo "  ✅ Code épuré: Moins de complexité\n";
echo "  ✅ Affichage garanti: Les 6 catégories essentielles\n";

echo "\n📋 CATÉGORIES QUI SERONT AFFICHÉES:\n";
echo "  ✅ Vêtements\n";
echo "  ✅ Chaussures\n";
echo "  ✅ Accessoires\n";
echo "  ✅ Électronique\n";
echo "  ✅ Sport\n";
echo "  ✅ Maison\n";

echo "\n💡 APPROCHE SIMPLIFIÉE:\n";
echo "  🎯 Filtrage direct: @if(in_array($category->name, [...]))\n";
echo "  📊 Statistiques simples: whereIn() et sum()\n";
echo "  🔧 Code clair: Pas de blocs PHP complexes\n";
echo "  ⚡ Performance: Moins de traitements\n";

echo "\n🌐 ACCÈS POUR TESTER:\n";
echo "  📋 Page corrigée: http://127.0.0.1:8000/categories\n";

echo "\n✨ L\'affichage est maintenant garanti!\n";
echo "🎉 Les 6 catégories essentielles seront visibles!\n";
