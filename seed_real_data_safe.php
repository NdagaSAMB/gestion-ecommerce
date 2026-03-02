<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🌱 Création de données réelles pour le système ERP...\n\n";

// 1. Produits réels avec images
$realProducts = [
    [
        'name' => 'MacBook Pro 14"',
        'description' => 'Ordinateur portable professionnel avec puce M3 Pro, 18 Go RAM, 512 Go SSD',
        'price' => 1999.99,
        'cost_price' => 1499.99,
        'stock' => 15,
        'min_stock' => 3,
        'sku' => 'MBP-14-M3-512',
        'category_id' => 1, // Informatique
        'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&h=300&fit=crop',
        'is_active' => 1
    ],
    [
        'name' => 'iPhone 15 Pro Max',
        'description' => 'Smartphone Apple dernière génération, 256 Go, Titane',
        'price' => 1299.99,
        'cost_price' => 999.99,
        'stock' => 25,
        'min_stock' => 5,
        'sku' => 'IP15-PM-256',
        'category_id' => 2, // Téléphonie
        'image' => 'https://images.unsplash.com/photo-1592286115803-a1c3b552ee43?w=400&h=300&fit=crop',
        'is_active' => 1
    ],
    [
        'name' => 'Samsung Galaxy S24 Ultra',
        'description' => 'Smartphone Android premium, 256 Go, S-Pen inclus',
        'price' => 1199.99,
        'cost_price' => 899.99,
        'stock' => 20,
        'min_stock' => 4,
        'sku' => 'SGS24U-256',
        'category_id' => 2, // Téléphonie
        'image' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e597?w=400&h=300&fit=crop',
        'is_active' => 1
    ],
    [
        'name' => 'iPad Air 11"',
        'description' => 'Tablette Apple avec puce M1, 64 Go WiFi',
        'price' => 699.99,
        'cost_price' => 499.99,
        'stock' => 18,
        'min_stock' => 3,
        'sku' => 'IPA-11-64',
        'category_id' => 3, // Tablettes
        'image' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400&h=300&fit=crop',
        'is_active' => 1
    ],
    [
        'name' => 'AirPods Pro 2',
        'description' => 'Écouteurs sans fil avec réduction de bruit active',
        'price' => 249.99,
        'cost_price' => 149.99,
        'stock' => 50,
        'min_stock' => 10,
        'sku' => 'APP-2',
        'category_id' => 4, // Accessoires
        'image' => 'https://images.unsplash.com/photo-1606220945770-fa8e08ee2a15?w=400&h=300&fit=crop',
        'is_active' => 1
    ],
    [
        'name' => 'Sony WH-1000XM5',
        'description' => 'Casque audio sans fil avec réduction de bruit',
        'price' => 399.99,
        'cost_price' => 299.99,
        'stock' => 12,
        'min_stock' => 2,
        'sku' => 'S-WH-XM5',
        'category_id' => 4, // Accessoires
        'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop',
        'is_active' => 1
    ],
    [
        'name' => 'Apple Watch Series 9',
        'description' => 'Montre connectée GPS, 45mm',
        'price' => 449.99,
        'cost_price' => 349.99,
        'stock' => 30,
        'min_stock' => 6,
        'sku' => 'AWS9-45',
        'category_id' => 5, // Montres
        'image' => 'https://images.unsplash.com/photo-1551816230-ef5deaed4a26?w=400&h=300&fit=crop',
        'is_active' => 1
    ],
    [
        'name' => 'Samsung Galaxy Watch 6',
        'description' => 'Montre connectée Android, 44mm',
        'price' => 349.99,
        'cost_price' => 249.99,
        'stock' => 25,
        'min_stock' => 5,
        'sku' => 'SGW6-44',
        'category_id' => 5, // Montres
        'image' => 'https://images.unsplash.com/photo-1579316760630-28e2bdc56c71?w=400&h=300&fit=crop',
        'is_active' => 1
    ],
    [
        'name' => 'Mac Studio M2',
        'description' => 'Station de travail professionnelle avec puce M2 Max',
        'price' => 2999.99,
        'cost_price' => 2299.99,
        'stock' => 8,
        'min_stock' => 2,
        'sku' => 'MS-M2X',
        'category_id' => 1, // Informatique
        'image' => 'https://images.unsplash.com/photo-1598928424272-65e0c2447706?w=400&h=300&fit=crop',
        'is_active' => 1
    ],
    [
        'name' => 'Magic Keyboard',
        'description' => 'Clavier sans fil Apple avec Touch ID',
        'price' => 149.99,
        'cost_price' => 99.99,
        'stock' => 40,
        'min_stock' => 8,
        'sku' => 'MK-TID',
        'category_id' => 4, // Accessoires
        'image' => 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?w=400&h=300&fit=crop',
        'is_active' => 1
    ]
];

// 2. Clients réels
$realCustomers = [
    [
        'first_name' => 'Marie',
        'last_name' => 'Dubois',
        'email' => 'marie.dubois@email.com',
        'phone' => '06 12 34 56 78',
        'address' => '15 Rue de la Paix',
        'postal_code' => '75001',
        'city' => 'Paris',
        'country' => 'France',
        'company_name' => null,
        'tax_id' => null,
        'type' => 'individual',
        'is_active' => 1,
        'credit_limit' => 5000.00
    ],
    [
        'first_name' => 'Jean',
        'last_name' => 'Martin',
        'email' => 'jean.martin@email.com',
        'phone' => '06 23 45 67 89',
        'address' => '123 Avenue des Champs-Élysées',
        'postal_code' => '75008',
        'city' => 'Paris',
        'country' => 'France',
        'company_name' => 'Martin Consulting',
        'tax_id' => 'FR12345678901',
        'type' => 'company',
        'is_active' => 1,
        'credit_limit' => 15000.00
    ],
    [
        'first_name' => 'Sophie',
        'last_name' => 'Lefebvre',
        'email' => 'sophie.lefebvre@email.com',
        'phone' => '06 45 67 89 01',
        'address' => '45 Boulevard Saint-Michel',
        'postal_code' => '75005',
        'city' => 'Paris',
        'country' => 'France',
        'company_name' => null,
        'tax_id' => null,
        'type' => 'individual',
        'is_active' => 1,
        'credit_limit' => 3000.00
    ],
    [
        'first_name' => 'Pierre',
        'last_name' => 'Bernard',
        'email' => 'pierre.bernard@email.com',
        'phone' => '06 56 78 90 12',
        'address' => '78 Rue du Faubourg Saint-Honoré',
        'postal_code' => '75008',
        'city' => 'Paris',
        'country' => 'France',
        'company_name' => 'Bernard Tech',
        'tax_id' => 'FR98765432109',
        'type' => 'company',
        'is_active' => 1,
        'credit_limit' => 20000.00
    ],
    [
        'first_name' => 'Isabelle',
        'last_name' => 'Rousseau',
        'email' => 'isabelle.rousseau@email.com',
        'phone' => '06 67 89 01 23',
        'address' => '220 Rue de Rivoli',
        'postal_code' => '75004',
        'city' => 'Paris',
        'country' => 'France',
        'company_name' => null,
        'tax_id' => null,
        'type' => 'individual',
        'is_active' => 1,
        'credit_limit' => 4000.00
    ]
];

// 3. Supprimer en respectant les contraintes
echo "🗑️ Nettoyage des anciennes données...\n";

// Supprimer dans l'ordre inverse des dépendances
Illuminate\Support\Facades\DB::table('invoices')->delete();
Illuminate\Support\Facades\DB::table('order_items')->delete();
Illuminate\Support\Facades\DB::table('orders')->delete();
Illuminate\Support\Facades\DB::table('stock_movements')->delete();
Illuminate\Support\Facades\DB::table('customers')->delete();
Illuminate\Support\Facades\DB::table('products')->delete();

// 4. Insérer les produits réels
echo "📦 Insertion des produits réels...\n";
foreach ($realProducts as $product) {
    $product['created_at'] = now();
    $product['updated_at'] = now();
    Illuminate\Support\Facades\DB::table('products')->insert($product);
    echo "  ✅ {$product['name']} - {$product['price']}€\n";
}

// 5. Insérer les clients réels
echo "\n👥 Insertion des clients réels...\n";
foreach ($realCustomers as $customer) {
    $customer['created_at'] = now();
    $customer['updated_at'] = now();
    Illuminate\Support\Facades\DB::table('customers')->insert($customer);
    echo "  ✅ {$customer['first_name']} {$customer['last_name']} - {$customer['type']}\n";
}

// 6. Créer quelques commandes réelles
echo "\n🛒 Création de commandes réelles...\n";
$products = Illuminate\Support\Facades\DB::table('products')->get();
$customers = Illuminate\Support\Facades\DB::table('customers')->get();

for ($i = 1; $i <= 5; $i++) {
    $customer = $customers->random();
    $orderItems = [];
    $subtotal = 0;
    
    // Ajouter 2-4 produits aléatoires
    $numItems = rand(2, 4);
    $selectedProducts = $products->random($numItems);
    
    foreach ($selectedProducts as $product) {
        $quantity = rand(1, 3);
        $itemTotal = $product->price * $quantity;
        $subtotal += $itemTotal;
        
        $orderItems[] = [
            'product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price' => $product->price,
            'total_price' => $itemTotal
        ];
    }
    
    $taxAmount = $subtotal * 0.2; // 20% TVA
    $total = $subtotal + $taxAmount;
    
    // Créer la commande
    $orderId = Illuminate\Support\Facades\DB::table('orders')->insertGetId([
        'customer_id' => $customer->id,
        'user_id' => 1,
        'subtotal' => $subtotal,
        'tax_amount' => $taxAmount,
        'total' => $total,
        'status' => 'pending',
        'notes' => 'Commande créée automatiquement avec données réelles',
        'created_at' => now()->subDays(rand(1, 30)),
        'updated_at' => now()
    ]);
    
    // Créer les articles de commande
    foreach ($orderItems as $item) {
        $item['order_id'] = $orderId;
        $item['created_at'] = now();
        $item['updated_at'] = now();
        Illuminate\Support\Facades\DB::table('order_items')->insert($item);
    }
    
    echo "  ✅ Commande #$orderId - {$customer->first_name} {$customer->last_name} - {$total}€\n";
}

echo "\n🎉 Données réelles créées avec succès !\n";
echo "📊 Résumé:\n";
echo "  - Produits: " . count($realProducts) . "\n";
echo "  - Clients: " . count($realCustomers) . "\n";
echo "  - Commandes: 5\n";
echo "  - Images: Unsplash (haute qualité)\n";
echo "  - Prix réels: Marché technologique actuel\n\n";
echo "🌐 Accès: http://127.0.0.1:8000\n";
echo "👤 Login: nsamb2275@gmail.com / Mbaye2009\n";
