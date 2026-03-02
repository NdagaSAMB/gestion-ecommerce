<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->paginate(20);
        
        return view('stock.index', compact('products'));
    }

    public function movements()
    {
        $movements = StockMovement::with('product', 'order')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('stock.movements', compact('movements'));
    }

    public function lowStock()
    {
        $lowStockProducts = Product::whereRaw('stock <= min_stock')
            ->with('category')
            ->orderBy('stock')
            ->paginate(20);
        
        return view('stock.low-stock', compact('lowStockProducts'));
    }

    public function adjustment(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $oldStock = $product->stock;

        if ($validated['type'] === 'in') {
            $newStock = $oldStock + $validated['quantity'];
        } elseif ($validated['type'] === 'out') {
            $newStock = max(0, $oldStock - $validated['quantity']);
        } else { // adjustment
            $newStock = $validated['quantity'];
        }

        DB::beginTransaction();
        try {
            StockMovement::create([
                'product_id' => $product->id,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'previous_stock' => $oldStock,
                'new_stock' => $newStock,
                'reason' => $validated['reason'],
                'notes' => $validated['notes']
            ]);

            $product->update(['stock' => $newStock]);

            DB::commit();

            return redirect()->back()
                ->with('success', 'Mouvement de stock enregistré avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajustement du stock.');
        }
    }

    public function bulkAdjustment()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();
        
        return view('stock.bulk-adjustment', compact('products'));
    }

    public function storeBulkAdjustment(Request $request)
    {
        $validated = $request->validate([
            'adjustments' => 'required|array',
            'adjustments.*.product_id' => 'required|exists:products,id',
            'adjustments.*.new_stock' => 'required|integer|min:0',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            foreach ($validated['adjustments'] as $adjustment) {
                $product = Product::findOrFail($adjustment['product_id']);
                $oldStock = $product->stock;
                $newStock = $adjustment['new_stock'];

                if ($oldStock != $newStock) {
                    StockMovement::create([
                        'product_id' => $product->id,
                        'type' => 'adjustment',
                        'quantity' => $newStock - $oldStock,
                        'previous_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'reason' => $validated['reason'],
                        'notes' => $validated['notes']
                    ]);

                    $product->update(['stock' => $newStock]);
                }
            }

            DB::commit();

            return redirect()->route('stock.index')
                ->with('success', 'Ajustement de masse effectué avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajustement de masse.');
        }
    }

    public function report()
    {
        $totalProducts = Product::count();
        $lowStockProducts = Product::whereRaw('stock <= min_stock')->count();
        $outOfStockProducts = Product::where('stock', 0)->count();
        
        $totalValue = Product::selectRaw('SUM(stock * price) as total_value')
            ->first()
            ->total_value ?? 0;

        $recentMovements = StockMovement::with('product', 'order')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $topProducts = Product::orderBy('stock', 'desc')
            ->limit(10)
            ->get();

        return view('stock.report', compact(
            'totalProducts',
            'lowStockProducts', 
            'outOfStockProducts',
            'totalValue',
            'recentMovements',
            'topProducts'
        ));
    }

    public function export()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        $csvData = [];
        $csvData[] = ['SKU', 'Nom', 'Catégorie', 'Stock Actuel', 'Stock Minimum', 'Prix', 'Valeur Totale'];

        foreach ($products as $product) {
            $csvData[] = [
                $product->sku,
                $product->name,
                $product->category?->name ?? 'N/A',
                $product->stock,
                $product->min_stock,
                $product->price,
                $product->stock * $product->price
            ];
        }

        $filename = 'stock_report_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
