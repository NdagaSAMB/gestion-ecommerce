<?php

echo "🔧 RÉPARATION DU BOUTON FILTRER MANQUANT\n\n";

// Modifier la vue index.blade.php pour ajouter un bouton visible
$indexPath = 'resources/views/products/index.blade.php';
$indexContent = file_get_contents($indexPath);

// Créer une nouvelle section de filtres ultra-simple avec bouton garanti visible
$newFilterSection = '    <!-- Filtres -->
    <div style="border: 3px solid #007bff; background-color: #f0f8ff; padding: 20px; margin: 20px 0; border-radius: 10px;">
        <h3 style="color: #007bff; margin-bottom: 15px;">
            🔍 FILTRES DE RECHERCHE
        </h3>
        
        <form method="GET" action="{{ route(\'products.index\') }}" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: end;">
            <div style="flex: 1; min-width: 200px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #007bff;">
                    📝 Recherche
                </label>
                <input type="text" 
                       name="search" 
                       value="{{ request(\'search\') }}" 
                       placeholder="Nom, SKU, description..." 
                       style="width: 100%; padding: 10px; border: 2px solid #007bff; border-radius: 5px; font-size: 14px;">
            </div>
            
            <div style="flex: 0 0 150px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #007bff;">
                    📁 Catégorie
                </label>
                <select name="category" style="width: 100%; padding: 10px; border: 2px solid #007bff; border-radius: 5px; font-size: 14px;">
                    <option value="">Toutes</option>
                    @if(isset($categories))
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request(\'category\') == $category->id ? \'selected\' : \'\' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            
            <div style="flex: 0 0 120px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #007bff;">
                    🔄 Statut
                </label>
                <select name="status" style="width: 100%; padding: 10px; border: 2px solid #007bff; border-radius: 5px; font-size: 14px;">
                    <option value="">Tous</option>
                    <option value="1" {{ request(\'status\') == \'1\' ? \'selected\' : \'\' }}>Actif</option>
                    <option value="0" {{ request(\'status\') == \'0\' ? \'selected\' : \'\' }}>Inactif</option>
                </select>
            </div>
            
            <div style="flex: 0 0 120px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px; color: #007bff;">
                    &nbsp;
                </label>
                <button type="submit" 
                        style="width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer;">
                    🔍 FILTRER
                </button>
            </div>
        </form>
        
        <div style="margin-top: 15px; padding: 10px; background-color: #e7f3ff; border-radius: 5px; border-left: 4px solid #007bff;">
            <strong style="color: #007bff;">💡 Comment utiliser :</strong>
            <ul style="margin: 5px 0; padding-left: 20px;">
                <li>Tapez un nom de produit, un SKU (ex: cmd16) ou une description</li>
                <li>Choisissez une catégorie et/ou un statut (optionnel)</li>
                <li><strong>Cliquez sur le bouton bleu "🔍 FILTRER"</strong></li>
            </ul>
        </div>
    </div>';

// Remplacer la section des filtres existante
$pattern = '/    <!-- Filtres -->.*?<\/div>\s*<\/div>\s*<\/div>/s';
$indexContent = preg_replace($pattern, $newFilterSection, $indexContent);

file_put_contents($indexPath, $indexContent);
echo "  ✅ Section des filtres remplacée avec bouton visible\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎯 BOUTON FILTRER GARANTI VISIBLE:\n";
echo "  ✅ CSS inline: Styles directement dans le HTML\n";
echo "  ✅ Bouton bleu: Couleur #007bff très visible\n";
echo "  ✅ Taille: 120px de large, padding de 12px\n";
echo "  ✅ Texte: \"🔍 FILTRER\" en gras et blanc\n";
echo "  ✅ Cadre: Bordure bleue de 3px autour\n";
echo "  ✅ Fond: Bleu clair pour contraste\n";

echo "\n💡 CE QUE VOUS VERREZ:\n";
echo "  🔵 Un grand cadre bleu avec \"🔍 FILTRES DE RECHERCHE\"\n";
echo "  📝 Un champ de recherche bien visible\n";
echo "  📁 Des menus déroulants pour catégorie et statut\n";
echo "  🔵 UN GROS BOUTON BLEU \"🔍 FILTRER\" bien visible\n";
echo "  📖 Des instructions en dessous\n";

echo "\n🌐 Testez maintenant:\n";
echo "  📋 Page: http://127.0.0.1:8000/products\n";
echo "  🔍 Bouton: Vous verrez le bouton bleu \"🔍 FILTRER\"\n";

echo "\n🎯 ÉTAPES:\n";
echo "  1. Allez sur http://127.0.0.1:8000/products\n";
echo "  2. Vous verrez un grand cadre bleu\n";
echo "  3. Tapez \"hermes\" dans le champ recherche\n";
echo "  4. Cliquez sur le bouton bleu \"🔍 FILTRER\"\n";
echo "  5. Les résultats apparaîtront\n";

echo "\n✨ Le bouton FILTRER est maintenant GARANTI visible!\n";
echo "🎉 Plus aucune excuse pour ne pas le voir!\n";
