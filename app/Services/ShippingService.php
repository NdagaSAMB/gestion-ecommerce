<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class ShippingService
{
    public function createShipment(Order $order, array $data)
    {
        if ($order->shipment) {
            throw new \Exception("Un expédition existe déjà pour cette commande");
        }

        return Shipment::create([
            'order_id' => $order->id,
            'tracking_number' => $data['tracking_number'] ?? $this->generateTrackingNumber(),
            'carrier' => $data['carrier'],
            'shipping_date' => $data['shipping_date'] ?? now(),
            'estimated_delivery' => $data['estimated_delivery'] ?? $this->calculateEstimatedDelivery($data['carrier']),
            'status' => 'shipped',
            'notes' => $data['notes'] ?? null,
        ]);
    }

    public function updateShipmentStatus(Shipment $shipment, string $status)
    {
        $validStatuses = ['shipped', 'in_transit', 'out_for_delivery', 'delivered', 'returned', 'lost'];
        
        if (!in_array($status, $validStatuses)) {
            throw new \Exception("Statut d'expédition invalide");
        }

        $shipment->update(['status' => $status]);

        if ($status === 'delivered') {
            $shipment->order->update(['status' => 'delivered']);
        }

        return $shipment;
    }

    public function trackShipment($trackingNumber)
    {
        $shipment = Shipment::with(['order.customer', 'order.items.product'])
                           ->where('tracking_number', $trackingNumber)
                           ->firstOrFail();

        return [
            'shipment' => $shipment,
            'tracking_info' => $this->getTrackingInfo($shipment),
            'estimated_delivery' => $shipment->estimated_delivery,
            'status_history' => $this->getStatusHistory($shipment),
        ];
    }

    public function getShippingStats($period = 'month')
    {
        $query = Shipment::query();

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
            'total_shipments' => $query->count(),
            'delivered' => $query->where('status', 'delivered')->count(),
            'in_transit' => $query->where('status', 'in_transit')->count(),
            'pending' => $query->where('status', 'shipped')->count(),
            'by_carrier' => $query->selectRaw('carrier, COUNT(*) as count')
                                 ->groupBy('carrier')
                                 ->get(),
        ];
    }

    public function getDelayedShipments()
    {
        return Shipment::with(['order.customer'])
                      ->where('estimated_delivery', '<', now())
                      ->whereNotIn('status', ['delivered', 'returned'])
                      ->orderBy('estimated_delivery')
                      ->get();
    }

    public function getCarrierPerformance($carrier = null, $period = 'month')
    {
        $query = Shipment::query();

        if ($carrier) {
            $query->where('carrier', $carrier);
        }

        switch ($period) {
            case 'month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'year':
                $query->whereYear('created_at', now()->year);
                break;
        }

        $totalShipments = $query->count();
        $deliveredOnTime = $query->where('status', 'delivered')
                                ->whereRaw('updated_at <= estimated_delivery')
                                ->count();

        return [
            'total_shipments' => $totalShipments,
            'delivered_on_time' => $deliveredOnTime,
            'on_time_percentage' => $totalShipments > 0 ? ($deliveredOnTime / $totalShipments) * 100 : 0,
            'average_delivery_time' => $this->calculateAverageDeliveryTime($carrier, $period),
        ];
    }

    public function exportShipments($format = 'csv', $filters = [])
    {
        $query = Shipment::with(['order.customer', 'order']);

        if (isset($filters['date_from'])) {
            $query->whereDate('shipping_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('shipping_date', '<=', $filters['date_to']);
        }

        if (isset($filters['carrier'])) {
            $query->where('carrier', $filters['carrier']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $shipments = $query->orderBy('shipping_date', 'desc')->get();

        if ($format === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="shipments.csv"',
            ];

            $callback = function() use ($shipments) {
                $file = fopen('php://output', 'w');
                
                fputcsv($file, [
                    'ID', 'Numéro Suivi', 'Transporteur', 'Date Expédition',
                    'Livraison Estimée', 'Statut', 'Commande', 'Client', 'Notes'
                ]);

                foreach ($shipments as $shipment) {
                    fputcsv($file, [
                        $shipment->id,
                        $shipment->tracking_number,
                        $shipment->carrier,
                        $shipment->shipping_date->format('Y-m-d'),
                        $shipment->estimated_delivery->format('Y-m-d'),
                        $shipment->status,
                        $shipment->order->id,
                        $shipment->order->customer->full_name,
                        $shipment->notes
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        throw new \Exception("Format non supporté");
    }

    public function getAvailableCarriers()
    {
        return [
            'chronopost' => [
                'name' => 'Chronopost',
                'delivery_time' => '24-48h',
                'tracking' => true,
            ],
            'colissimo' => [
                'name' => 'Colissimo',
                'delivery_time' => '48-72h',
                'tracking' => true,
            ],
            'dhl' => [
                'name' => 'DHL Express',
                'delivery_time' => '24h',
                'tracking' => true,
            ],
            'ups' => [
                'name' => 'UPS',
                'delivery_time' => '24-48h',
                'tracking' => true,
            ],
            'fedex' => [
                'name' => 'FedEx',
                'delivery_time' => '48-72h',
                'tracking' => true,
            ],
            'mondial_relay' => [
                'name' => 'Mondial Relay',
                'delivery_time' => '3-5 jours',
                'tracking' => true,
            ],
        ];
    }

    private function generateTrackingNumber()
    {
        $prefix = 'TRK-' . date('Y');
        $lastShipment = Shipment::where('tracking_number', 'like', $prefix . '%')
                               ->orderBy('tracking_number', 'desc')
                               ->first();

        if ($lastShipment) {
            $lastNumber = intval(substr($lastShipment->tracking_number, -6));
            $newNumber = str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '000001';
        }

        return $prefix . $newNumber;
    }

    private function calculateEstimatedDelivery($carrier)
    {
        $carriers = $this->getAvailableCarriers();
        
        if (isset($carriers[$carrier])) {
            $deliveryTime = $carriers[$carrier]['delivery_time'];
            
            if (strpos($deliveryTime, '24h') !== false) {
                return now()->addDay();
            } elseif (strpos($deliveryTime, '48h') !== false) {
                return now()->addDays(2);
            } elseif (strpos($deliveryTime, '72h') !== false) {
                return now()->addDays(3);
            } elseif (strpos($deliveryTime, '3-5 jours') !== false) {
                return now()->addDays(4);
            }
        }

        return now()->addDays(3);
    }

    private function getTrackingInfo(Shipment $shipment)
    {
        return [
            'current_status' => $shipment->status,
            'carrier' => $shipment->carrier,
            'tracking_url' => $this->getTrackingUrl($shipment->carrier, $shipment->tracking_number),
        ];
    }

    private function getStatusHistory(Shipment $shipment)
    {
        return [
            [
                'status' => 'shipped',
                'date' => $shipment->shipping_date,
                'description' => 'Commande expédiée',
            ],
            [
                'status' => $shipment->status,
                'date' => $shipment->updated_at,
                'description' => $this->getStatusDescription($shipment->status),
            ],
        ];
    }

    private function getStatusDescription($status)
    {
        $descriptions = [
            'shipped' => 'Commande expédiée',
            'in_transit' => 'En transit',
            'out_for_delivery' => 'En cours de livraison',
            'delivered' => 'Livré',
            'returned' => 'Retourné',
            'lost' => 'Perdu',
        ];

        return $descriptions[$status] ?? $status;
    }

    private function getTrackingUrl($carrier, $trackingNumber)
    {
        $urls = [
            'chronopost' => "https://www.chronopost.fr/tracking-no-colis?listeNumerosLT={$trackingNumber}",
            'colissimo' => "https://www.colissimo.fr/portal-colissimo/suivre.do?colispart={$trackingNumber}",
            'dhl' => "https://www.dhl.com/fr-en/home/tracking/tracking-ecommerce.html?tracking-id={$trackingNumber}",
            'ups' => "https://www.ups.com/track?tracknum={$trackingNumber}",
            'fedex' => "https://www.fedex.com/fedextrack/?trknbr={$trackingNumber}",
            'mondial_relay' => "https://www.mondialrelay.fr/suivi-de-colis/",
        ];

        return $urls[$carrier] ?? '#';
    }

    private function calculateAverageDeliveryTime($carrier = null, $period = 'month')
    {
        $query = Shipment::where('status', 'delivered');

        if ($carrier) {
            $query->where('carrier', $carrier);
        }

        switch ($period) {
            case 'month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'year':
                $query->whereYear('created_at', now()->year);
                break;
        }

        $shipments = $query->get();

        if ($shipments->isEmpty()) {
            return 0;
        }

        $totalDays = $shipments->sum(function($shipment) {
            return $shipment->shipping_date->diffInDays($shipment->updated_at);
        });

        return $totalDays / $shipments->count();
    }
}
