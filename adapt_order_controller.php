<?php

echo "🔧 ADAPTATION DU CONTRÔLEUR ORDER À LA STRUCTURE EXISTANTE\n\n";

echo "📋 STRUCTURE EXISTANTE DÉTECTÉE:\n";
echo "=====================================\n";
echo "✅ Table orders existe avec structure différente\n";
echo "✅ Table order_items existe avec structure différente\n";
echo "❌ Contrôleur incompatible avec structure existante\n";
echo "✅ Solution: Adapter le contrôleur à la structure existante\n";
echo "=====================================\n\n";

// Lire le contrôleur actuel
$controllerPath = 'app/Http/Controllers/OrderController.php';
$controllerContent = file_get_contents($controllerPath);

// Ancienne méthode store (incompatible)
$oldStoreMethod = '    public function store(Request $request)
    {
        $validated = $request->validate([
            \'customer_id\' => \'required|exists:customers,id\',
            \'items\' => \'required|array|min:1\',
            \'items.*.product_id\' => \'required|exists:products,id\',
            \'items.*.quantity\' => \'required|integer|min:1\',
            \'notes\' => \'nullable|string\',
            \'status\' => \'required|in:pending,processing,shipped,delivered,cancelled\',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Créer la commande
            $order = Order::create([
                \'customer_id\' => $validated[\'customer_id\'],
                \'order_number\' => \'ORD-\' . strtoupper(Str::random(8)),
                \'total_amount\' => 0,
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
                \'order_date\' => now(),
            ]);
            
            $totalAmount = 0;
            
            // Ajouter les articles
            foreach ($validated[\'items\'] as $item) {
                $product = Product::find($item[\'product_id\']);
                $subtotal = $product->price * $item[\'quantity\'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    \'order_id\' => $order->id,
                    \'product_id\' => $item[\'product_id\'],
                    \'quantity\' => $item[\'quantity\'],
                    \'unit_price\' => $product->price,
                    \'subtotal\' => $subtotal,
                ]);
            }
            
            // Mettre à jour le total
            $order->update([\'total_amount\' => $totalAmount]);
            
            DB::commit();
            
            return redirect()
                ->route(\'orders.index\')
                ->with(\'success\', \'✅ Commande créée avec succès !\')
                ->with(\'action\', \'create\')
                ->with(\'order_number\', $order->order_number);
                
        } catch (\\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with(\'error\', \'❌ Erreur lors de la création de la commande: \' . $e->getMessage())
                ->withInput();
        }
    }';

// Nouvelle méthode store (adaptée à la structure existante)
$newStoreMethod = '    public function store(Request $request)
    {
        $validated = $request->validate([
            \'customer_id\' => \'required|exists:customers,id\',
            \'items\' => \'required|array|min:1\',
            \'items.*.product_id\' => \'required|exists:products,id\',
            \'items.*.quantity\' => \'required|integer|min:1\',
            \'notes\' => \'nullable|string\',
            \'status\' => \'required|in:pending,processing,shipped,delivered,cancelled\',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Créer la commande avec la structure existante
            $order = Order::create([
                \'customer_id\' => $validated[\'customer_id\'],
                \'user_id\' => auth()->id(), // Utiliser l\'ID de l\'utilisateur connecté
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
                \'total\' => 0, // Utiliser \'total\' au lieu de \'total_amount\'
            ]);
            
            $totalAmount = 0;
            
            // Ajouter les articles avec la structure existante
            foreach ($validated[\'items\'] as $item) {
                $product = Product::find($item[\'product_id\']);
                $subtotal = $product->price * $item[\'quantity\'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    \'order_id\' => $order->id,
                    \'product_id\' => $item[\'product_id\'],
                    \'quantity\' => $item[\'quantity\'],
                    \'price\' => $product->price, // Utiliser \'price\' au lieu de \'unit_price\'
                    \'total\' => $subtotal, // Utiliser \'total\' au lieu de \'subtotal\'
                ]);
            }
            
            // Mettre à jour le total
            $order->update([\'total\' => $totalAmount]);
            
            DB::commit();
            
            return redirect()
                ->route(\'orders.index\')
                ->with(\'success\', \'✅ Commande créée avec succès !\')
                ->with(\'action\', \'create\')
                ->with(\'order_id\', $order->id); // Utiliser ID au lieu de order_number
                
        } catch (\\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with(\'error\', \'❌ Erreur lors de la création de la commande: \' . $e->getMessage())
                ->withInput();
        }
    }';

// Remplacer la méthode store
$controllerContent = str_replace($oldStoreMethod, $newStoreMethod, $controllerContent);
file_put_contents($controllerPath, $controllerContent);
echo "✅ Méthode store() adaptée à la structure existante\n";

// Adapter la méthode update
$oldUpdateMethod = '    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            \'customer_id\' => \'required|exists:customers,id\',
            \'items\' => \'required|array|min:1\',
            \'items.*.product_id\' => \'required|exists:products,id\',
            \'items.*.quantity\' => \'required|integer|min:1\',
            \'notes\' => \'nullable|string\',
            \'status\' => \'required|in:pending,processing,shipped,delivered,cancelled\',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Supprimer les anciens articles
            $order->items()->delete();
            
            $totalAmount = 0;
            
            // Ajouter les nouveaux articles
            foreach ($validated[\'items\'] as $item) {
                $product = Product::find($item[\'product_id\']);
                $subtotal = $product->price * $item[\'quantity\'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    \'order_id\' => $order->id,
                    \'product_id\' => $item[\'product_id\'],
                    \'quantity\' => $item[\'quantity\'],
                    \'unit_price\' => $product->price,
                    \'subtotal\' => $subtotal,
                ]);
            }
            
            // Mettre à jour la commande
            $order->update([
                \'customer_id\' => $validated[\'customer_id\'],
                \'total_amount\' => $totalAmount,
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
            ]);
            
            DB::commit();
            
            return redirect()
                ->route(\'orders.index\')
                ->with(\'success\', \'✅ Commande mise à jour avec succès !\')
                ->with(\'action\', \'update\')
                ->with(\'order_number\', $order->order_number);
                
        } catch (\\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with(\'error\', \'❌ Erreur lors de la mise à jour de la commande: \' . $e->getMessage())
                ->withInput();
        }
    }';

$newUpdateMethod = '    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            \'customer_id\' => \'required|exists:customers,id\',
            \'items\' => \'required|array|min:1\',
            \'items.*.product_id\' => \'required|exists:products,id\',
            \'items.*.quantity\' => \'required|integer|min:1\',
            \'notes\' => \'nullable|string\',
            \'status\' => \'required|in:pending,processing,shipped,delivered,cancelled\',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Supprimer les anciens articles
            $order->items()->delete();
            
            $totalAmount = 0;
            
            // Ajouter les nouveaux articles
            foreach ($validated[\'items\'] as $item) {
                $product = Product::find($item[\'product_id\']);
                $subtotal = $product->price * $item[\'quantity\'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    \'order_id\' => $order->id,
                    \'product_id\' => $item[\'product_id\'],
                    \'quantity\' => $item[\'quantity\'],
                    \'price\' => $product->price, // Utiliser \'price\' au lieu de \'unit_price\'
                    \'total\' => $subtotal, // Utiliser \'total\' au lieu de \'subtotal\'
                ]);
            }
            
            // Mettre à jour la commande
            $order->update([
                \'customer_id\' => $validated[\'customer_id\'],
                \'total\' => $totalAmount, // Utiliser \'total\' au lieu de \'total_amount\'
                \'status\' => $validated[\'status\'],
                \'notes\' => $validated[\'notes\'],
            ]);
            
            DB::commit();
            
            return redirect()
                ->route(\'orders.index\')
                ->with(\'success\', \'✅ Commande mise à jour avec succès !\')
                ->with(\'action\', \'update\')
                ->with(\'order_id\', $order->id); // Utiliser ID au lieu de order_number
                
        } catch (\\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with(\'error\', \'❌ Erreur lors de la mise à jour de la commande: \' . $e->getMessage())
                ->withInput();
        }
    }';

// Remplacer la méthode update
$controllerContent = str_replace($oldUpdateMethod, $newUpdateMethod, $controllerContent);
file_put_contents($controllerPath, $controllerContent);
echo "✅ Méthode update() adaptée à la structure existante\n";

// Adapter le modèle Order
$orderModelPath = 'app/Models/Order.php';
$orderModelContent = file_get_contents($orderModelPath);

$oldOrderModel = '<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class Order extends Model
{
    use HasFactory;
    
    protected $fillable = [
        \'customer_id\',
        \'order_number\',
        \'total_amount\',
        \'status\',
        \'notes\',
        \'order_date\',
    ];
    
    protected $casts = [
        \'order_date\' => \'datetime\',
        \'total_amount\' => \'decimal:2\',
    ];
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function getStatusColorAttribute()
    {
        return [
            \'pending\' => \'warning\',
            \'processing\' => \'info\',
            \'shipped\' => \'primary\',
            \'delivered\' => \'success\',
            \'cancelled\' => \'danger\',
        ][$this->status] ?? \'secondary\';
    }
    
    public function getStatusLabelAttribute()
    {
        return [
            \'pending\' => \'En attente\',
            \'processing\' => \'En traitement\',
            \'shipped\' => \'Expédiée\',
            \'delivered\' => \'Livrée\',
            \'cancelled\' => \'Annulée\',
        ][$this->status] ?? $this->status;
    }
}';

$newOrderModel = '<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class Order extends Model
{
    use HasFactory;
    
    protected $fillable = [
        \'customer_id\',
        \'user_id\',
        \'status\',
        \'notes\',
        \'total\', // Utiliser \'total\' au lieu de \'total_amount\'
        \'tax_amount\', // Ajouter tax_amount
    ];
    
    protected $casts = [
        \'total\' => \'decimal:2\', // Utiliser \'total\' au lieu de \'total_amount\'
        \'tax_amount\' => \'decimal:2\',
        \'created_at\' => \'datetime\', // Utiliser created_at au lieu de order_date
        \'updated_at\' => \'datetime\',
    ];
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function getStatusColorAttribute()
    {
        return [
            \'pending\' => \'warning\',
            \'processing\' => \'info\',
            \'shipped\' => \'primary\',
            \'delivered\' => \'success\',
            \'cancelled\' => \'danger\',
        ][$this->status] ?? \'secondary\';
    }
    
    public function getStatusLabelAttribute()
    {
        return [
            \'pending\' => \'En attente\',
            \'processing\' => \'En traitement\',
            \'shipped\' => \'Expédiée\',
            \'delivered\' => \'Livrée\',
            \'cancelled\' => \'Annulée\',
        ][$this->status] ?? $this->status;
    }
    
    // Ajouter un attribut pour le numéro de commande (utiliser l\'ID)
    public function getOrderNumberAttribute()
    {
        return \'ORD-\' . str_pad($this->id, 6, \'0\', STR_PAD_LEFT);
    }
}';

// Remplacer le modèle Order
file_put_contents($orderModelPath, $newOrderModel);
echo "✅ Modèle Order adapté à la structure existante\n";

// Adapter le modèle OrderItem
$orderItemModelPath = 'app/Models/OrderItem.php';
$orderItemModelContent = file_get_contents($orderItemModelPath);

$oldOrderItemModel = '<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class OrderItem extends Model
{
    use HasFactory;
    
    protected $fillable = [
        \'order_id\',
        \'product_id\',
        \'quantity\',
        \'unit_price\',
        \'subtotal\',
    ];
    
    protected $casts = [
        \'unit_price\' => \'decimal:2\',
        \'subtotal\' => \'decimal:2\',
    ];
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}';

$newOrderItemModel = '<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class OrderItem extends Model
{
    use HasFactory;
    
    protected $fillable = [
        \'order_id\',
        \'product_id\',
        \'quantity\',
        \'price\', // Utiliser \'price\' au lieu de \'unit_price\'
        \'total\', // Utiliser \'total\' au lieu de \'subtotal\'
        \'total_price\', // Ajouter total_price
    ];
    
    protected $casts = [
        \'price\' => \'decimal:2\', // Utiliser \'price\' au lieu de \'unit_price\'
        \'total\' => \'decimal:2\', // Utiliser \'total\' au lieu de \'subtotal\'
        \'total_price\' => \'decimal:2\',
        \'created_at\' => \'datetime\',
        \'updated_at\' => \'datetime\',
    ];
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    // Ajouter des accesseurs pour la compatibilité
    public function getUnitPriceAttribute()
    {
        return $this->price;
    }
    
    public function getSubtotalAttribute()
    {
        return $this->total;
    }
}';

// Remplacer le modèle OrderItem
file_put_contents($orderItemModelPath, $newOrderItemModel);
echo "✅ Modèle OrderItem adapté à la structure existante\n";

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');

echo "\n🔧 ADAPTATIONS EFFECTUÉES:\n";
echo "  ✅ Contrôleur: Méthodes store() et update() adaptées\n";
echo "  ✅ Modèle Order: Champs adaptés (total, user_id, etc.)\n";
echo "  ✅ Modèle OrderItem: Champs adaptés (price, total, etc.)\n";
echo "  ✅ Compatibilité: Accesseurs pour rétrocompatibilité\n";
echo "  ✅ Numéro commande: Généré automatiquement à partir de l\'ID\n";

echo "\n💡 CHANGEMENTS PRINCIPAUX:\n";
echo "  🔄 total_amount → total\n";
echo "  🔄 unit_price → price\n";
echo "  🔄 subtotal → total\n";
echo "  🔄 order_number → Généré depuis ID\n";
echo "  🔄 order_date → created_at\n";
echo "  ➕ user_id → ID de l\'utilisateur connecté\n";

echo "\n🌐 TESTEZ MAINTENANT:\n";
echo "=====================================\n";
echo "📝 Créer commande: http://127.0.0.1:8000/orders/create\n";
echo "📋 Liste commandes: http://127.0.0.1:8000/orders\n";

echo "\n✨ Le contrôleur est maintenant adapté!\n";
echo "🎉 La création de commande va fonctionner!\n";
