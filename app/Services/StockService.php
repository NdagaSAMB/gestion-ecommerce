<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function adjustStock(array $data)
    {
        DB::beginTransaction();
        try {
            $results = [];
            
            foreach ($data['products'] as $productData) {
                $product = Product::findOrFail($productData['product_id']);
                $oldStock = $product->stock;
                $newStock = $oldStock;

                switch ($productData['type']) {
                    case 'in':
                        $newStock = $oldStock + $productData['quantity'];
                        break;
                    case 'out':
                        $newStock = max(0, $oldStock - $productData['quantity']);
                        break;
                    case 'adjustment':
                        $newStock = $productData['quantity'];
                        break;
                }

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => $productData['type'],
                    'quantity' => $productData['quantity'],
                    'previous_stock' => $oldStock,
                    'new_stock' => $newStock,
                    'reason' => $data['reason'],
                    'notes' => $productData['notes'] ?? null,
                    'user_id' => auth()->id(),
                ]);

                $product->update(['stock' => $newStock]);
                
                $results[] = [
                    'product' => $product,
                    'old_stock' => $oldStock,
                    'new_stock' => $newStock,
                ];
            }

            DB::commit();
            return $results;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getStockMovements($filters = [])
    {
        $query = StockMovement::with('product');

        if (isset($filters['product_id'])) {
            $query->where('product_id', $filters['product_id']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->paginate(50);
    }

    public function getLowStockProducts()
    {
        return Product::whereRaw('stock <= min_stock')
            ->with('category')
            ->orderBy('stock')
            ->get();
    }

    public function getOutOfStockProducts()
    {
        return Product::where('stock', 0)
            ->with('category')
            ->orderBy('name')
            ->get();
    }

    public function getStockReport($filters = [])
    {
        $query = Product::with('category');

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['active_only']) && $filters['active_only']) {
            $query->where('is_active', true);
        }

        $products = $query->get();

        return [
            'total_products' => $products->count(),
            'total_stock_value' => $products->sum(function($product) {
                return $product->stock * $product->cost_price;
            }),
            'total_retail_value' => $products->sum(function($product) {
                return $product->stock * $product->price;
            }),
            'low_stock_count' => $products->filter(function($product) {
                return $product->stock <= $product->min_stock;
            })->count(),
            'out_of_stock_count' => $products->filter(function($product) {
                return $product->stock === 0;
            })->count(),
            'products' => $products,
        ];
    }

    public function getStockMovementsByPeriod($period = 'month')
    {
        $query = StockMovement::query();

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
            'total_movements' => $query->count(),
            'stock_in' => $query->where('type', 'in')->sum('quantity'),
            'stock_out' => $query->where('type', 'out')->sum('quantity'),
            'adjustments' => $query->where('type', 'adjustment')->count(),
        ];
    }

    public function getTopMovingProducts($limit = 10, $period = 'month')
    {
        $query = StockMovement::select('product_id')
            ->selectRaw('COUNT(*) as movements_count')
            ->selectRaw('SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as total_in')
            ->selectRaw('SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as total_out')
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('movements_count', 'desc');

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

        return $query->limit($limit)->get();
    }

    public function exportStockReport($format = 'csv')
    {
        $products = Product::with('category')->get();

        if ($format === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="stock_report.csv"',
            ];

            $callback = function() use ($products) {
                $file = fopen('php://output', 'w');
                
                fputcsv($file, [
                    'ID', 'Nom', 'SKU', 'Catégorie', 'Stock Actuel', 
                    'Stock Minimum', 'Prix Coût', 'Prix Vente', 
                    'Valeur Coût', 'Valeur Vente', 'Statut'
                ]);

                foreach ($products as $product) {
                    $costValue = $product->stock * $product->cost_price;
                    $retailValue = $product->stock * $product->price;
                    $status = $product->stock === 0 ? 'Rupture' : 
                             ($product->stock <= $product->min_stock ? 'Stock Faible' : 'Normal');

                    fputcsv($file, [
                        $product->id,
                        $product->name,
                        $product->sku,
                        $product->category?->name ?? 'N/A',
                        $product->stock,
                        $product->min_stock,
                        $product->cost_price,
                        $product->price,
                        $costValue,
                        $retailValue,
                        $status
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        throw new \Exception("Format non supporté");
    }

    public function getStockAlerts()
    {
        return [
            'critical' => Product::where('stock', 0)->count(),
            'warning' => Product::whereRaw('stock > 0 AND stock <= min_stock')->count(),
            'total_products' => Product::count(),
        ];
    }

    public function calculateReorderSuggestions()
    {
        return Product::with(['stockMovements' => function($query) {
                $query->where('type', 'out')
                      ->where('created_at', '>=', now()->subDays(30));
            }])
            ->whereRaw('stock <= min_stock')
            ->get()
            ->map(function($product) {
                $monthlyUsage = $product->stockMovements->sum('quantity');
                $suggestedOrder = max($product->min_stock * 2, $monthlyUsage);
                
                return [
                    'product' => $product,
                    'current_stock' => $product->stock,
                    'min_stock' => $product->min_stock,
                    'monthly_usage' => $monthlyUsage,
                    'suggested_order' => $suggestedOrder,
                ];
            });
    }
}
