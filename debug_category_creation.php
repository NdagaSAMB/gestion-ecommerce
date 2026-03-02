<?php

echo "🔍 DÉBOGAGE DE LA CRÉATION DE CATÉGORIE\n\n";

// Vérifier le contrôleur actuel
$controllerPath = 'app/Http/Controllers/CategoryController.php';
$controllerContent = file_get_contents($controllerPath);

echo "📋 CONTENU ACTUEL DU CONTRÔLEUR:\n";
echo "=====================================\n";

// Extraire la méthode store
if (preg_match('/public function store\(Request \$request\)(.*?)\n    \}/s', $controllerContent, $matches)) {
    echo "Méthode store() trouvée:\n";
    echo $matches[1] . "\n";
    echo "=====================================\n";
} else {
    echo "❌ Méthode store() non trouvée dans le contrôleur\n";
}

// Vérifier les routes
$routesPath = 'routes/categories.php';
if (file_exists($routesPath)) {
    $routesContent = file_get_contents($routesPath);
    echo "📋 ROUTES DES CATÉGORIES:\n";
    echo "=====================================\n";
    echo $routesContent . "\n";
    echo "=====================================\n";
} else {
    echo "❌ Fichier routes/categories.php n\'existe pas\n";
}

// Vérifier la vue create
$createViewPath = 'resources/views/categories/create.blade.php';
if (file_exists($createViewPath)) {
    $createContent = file_get_contents($createViewPath);
    echo "📋 VUE CREATE (premières lignes):\n";
    echo "=====================================\n";
    $lines = explode("\n", $createContent);
    for ($i = 0; $i < min(20, count($lines)); $i++) {
        echo ($i + 1) . ": " . $lines[$i] . "\n";
    }
    echo "=====================================\n";
} else {
    echo "❌ Fichier create.blade.php n\'existe pas\n";
}

// Vérifier le modèle Category
$modelPath = 'app/Models/Category.php';
if (file_exists($modelPath)) {
    $modelContent = file_get_contents($modelPath);
    echo "📋 MODÈLE CATEGORY (premières lignes):\n";
    echo "=====================================\n";
    $lines = explode("\n", $modelContent);
    for ($i = 0; $i < min(20, count($lines)); $i++) {
        echo ($i + 1) . ": " . $lines[$i] . "\n";
    }
    echo "=====================================\n";
} else {
    echo "❌ Fichier Category.php n\'existe pas\n";
}

// Vérifier la base de données
echo "📋 TEST DE CONNEXION À LA BASE DE DONNÉES:\n";
echo "=====================================\n";

try {
    // Tenter de se connecter à la base
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=gestion_commerce', 
        'root', 
        '', 
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "✅ Connexion à la base réussie\n";
    
    // Vérifier la table categories
    $stmt = $pdo->query("SHOW TABLES LIKE 'categories'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Table 'categories' existe\n";
        
        // Vérifier la structure
        $stmt = $pdo->query("DESCRIBE categories");
        echo "📋 Structure de la table categories:\n";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
    } else {
        echo "❌ Table 'categories' n\'existe pas\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur de connexion à la base: " . $e->getMessage() . "\n";
}

echo "=====================================\n";
echo "🔍 FIN DU DÉBOGAGE\n";
echo "=====================================\n";

echo "\n💡 PROCHAINES ÉTAPES:\n";
echo "1. Vérifier que le formulaire POST vers la bonne route\n";
echo "2. Vérifier que la méthode store() est correcte\n";
echo "3. Vérifier que la validation fonctionne\n";
echo "4. Vérifier que la redirection fonctionne\n";

echo "\n🌐 URLS DE TEST:\n";
echo "- GET /categories/create : Formulaire de création\n";
echo "- POST /categories : Soumission du formulaire\n";
echo "- GET /categories : Liste des catégories\n";
