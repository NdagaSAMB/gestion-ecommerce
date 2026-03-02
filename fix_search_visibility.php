<?php

echo "🔧 CORRECTION DE LA VISIBILITÉ DES FILTRES\n\n";

// Modifier la vue index.blade.php pour rendre les filtres plus visibles
$indexPath = 'resources/views/products/index.blade.php';
$indexContent = file_get_contents($indexPath);

// Remplacer la section des filtres par une version plus visible
$newFilterSection = '    <!-- Filtres -->
    <div class="card mt-4" style="border: 2px solid #007bff; background-color: #f8f9fa;">
        <div class="card-header" style="background-color: #007bff; color: white; font-weight: bold;">
            <i class="fas fa-filter me-2"></i>
            🔍 FILTRES DE RECHERCHE
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route(\'products.index\') }}" class="row g-3">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: bold; color: #007bff;">
                            <i class="fas fa-search me-1"></i>
                            Recherche (Nom, SKU, Description)
                        </label>
                        <input type="text" name="search" class="form-control" 
                               value="{{ request(\'search\') }}" 
                               placeholder="Tapez votre recherche ici..." 
                               style="border: 2px solid #007bff; padding: 8px;">
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: bold; color: #007bff;">
                            <i class="fas fa-folder me-1"></i>
                            Catégorie
                        </label>
                        <select name="category" class="form-control" 
                                style="border: 2px solid #007bff; padding: 8px;">
                            <option value="">Toutes les catégories</option>
                            @if(isset($categories))
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request(\'category\') == $category->id ? \'selected\' : \'\' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: bold; color: #007bff;">
                            <i class="fas fa-toggle-on me-1"></i>
                            Statut
                        </label>
                        <select name="status" class="form-control" 
                                style="border: 2px solid #007bff; padding: 8px;">
                            <option value="">Tous les statuts</option>
                            <option value="1" {{ request(\'status\') == \'1\' ? \'selected\' : \'\' }}>Actif</option>
                            <option value="0" {{ request(\'status\') == \'0\' ? \'selected\' : \'\' }}>Inactif</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-2">
                    <div class="form-group">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100" 
                                style="background-color: #007bff; border: 2px solid #0056b3; padding: 10px; font-weight: bold; font-size: 16px;">
                            <i class="fas fa-search me-2"></i>
                            🔍 FILTRER
                        </button>
                    </div>
                </div>
            </form>
            
            <!-- Instructions -->
            <div class="alert alert-info mt-3" style="border: 2px solid #17a2b8;">
                <h5 style="color: #17a2b8;">
                    <i class="fas fa-info-circle me-2"></i>
                    💡 COMMENT UTILISER LA RECHERCHE
                </h5>
                <ul class="mb-0">
                    <li><strong>Recherche :</strong> Tapez un nom de produit, un SKU (ex: cmd16) ou une partie de description</li>
                    <li><strong>Catégorie :</strong> Choisissez une catégorie spécifique</li>
                    <li><strong>Statut :</strong> Filtrez par produits Actifs ou Inactifs</li>
                    <li><strong>Bouton 🔍 FILTRER :</strong> Cliquez pour appliquer les filtres</li>
                </ul>
            </div>
        </div>
    </div>';

// Remplacer la section des filtres
$pattern = '/    <!-- Filtres -->.*?<\/div>\s*<\/div>\s*<\/div>/s';
$indexContent = preg_replace($pattern, $newFilterSection, $indexContent);

file_put_contents($indexPath, $indexContent);
echo "  ✅ Section des filtres mise à jour\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎯 AMÉLIORATIONS APPORTÉES:\n";
echo "  ✅ Filtres ultra-visibles: Bordure bleue et fond clair\n";
echo "  ✅ Bouton FILTRER: Plus grand et plus visible\n";
echo "  ✅ Instructions: Guide d\'utilisation inclus\n";
echo "  ✅ Icônes: Icônes FontAwesome pour chaque champ\n";
echo "  ✅ Styles: CSS inline pour compatibilité maximale\n";

echo "\n💡 CE QUE VOUS VERREZ MAINTENANT:\n";
echo "  🔍 Un cadre bleu très visible avec \"FILTRES DE RECHERCHE\"\n";
echo "  📝 Un champ de recherche avec placeholder clair\n";
echo "  📁 Des menus déroulants pour catégorie et statut\n";
echo "  🔍 Un gros bouton bleu \"🔍 FILTRER\" bien visible\n";
echo "  📖 Un guide d\'utilisation en dessous\n";

echo "\n🌐 Accès pour tester:\n";
echo "  📋 Page produits: http://127.0.0.1:8000/products\n";

echo "\n🎯 ÉTAPES POUR CHERCHER:\n";
echo "  1. Allez sur http://127.0.0.1:8000/products\n";
echo "  2. Vous verrez un grand cadre bleu \"FILTRES DE RECHERCHE\"\n";
echo "  3. Tapez votre recherche dans le champ \"Recherche\"\n";
echo "  4. (Optionnel) Choisissez une catégorie et/ou un statut\n";
echo "  5. Cliquez sur le gros bouton bleu \"🔍 FILTRER\"\n";
echo "  6. Les résultats apparaîtront dans le tableau ci-dessous\n";

echo "\n✨ Les filtres sont maintenant impossibles à manquer!\n";
echo "🎉 Le bouton FILTRER est maintenant très visible!\n";
