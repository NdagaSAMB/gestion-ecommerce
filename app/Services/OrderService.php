<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Shipment;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder(array $data)
    {
        DB::beginTransaction();
        try {
            $customer = Customer::findOrFail($data['customer_id']);
            
            $order = Order::create([
                'customer_id' => $customer->id,
                'user_id' => auth()->id(),
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit: {$product->name}");
                }

                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'total_price' => $product->price * $item['quantity'],
                ]);

                $subtotal += $orderItem->total_price;

                $product->decrement('stock', $item['quantity']);
            }

            $taxAmount = $subtotal * 0.20; // 20% TVA
            $total = $subtotal + $taxAmount;

            $order->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
            ]);

            DB::commit();
            return $order->load('items.product', 'customer');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateOrderStatus(Order $order, string $status)
    {
        $validStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
        
        if (!in_array($status, $validStatuses)) {
            throw new \Exception("Statut invalide");
        }

        $order->update(['status' => $status]);

        if ($status === 'cancelled') {
            $this->restockItems($order);
        }

        return $order;
    }

    public function createInvoice(Order $order)
    {
        if ($order->invoice) {
            throw new \Exception("Une facture existe déjà pour cette commande");
        }

        $invoiceNumber = $this->generateInvoiceNumber();

        $invoice = Invoice::create([
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'invoice_number' => $invoiceNumber,
            'issue_date' => now(),
            'due_date' => now()->addDays(30),
            'subtotal' => $order->subtotal,
            'tax_amount' => $order->tax_amount,
            'total' => $order->total,
            'status' => 'sent',
        ]);

        return $invoice;
    }

    public function addPayment(Order $order, array $data)
    {
        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'payment_date' => $data['payment_date'] ?? now(),
            'status' => 'completed',
            'transaction_id' => $data['transaction_id'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        $totalPaid = $order->payments()->sum('amount');
        
        if ($totalPaid >= $order->total) {
            $order->update(['status' => 'paid']);
        } elseif ($totalPaid > 0) {
            $order->update(['status' => 'partially_paid']);
        }

        return $payment;
    }

    public function createShipment(Order $order, array $data)
    {
        if ($order->shipment) {
            throw new \Exception("Un expédition existe déjà pour cette commande");
        }

        $shipment = Shipment::create([
            'order_id' => $order->id,
            'tracking_number' => $data['tracking_number'] ?? $this->generateTrackingNumber(),
            'carrier' => $data['carrier'],
            'shipping_date' => $data['shipping_date'] ?? now(),
            'estimated_delivery' => $data['estimated_delivery'] ?? now()->addDays(5),
            'status' => 'shipped',
            'notes' => $data['notes'] ?? null,
        ]);

        $order->update(['status' => 'shipped']);

        return $shipment;
    }

    public function getOrderStats($period = 'month')
    {
        $query = Order::query();

        switch ($period) {
            case 'day':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'year':
                $query->whereYear('created_at', now()->year);
                break;
        }

        return [
            'total_orders' => $query->count(),
            'total_revenue' => $query->sum('total'),
            'pending_orders' => $query->where('status', 'pending')->count(),
            'completed_orders' => $query->whereIn('status', ['delivered', 'paid'])->count(),
            'average_order_value' => $query->avg('total'),
        ];
    }

    private function restockItems(Order $order)
    {
        foreach ($order->items as $item) {
            $item->product->increment('stock', $item->quantity);
        }
    }

    private function generateInvoiceNumber()
    {
        $prefix = 'FAC-' . date('Y-m');
        $lastInvoice = Invoice::where('invoice_number', 'like', $prefix . '%')
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = intval(substr($lastInvoice->invoice_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . '-' . $newNumber;
    }

    private function generateTrackingNumber()
    {
        return 'TRK-' . strtoupper(uniqid()) . '-' . rand(1000, 9999);
    }

    public function getCustomerOrders(Customer $customer, $limit = 10)
    {
        return $customer->orders()
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate($limit);
    }
}
