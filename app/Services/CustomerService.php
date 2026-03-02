<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    public function createCustomer(array $data)
    {
        return Customer::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'postal_code' => $data['postal_code'] ?? null,
            'country' => $data['country'] ?? null,
            'company_name' => $data['company_name'] ?? null,
            'tax_id' => $data['tax_id'] ?? null,
            'type' => $data['type'] ?? 'individual',
            'is_active' => $data['is_active'] ?? true,
            'credit_limit' => $data['credit_limit'] ?? 0,
        ]);
    }

    public function updateCustomer(Customer $customer, array $data)
    {
        return $customer->update([
            'first_name' => $data['first_name'] ?? $customer->first_name,
            'last_name' => $data['last_name'] ?? $customer->last_name,
            'email' => $data['email'] ?? $customer->email,
            'phone' => $data['phone'] ?? $customer->phone,
            'address' => $data['address'] ?? $customer->address,
            'city' => $data['city'] ?? $customer->city,
            'postal_code' => $data['postal_code'] ?? $customer->postal_code,
            'country' => $data['country'] ?? $customer->country,
            'company_name' => $data['company_name'] ?? $customer->company_name,
            'tax_id' => $data['tax_id'] ?? $customer->tax_id,
            'type' => $data['type'] ?? $customer->type,
            'is_active' => $data['is_active'] ?? $customer->is_active,
            'credit_limit' => $data['credit_limit'] ?? $customer->credit_limit,
        ]);
    }

    public function searchCustomers($query, $type = null, $activeOnly = true)
    {
        $customers = Customer::query();

        if ($query) {
            $customers->where(function($q) use ($query) {
                $q->where('first_name', 'like', "%{$query}%")
                  ->orWhere('last_name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('company_name', 'like', "%{$query}%");
            });
        }

        if ($type) {
            $customers->where('type', $type);
        }

        if ($activeOnly) {
            $customers->where('is_active', true);
        }

        return $customers->orderBy('last_name')->paginate(10);
    }

    public function getCustomerStats(Customer $customer)
    {
        $orders = $customer->orders();
        
        return [
            'total_orders' => $orders->count(),
            'total_spent' => $orders->sum('total'),
            'average_order_value' => $orders->avg('total') ?? 0,
            'last_order_date' => $orders->latest()->first()?->created_at,
            'unpaid_invoices' => $customer->invoices()
                ->where('status', '!=', 'paid')
                ->sum('total'),
            'total_paid' => $customer->invoices()
                ->where('status', 'paid')
                ->sum('total'),
        ];
    }

    public function getTopCustomers($limit = 10, $period = 'all')
    {
        $query = Customer::withSum('orders', 'total')
            ->orderBy('orders_sum_total', 'desc');

        if ($period !== 'all') {
            switch ($period) {
                case 'month':
                    $query->whereHas('orders', function($q) {
                        $q->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                    });
                    break;
                case 'year':
                    $query->whereHas('orders', function($q) {
                        $q->whereYear('created_at', now()->year);
                    });
                    break;
            }
        }

        return $query->limit($limit)->get();
    }

    public function getCustomersByType()
    {
        return [
            'individual' => Customer::where('type', 'individual')->count(),
            'company' => Customer::where('type', 'company')->count(),
            'total' => Customer::count(),
        ];
    }

    public function getNewCustomers($period = 'month')
    {
        $query = Customer::query();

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

        return $query->count();
    }

    public function canPlaceOrder(Customer $customer, $orderAmount)
    {
        if ($customer->type === 'individual') {
            return true;
        }

        $unpaidAmount = $customer->invoices()
            ->where('status', '!=', 'paid')
            ->sum('total');

        return ($unpaidAmount + $orderAmount) <= $customer->credit_limit;
    }

    public function getCustomerOrders(Customer $customer, $status = null, $limit = 10)
    {
        $query = $customer->orders()->with('items.product');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate($limit);
    }

    public function getCustomerInvoices(Customer $customer, $status = null, $limit = 10)
    {
        $query = $customer->invoices()->with('order');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('issue_date', 'desc')->paginate($limit);
    }

    public function exportCustomers($format = 'csv')
    {
        $customers = Customer::with('orders')->get();

        if ($format === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="customers.csv"',
            ];

            $callback = function() use ($customers) {
                $file = fopen('php://output', 'w');
                
                fputcsv($file, [
                    'ID', 'Nom', 'Prénom', 'Email', 'Téléphone', 'Type', 
                    'Entreprise', 'Total Commandes', 'Date Création'
                ]);

                foreach ($customers as $customer) {
                    fputcsv($file, [
                        $customer->id,
                        $customer->last_name,
                        $customer->first_name,
                        $customer->email,
                        $customer->phone,
                        $customer->type,
                        $customer->company_name,
                        $customer->orders->sum('total'),
                        $customer->created_at->format('Y-m-d')
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        throw new \Exception("Format non supporté");
    }
}
