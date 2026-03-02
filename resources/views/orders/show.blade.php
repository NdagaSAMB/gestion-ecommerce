@extends('layouts.app')

@section('title', 'Commande #' . $order->id)
@section('header', 'Commande #' . $order->id)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Commande #{{ $order->id }}</h1>
                    <p class="text-gray-600 mt-1">Créée le {{ $order->created_at->format('d/m/Y H:i') }}</p>
                    <div class="flex items-center mt-4 space-x-4">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            @switch($order->status)
                                @case('pending')
                                    'bg-yellow-100 text-yellow-800'
                                @case('confirmed')
                                    'bg-blue-100 text-blue-800'
                                @case('processing')
                                    'bg-purple-100 text-purple-800'
                                @case('shipped')
                                    'bg-indigo-100 text-indigo-800'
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
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('orders.edit', $order) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Modifier
                    </a>
                    <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Client</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-medium text-gray-900">{{ $order->customer->first_name }} {{ $order->customer->last_name }}</h3>
                    @if($order->customer->company_name)
                        <p class="text-gray-600">{{ $order->customer->company_name }}</p>
                    @endif
                    <p class="text-gray-600">{{ $order->customer->email }}</p>
                    @if($order->customer->phone)
                        <p class="text-gray-600">{{ $order->customer->phone }}</p>
                    @endif
                </div>
                <div>
                    @if($order->customer->address)
                        <div class="text-gray-600">
                            <p>{{ $order->customer->address }}</p>
                            <p>{{ $order->customer->postal_code }} {{ $order->customer->city }}</p>
                            <p>{{ $order->customer->country }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Articles</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix unitaire</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($order->items as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $item->product->sku }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $item->quantity }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Récapitulatif</h2>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Sous-total:</span>
                    <span class="font-semibold">{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">TVA (20%):</span>
                    <span class="font-semibold">{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                </div>
                <div class="border-t pt-2 flex justify-between text-lg">
                    <span class="font-bold">Total:</span>
                    <span class="font-bold text-green-600">{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                </div>
            </div>
        </div>

        <!-- Notes -->
        @if($order->notes)
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Notes</h2>
                <p class="text-gray-700">{{ $order->notes }}</p>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex justify-between">
            <a href="{{ route('orders.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                ← Retour aux commandes
            </a>
            <div class="flex space-x-2">
                <a href="{{ route('invoices.create', ['order_id' => $order->id]) }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                    + Créer une facture
                </a>
                @if($order->status === 'pending')
                    <a href="{{ route('orders.edit', $order) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        Confirmer la commande
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
