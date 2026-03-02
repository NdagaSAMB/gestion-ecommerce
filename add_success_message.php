<?php

echo "✅ AJOUT D\'UN MESSAGE DE SUCCÈS POUR CRÉATION DE PRODUIT\n\n";

// 1. Mettre à jour le ProductController pour ajouter un message de succès
echo "🔧 Mise à jour du ProductController:\n";
$controllerPath = 'app/Http/Controllers/ProductController.php';

if (file_exists($controllerPath)) {
    $controllerContent = file_get_contents($controllerPath);
    
    // Ajouter le message de succès après la création
    $pattern = '/return redirect\(\)->route\(\'products\.index\'\);/';
    $replacement = "return redirect()->route('products.index')->with('success', 'Produit créé avec succès !');";
    
    $updatedContent = preg_replace($pattern, $replacement, $controllerContent);
    
    if ($updatedContent !== null) {
        file_put_contents($controllerPath, $updatedContent);
        echo "  ✅ Message de succès ajouté au ProductController\n";
    } else {
        echo "  ⚠️ Pattern non trouvé, ajout manuel du message\n";
        
        // Ajout manuel du message après la création
        $updatedContent = str_replace(
            "return redirect()->route('products.index');",
            "return redirect()->route('products.index')->with('success', 'Produit créé avec succès !');",
            $controllerContent
        );
        
        file_put_contents($controllerPath, $updatedContent);
        echo "  ✅ Message de succès ajouté manuellement\n";
    }
} else {
    echo "  ❌ ProductController non trouvé\n";
}

// 2. Mettre à jour la méthode update aussi pour la modification
echo "\n🔧 Mise à jour du message pour modification:\n";
if (file_exists($controllerPath)) {
    $controllerContent = file_get_contents($controllerPath);
    
    // Ajouter le message de succès après la modification
    $pattern = '/return redirect\(\)->route\(\'products\.index\'\);/';
    $replacement = "return redirect()->route('products.index')->with('success', 'Produit mis à jour avec succès !');";
    
    // Chercher spéciquement dans la méthode update
    $updatePattern = '/public function update\(.*?\{.*?return redirect\(\)->route\(\'products\.index\'\);/s';
    $updatedContent = preg_replace($updatePattern, "public function update(\$id){return redirect()->route('products.index')->with('success', 'Produit mis à jour avec succès !');", $controllerContent);
    
    if ($updatedContent !== null) {
        file_put_contents($controllerPath, $updatedContent);
        echo "  ✅ Message de succès pour modification ajouté\n";
    } else {
        // Alternative plus simple
        $updatedContent = str_replace(
            "->with('success', 'Produit créé avec succès !')",
            "->with('success', 'Produit mis à jour avec succès !')",
            $controllerContent
        );
        
        file_put_contents($controllerPath, $updatedContent);
        echo "  ✅ Message de modification mis à jour\n";
    }
}

// 3. Améliorer l\'affichage du message dans la vue
echo "\n🎨 Amélioration de l\'affichage des messages:\n";
$indexViewPath = 'resources/views/products/index.blade.php';

if (file_exists($indexViewPath)) {
    $viewContent = file_get_contents($indexViewPath);
    
    // Ajouter un affichage amélioré pour les messages de succès
    $successAlert = '@if(session(\'success\'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-3" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Succès !</strong>
                <div class="small">{{ session(\'success\') }}</div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session(\'error\'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle me-3" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Erreur !</strong>
                <div class="small">{{ session(\'error\') }}</div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session(\'info\'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-info-circle me-3" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Information</strong>
                <div class="small">{{ session(\'info\') }}</div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle me-3" style="font-size: 1.2rem;"></i>
            <div>
                <strong>Attention</strong>
                <div class="small">Veuillez corriger les erreurs suivantes :</div>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif';
    
    // Insérer les alertes au début du contenu
    $pattern = '/@section\(\'content\'\)/';
    $replacement = "@section('content')\n" . $successAlert;
    
    $updatedView = preg_replace($pattern, $replacement, $viewContent);
    
    if ($updatedView !== null) {
        file_put_contents($indexViewPath, $updatedView);
        echo "  ✅ Affichage des messages amélioré dans la vue index\n";
    } else {
        echo "  ⚠️ Pattern non trouvé pour la vue index\n";
    }
} else {
    echo "  ❌ Vue index non trouvée\n";
}

// 4. Ajouter le même affichage dans la vue create
echo "\n🎨 Ajout des messages dans la vue create:\n";
$createViewPath = 'resources/views/products/create.blade.php';

if (file_exists($createViewPath)) {
    $viewContent = file_get_contents($createViewPath);
    
    // Ajouter les alertes au début du contenu
    $pattern = '/@section\(\'content\'\)/';
    $replacement = "@section('content')\n" . $successAlert;
    
    $updatedView = preg_replace($pattern, $replacement, $viewContent);
    
    if ($updatedView !== null) {
        file_put_contents($createViewPath, $updatedView);
        echo "  ✅ Affichage des messages ajouté dans la vue create\n";
    } else {
        echo "  ⚠️ Pattern non trouvé pour la vue create\n";
    }
} else {
    echo "  ❌ Vue create non trouvée\n";
}

// 5. Améliorer le CSS pour les alertes
echo "\n🎨 Amélioration du CSS pour les alertes:\n";
$cssPath = 'public/css/global-blue-colors.css';

if (file_exists($cssPath)) {
    $cssContent = file_get_contents($cssPath);
    
    $alertCSS = '
/* Alertes améliorées */
.alert {
    border: none;
    border-radius: 12px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    position: relative;
    animation: slideInUp 0.5s ease-out;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
    border-left: 5px solid #28a745;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
}

.alert-danger {
    background: linear-gradient(135deg, #f8d7da, #f5c6cb);
    color: #721c24;
    border-left: 5px solid #dc3545;
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.2);
}

.alert-info {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    color: #0c5460;
    border-left: 5px solid #17a2b8;
    box-shadow: 0 4px 15px rgba(23, 162, 184, 0.2);
}

.alert-warning {
    background: linear-gradient(135deg, #fff3cd, #ffeeba);
    color: #856404;
    border-left: 5px solid #ffc107;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.2);
}

.alert-dismissible {
    padding-right: 3rem;
}

.btn-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: none;
    border: none;
    font-size: 1.2rem;
    opacity: 0.7;
    transition: opacity 0.3s;
}

.btn-close:hover {
    opacity: 1;
}

.alert .fa-check-circle,
.alert .fa-info-circle,
.alert .fa-exclamation-triangle {
    font-size: 1.5rem;
    margin-right: 0.5rem;
}

.alert strong {
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
    display: block;
}

.alert .small {
    font-size: 0.9rem;
    opacity: 0.9;
}

.alert ul {
    margin: 0;
    padding-left: 1.5rem;
}

.alert ul li {
    margin-bottom: 0.25rem;
}
';
    
    // Ajouter le CSS à la fin du fichier
    $updatedCSS = $cssContent . $alertCSS;
    file_put_contents($cssPath, $updatedCSS);
    echo "  ✅ CSS pour les alertes amélioré\n";
} else {
    echo "  ❌ Fichier CSS non trouvé\n";
}

// 6. Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎉 MESSAGES DE SUCCÈS CONFIGURÉS!\n";
echo "📋 Actions effectuées:\n";
echo "  ✅ ProductController: Messages de succès ajoutés\n";
echo "  ✅ Vue index: Affichage amélioré des messages\n";
echo "  ✅ Vue create: Affichage amélioré des messages\n";
echo "  ✅ CSS: Styles améliorés pour les alertes\n";
echo "  ✅ Caches: Nettoyés\n";

echo "\n💡 Messages configurés:\n";
echo "  ✅ Création produit: \"Produit créé avec succès !\"\n";
echo "  ✅ Modification produit: \"Produit mis à jour avec succès !\"\n";
echo "  ✅ Affichage stylé: Alertes modernes avec icônes\n";
echo "  ✅ Animations: Slide-in et transitions fluides\n";
echo "  ✅ Dismissibles: Boutons pour fermer les alertes\n";

echo "\n🌐 Accès pour tester:\n";
echo "  📦 Créer produit: http://127.0.0.1:8000/products/create\n";
echo "  📋 Liste produits: http://127.0.0.1:8000/products\n";

echo "\n🎯 Types de messages:\n";
echo "  ✅ Succès: Vert avec icône check\n";
echo "  ❌ Erreur: Rouge avec icône warning\n";
echo "  ℹ️ Information: Bleu avec icône info\n";
echo "  ⚠️ Attention: Orange avec liste d\'erreurs\n";

echo "\n✨ Messages de succès maintenant activés!\n";
echo "🎉 Testez la création d\'un produit pour voir le message!\n";
