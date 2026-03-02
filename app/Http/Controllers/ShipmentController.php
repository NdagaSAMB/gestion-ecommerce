<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with('order.customer')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        $orders = Order::whereDoesntHave('shipment')
            ->where('status', '!=', 'cancelled')
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('shipments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id|unique:shipments,order_id',
            'carrier' => 'required|string|max:255',
            'tracking_number' => 'nullable|string|max:255',
            'shipping_cost' => 'required|numeric|min:0',
            'shipping_address' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        $shipment = Shipment::create([
            'order_id' => $validated['order_id'],
            'carrier' => $validated['carrier'],
            'tracking_number' => $validated['tracking_number'],
            'status' => 'preparing',
            'shipping_cost' => $validated['shipping_cost'],
            'shipping_address' => $validated['shipping_address'],
            'notes' => $validated['notes']
        ]);

        // Mettre à jour le statut de la commande
        $order = Order::find($validated['order_id']);
        $order->update(['status' => 'processing']);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Expédition créée avec succès.');
    }

    public function show(Shipment $shipment)
    {
        $shipment->load('order.customer', 'order.items.product');
        return view('shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
    {
        if ($shipment->status === 'delivered') {
            return redirect()->back()
                ->with('error', 'Impossible de modifier une expédition déjà livrée.');
        }

        return view('shipments.edit', compact('shipment'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        if ($shipment->status === 'delivered') {
            return redirect()->back()
                ->with('error', 'Impossible de modifier une expédition déjà livrée.');
        }

        $validated = $request->validate([
            'carrier' => 'required|string|max:255',
            'tracking_number' => 'nullable|string|max:255',
            'status' => 'required|in:preparing,shipped,in_transit,delivered,cancelled',
            'shipping_cost' => 'required|numeric|min:0',
            'shipping_address' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        $shipment->update($validated);

        // Mettre à jour le statut de la commande si nécessaire
        if ($validated['status'] === 'delivered') {
            $shipment->update(['delivered_date' => now()]);
            $shipment->order->update(['status' => 'delivered']);
        } elseif ($validated['status'] === 'shipped') {
            $shipment->update(['shipped_date' => now()]);
            $shipment->order->update(['status' => 'shipped']);
        }

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Expédition mise à jour avec succès.');
    }

    public function destroy(Shipment $shipment)
    {
        if ($shipment->status === 'delivered') {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer une expédition déjà livrée.');
        }

        // Remettre la commande en statut "confirmed"
        $shipment->order->update(['status' => 'confirmed']);
        
        $shipment->delete();
        
        return redirect()->route('shipments.index')
            ->with('success', 'Expédition supprimée avec succès.');
    }

    public function markAsShipped(Shipment $shipment)
    {
        if ($shipment->status !== 'preparing') {
            return redirect()->back()
                ->with('error', 'Cette expédition ne peut pas être marquée comme expédiée.');
        }

        $shipment->update([
            'status' => 'shipped',
            'shipped_date' => now()
        ]);

        $shipment->order->update(['status' => 'shipped']);

        return redirect()->back()
            ->with('success', 'Expédition marquée comme expédiée avec succès.');
    }

    public function markAsDelivered(Shipment $shipment)
    {
        if ($shipment->status !== 'in_transit' && $shipment->status !== 'shipped') {
            return redirect()->back()
                ->with('error', 'Cette expédition ne peut pas être marquée comme livrée.');
        }

        $shipment->update([
            'status' => 'delivered',
            'delivered_date' => now()
        ]);

        $shipment->order->update(['status' => 'delivered']);

        return redirect()->back()
            ->with('success', 'Expédition marquée comme livrée avec succès.');
    }

    public function tracking(Shipment $shipment)
    {
        // TODO: Implémenter l'intégration avec les services de suivi
        return response()->json([
            'message' => 'Fonctionnalité de suivi à implémenter',
            'tracking_number' => $shipment->tracking_number,
            'carrier' => $shipment->carrier,
            'status' => $shipment->status
        ]);
    }

    public function report()
    {
        $totalShipments = Shipment::count();
        $deliveredShipments = Shipment::where('status', 'delivered')->count();
        $inTransitShipments = Shipment::where('status', 'in_transit')->count();
        $preparingShipments = Shipment::where('status', 'preparing')->count();

        $totalShippingCost = Shipment::sum('shipping_cost');
        
        $recentShipments = Shipment::with('order.customer')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $carrierStats = Shipment::selectRaw('carrier, COUNT(*) as count, SUM(shipping_cost) as total_cost')
            ->groupBy('carrier')
            ->orderBy('count', 'desc')
            ->get();

        return view('shipments.report', compact(
            'totalShipments',
            'deliveredShipments',
            'inTransitShipments',
            'preparingShipments',
            'totalShippingCost',
            'recentShipments',
            'carrierStats'
        ));
    }
}
