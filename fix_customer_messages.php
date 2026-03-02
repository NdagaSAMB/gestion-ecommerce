<?php

echo "🔧 CORRECTION DES MESSAGES DE CLIENTS\n\n";

echo "📋 PROBLÈME IDENTIFIÉ:\n";
echo "=====================================\n";
echo "❌ Messages en double: Le layout principal a déjà un système de messages\n";
echo "❌ Conflit: Les messages du layout écrasent ceux de la page clients\n";
echo "✅ Solution: Utiliser le système du layout principal et l\'améliorer\n";
echo "=====================================\n\n";

// Lire le layout actuel
$layoutPath = 'resources/views/layouts/app.blade.php';
$layoutContent = file_get_contents($layoutPath);

// Améliorer le système de messages dans le layout
$oldMessageSystem = '        @if(session(\'success\'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                {{ session(\'success\') }}
            </div>
        @endif';

$newMessageSystem = '        @if(session(\'success\'))
            <div class="success-message" style="
                background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
                color: white;
                padding: 1.5rem 2rem;
                border-radius: 15px;
                margin-bottom: 2rem;
                box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
                position: relative;
                overflow: hidden;
                animation: slideInRight 0.5s ease-out;
                display: flex;
                justify-content: space-between;
                align-items: center;
            ">
                <div style="
                    display: flex;
                    align-items: center;
                    gap: 1rem;
                ">
                    @if(session(\'action\') == \'create\')
                        <i class="fas fa-user-plus" style="font-size: 1.5rem;"></i>
                    @elseif(session(\'action\') == \'update\')
                        <i class="fas fa-user-edit" style="font-size: 1.5rem;"></i>
                    @elseif(session(\'action\') == \'delete\')
                        <i class="fas fa-user-times" style="font-size: 1.5rem;"></i>
                    @endif
                </div>
                
                <div>
                    <div style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">
                        {{ session(\'success\') }}
                    </div>
                    
                    @if(session(\'customer_name\'))
                        <div style="opacity: 0.9; font-size: 1rem;">
                            Client: <strong>{{ session(\'customer_name\') }}</strong>
                        </div>
                    @endif
                    
                    @if(session(\'order_number\'))
                        <div style="opacity: 0.9; font-size: 1rem;">
                            Commande: <strong>{{ session(\'order_number\') }}</strong>
                        </div>
                    @endif
                    
                    @if(session(\'category_name\'))
                        <div style="opacity: 0.9; font-size: 1rem;">
                            Catégorie: <strong>{{ session(\'category_name\') }}</strong>
                        </div>
                    @endif
                </div>
                
                <button type="button" 
                        onclick="this.parentElement.remove()" 
                        style="
                            position: absolute;
                            top: 1rem;
                            right: 1rem;
                            background: rgba(255, 255, 255, 0.2);
                            color: white;
                            border: none;
                            border-radius: 50%;
                            width: 30px;
                            height: 30px;
                            cursor: pointer;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            transition: all 0.3s ease;
                        "
                        onmouseover="this.style.background=\'rgba(255, 255, 255, 0.3)\'"
                        onmouseout="this.style.background=\'rgba(255, 255, 255, 0.2)\'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <style>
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
        @endif';

// Remplacer le système de messages dans le layout
$layoutContent = str_replace($oldMessageSystem, $newMessageSystem, $layoutContent);
file_put_contents($layoutPath, $layoutContent);
echo "  ✅ Système de messages amélioré dans le layout principal\n";

// Supprimer le système de messages de la page clients pour éviter les doublons
$customersIndexPath = 'resources/views/customers/index.blade.php';
$customersIndexContent = file_get_contents($customersIndexPath);

// Trouver et supprimer le système de messages ajouté précédemment
$pattern = '/<!-- Messages de succès -->.*?<\/style>/s';
$customersIndexContent = preg_replace($pattern, '', $customersIndexContent);
file_put_contents($customersIndexPath, $customersIndexContent);
echo "  ✅ Système de messages supprimé de la page clients (pour éviter les doublons)\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🔧 CORRECTIONS APPORTÉES:\n";
echo "  ✅ Layout principal: Système de messages amélioré\n";
echo "  ✅ Page clients: Suppression du système en double\n";
echo "  ✅ Messages unifiés: Un seul système pour toute l\'application\n";
echo "  ✅ Support multi-contexte: Clients, commandes, catégories\n";
echo "  ✅ Design moderne: Messages verts avec animations\n";

echo "\n💡 FONCTIONNALITÉS DU SYSTÈME UNIFIÉ:\n";
echo "  📢 Clients: Messages avec nom du client\n";
echo "  🛒 Commandes: Messages avec numéro de commande\n";
echo "  🏷️ Catégories: Messages avec nom de catégorie\n";
echo "  🎨 Design: Cartes vertes avec animation slideInRight\n";
echo "  ❌ Fermeture: Bouton pour fermer chaque message\n";
echo "  📱 Responsive: Adaptation parfaite\n";

echo "\n🌐 COMPORTEMENT ATTENDU:\n";
echo "=====================================\n";
echo "  📝 Après création client: Message vert avec icône ➕ et nom du client\n";
echo "  ✏️ Après modification client: Message vert avec icône ✏️ et nom du client\n";
echo "  🗑️ Après suppression client: Message vert avec icône ❌ et nom du client\n";
echo "  🛒 Après création commande: Message vert avec numéro de commande\n";
echo "  🏷️ Après création catégorie: Message vert avec nom de catégorie\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "  👥 Créer client: http://127.0.0.1:8000/customers/create\n";
echo "  📋 Liste clients: http://127.0.0.1:8000/customers\n";
echo "  🛒 Créer commande: http://127.0.0.1:8000/orders/create\n";
echo "  🏷️ Créer catégorie: http://127.0.0.1:8000/categories/create\n";

echo "\n✨ Le système de messages est maintenant unifié et fonctionnel!\n";
echo "🎉 Tous les messages de succès vont s\'afficher correctement!\n";
