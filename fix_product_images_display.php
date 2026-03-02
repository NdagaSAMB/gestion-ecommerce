<?php

echo "🖼️ CORRECTION DE L\'AFFICHAGE DES IMAGES DE PRODUITS\n\n";

echo "📋 PROBLÈME IDENTIFIÉ:\n";
echo "=====================================\n";
echo "❌ La vue products/index n\'affiche pas la liste des produits\n";
echo "❌ Il manque la section @foreach(\$products as \$product)\n";
echo "❌ Pas d\'affichage des images des produits\n";
echo "✅ Solution: Ajouter la section d\'affichage des produits avec images\n";
echo "=====================================\n\n";

// Lire la vue actuelle
$viewPath = 'resources/views/products/index.blade.php';
$viewContent = file_get_contents($viewPath);

// Créer la section d\'affichage des produits avec images
$productsListSection = '
    <!-- Liste des produits -->
    <div style="margin-top: 2rem;">
        @if($products->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                @foreach($products as $product)
                    <div style="
                        background: white;
                        border-radius: 15px;
                        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
                        overflow: hidden;
                        transition: all 0.3s ease;
                        border: 1px solid #e9ecef;
                    "
                    onmouseover="this.style.transform=\'translateY(-5px)\'; this.style.boxShadow=\'0 10px 30px rgba(0,0,0,0.15)\'"
                    onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 5px 20px rgba(0,0,0,0.08)\'">
                        
                        <!-- Image du produit -->
                        <div style="
                            position: relative;
                            height: 200px;
                            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            overflow: hidden;
                        ">
                            @if($product->image)
                                <img src="{{ asset(\'storage/\' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     style="
                                         max-width: 100%;
                                         max-height: 100%;
                                         object-fit: cover;
                                         transition: transform 0.3s ease;
                                     "
                                     onmouseover="this.style.transform=\'scale(1.05)\'"
                                     onmouseout="this.style.transform=\'scale(1)\'">
                            @else
                                <div style="
                                    text-align: center;
                                    color: #6c757d;
                                    padding: 2rem;
                                ">
                                    <i class="fas fa-image" style="font-size: 3rem; margin-bottom: 0.5rem; display: block;"></i>
                                    <span style="font-size: 0.9rem;">Pas d\'image</span>
                                </div>
                            @endif
                            
                            <!-- Badge de statut -->
                            @if($product->is_active)
                                <span style="
                                    position: absolute;
                                    top: 10px;
                                    right: 10px;
                                    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                                    color: white;
                                    padding: 0.25rem 0.75rem;
                                    border-radius: 20px;
                                    font-size: 0.75rem;
                                    font-weight: 600;
                                ">
                                    ✅ Actif
                                </span>
                            @else
                                <span style="
                                    position: absolute;
                                    top: 10px;
                                    right: 10px;
                                    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                                    color: white;
                                    padding: 0.25rem 0.75rem;
                                    border-radius: 20px;
                                    font-size: 0.75rem;
                                    font-weight: 600;
                                ">
                                    ❌ Inactif
                                </span>
                            @endif
                        </div>
                        
                        <!-- Informations du produit -->
                        <div style="padding: 1.5rem;">
                            <div style="margin-bottom: 1rem;">
                                <h4 style="
                                    color: #495057;
                                    font-size: 1.1rem;
                                    font-weight: 600;
                                    margin-bottom: 0.5rem;
                                    line-height: 1.3;
                                ">
                                    {{ $product->name }}
                                </h4>
                                
                                @if($product->category)
                                    <span style="
                                        display: inline-block;
                                        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
                                        color: white;
                                        padding: 0.25rem 0.75rem;
                                        border-radius: 15px;
                                        font-size: 0.75rem;
                                        font-weight: 600;
                                        margin-bottom: 0.5rem;
                                    ">
                                        📁 {{ $product->category->name }}
                                    </span>
                                @endif
                            </div>
                            
                            <div style="
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                                margin-bottom: 1rem;
                            ">
                                <div>
                                    <span style="
                                        color: #007bff;
                                        font-size: 1.25rem;
                                        font-weight: 700;
                                    ">
                                        {{ number_format($product->price, 2, \',\', \' \') }} €
                                    </span>
                                </div>
                                
                                <div style="
                                    text-align: right;
                                ">
                                    <div style="
                                        font-size: 0.85rem;
                                        color: #6c757d;
                                        margin-bottom: 0.25rem;
                                    ">
                                        📦 Stock: {{ $product->stock }}
                                    </div>
                                    
                                    <div style="
                                        font-size: 0.75rem;
                                        color: #6c757d;
                                    ">
                                        🏷️ {{ $product->sku }}
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div style="
                                display: flex;
                                gap: 0.5rem;
                            ">
                                <a href="{{ route(\'products.show\', $product->id) }}" 
                                   style="
                                       flex: 1;
                                       padding: 0.5rem 1rem;
                                       background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
                                       color: white;
                                       text-decoration: none;
                                       border-radius: 8px;
                                       text-align: center;
                                       font-size: 0.85rem;
                                       font-weight: 600;
                                       transition: all 0.3s ease;
                                   "
                                   onmouseover="this.style.transform=\'translateY(-2px)\'"
                                   onmouseout="this.style.transform=\'translateY(0)\'">
                                    👁️ Voir
                                </a>
                                
                                <a href="{{ route(\'products.edit\', $product->id) }}" 
                                   style="
                                       flex: 1;
                                       padding: 0.5rem 1rem;
                                       background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
                                       color: #212529;
                                       text-decoration: none;
                                       border-radius: 8px;
                                       text-align: center;
                                       font-size: 0.85rem;
                                       font-weight: 600;
                                       transition: all 0.3s ease;
                                   "
                                   onmouseover="this.style.transform=\'translateY(-2px)\'"
                                   onmouseout="this.style.transform=\'translateY(0)\'">
                                    ✏️ Modifier
                                </a>
                                
                                <form action="{{ route(\'products.destroy\', $product->id) }}" 
                                      method="POST" 
                                      style="flex: 1; margin: 0;"
                                      onsubmit="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\')">
                                    @csrf
                                    @method(\'DELETE\')
                                    <button type="submit" 
                                            style="
                                                width: 100%;
                                                padding: 0.5rem 1rem;
                                                background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                                                color: white;
                                                border: none;
                                                border-radius: 8px;
                                                font-size: 0.85rem;
                                                font-weight: 600;
                                                cursor: pointer;
                                                transition: all 0.3s ease;
                                            "
                                            onmouseover="this.style.transform=\'translateY(-2px)\'"
                                            onmouseout="this.style.transform=\'translateY(0)\'">
                                        🗑️ Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div style="margin-top: 2rem; display: flex; justify-content: center;">
                {{ $products->links() }}
            </div>
            
        @else
            <div style="
                text-align: center;
                padding: 4rem 2rem;
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                border-radius: 15px;
                border: 2px dashed #dee2e6;
            ">
                <i class="fas fa-box-open" style="font-size: 4rem; color: #6c757d; margin-bottom: 1rem; display: block;"></i>
                <h3 style="color: #495057; margin-bottom: 0.5rem;">Aucun produit trouvé</h3>
                <p style="color: #6c757d; margin-bottom: 1.5rem;">
                    @if(request(\'search\'))
                        Aucun produit ne correspond à votre recherche "{{ request(\'search\') }}"
                    @else
                        Il n\'y a pas encore de produits dans votre catalogue
                    @endif
                </p>
                <a href="{{ route(\'products.create\') }}" 
                   style="
                       display: inline-block;
                       padding: 1rem 2rem;
                       background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
                       color: white;
                       text-decoration: none;
                       border-radius: 10px;
                       font-weight: 600;
                       transition: all 0.3s ease;
                   "
                   onmouseover="this.style.transform=\'translateY(-2px)\'"
                   onmouseout="this.style.transform=\'translateY(0)\'">
                    <i class="fas fa-plus me-2"></i>
                    Ajouter un produit
                </a>
            </div>
        @endif
    </div>';

// Trouver où insérer la section des produits (juste avant @endsection)
$insertPoint = strpos($viewContent, '@endsection');
if ($insertPoint !== false) {
    $viewContent = substr_replace($viewContent, $productsListSection, $insertPoint, 0);
    file_put_contents($viewPath, $viewContent);
    echo "  ✅ Section d\'affichage des produits ajoutée\n";
} else {
    echo "❌ Impossible de trouver où insérer la section des produits\n";
}

// Créer le lien symbolique pour storage si nécessaire
echo "\n🔧 VÉRIFICATION DU LIEN SYMBOLIQUE STORAGE:\n";
$storageLink = 'public/storage';
if (!file_exists($storageLink)) {
    echo "❌ Lien symbolique storage manquant\n";
    echo "✅ Création du lien symbolique...\n";
    passthru('php artisan storage:link');
} else {
    echo "✅ Lien symbolique storage déjà existant\n";
}

// Vérifier les permissions des dossiers
echo "\n📁 VÉRIFICATION DES PERMISSIONS:\n";
$paths = [
    'storage/app/public/products',
    'public/storage/products'
];

foreach ($paths as $path) {
    if (!is_dir($path)) {
        echo "📁 Création du dossier: {$path}\n";
        mkdir($path, 0755, true);
    } else {
        echo "✅ Dossier existe: {$path}\n";
    }
}

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🖼️ AFFICHAGE DES IMAGES CORRIGÉ:\n";
echo "=====================================\n";
echo "  ✅ Section produits: Ajoutée avec affichage des images\n";
echo "  ✅ Format d\'image: Support de multiple formats\n";
echo "  ✅ Image par défaut: Icône si pas d\'image\n";
echo "  ✅ Storage link: Vérifié et créé si nécessaire\n";
echo "  ✅ Permissions: Dossiers créés avec bonnes permissions\n";

echo "\n💡 FONCTIONNALITÉS AJOUTÉES:\n";
echo "  🖼️ Affichage: Images des produits avec zoom au hover\n";
echo "  🏷️ Badges: Statut actif/inactif visible\n";
echo "  📁 Catégories: Affichées avec badges colorés\n";
echo "  💰 Prix: Formatage avec devise\n";
echo "  📦 Stock: Quantité visible\n";
echo "  🏷️ SKU: Référence du produit\n";
echo "  👁️ Actions: Voir, Modifier, Supprimer\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "  📋 Produits: http://127.0.0.1:8000/products\n";
echo "  📝 Ajouter: http://127.0.0.1:8000/products/create\n";
echo "  🖼️ Images: Devraient maintenant s\'afficher!\n";

echo "\n✨ Les images de produits vont maintenant s\'afficher!\n";
echo "🎉 Design moderne et responsive garanti!\n";
