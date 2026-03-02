<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    public function createProduct(array $data)
    {
        DB::beginTransaction();
        try {
            $product = Product::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'cost_price' => $data['cost_price'] ?? 0,
                'stock' => $data['stock'] ?? 0,
                'min_stock' => $data['min_stock'] ?? 0,
                'sku' => $data['sku'] ?? $this->generateSKU(),
                'category_id' => $data['category_id'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            if (isset($data['image'])) {
                $imagePath = $data['image']->store('products', 'public');
                $product->update(['image' => $imagePath]);
            }

            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'quantity' => $product->stock,
                    'previous_stock' => 0,
                    'new_stock' => $product->stock,
                    'reason' => 'Initial stock',
                    'notes' => 'Stock initial lors de la création du produit'
                ]);
            }

            DB::commit();
            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateProduct(Product $product, array $data)
    {
        DB::beginTransaction();
        try {
            $oldStock = $product->stock;
            
            $updateData = [
                'name' => $data['name'],
                'description' => $data['description'] ?? $product->description,
                'price' => $data['price'],
                'cost_price' => $data['cost_price'] ?? $product->cost_price,
                'min_stock' => $data['min_stock'] ?? $product->min_stock,
                'category_id' => $data['category_id'] ?? $product->category_id,
                'is_active' => $data['is_active'] ?? $product->is_active,
            ];

            if (isset($data['stock']) && $data['stock'] != $oldStock) {
                $updateData['stock'] = $data['stock'];
                
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => $data['stock'] > $oldStock ? 'in' : 'out',
                    'quantity' => abs($data['stock'] - $oldStock),
                    'previous_stock' => $oldStock,
                    'new_stock' => $data['stock'],
                    'reason' => 'Ajustement manuel',
                    'notes' => 'Modification depuis le formulaire produit'
                ]);
            }

            $product->update($updateData);

            if (isset($data['image'])) {
                $imagePath = $data['image']->store('products', 'public');
                $product->update(['image' => $imagePath]);
            }

            DB::commit();
            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function adjustStock(Product $product, array $data)
    {
        DB::beginTransaction();
        try {
            $oldStock = $product->stock;
            $newStock = $oldStock;

            switch ($data['type']) {
                case 'in':
                    $newStock = $oldStock + $data['quantity'];
                    break;
                case 'out':
                    $newStock = max(0, $oldStock - $data['quantity']);
                    break;
                case 'adjustment':
                    $newStock = $data['quantity'];
                    break;
            }

            StockMovement::create([
                'product_id' => $product->id,
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'previous_stock' => $oldStock,
                'new_stock' => $newStock,
                'reason' => $data['reason'],
                'notes' => $data['notes'] ?? null
            ]);

            $product->update(['stock' => $newStock]);

            DB::commit();
            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getLowStockProducts()
    {
        return Product::whereRaw('stock <= min_stock')
            ->with('category')
            ->orderBy('stock')
            ->get();
    }

    public function searchProducts($query, $categoryId = null, $activeOnly = true)
    {
        $products = Product::with('category');

        if ($query) {
            $products->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%");
            });
        }

        if ($categoryId) {
            $products->where('category_id', $categoryId);
        }

        if ($activeOnly) {
            $products->where('is_active', true);
        }

        return $products->orderBy('name')->paginate(10);
    }

    private function generateSKU()
    {
        do {
            $sku = 'PRD-' . strtoupper(Str::random(8));
        } while (Product::where('sku', $sku)->exists());

        return $sku;
    }

    public function getProductStats()
    {
        return [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock_count' => Product::whereRaw('stock <= min_stock')->count(),
            'out_of_stock_count' => Product::where('stock', 0)->count(),
            'total_value' => Product::sum(DB::raw('stock * price')),
        ];
    }
}
