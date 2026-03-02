@extends('layouts.app')

@section('title', $customer->first_name . ' ' . $customer->last_name)
@section('header', $customer->first_name . ' ' . $customer->last_name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $customer->first_name }} {{ $customer->last_name }}</h1>
                    @if($customer->company_name)
                        <p class="text-gray-600 mt-1">{{ $customer->company_name }}</p>
                    @endif
                    <div class="flex items-center mt-4 space-x-4">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $customer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $customer->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $customer->type === 'individual' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                            {{ $customer->type === 'individual' ? 'Particulier' : 'Entreprise' }}
                        </span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('customers.edit', $customer) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Modifier
                    </a>
                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Coordonnées</h2>
                <div class="space-y-3">
                    <div>
                        <span class="text-sm text-gray-500">Email</span>
                        <p class="text-gray-900">{{ $customer->email }}</p>
                    </div>
                    @if($customer->phone)
                        <div>
                            <span class="text-sm text-gray-500">Téléphone</span>
                            <p class="text-gray-900">{{ $customer->phone }}</p>
                        </div>
                    @endif
                    @if($customer->address)
                        <div>
                            <span class="text-sm text-gray-500">Adresse</span>
                            <p class="text-gray-900">
                                {{ $customer->address }}<br>
                                {{ $customer->postal_code }} {{ $customer->city }}<br>
                                {{ $customer->country }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations</h2>
                <div class="space-y-3">
                    @if($customer->type === 'company')
                        <div>
                            <span class="text-sm text-gray-500">Type</span>
                            <p class="text-gray-900">Entreprise</p>
                        </div>
                        @if($customer->tax_id)
                            <div>
                                <span class="text-sm text-gray-500">N° TVA</span>
                                <p class="text-gray-900">{{ $customer->tax_id }}</p>
                            </div>
                        @endif
                    @else
                        <div>
                            <span class="text-sm text-gray-500">Type</span>
                            <p class="text-gray-900">Particulier</p>
                        </div>
                    @endif
                    @if($customer->credit_limit)
                        <div>
                            <span class="text-sm text-gray-500">Limite de crédit</span>
                            <p class="text-gray-900">{{ number_format($customer->credit_limit, 2, ',', ' ') }} €</p>
                        </div>
                    @endif
                    <div>
                        <span class="text-sm text-gray-500">Date de création</span>
                        <p class="text-gray-900">{{ $customer->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500">Commandes</h3>
                <p class="text-2xl font-bold text-gray-900">{{ $customer->orders->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500">Factures</h3>
                <p class="text-2xl font-bold text-gray-900">{{ $customer->invoices->count() }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-sm font-medium text-gray-500">Total commandes</h3>
                <p class="text-2xl font-bold text-green-600">
                    {{ number_format($customer->orders->sum('total'), 2, ',', ' ') }} €
                </p>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Commandes récentes</h2>
                <a href="{{ route('customers.orders', $customer) }}" class="text-blue-600 hover:text-blue-900 text-sm">
                    Voir tout →
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N°</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($customer->orders->take(5) as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">#{{ $order->id }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ number_format($order->total, 2, ',', ' ') }} €</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        @switch($order->status)
                                            @case('pending')
                                                'bg-yellow-100 text-yellow-800'
                                            @case('processing')
                                                'bg-blue-100 text-blue-800'
                                            @case('shipped')
                                                'bg-purple-100 text-purple-800'
                                            @case('delivered')
                                                'bg-green-100 text-green-800'
                                            @case('cancelled')
                                                'bg-red-100 text-red-800'
                                            @default
                                                'bg-gray-100 text-gray-800'
                                        @endswitch
                                    ">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    Aucune commande
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Invoices -->
        <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Factures récentes</h2>
                <a href="{{ route('customers.invoices', $customer) }}" class="text-blue-600 hover:text-blue-900 text-sm">
                    Voir tout →
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N°</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($customer->invoices->take(5) as $invoice)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">#{{ $invoice->id }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-500">{{ $invoice->created_at->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ number_format($invoice->total, 2, ',', ' ') }} €</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $invoice->status === 'paid' ? 'Payée' : 'En attente' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    Aucune facture
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-between">
            <a href="{{ route('customers.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                ← Retour aux clients
            </a>
            <div class="flex space-x-2">
                <a href="{{ route('orders.create', ['customer_id' => $customer->id]) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    + Nouvelle commande
                </a>
                <a href="{{ route('invoices.create', ['customer_id' => $customer->id]) }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                    + Nouvelle facture
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
