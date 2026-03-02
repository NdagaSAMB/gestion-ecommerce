@extends('layouts.app')

@section('title', 'Gestion des Catégories')

@section('content')
<style>
/* Organisation et style de la page catégories */
.categories-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Header bien organisé */
.categories-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.categories-header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.categories-title h1 {
    margin: 0 0 0.5rem 0;
    font-size: 2rem;
    font-weight: 700;
}

.categories-title p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.1rem;
}

/* Bouton stylisé mais organisé */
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
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.btn-create-category:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.btn-create-category i {
    font-size: 16px;
}

/* Section statistiques bien organisée */
.stats-section {
    margin-bottom: 2rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    border-left: 4px solid;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.stat-card.total {
    border-left-color: #667eea;
}

.stat-card.active {
    border-left-color: #28a745;
}

.stat-card.inactive {
    border-left-color: #ffc107;
}

.stat-card.products {
    border-left-color: #17a2b8;
}

.stat-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: white;
}

.stat-icon.total { background: linear-gradient(135deg, #667eea, #764ba2); }
.stat-icon.active { background: linear-gradient(135deg, #28a745, #20c997); }
.stat-icon.inactive { background: linear-gradient(135deg, #ffc107, #fd7e14); }
.stat-icon.products { background: linear-gradient(135deg, #17a2b8, #6f42c1); }

.stat-value {
    font-size: 2rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 0.25rem;
}

.stat-label {
    color: #718096;
    font-size: 0.9rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Section tableau bien organisée */
.table-section {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.table-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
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

.table-container {
    overflow-x: auto;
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
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.categories-table td {
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.categories-table tbody tr {
    transition: background-color 0.2s ease;
}

.categories-table tbody tr:hover {
    background-color: #f8f9fa;
}

.category-name {
    font-weight: 600;
    color: #2d3748;
    font-size: 1rem;
}

.category-description {
    color: #718096;
    font-size: 0.9rem;
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.products-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.75rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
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
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
}

.status-badge.inactive {
    background: linear-gradient(135deg, #dc3545, #c82333);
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
    transition: all 0.2s ease;
    text-decoration: none;
}

.action-btn.view {
    background: #e3f2fd;
    color: #1976d2;
}

.action-btn.view:hover {
    background: #1976d2;
    color: white;
}

.action-btn.edit {
    background: #fff3e0;
    color: #f57c00;
}

.action-btn.edit:hover {
    background: #f57c00;
    color: white;
}

.action-btn.delete {
    background: #ffebee;
    color: #d32f2f;
}

.action-btn.delete:hover {
    background: #d32f2f;
    color: white;
}

/* Empty state bien organisé */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #718096;
}

.empty-icon {
    font-size: 4rem;
    color: #cbd5e0;
    margin-bottom: 1rem;
}

.empty-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 0.5rem;
}

.empty-description {
    font-size: 1rem;
    margin-bottom: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .categories-header-content {
        flex-direction: column;
        text-align: center;
    }
    
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .table-container {
        font-size: 0.85rem;
    }
    
    .categories-table th,
    .categories-table td {
        padding: 0.75rem 0.5rem;
    }
    
    .actions-group {
        flex-direction: column;
        gap: 0.25rem;
    }
}
</style>
<style>
@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-5px);
    }
    60% {
        transform: translateY(-3px);
    }
}

.btn-close:hover {
    background: rgba(255,255,255,0.3) !important;
    transform: scale(1.1);
}

.alert-success {
    animation: slideInRight 0.5s ease-out;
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

<div class="categories-page">
    <!-- Messages de succès -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" 
             style="background: linear-gradient(135deg, #d4edda, #c3e6cb); 
                    border: none; 
                    border-radius: 15px; 
                    padding: 1.5rem; 
                    margin-bottom: 2rem; 
                    box-shadow: 0 10px 30px rgba(40, 167, 69, 0.2);
                    position: relative;
                    overflow: hidden;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 50px; height: 50px; 
                           background: linear-gradient(135deg, #28a745, #20c997); 
                           border-radius: 50%; 
                           display: flex; 
                           align-items: center; 
                           justify-content: center; 
                           color: white; 
                           font-size: 1.5rem;
                           animation: bounce 2s infinite;">
                    @if(session('action') == 'modify')
                        <i class="fas fa-edit"></i>
                    @else
                        <i class="fas fa-plus"></i>
                    @endif
                </div>
                <div>
                    <h4 style="margin: 0 0 0.5rem 0; color: #155724; font-weight: 700;">
                        {{ session('success') }}
                    </h4>
                    @if(session('category_name'))
                        <p style="margin: 0; color: #0f5132; font-size: 1.1rem;">
                            Catégorie: <strong>{{ session('category_name') }}</strong>
                        </p>
                    @endif
                    <p style="margin: 0.5rem 0 0 0; color: #1c7430; font-size: 0.9rem;">
                        @if(session('action') == 'modify')
                            Les modifications ont été enregistrées avec succès.
                        @else
                            La nouvelle catégorie a été ajoutée avec succès.
                        @endif
                    </p>
                </div>
            </div>
            <button type="button" 
                    class="btn-close" 
                    data-bs-dismiss="alert" 
                    style="position: absolute; top: 1rem; right: 1rem; 
                           background: rgba(255,255,255,0.2); 
                           border: none; 
                           border-radius: 50%; 
                           width: 30px; 
                           height: 30px; 
                           display: flex; 
                           align-items: center; 
                           justify-content: center; 
                           color: #155724; 
                           cursor: pointer;
                           transition: all 0.3s ease;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif
    <!-- Header organisé -->
    <div class="categories-header">
        <div class="categories-header-content">
            <div class="categories-title">
                <h1>Gestion des Catégories</h1>
                <p>Organisez et gérez vos catégories de produits efficacement</p>
            </div>
            <a href="{{ route('categories.create') }}" class="btn-create-category">
                <i class="fas fa-plus-circle"></i>
                <span>Nouvelle Catégorie</span>
            </a>
        </div>
    </div>

    <!-- Section statistiques bien organisée -->
    <div class="stats-section">
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-header">
                    <div class="stat-icon total">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $categories->count() }}</div>
                <div class="stat-label">Total Catégories</div>
            </div>
            
            <div class="stat-card active">
                <div class="stat-header">
                    <div class="stat-icon active">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $categories->where('is_active', true)->count() }}</div>
                <div class="stat-label">Catégories Actives</div>
            </div>
            
            <div class="stat-card inactive">
                <div class="stat-header">
                    <div class="stat-icon inactive">
                        <i class="fas fa-pause-circle"></i>
                    </div>
                </div>
                <div class="stat-value">{{ $categories->where('is_active', false)->count() }}</div>
                <div class="stat-label">Catégories Inactives</div>
            </div>
            
            <div class="stat-card products">
                <div class="stat-header">
                    <div class="stat-icon products">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
                <div class="stat-value">{{ \App\Models\Category::withCount('products')->get()->sum('products_count') }}</div>
                <div class="stat-label">Total Produits</div>
            </div>
        </div>
    </div>

    <!-- Section tableau bien organisée -->
    <div class="table-section">
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-list"></i>
                Liste des Catégories
            </div>
        </div>
        
        <div class="table-container">
            @if($categories->count() > 0)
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
                                    <div class="status-badge {{ $category->is_active ? 'active' : 'inactive' }}">
                                        <i class="fas fa-{{ $category->is_active ? 'check' : 'times' }}"></i>
                                        {{ $category->is_active ? 'Actif' : 'Inactif' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="actions-group">
                                        <a href="{{ route('categories.show', $category) }}" 
                                           class="action-btn view" 
                                           title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('categories.edit', $category) }}" 
                                           class="action-btn edit" 
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" 
                                              action="{{ route('categories.destroy', $category) }}" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                            @csrf
                                            @method('DELETE')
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
                    <div class="empty-title">Aucune catégorie trouvée</div>
                    <div class="empty-description">
                        Commencez par créer votre première catégorie pour organiser vos produits.
                    </div>
                    <a href="{{ route('categories.create') }}" class="btn-create-category">
                        <i class="fas fa-plus-circle"></i>
                        <span>Créer la première catégorie</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection