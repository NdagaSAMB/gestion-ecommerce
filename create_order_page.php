<?php

echo "🛒 CRÉATION DE LA PAGE COMMANDE\n\n";

// Créer le contrôleur de commande
$controllerContent = '<?php

namespace App\\Http\\Controllers;

use App\\Models\\Order;
use App\\Models\\OrderItem;
use App\\Models\\Product;
use App\\Models\\Customer;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with([\'customer\', \'items.product\'])
            ->orderBy(\'created_at\', \'desc\')
            ->paginate(10);
            
        return view(\'orders.index\', compact(\'orders\'));
    }
    
    public function create()
    {
        $products = Product::where(\'is_active\', true)
            ->orderBy(\'name\')
            ->get();
            
        $customers = Customer::orderBy(\'name\')->get();
        
        return view(\'orders.create\', compact(\'products\', \'customers\'));
    }
    
    public function store(Request $request)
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
    }
    
    public function show(Order $order)
    {
        $order->load([\'customer\', \'items.product\']);
        
        return view(\'orders.show\', compact(\'order\'));
    }
    
    public function edit(Order $order)
    {
        $order->load(\'items.product\');
        $products = Product::where(\'is_active\', true)
            ->orderBy(\'name\')
            ->get();
        $customers = Customer::orderBy(\'name\')->get();
        
        return view(\'orders.edit\', compact(\'order\', \'products\', \'customers\'));
    }
    
    public function update(Request $request, Order $order)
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
    }
    
    public function destroy(Order $order)
    {
        try {
            $orderNumber = $order->order_number;
            $order->delete();
            
            return redirect()
                ->route(\'orders.index\')
                ->with(\'success\', \'✅ Commande supprimée avec succès !\')
                ->with(\'action\', \'delete\')
                ->with(\'order_number\', $orderNumber);
                
        } catch (\\Exception $e) {
            return redirect()
                ->route(\'orders.index\')
                ->with(\'error\', \'❌ Erreur lors de la suppression de la commande: \' . $e->getMessage());
        }
    }
}';

file_put_contents('app/Http/Controllers/OrderController.php', $controllerContent);
echo "  ✅ Contrôleur OrderController créé\n";

// Créer les modèles
$orderModelContent = '<?php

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

file_put_contents('app/Models/Order.php', $orderModelContent);
echo "  ✅ Modèle Order créé\n";

$orderItemModelContent = '<?php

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

file_put_contents('app/Models/OrderItem.php', $orderItemModelContent);
echo "  ✅ Modèle OrderItem créé\n";

$customerModelContent = '<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class Customer extends Model
{
    use HasFactory;
    
    protected $fillable = [
        \'name\',
        \'email\',
        \'phone\',
        \'address\',
        \'city\',
        \'country\',
        \'is_active\',
    ];
    
    protected $casts = [
        \'is_active\' => \'boolean\',
    ];
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}';

file_put_contents('app/Models/Customer.php', $customerModelContent);
echo "  ✅ Modèle Customer créé\n";

// Créer la vue de création de commande
$createViewContent = '@extends(\'layouts.app\')

@section(\'title\', \'Créer une Commande\')

@section(\'content\')
<style>
/* Design moderne pour la page de commande avec thème bleu/violet */
.order-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

/* Header moderne bleu/violet */
.order-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem;
    border-radius: 20px;
    margin-bottom: 2rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.order-header::before {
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

.order-header-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
}

.order-title h1 {
    margin: 0 0 0.5rem 0;
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.order-title p {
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

/* Cartes du formulaire */
.order-form-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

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
    padding: 1.5rem;
    border-bottom: 1px solid #dee2e6;
}

.form-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0;
}

.form-body {
    padding: 2rem;
}

/* Champs du formulaire */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
}

.form-label i {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 6px;
    font-size: 10px;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
    transform: translateY(-1px);
}

.form-control:hover {
    border-color: #764ba2;
    background: white;
}

/* Articles de commande */
.order-items {
    margin-bottom: 2rem;
}

.item-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
    margin-bottom: 1rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
}

.item-row:hover {
    border-color: #667eea;
    background: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
}

.btn-remove-item {
    background: #dc3545;
    color: white;
    border: none;
    padding: 0.5rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-remove-item:hover {
    background: #c82333;
    transform: scale(1.1);
}

.btn-add-item {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-add-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

/* Total */
.order-total {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    text-align: right;
}

.total-amount {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.total-label {
    opacity: 0.9;
    font-size: 1rem;
}

/* Boutons d\'action */
.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
    padding: 2rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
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

/* Responsive */
@media (max-width: 1024px) {
    .order-form-container {
        grid-template-columns: 1fr;
    }
    
    .item-row {
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
}

@media (max-width: 768px) {
    .order-page {
        padding: 1rem 0.5rem;
    }
    
    .order-header {
        padding: 2rem;
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .order-title h1 {
        font-size: 2rem;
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

<div class="order-page">
    <!-- Header moderne bleu/violet -->
    <div class="order-header">
        <div class="order-header-content">
            <div class="order-title">
                <h1>Créer une Commande</h1>
                <p>Enregistrez une nouvelle commande client</p>
            </div>
            <a href="{{ route(\'orders.index\') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Retour</span>
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route(\'orders.store\') }}" id="orderForm">
        @csrf
        
        <div class="order-form-container">
            <!-- Informations client -->
            <div class="form-card">
                <div class="form-header">
                    <div class="form-title">
                        <i class="fas fa-user"></i>
                        Informations Client
                    </div>
                </div>
                <div class="form-body">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-users"></i>
                            <span>Client</span>
                        </label>
                        <select name="customer_id" class="form-control" required>
                            <option value="">Sélectionnez un client</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old(\'customer_id\') == $customer->id ? \'selected\' : \'\' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-info-circle"></i>
                            <span>Statut</span>
                        </label>
                        <select name="status" class="form-control" required>
                            <option value="">Sélectionnez un statut</option>
                            <option value="pending" {{ old(\'status\') == \'pending\' ? \'selected\' : \'\' }}>En attente</option>
                            <option value="processing" {{ old(\'status\') == \'processing\' ? \'selected\' : \'\' }}>En traitement</option>
                            <option value="shipped" {{ old(\'status\') == \'shipped\' ? \'selected\' : \'\' }}>Expédiée</option>
                            <option value="delivered" {{ old(\'status\') == \'delivered\' ? \'selected\' : \'\' }}>Livrée</option>
                            <option value="cancelled" {{ old(\'status\') == \'cancelled\' ? \'selected\' : \'\' }}>Annulée</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-sticky-note"></i>
                            <span>Notes</span>
                        </label>
                        <textarea name="notes" class="form-control" rows="4" placeholder="Notes sur la commande...">{{ old(\'notes\') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Articles de commande -->
            <div class="form-card">
                <div class="form-header">
                    <div class="form-title">
                        <i class="fas fa-shopping-cart"></i>
                        Articles de la Commande
                    </div>
                </div>
                <div class="form-body">
                    <div class="order-items" id="orderItems">
                        <!-- Article initial -->
                        <div class="item-row">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-box"></i>
                                    <span>Produit</span>
                                </label>
                                <select name="items[0][product_id]" class="form-control product-select" required>
                                    <option value="">Sélectionnez un produit</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                            {{ $product->name }} - {{ number_format($product->price, 2, \',\', \' \') }} €
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-sort-numeric-up"></i>
                                    <span>Quantité</span>
                                </label>
                                <input type="number" name="items[0][quantity]" class="form-control quantity-input" min="1" value="1" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-euro-sign"></i>
                                    <span>Sous-total</span>
                                </label>
                                <input type="text" class="form-control subtotal-input" readonly value="0.00 €">
                            </div>
                            
                            <button type="button" class="btn-remove-item" onclick="removeItem(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="button" class="btn-add-item" onclick="addItem()">
                        <i class="fas fa-plus"></i>
                        <span>Ajouter un article</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Total -->
        <div class="order-total">
            <div class="total-label">Total de la commande</div>
            <div class="total-amount" id="totalAmount">0.00 €</div>
        </div>

        <!-- Boutons d\'action -->
        <div class="form-actions">
            <a href="{{ route(\'orders.index\') }}" class="btn btn-cancel">
                <i class="fas fa-times"></i>
                <span>Annuler</span>
            </a>
            
            <button type="submit" class="btn btn-submit">
                <i class="fas fa-save"></i>
                <span>Créer la commande</span>
            </button>
        </div>
    </form>
</div>

<script>
let itemIndex = 1;

function addItem() {
    const container = document.getElementById(\'orderItems\');
    const newItem = document.createElement(\'div\');
    newItem.className = \'item-row\';
    newItem.innerHTML = `
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-box"></i>
                <span>Produit</span>
            </label>
            <select name="items[${itemIndex}][product_id]" class="form-control product-select" required>
                <option value="">Sélectionnez un produit</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                        {{ $product->name }} - {{ number_format($product->price, 2, \',\', \' \') }} €
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-sort-numeric-up"></i>
                <span>Quantité</span>
            </label>
            <input type="number" name="items[${itemIndex}][quantity]" class="form-control quantity-input" min="1" value="1" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-euro-sign"></i>
                <span>Sous-total</span>
            </label>
            <input type="text" class="form-control subtotal-input" readonly value="0.00 €">
        </div>
        
        <button type="button" class="btn-remove-item" onclick="removeItem(this)">
            <i class="fas fa-trash"></i>
        </button>
    `;
    
    container.appendChild(newItem);
    attachEventListeners(newItem);
    itemIndex++;
}

function removeItem(button) {
    const itemRow = button.closest(\'.item-row\');
    const container = document.getElementById(\'orderItems\');
    
    if (container.children.length > 1) {
        itemRow.remove();
        updateTotal();
    }
}

function updateSubtotal(itemRow) {
    const productSelect = itemRow.querySelector(\'.product-select\');
    const quantityInput = itemRow.querySelector(\'.quantity-input\');
    const subtotalInput = itemRow.querySelector(\'.subtotal-input\');
    
    const price = parseFloat(productSelect.selectedOptions[0]?.dataset.price || 0);
    const quantity = parseInt(quantityInput.value) || 0;
    const subtotal = price * quantity;
    
    subtotalInput.value = subtotal.toFixed(2) + \' €\';
}

function updateTotal() {
    const subtotalInputs = document.querySelectorAll(\'.subtotal-input\');
    let total = 0;
    
    subtotalInputs.forEach(input => {
        const value = parseFloat(input.value.replace(\' €\', \'\')) || 0;
        total += value;
    });
    
    document.getElementById(\'totalAmount\').textContent = total.toFixed(2) + \' €\';
}

function attachEventListeners(itemRow) {
    const productSelect = itemRow.querySelector(\'.product-select\');
    const quantityInput = itemRow.querySelector(\'.quantity-input\');
    
    productSelect.addEventListener(\'change\', () => {
        updateSubtotal(itemRow);
        updateTotal();
    });
    
    quantityInput.addEventListener(\'input\', () => {
        updateSubtotal(itemRow);
        updateTotal();
    });
}

// Initialiser les écouteurs d\'événements
document.addEventListener(\'DOMContentLoaded\', function() {
    const initialItems = document.querySelectorAll(\'.item-row\');
    initialItems.forEach(item => attachEventListeners(item));
});
</script>
@endsection';

file_put_contents('resources/views/orders/create.blade.php', $createViewContent);
echo "  ✅ Vue create.blade.php créée\n";

// Créer la vue d'index des commandes
$indexViewContent = '@extends(\'layouts.app\')

@section(\'title\', \'Liste des Commandes\')

@section(\'content\')
<style>
/* Design moderne pour la liste des commandes */
.orders-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

/* Header moderne bleu/violet */
.orders-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem;
    border-radius: 20px;
    margin-bottom: 2rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.orders-header::before {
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

.orders-header-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
}

.orders-title h1 {
    margin: 0 0 0.5rem 0;
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.orders-title p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.2rem;
    font-weight: 300;
}

.btn-new-order {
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

.btn-new-order:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Carte des commandes */
.orders-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    overflow: hidden;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table thead {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.orders-table th {
    padding: 1.25rem;
    text-align: left;
    font-weight: 600;
    color: #2d3748;
    border-bottom: 2px solid #dee2e6;
}

.orders-table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #e2e8f0;
}

.orders-table tbody tr:hover {
    background: #f8f9fa;
    transform: scale(1.01);
}

.orders-table td {
    padding: 1.25rem;
    color: #4a5568;
}

.order-number {
    font-weight: 600;
    color: #667eea;
}

.order-customer {
    font-weight: 500;
}

.order-amount {
    font-weight: 600;
    color: #2d3748;
}

.order-status {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-processing {
    background: #cce5ff;
    color: #004085;
}

.status-shipped {
    background: #d4edda;
    color: #155724;
}

.status-delivered {
    background: #d1ecf1;
    color: #0c5460;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

.order-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-action {
    padding: 0.5rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-view {
    background: #667eea;
    color: white;
}

.btn-view:hover {
    background: #5a6fd8;
    transform: scale(1.1);
}

.btn-edit {
    background: #28a745;
    color: white;
}

.btn-edit:hover {
    background: #218838;
    transform: scale(1.1);
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-delete:hover {
    background: #c82333;
    transform: scale(1.1);
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    margin-top: 2rem;
}

.pagination a {
    padding: 0.5rem 1rem;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    text-decoration: none;
    color: #667eea;
    transition: all 0.3s ease;
}

.pagination a:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

.pagination .current {
    background: #667eea;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 8px;
}

/* Responsive */
@media (max-width: 768px) {
    .orders-page {
        padding: 1rem 0.5rem;
    }
    
    .orders-header {
        padding: 2rem;
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .orders-title h1 {
        font-size: 2rem;
    }
    
    .orders-table {
        font-size: 0.9rem;
    }
    
    .orders-table th,
    .orders-table td {
        padding: 0.75rem 0.5rem;
    }
    
    .order-actions {
        flex-direction: column;
        gap: 0.25rem;
    }
}
</style>

<div class="orders-page">
    <!-- Header moderne bleu/violet -->
    <div class="orders-header">
        <div class="orders-header-content">
            <div class="orders-title">
                <h1>Liste des Commandes</h1>
                <p>Gérez toutes vos commandes client</p>
            </div>
            <a href="{{ route(\'orders.create\') }}" class="btn-new-order">
                <i class="fas fa-plus"></i>
                <span>Nouvelle Commande</span>
            </a>
        </div>
    </div>

    <!-- Carte des commandes -->
    <div class="orders-card">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="order-number">{{ $order->order_number }}</td>
                        <td class="order-customer">{{ $order->customer->name }}</td>
                        <td>{{ $order->order_date->format(\'d/m/Y H:i\') }}</td>
                        <td class="order-amount">{{ number_format($order->total_amount, 2, \',\', \' \') }} €</td>
                        <td>
                            <span class="order-status status-{{ $order->status }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td>
                            <div class="order-actions">
                                <a href="{{ route(\'orders.show\', $order) }}" class="btn-action btn-view" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route(\'orders.edit\', $order) }}" class="btn-action btn-edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route(\'orders.destroy\', $order) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method(\'DELETE\')
                                    <button type="submit" class="btn-action btn-delete" title="Supprimer" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cette commande ?\')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3rem; color: #6c757d;">
                            <i class="fas fa-shopping-cart" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                            Aucune commande trouvée
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    {{ $orders->links() }}
</div>
@endsection';

file_put_contents('resources/views/orders/index.blade.php', $indexViewContent);
echo "  ✅ Vue index.blade.php créée\n";

// Créer les routes
$routesContent = '<?php

use App\\Http\\Controllers\\OrderController;
use Illuminate\\Support\\Facades\\Route;

/*
|--------------------------------------------------------------------------
| Order Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get(\'/orders\', [OrderController::class, \'index\'])->name(\'orders.index\');
Route::get(\'/orders/create\', [OrderController::class, \'create\'])->name(\'orders.create\');
Route::post(\'/orders\', [OrderController::class, \'store\'])->name(\'orders.store\');
Route::get(\'/orders/{order}\', [OrderController::class, \'show\'])->name(\'orders.show\');
Route::get(\'/orders/{order}/edit\', [OrderController::class, \'edit\'])->name(\'orders.edit\');
Route::put(\'/orders/{order}\', [OrderController::class, \'update\'])->name(\'orders.update\');
Route::delete(\'/orders/{order}\', [OrderController::class, \'destroy\'])->name(\'orders.destroy\');';

file_put_contents('routes/orders.php', $routesContent);
echo "  ✅ Routes des commandes créées\n";

// Ajouter les routes dans web.php
$webPath = 'routes/web.php';
$webContent = file_get_contents($webPath);

if (strpos($webContent, 'orders.php') === false) {
    $webContent .= "\n// Include order routes\nrequire __DIR__.'/orders.php';\n";
    file_put_contents($webPath, $webContent);
    echo "  ✅ Routes des commandes ajoutées à web.php\n";
} else {
    echo "  ✅ Routes des commandes déjà présentes dans web.php\n";
}

// Nettoyer les caches
echo "\n🗑️ Nettoyage des caches:\n";
passthru('php artisan view:clear');
passthru('php artisan cache:clear');
passthru('php artisan route:clear');

echo "\n🛒 PAGE COMMANDE CRÉÉE AVEC SUCCÈS:\n";
echo "=====================================\n";
echo "  ✅ Contrôleur: OrderController avec toutes les méthodes CRUD\n";
echo "  ✅ Modèles: Order, OrderItem, Customer\n";
echo "  ✅ Vues: create.blade.php et index.blade.php\n";
echo "  ✅ Routes: Toutes les routes CRUD des commandes\n";
echo "  ✅ Design: Thème bleu/violet moderne et responsive\n";

echo "\n💡 FONCTIONNALITÉS IMPLÉMENTÉES:\n";
echo "  📝 Création: Formulaire avec articles dynamiques\n";
echo "  📋 Liste: Tableau moderne avec pagination\n";
echo "  🎨 Design: Header animé, cartes élégantes\n";
echo "  📱 Responsive: Adaptation mobile parfaite\n";
echo "  🧮 Calcul: Total automatique des commandes\n";
echo "  🔄 Interactions: Ajout/suppression d\'articles\n";

echo "\n🌐 ACCÈS POUR TESTER:\n";
echo "  📝 Créer commande: http://127.0.0.1:8000/orders/create\n";
echo "  📋 Liste commandes: http://127.0.0.1:8000/orders\n";

echo "\n✨ La page de commande est maintenant magnifique!\n";
echo "🎉 Design moderne et professionnel garanti!\n";
