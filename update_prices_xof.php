<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "💰 Mise à jour des prix en Franc CFA (XOF)\n\n";

// Taux de conversion approximatif (1 EUR ≈ 655 XOF)
$exchangeRate = 655;

// Prix réels en Franc CFA pour le marché ouest-africain
$realPricesXOF = [
    'MacBook Pro 14"' => 1500000,      // ~2.300.000 XOF (prix premium)
    'iPhone 15 Pro Max' => 850000,     // ~1.300.000 XOF
    'Samsung Galaxy S24 Ultra' => 780000, // ~1.200.000 XOF
    'iPad Air 11"' => 460000,         // ~700.000 XOF
    'AirPods Pro 2' => 165000,        // ~250.000 XOF
    'Sony WH-1000XM5' => 265000,      // ~400.000 XOF
    'Apple Watch Series 9' => 295000,  // ~450.000 XOF
    'Samsung Galaxy Watch 6' => 230000, // ~350.000 XOF
    'Mac Studio M2' => 2000000,        // ~3.000.000 XOF
    'Magic Keyboard' => 98000         // ~150.000 XOF
];

// Prix de revient (généralement 60-70% du prix de vente)
$costPricesXOF = [
    'MacBook Pro 14"' => 980000,
    'iPhone 15 Pro Max' => 550000,
    'Samsung Galaxy S24 Ultra' => 500000,
    'iPad Air 11"' => 300000,
    'AirPods Pro 2' => 100000,
    'Sony WH-1000XM5' => 180000,
    'Apple Watch Series 9' => 200000,
    'Samsung Galaxy Watch 6' => 150000,
    'Mac Studio M2' => 1400000,
    'Magic Keyboard' => 65000
];

echo "📦 Mise à jour des prix des produits...\n";

$products = Illuminate\Support\Facades\DB::table('products')->get();

foreach ($products as $product) {
    if (isset($realPricesXOF[$product->name])) {
        $newPrice = $realPricesXOF[$product->name];
        $newCostPrice = $costPricesXOF[$product->name];
        
        // Mettre à jour le produit
        Illuminate\Support\Facades\DB::table('products')
            ->where('id', $product->id)
            ->update([
                'price' => $newPrice,
                'cost_price' => $newCostPrice,
                'updated_at' => now()
            ]);
        
        // Calculer la marge
        $margin = $newPrice - $newCostPrice;
        $marginPercent = ($margin / $newPrice) * 100;
        
        echo "  ✅ {$product->name}\n";
        echo "     💰 Prix: " . number_format($newPrice, 0, ',', ' ') . " XOF\n";
        echo "     💸 Coût: " . number_format($newCostPrice, 0, ',', ' ') . " XOF\n";
        echo "     📈 Marge: " . number_format($margin, 0, ',', ' ') . " XOF (" . number_format($marginPercent, 1, ',', ' ') . "%)\n\n";
    }
}

// Mettre à jour les commandes existantes
echo "🛒 Mise à jour des commandes existantes...\n";

$orders = Illuminate\Support\Facades\DB::table('orders')->get();
$totalOrders = 0;

foreach ($orders as $order) {
    $newSubtotal = 0;
    $orderItems = Illuminate\Support\Facades\DB::table('order_items')->where('order_id', $order->id)->get();
    
    foreach ($orderItems as $item) {
        $product = Illuminate\Support\Facades\DB::table('products')->find($item->product_id);
        if ($product) {
            $newUnitPrice = $product->price;
            $newTotalPrice = $newUnitPrice * $item->quantity;
            
            // Mettre à jour l'article de commande
            Illuminate\Support\Facades\DB::table('order_items')
                ->where('id', $item->id)
                ->update([
                    'unit_price' => $newUnitPrice,
                    'total_price' => $newTotalPrice,
                    'updated_at' => now()
                ]);
            
            $newSubtotal += $newTotalPrice;
        }
    }
    
    // Calculer les taxes et le total
    $taxAmount = $newSubtotal * 0.2; // 20% TVA
    $total = $newSubtotal + $taxAmount;
    
    // Mettre à jour la commande
    Illuminate\Support\Facades\DB::table('orders')
        ->where('id', $order->id)
        ->update([
            'subtotal' => $newSubtotal,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'updated_at' => now()
        ]);
    
    echo "  ✅ Commande #{$order->id}: " . number_format($total, 0, ',', ' ') . " XOF\n";
    $totalOrders++;
}

echo "\n🎉 Mise à jour terminée!\n";
echo "📊 Résumé:\n";
echo "  - Produits mis à jour: " . $products->count() . "\n";
echo "  - Commandes mises à jour: $totalOrders\n";
echo "  - Devise: Franc CFA (XOF)\n";
echo "  - Prix réels: Marché ouest-africain\n\n";

echo "💰 Exemples de prix:\n";
foreach ($realPricesXOF as $name => $price) {
    echo "  - $name: " . number_format($price, 0, ',', ' ') . " XOF\n";
}

echo "\n🌐 Accès à l'application:\n";
echo "  URL: http://127.0.0.1:8000\n";
echo "  Login: nsamb2275@gmail.com / Mbaye2009\n";
echo "  Base: gestion_commerce (MySQL/XAMPP)\n\n";

echo "📈 Informations économiques:\n";
echo "  - Taux utilisé: 1 EUR ≈ 655 XOF\n";
echo "  - TVA: 20%\n";
echo "  - Marges moyennes: 30-40%\n";
echo "  - Marché cible: Afrique de l'Ouest\n";
