<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getDashboardStats()
    {
        return [
            'products' => $this->getProductStats(),
            'orders' => $this->getOrderStats(),
            'customers' => $this->getCustomerStats(),
            'revenue' => $this->getRevenueStats(),
            'stock' => $this->getStockStats(),
            'recent_orders' => $this->getRecentOrders(),
            'low_stock_products' => $this->getLowStockProducts(),
            'top_customers' => $this->getTopCustomers(),
            'sales_chart' => $this->getSalesChartData(),
        ];
    }

    private function getProductStats()
    {
        return [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'low_stock' => Product::whereRaw('stock <= min_stock')->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
        ];
    }

    private function getOrderStats()
    {
        $today = now()->today();
        $thisMonth = now()->month;
        $thisYear = now()->year;

        return [
            'total' => Order::count(),
            'today' => Order::whereDate('created_at', $today)->count(),
            'this_month' => Order::whereMonth('created_at', $thisMonth)
                                ->whereYear('created_at', $thisYear)->count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed' => Order::whereIn('status', ['delivered', 'paid'])->count(),
        ];
    }

    private function getCustomerStats()
    {
        $thisMonth = now()->month;
        $thisYear = now()->year;

        return [
            'total' => Customer::count(),
            'active' => Customer::where('is_active', true)->count(),
            'new_this_month' => Customer::whereMonth('created_at', $thisMonth)
                                       ->whereYear('created_at', $thisYear)->count(),
            'individual' => Customer::where('type', 'individual')->count(),
            'company' => Customer::where('type', 'company')->count(),
        ];
    }

    private function getRevenueStats()
    {
        $thisMonth = now()->month;
        $thisYear = now()->year;

        return [
            'total_revenue' => Order::sum('total'),
            'this_month' => Order::whereMonth('created_at', $thisMonth)
                                 ->whereYear('created_at', $thisYear)->sum('total'),
            'today' => Order::whereDate('created_at', now()->today())->sum('total'),
            'outstanding' => Invoice::where('status', '!=', 'paid')->sum('total'),
            'average_order_value' => Order::avg('total'),
        ];
    }

    private function getStockStats()
    {
        return [
            'total_value' => Product::sum(DB::raw('stock * cost_price')),
            'total_retail_value' => Product::sum(DB::raw('stock * price')),
            'movements_today' => StockMovement::whereDate('created_at', now()->today())->count(),
            'critical_alerts' => Product::where('stock', 0)->count(),
        ];
    }

    private function getRecentOrders($limit = 5)
    {
        return Order::with(['customer', 'items.product'])
                   ->orderBy('created_at', 'desc')
                   ->limit($limit)
                   ->get();
    }

    private function getLowStockProducts($limit = 5)
    {
        return Product::whereRaw('stock <= min_stock')
                     ->with('category')
                     ->orderBy('stock')
                     ->limit($limit)
                     ->get();
    }

    private function getTopCustomers($limit = 5, $period = 'month')
    {
        $query = Customer::withSum(['orders' => function($q) use ($period) {
                if ($period === 'month') {
                    $q->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                }
            }], 'total')
            ->orderBy('orders_sum_total', 'desc')
            ->limit($limit);

        return $query->get();
    }

    private function getSalesChartData($period = '30days')
    {
        $query = Order::selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total) as revenue');

        switch ($period) {
            case '7days':
                $query->whereDate('created_at', '>=', now()->subDays(7));
                break;
            case '30days':
                $query->whereDate('created_at', '>=', now()->subDays(30));
                break;
            case '90days':
                $query->whereDate('created_at', '>=', now()->subDays(90));
                break;
            case 'year':
                $query->whereYear('created_at', now()->year)
                      ->selectRaw('MONTH(created_at) as month, COUNT(*) as orders, SUM(total) as revenue')
                      ->groupBy('month');
                return $query->get();
        }

        return $query->groupBy('date')->orderBy('date')->get();
    }

    public function getQuickActions()
    {
        return [
            'pending_orders' => Order::where('status', 'pending')->count(),
            'low_stock' => Product::whereRaw('stock <= min_stock')->count(),
            'unpaid_invoices' => Invoice::where('status', '!=', 'paid')->count(),
            'new_customers' => Customer::whereDate('created_at', now()->today())->count(),
        ];
    }

    public function getPerformanceMetrics()
    {
        $lastMonth = now()->subMonth();
        $thisMonth = now();

        $lastMonthRevenue = Order::whereMonth('created_at', $lastMonth->month)
                                ->whereYear('created_at', $lastMonth->year)
                                ->sum('total');

        $thisMonthRevenue = Order::whereMonth('created_at', $thisMonth->month)
                                ->whereYear('created_at', $thisMonth->year)
                                ->sum('total');

        $lastMonthOrders = Order::whereMonth('created_at', $lastMonth->month)
                               ->whereYear('created_at', $lastMonth->year)
                               ->count();

        $thisMonthOrders = Order::whereMonth('created_at', $thisMonth->month)
                               ->whereYear('created_at', $thisMonth->year)
                               ->count();

        return [
            'revenue_growth' => $lastMonthRevenue > 0 ? 
                (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : 0,
            'orders_growth' => $lastMonthOrders > 0 ? 
                (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100 : 0,
            'average_order_value' => Order::avg('total'),
            'conversion_rate' => $this->calculateConversionRate(),
        ];
    }

    private function calculateConversionRate()
    {
        $totalCustomers = Customer::count();
        $payingCustomers = Customer::whereHas('orders')->count();

        return $totalCustomers > 0 ? ($payingCustomers / $totalCustomers) * 100 : 0;
    }

    public function getInventoryTurnover()
    {
        $totalCost = Product::sum(DB::raw('cost_price * stock'));
        $cogs = Order::join('order_items', 'orders.id', '=', 'order_items.order_id')
                    ->join('products', 'order_items.product_id', '=', 'products.id')
                    ->whereMonth('orders.created_at', now()->month)
                    ->whereYear('orders.created_at', now()->year)
                    ->sum(DB::raw('order_items.quantity * products.cost_price'));

        return $totalCost > 0 ? ($cogs / $totalCost) : 0;
    }

    public function getTopSellingProducts($limit = 10, $period = 'month')
    {
        return OrderItem::select('product_id', 
                        DB::raw('SUM(quantity) as total_quantity'),
                        DB::raw('SUM(total_price) as total_revenue'))
                    ->with('product')
                    ->whereHas('order', function($query) use ($period) {
                        if ($period === 'month') {
                            $query->whereMonth('created_at', now()->month)
                                  ->whereYear('created_at', now()->year);
                        }
                    })
                    ->groupBy('product_id')
                    ->orderBy('total_quantity', 'desc')
                    ->limit($limit)
                    ->get();
    }
}
