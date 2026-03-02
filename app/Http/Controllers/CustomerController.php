<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::withCount('orders')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(10);
            
        return view('customers.index', compact('customers'));
    }
    
    public function create()
    {
        return view('customers.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:50',
            'type' => 'required|in:individual,company',
            'is_active' => 'boolean',
            'credit_limit' => 'required|numeric|min:0',
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        $customer = Customer::create($validated);
        
        return redirect()
            ->route('customers.index')
            ->with('success', '✅ Client créé avec succès !')
            ->with('action', 'create')
            ->with('customer_name', $customer->first_name . ' ' . $customer->last_name);
    }
    
    public function show(Customer $customer)
    {
        $customer->load('orders');
        
        return view('customers.show', compact('customer'));
    }
    
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }
    
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:50',
            'type' => 'required|in:individual,company',
            'is_active' => 'boolean',
            'credit_limit' => 'required|numeric|min:0',
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        $customer->update($validated);
        
        return redirect()
            ->route('customers.index')
            ->with('success', '✅ Client mis à jour avec succès !')
            ->with('action', 'update')
            ->with('customer_name', $customer->first_name . ' ' . $customer->last_name);
    }
    
    public function destroy(Customer $customer)
    {
        try {
            $customerName = $customer->first_name . ' ' . $customer->last_name;
            $customer->delete();
            
            return redirect()
                ->route('customers.index')
                ->with('success', '✅ Client supprimé avec succès !')
                ->with('action', 'delete')
                ->with('customer_name', $customerName);
                
        } catch (\Exception $e) {
            return redirect()
                ->route('customers.index')
                ->with('error', '❌ Erreur lors de la suppression du client: ' . $e->getMessage());
        }
    }
}