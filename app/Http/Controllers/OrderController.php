<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('orders.index', compact('orders'));
    }
    
    public function create()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();
            
        $customers = Customer::orderBy('first_name')->orderBy('last_name')->get();
        
        return view('orders.create', compact('products', 'customers'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Créer la commande avec la structure existante
            $order = Order::create([
                'customer_id' => $validated['customer_id'],
                'user_id' => auth()->id(), // Utiliser l'ID de l'utilisateur connecté
                'status' => $validated['status'],
                'notes' => $validated['notes'],
                'total' => 0, // Utiliser 'total' au lieu de 'total_amount'
            ]);
            
            $totalAmount = 0;
            
            // Ajouter les articles avec la structure existante
            foreach ($validated['items'] as $item) {
                $product = Product::find($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $product->price, // Utiliser 'price' au lieu de 'unit_price'
                    'total' => $subtotal, // Utiliser 'total' au lieu de 'subtotal'
                ]);
            }
            
            // Mettre à jour le total
            $order->update(['total' => $totalAmount]);
            
            DB::commit();
            
            return redirect()
                ->route('orders.index')
                ->with('success', '✅ Commande créée avec succès !')
                ->with('action', 'create')
                ->with('order_id', $order->id); // Utiliser ID au lieu de order_number
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with('error', '❌ Erreur lors de la création de la commande: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function show(Order $order)
    {
        $order->load(['customer', 'items.product']);
        
        return view('orders.show', compact('order'));
    }
    
    public function edit(Order $order)
    {
        $order->load('items.product');
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();
        $customers = Customer::orderBy('first_name')->orderBy('last_name')->get();
        
        return view('orders.edit', compact('order', 'products', 'customers'));
    }
    
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Supprimer les anciens articles
            $order->items()->delete();
            
            $totalAmount = 0;
            
            // Ajouter les nouveaux articles
            foreach ($validated['items'] as $item) {
                $product = Product::find($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $product->price, // Utiliser 'price' au lieu de 'unit_price'
                    'total' => $subtotal, // Utiliser 'total' au lieu de 'subtotal'
                ]);
            }
            
            // Mettre à jour la commande
            $order->update([
                'customer_id' => $validated['customer_id'],
                'total' => $totalAmount, // Utiliser 'total' au lieu de 'total_amount'
                'status' => $validated['status'],
                'notes' => $validated['notes'],
            ]);
            
            DB::commit();
            
            return redirect()
                ->route('orders.index')
                ->with('success', '✅ Commande mise à jour avec succès !')
                ->with('action', 'update')
                ->with('order_id', $order->id); // Utiliser ID au lieu de order_number
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with('error', '❌ Erreur lors de la mise à jour de la commande: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function destroy(Order $order)
    {
        try {
            $orderNumber = $order->order_number;
            $order->delete();
            
            return redirect()
                ->route('orders.index')
                ->with('success', '✅ Commande supprimée avec succès !')
                ->with('action', 'delete')
                ->with('order_number', $orderNumber);
                
        } catch (\Exception $e) {
            return redirect()
                ->route('orders.index')
                ->with('error', '❌ Erreur lors de la suppression de la commande: ' . $e->getMessage());
        }
    }
}