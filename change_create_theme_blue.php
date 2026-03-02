<?php

echo "🎨 CHANGEMENT DU THÈME VERS BLEU/VIOLET POUR LA PAGE CRÉATION\n\n";

// Modifier le thème de la page de création vers bleu/violet
$blueThemeContent = '@extends(\'layouts.app\')

@section(\'title\', \'Créer une Catégorie\')

@section(\'content\')
<style>
/* Design moderne pour la page de création avec thème bleu/violet */
.create-category-page {
    max-width: 1000px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

/* Header moderne bleu/violet */
.create-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem;
    border-radius: 20px;
    margin-bottom: 2rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.create-header::before {
    content: \'\';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, 
        transparent, 
        rgba(255,255,255,0.1), 
        transparent
    );
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.create-header-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
}

.create-title h1 {
    margin: 0 0 0.5rem 0;
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.create-title p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.2rem;
    font-weight: 300;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    border: 2px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.btn-back:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Carte du formulaire */
.form-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    overflow: hidden;
    position: relative;
}

.form-card::before {
    content: \'\';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
    animation: gradient-shift 3s ease-in-out infinite;
}

@keyframes gradient-shift {
    0%, 100% { transform: translateX(0); }
    50% { transform: translateX(10px); }
}

.form-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 2rem;
    border-bottom: 1px solid #dee2e6;
}

.form-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0;
}

.form-body {
    padding: 3rem;
}

/* Champs du formulaire */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.form-group {
    position: relative;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 1rem;
    font-size: 1rem;
}

.form-label i {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 8px;
    font-size: 12px;
}

.form-control {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
    transform: translateY(-2px);
}

.form-control:hover {
    border-color: #764ba2;
    background: white;
}

textarea.form-control {
    resize: vertical;
    min-height: 120px;
    font-family: inherit;
}

/* Checkbox stylisé */
.form-check {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-top: 1rem;
}

.form-check-input {
    width: 24px;
    height: 24px;
    accent-color: #667eea;
    cursor: pointer;
}

.form-check-label {
    font-weight: 500;
    color: #4a5568;
    cursor: pointer;
    user-select: none;
    transition: color 0.3s ease;
}

.form-check-label:hover {
    color: #667eea;
}

/* Boutons d\'action */
.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid #e2e8f0;
}

.btn {
    padding: 1rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
}

.btn-cancel {
    background: #f8f9fa;
    color: #6c757d;
    border: 2px solid #6c757d;
}

.btn-cancel:hover {
    background: #e9ecef;
    color: #495057;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.2);
}

.btn-submit {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.btn-submit:hover {
    background: linear-gradient(135deg, #764ba2, #667eea);
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
}

.btn-submit:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

/* Icônes */
.btn i {
    font-size: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .create-category-page {
        padding: 1rem 0.5rem;
    }
    
    .create-header {
        padding: 2rem;
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .create-title h1 {
        font-size: 2rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="create-category-page">
    <!-- Header moderne bleu/violet -->
    <div class="create-header">
        <div class="create-header-content">
            <div class="create-title">
                <h1>Créer une Catégorie</h1>
                <p>Ajoutez une nouvelle catégorie à votre catalogue</p>
            </div>
            <a href="{{ route(\'categories.index\') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Retour</span>
            </a>
        </div>
    </div>

    <!-- Carte du formulaire -->
    <div class="form-card">
        <div class="form-header">
            <div class="form-title">
                <i class="fas fa-plus"></i>
                Informations de la Catégorie
            </div>
        </div>
        
        <div class="form-body">
            <form method="POST" action="{{ route(\'categories.store\') }}">
                @csrf
                
                <!-- Ligne du formulaire -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag"></i>
                            <span>Nom de la catégorie</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               class="form-control" 
                               value="{{ old(\'name\') }}" 
                               placeholder="Entrez le nom de la catégorie" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-toggle-on"></i>
                            <span>Statut</span>
                        </label>
                        <div class="form-check">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_active" 
                                   id="is_active" 
                                   {{ old(\'is_active\', true) ? \'checked\' : \'\' }}>
                            <label class="form-check-label" for="is_active">
                                Catégorie active
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i>
                        <span>Description</span>
                    </label>
                    <textarea name="description" 
                              class="form-control" 
                              rows="4" 
                              placeholder="Décrivez cette catégorie en détail...">{{ old(\'description\') }}</textarea>
                </div>
                
                <!-- Boutons d\'action -->
                <div class="form-actions">
                    <a href="{{ route(\'categories.index\') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i>
                        <span>Annuler</span>
                    </a>
                    
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-save"></i>
                        <span>Créer la catégorie</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection';

file_put_contents('resources/views/categories/create.blade.php', $blueThemeContent);
echo "  ✅ Fichier create.blade.php modifié avec thème bleu/violet\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🎨 CHANGEMENT DE THÈME EFFECTUÉ:\n";
echo "  ✅ Header: Dégradé bleu/violet avec shimmer\n";
echo "  ✅ Carte: Animation header bleue\n";
echo "  ✅ Champs: Focus et hover bleus\n";
echo "  ✅ Boutons: Dégradés bleus et animés\n";
echo "  ✅ Icônes: Badges bleus dans les labels\n";
echo "  ✅ Responsive: Adaptation mobile conservée\n";

echo "\n💡 NOUVEAU THÈME BLEU/VIOLET:\n";
echo "  🌈 Couleurs: #667eea (bleu) vers #764ba2 (violet)\n";
echo "  ✨ Animations: Shimmer et transitions fluides\n";
echo "  🎯 Focus: Border color bleue avec ombre\n";
echo "  📱 Responsive: Grid et flexbox optimisés\n";
echo "  🎨 Design: Cohérent avec le thème global bleu\n";

echo "\n🎯 CARACTÉRISTIQUES TECHNIQUES:\n";
echo "  ⚡ CSS moderne: Transitions cubiques fluides\n";
echo "  🎨 Variables: Cohérence des couleurs bleu/violet\n";
echo "  📐 Layout: Grid et flexbox optimisés\n";
echo "  🎪 Animations: Keyframes et effets visuels\n";
echo "  📱 Media queries: Breakpoints responsives\n";

echo "\n🌐 ACCÈS POUR TESTER:\n";
echo "  📝 Page bleue: http://127.0.0.1:8000/categories/create\n";
echo "  📋 Liste catégories: http://127.0.0.1:8000/categories\n";

echo "\n✨ Le thème bleu/violet est maintenant appliqué!\n";
echo "🎉 Design moderne et cohérent garanti!\n";
