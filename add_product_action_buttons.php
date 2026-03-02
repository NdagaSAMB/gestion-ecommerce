<?php

echo "🔧 Ajout des boutons d'action pour les produits\n\n";

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// 1. Améliorer la vue index avec des boutons complets
echo "📋 Amélioration de la vue index.blade.php:\n";
$indexPath = 'resources/views/products/index.blade.php';
if (file_exists($indexPath)) {
    $indexContent = file_get_contents($indexPath);
    
    // Remplacer la section des actions par des boutons Bootstrap améliorés
    $newActions = '                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="d-flex gap-1">
                                <!-- Bouton Voir -->
                                <a href="{{ route(\'products.show\', $product) }}" 
                                   class="btn btn-sm btn-info" 
                                   title="Voir les détails">
                                    <i class="fas fa-eye"></i>
                                    Voir
                                </a>
                                
                                <!-- Bouton Modifier -->
                                <a href="{{ route(\'products.edit\', $product) }}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Modifier le produit">
                                    <i class="fas fa-edit"></i>
                                    Modifier
                                </a>
                                
                                <!-- Bouton Statut -->
                                <button type="button" 
                                        class="btn btn-sm {{ $product->is_active ? \'btn-success\' : \'btn-secondary\' }}" 
                                        onclick="toggleStatus({{ $product->id }}, {{ $product->is_active ? \'false\' : \'true\' }})"
                                        title="{{ $product->is_active ? \'Désactiver le produit\' : \'Activer le produit\' }}">
                                    <i class="fas {{ $product->is_active ? \'fa-toggle-on\' : \'fa-toggle-off\' }}"></i>
                                    {{ $product->is_active ? \'Actif\' : \'Inactif\' }}
                                </button>
                                
                                <!-- Bouton Supprimer -->
                                <form method="POST" action="{{ route(\'products.destroy\', $product) }}" class="d-inline">
                                    @csrf
                                    @method(\'DELETE\')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger" 
                                            title="Supprimer le produit"
                                            onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.\')">
                                        <i class="fas fa-trash"></i>
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>';
    
    $updatedIndex = preg_replace('/<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">.*?<\/td>/s', $newActions, $indexContent);
    
    file_put_contents($indexPath, $updatedIndex);
    echo "  ✅ Vue index.blade.php améliorée avec boutons complets\n";
}

// 2. Ajouter le JavaScript pour le changement de statut
echo "\n📝 Ajout du JavaScript pour le changement de statut:\n";
$javascriptCode = '
// Fonction pour changer le statut d\'un produit
function toggleStatus(productId, newStatus) {
    if (confirm(\'Êtes-vous sûr de vouloir \' + (newStatus ? \'activer\' : \'désactiver\') + \' ce produit ?\')) {
        // Créer un formulaire dynamique
        const form = document.createElement(\'form\');
        form.method = \'POST\';
        form.action = `/products/${productId}/toggle-status`;
        
        // Ajouter le token CSRF
        const csrfToken = document.querySelector(\'meta[name="csrf-token"]\').getAttribute(\'content\');
        const csrfInput = document.createElement(\'input\');
        csrfInput.type = \'hidden\';
        csrfInput.name = \'_token\';
        csrfInput.value = csrfToken;
        form.appendChild(csrfInput);
        
        // Ajouter le statut
        const statusInput = document.createElement(\'input\');
        statusInput.type = \'hidden\';
        statusInput.name = \'status\';
        statusInput.value = newStatus;
        form.appendChild(statusInput);
        
        // Ajouter la méthode
        const methodInput = document.createElement(\'input\');
        methodInput.type = \'hidden\';
        methodInput.name = \'_method\';
        methodInput.value = \'PATCH\';
        form.appendChild(methodInput);
        
        // Soumettre le formulaire
        document.body.appendChild(form);
        form.submit();
    }
}

// Animation pour les boutons
document.addEventListener(\'DOMContentLoaded\', function() {
    // Ajouter des animations aux boutons
    const buttons = document.querySelectorAll(\'.btn\');
    buttons.forEach(button => {
        button.addEventListener(\'mouseenter\', function() {
            this.style.transform = \'translateY(-2px)\';
            this.style.transition = \'all 0.3s ease\';
        });
        
        button.addEventListener(\'mouseleave\', function() {
            this.style.transform = \'translateY(0)\';
        });
    });
});';

// Ajouter le JavaScript à la fin de la vue
$updatedIndex = file_get_contents($indexPath);
$updatedIndex = str_replace('</div>@endsection', '</div>

<!-- JavaScript pour les actions des produits -->
<script>
' . $javascriptCode . '
</script>

<!-- Meta tag CSRF pour JavaScript -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection', $updatedIndex);

file_put_contents($indexPath, $updatedIndex);
echo "  ✅ JavaScript ajouté pour le changement de statut\n";

// 3. Ajouter la route pour le changement de statut
echo "\n🛣️  Ajout de la route pour le changement de statut:\n";
$routesPath = 'routes/web.php';
if (file_exists($routesPath)) {
    $routesContent = file_get_contents($routesPath);
    
    // Vérifier si la route existe déjà
    if (strpos($routesContent, 'toggle-status') === false) {
        // Ajouter la route après les routes produits existantes
        $newRoute = "// Route pour changer le statut d\'un produit
Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggleStatus');";
        
        $updatedRoutes = str_replace("// Route pour les produits", "// Route pour les produits\n" . $newRoute, $routesContent);
        file_put_contents($routesPath, $updatedRoutes);
        echo "  ✅ Route toggle-status ajoutée\n";
    } else {
        echo "  ✅ Route toggle-status déjà existe\n";
    }
}

// 4. Ajouter la méthode toggleStatus au ProductController
echo "\n🎮 Ajout de la méthode toggleStatus au ProductController:\n";
$controllerPath = 'app/Http/Controllers/ProductController.php';
if (file_exists($controllerPath)) {
    $controllerContent = file_get_contents($controllerPath);
    
    // Vérifier si la méthode existe déjà
    if (strpos($controllerContent, 'public function toggleStatus') === false) {
        $newMethod = '
    public function toggleStatus(Request $request, Product $product)
    {
        $newStatus = $request->input(\'status\') === \'true\';
        
        $product->update([
            \'is_active\' => $newStatus
        ]);
        
        $statusText = $newStatus ? \'activé\' : \'désactivé\';
        
        return redirect()->route(\'products.index\')
            ->with(\'success\', "Produit {$statusText} avec succès.");
    }';
        
        // Ajouter la méthode avant la dernière accolade
        $updatedController = str_replace('}', $newMethod . "\n    }", $controllerContent);
        file_put_contents($controllerPath, $updatedController);
        echo "  ✅ Méthode toggleStatus ajoutée\n";
    } else {
        echo "  ✅ Méthode toggleStatus déjà existe\n";
    }
}

// 5. Améliorer le style des boutons
echo "\n🎨 Amélioration du style des boutons:\n";
$styleImprovements = '
<!-- Styles supplémentaires pour les boutons -->
<style>
.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
    border-radius: 0.25rem;
    transition: all 0.3s ease;
}

.btn-sm:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.btn-info {
    background-color: #0dcaf0;
    border-color: #0dcaf0;
    color: white;
}

.btn-info:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
}

.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #000;
}

.btn-warning:hover {
    background-color: #e0a800;
    border-color: #d39e00;
}

.btn-success {
    background-color: #198754;
    border-color: #198754;
    color: white;
}

.btn-success:hover {
    background-color: #157347;
    border-color: #146c43;
}

.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #5c636a;
    border-color: #565e64;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-danger:hover {
    background-color: #bb2d3b;
    border-color: #b02a37;
}

.d-flex {
    display: flex;
}

.gap-1 {
    gap: 0.25rem;
}

/* Animation pour les changements de statut */
.status-toggle {
    animation: statusChange 0.5s ease;
}

@keyframes statusChange {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}
</style>';

// Ajouter les styles à la vue
$updatedIndex = file_get_contents($indexPath);
$updatedIndex = str_replace('<!-- Meta tag CSRF pour JavaScript -->', $styleImprovements . "\n\n<!-- Meta tag CSRF pour JavaScript -->", $updatedIndex);
file_put_contents($indexPath, $updatedIndex);
echo "  ✅ Styles améliorés pour les boutons\n";

// 6. Nettoyer les caches
echo "\n🗑️  Nettoyage des caches:\n";
passthru('php artisan cache:clear');
passthru('php artisan view:clear');
passthru('php artisan route:clear');

echo "\n🎯 Boutons d\'action ajoutés avec succès!\n";
echo "📋 Fonctionnalités ajoutées:\n";
echo "  ✅ Bouton Voir (bleu) - Affiche les détails du produit\n";
echo "  ✅ Bouton Modifier (orange) - Formulaire de modification\n";
echo "  ✅ Bouton Statut (vert/gris) - Active/désactive le produit\n";
echo "  ✅ Bouton Supprimer (rouge) - Supprime avec confirmation\n";
echo "  ✅ Animations et effets hover\n";
echo "  ✅ JavaScript pour le changement de statut\n";
echo "  ✅ Route dédiée pour le toggle de statut\n";

echo "\n🌐 Testez les nouvelles fonctionnalités:\n";
echo "  📋 Liste: http://127.0.0.1:8000/products\n";
echo "  👁️  Voir: Cliquez sur le bouton bleu \"Voir\"\n";
echo "  ✏️  Modifier: Cliquez sur le bouton orange \"Modifier\"\n";
echo "  🔄 Statut: Cliquez sur le bouton vert/gris \"Actif/Inactif\"\n";
echo "  🗑️  Supprimer: Cliquez sur le bouton rouge \"Supprimer\"\n";

echo "\n💡 Utilisation des boutons:\n";
echo "  - Voir: Affiche la fiche complète du produit\n";
echo "  - Modifier: Ouvre le formulaire de modification\n";
echo "  - Statut: Change instantanément le statut actif/inactif\n";
echo "  - Supprimer: Supprime définitivement le produit\n";
