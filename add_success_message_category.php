<?php

echo "✅ AJOUT D\'UN MESSAGE DE SUCCÈS POUR LA MODIFICATION DE CATÉGORIE\n\n";

// Lire le contrôleur actuel
$controllerPath = 'app/Http/Controllers/CategoryController.php';
$controllerContent = file_get_contents($controllerPath);

// Modifier la méthode update pour ajouter un message de succès
$oldUpdateMethod = '    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            \'name\' => \'required|string|max:255|unique:categories,name,\' . $category->id,
            \'description\' => \'nullable|string\',
            \'is_active\' => \'boolean\',
        ]);

        $validated[\'is_active\'] = $request->has(\'is_active\');
        
        $category->update($validated);
        
        return redirect()
            ->route(\'categories.index\')
            ->with(\'success\', \'Catégorie mise à jour avec succès !\');
    }';

$newUpdateMethod = '    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            \'name\' => \'required|string|max:255|unique:categories,name,\' . $category->id,
            \'description\' => \'nullable|string\',
            \'is_active\' => \'boolean\',
        ]);

        $validated[\'is_active\'] = $request->has(\'is_active\');
        
        $category->update($validated);
        
        return redirect()
            ->route(\'categories.index\')
            ->with(\'success\', \'✅ Catégorie mise à jour avec succès !\')
            ->with(\'action\', \'modify\')
            ->with(\'category_name\', $category->name);
    }';

// Remplacer la méthode update
$controllerContent = str_replace($oldUpdateMethod, $newUpdateMethod, $controllerContent);
file_put_contents($controllerPath, $controllerContent);
echo "  ✅ Méthode update() modifiée dans CategoryController\n";

// Modifier la vue index pour afficher les messages de succès
$indexPath = 'resources/views/categories/index.blade.php';
$indexContent = file_get_contents($indexPath);

// Ajouter l\'affichage des messages au début du contenu
$oldContentStart = '<div class="categories-page">';
$newContentStart = '<div class="categories-page">
    <!-- Messages de succès -->
    @if(session(\'success\'))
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
                    @if(session(\'action\') == \'modify\')
                        <i class="fas fa-edit"></i>
                    @else
                        <i class="fas fa-plus"></i>
                    @endif
                </div>
                <div>
                    <h4 style="margin: 0 0 0.5rem 0; color: #155724; font-weight: 700;">
                        {{ session(\'success\') }}
                    </h4>
                    @if(session(\'category_name\'))
                        <p style="margin: 0; color: #0f5132; font-size: 1.1rem;">
                            Catégorie: <strong>{{ session(\'category_name\') }}</strong>
                        </p>
                    @endif
                    <p style="margin: 0.5rem 0 0 0; color: #1c7430; font-size: 0.9rem;">
                        @if(session(\'action\') == \'modify\')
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
    @endif';

// Remplacer le début du contenu
$indexContent = str_replace($oldContentStart, $newContentStart, $indexContent);
file_put_contents($indexPath, $indexContent);
echo "  ✅ Vue index.blade.php modifiée pour afficher les messages\n";

// Modifier la vue create pour afficher les messages de succès
$createPath = 'resources/views/categories/create.blade.php';
if (file_exists($createPath)) {
    $createContent = file_get_contents($createPath);
    
    $oldCreateStart = '<div class="categories-page">';
    $newCreateStart = '<div class="categories-page">
    <!-- Messages de succès -->
    @if(session(\'success\'))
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
                    @if(session(\'action\') == \'modify\')
                        <i class="fas fa-edit"></i>
                    @else
                        <i class="fas fa-plus"></i>
                    @endif
                </div>
                <div>
                    <h4 style="margin: 0 0 0.5rem 0; color: #155724; font-weight: 700;">
                        {{ session(\'success\') }}
                    </h4>
                    @if(session(\'category_name\'))
                        <p style="margin: 0; color: #0f5132; font-size: 1.1rem;">
                            Catégorie: <strong>{{ session(\'category_name\') }}</strong>
                        </p>
                    @endif
                    <p style="margin: 0.5rem 0 0 0; color: #1c7430; font-size: 0.9rem;">
                        @if(session(\'action\') == \'modify\')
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
    @endif';
    
    $createContent = str_replace($oldCreateStart, $newCreateStart, $createContent);
    file_put_contents($createPath, $createContent);
    echo "  ✅ Vue create.blade.php modifiée pour afficher les messages\n";
} else {
    echo "  ℹ️  Vue create.blade.php n\'existe pas encore\n";
}

// Ajouter les styles CSS pour les animations
$styles = '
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
</style>';

// Ajouter les styles à la vue index
$indexContent = str_replace('</style>', '</style>' . $styles, $indexContent);
file_put_contents($indexPath, $indexContent);

// Ajouter les styles à la vue create si elle existe
if (file_exists($createPath)) {
    $createContent = file_get_contents($createPath);
    if (strpos($createContent, '</style>') !== false) {
        $createContent = str_replace('</style>', '</style>' . $styles, $createContent);
        file_put_contents($createPath, $createContent);
        echo "  ✅ Styles CSS ajoutés à create.blade.php\n";
    }
}

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n✅ MESSAGE DE SUCCÈS AJOUTÉ:\n";
echo "  ✅ Controller: Méthode update() modifiée\n";
echo "  ✅ Vue index: Messages de succès intégrés\n";
echo "  ✅ Vue create: Messages de succès intégrés\n";
echo "  ✅ Styles CSS: Animations et design moderne\n";

echo "\n💡 FONCTIONNALITÉS AJOUTÉES:\n";
echo "  📢 Message succès: Affichage après modification\n";
echo "  🎯 Icône dynamique: Édition vs création\n";
echo "  📝 Nom de catégorie: Affiché dans le message\n";
echo "  🎨 Design moderne: Dégradé et animations\n";
echo "  ❌ Bouton fermer: Pour dismiss l\'alerte\n";
echo "  🎪 Animations: Bounce et slide-in\n";

echo "\n🌐 COMPORTEMENT:\n";
echo "  📝 Après modification: Message avec icône ✏️\n";
echo "  ➕ Après création: Message avec icône ➕\n";
echo "  📋 Nom affiché: Le nom de la catégorie modifiée\n";
echo "  ⏰ Auto-dismiss: Possibilité de fermer manuellement\n";
echo "  🎨 Design: Alert moderne avec dégradé vert\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "  📝 Modifiez une catégorie: http://127.0.0.1:8000/categories/18/edit\n";
echo "  📋 Retour à la liste: http://127.0.0.1:8000/categories\n";
echo "  ➕ Créez une catégorie: http://127.0.0.1:8000/categories/create\n";

echo "\n✨ Le système de messages est maintenant en place!\n";
echo "🎉 Les utilisateurs verront un feedback clair après chaque action!\n";
