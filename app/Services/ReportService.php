<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getSalesReport($period = 'month')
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
            'average_order_value' => $query->avg('total'),
            'best_selling_products' => $this->getBestSellingProducts($period),
            'sales_by_category' => $this->getSalesByCategory($period),
        ];
    }

    private function getBestSellingProducts($period)
    {
        return Order::join('order_items', 'orders.id', '=', 'order_items.order_id')
                   ->join('products', 'order_items.product_id', '=', 'products.id')
                   ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
                   ->groupBy('products.id', 'products.name')
                   ->orderBy('total_sold', 'desc')
                   ->limit(10)
                   ->get();
    }

    private function getSalesByCategory($period)
    {
        return Order::join('order_items', 'orders.id', '=', 'order_items.order_id')
                   ->join('products', 'order_items.product_id', '=', 'products.id')
                   ->join('categories', 'products.category_id', '=', 'categories.id')
                   ->select('categories.name', DB::raw('SUM(order_items.total_price) as total_sales'))
                   ->groupBy('categories.id', 'categories.name')
                   ->orderBy('total_sales', 'desc')
                   ->get();
    }
}
