<?php

echo "🧪 TEST SIMPLE DE CRÉATION DE CATÉGORIE\n\n";

// Créer un formulaire de test ultra-simple
$testFormContent = '@extends(\'layouts.app\')

@section(\'title\', \'Test Création Catégorie\')

@section(\'content\')
<div style="max-width: 600px; margin: 2rem auto; padding: 2rem; background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <h1 style="margin-bottom: 2rem; color: #333;">Test Création Catégorie</h1>
    
    <form method="POST" action="{{ route(\'categories.store\') }}" style="display: flex; flex-direction: column; gap: 1rem;">
        @csrf
        
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Nom:</label>
            <input type="text" 
                   name="name" 
                   value="{{ old(\'name\') }}" 
                   placeholder="Nom de la catégorie" 
                   required 
                   style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">
        </div>
        
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Description:</label>
            <textarea name="description" 
                      placeholder="Description" 
                      rows="3" 
                      style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 5px;">{{ old(\'description\') }}</textarea>
        </div>
        
        <div>
            <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: bold;">
                <input type="checkbox" 
                       name="is_active" 
                       value="1" 
                       {{ old(\'is_active\') ? \'checked\' : \'\' }}
                       style="width: auto;">
                Catégorie active
            </label>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 1rem;">
            <a href="{{ route(\'categories.index\') }}" 
               style="padding: 0.75rem 1.5rem; background: #6c757d; color: white; text-decoration: none; border-radius: 5px;">
                Annuler
            </a>
            <button type="submit" 
                    style="padding: 0.75rem 1.5rem; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Créer la catégorie
            </button>
        </div>
    </form>
</div>

@if(session(\'success\'))
    <div style="background: #d4edda; color: #155724; padding: 1rem; margin: 1rem 0; border-radius: 5px; border: 1px solid #c3e6cb;">
        {{ session(\'success\') }}
        @if(session(\'category_name\'))
            <br><strong>Catégorie:</strong> {{ session(\'category_name\') }}
        @endif
    </div>
@endif
@endsection';

file_put_contents('resources/views/categories/test-create.blade.php', $testFormContent);
echo "  ✅ Formulaire de test créé\n";

// Créer une route de test
$testRouteContent = '<?php

use App\\Http\\Controllers\\CategoryController;
use Illuminate\\Support\\Facades\\Route;

// Route de test pour la création
Route::get(\'/test-create\', function() {
    return view(\'categories.test-create\');
})->name(\'categories.test.create\');

Route::post(\'/test-create\', [CategoryController::class, \'store\'])->name(\'categories.test.store\');
';

file_put_contents('routes/test-categories.php', $testRouteContent);
echo "  ✅ Route de test créée\n";

// Ajouter la route de test dans web.php
$webPath = 'routes/web.php';
$webContent = file_get_contents($webPath);

if (strpos($webContent, 'test-categories.php') === false) {
    $webContent .= "\n// Include test routes\nrequire __DIR__.\'/test-categories.php\';\n";
    file_put_contents($webPath, $webContent);
    echo "  ✅ Route de test ajoutée à web.php\n";
} else {
    echo "  ℹ️ Route de test déjà présente dans web.php\n";
}

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');
passthru('php artisan route:clear');

echo "\n🧪 TEST DE CRÉATION PRÊT:\n";
echo "=====================================\n";
echo "📝 Formulaire de test: http://127.0.0.1:8000/test-create\n";
echo "📋 Liste catégories: http://127.0.0.1:8000/categories\n";
echo "=====================================\n";

echo "\n💡 ÉTAPES DE TEST:\n";
echo "1. Allez sur: http://127.0.0.1:8000/test-create\n";
echo "2. Remplissez le formulaire avec:\n";
echo "   - Nom: \"Catégorie Test\"\n";
echo "   - Description: \"Description de test\"\n";
echo "   - Cochez \"Catégorie active\"\n";
echo "3. Cliquez sur \"Créer la catégorie\"\n";
echo "4. Vérifiez si vous êtes redirigé vers la liste\n";
echo "5. Vérifiez si le message de succès s\'affiche\n";

echo "\n🔍 SI ÇA NE FONCTIONNE PAS:\n";
echo "- Vérifiez les logs Laravel: storage/logs/laravel.log\n";
echo "- Vérifiez la console du navigateur\n";
echo "- Vérifiez l\'onglet Réseau du navigateur\n";

echo "\n✨ Test de création prêt!\n";
echo "🎉 Utilisez ce formulaire pour diagnostiquer le problème!\n";
