@extends('layouts.app')

@section('title', 'Créer une Facture')
@section('header', 'Créer une Facture')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Créer une Facture</h1>
        
        <form method="POST" action="{{ route('invoices.store') }}">
            @csrf
            
            <!-- Order Selection -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Sélectionner une commande</h2>
                
                @if($orders->count() > 0)
                    <div class="space-y-4">
                        @foreach($orders as $order)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 cursor-pointer order-selection" data-order-id="{{ $order->id }}">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-4">
                                            <input type="radio" name="order_id" value="{{ $order->id }}" required
                                                   class="w-4 h-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                            <div>
                                                <h3 class="font-medium text-gray-900">
                                                    Commande #{{ $order->id }}
                                                    <span class="ml-2 text-sm text-gray-500">({{ $order->created_at->format('d/m/Y') }})</span>
                                                </h3>
                                                <p class="text-sm text-gray-600">
                                                    Client: {{ $order->customer->first_name }} {{ $order->customer->last_name }}
                                                    @if($order->customer->company_name) - {{ $order->customer->company_name }} @endif
                                                </p>
                                                <p class="text-sm text-gray-600">
                                                    Articles: {{ $order->items->count() }} | Total: {{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                            {{ $order->status === 'pending' ? 'En attente' : 'Confirmée' }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Order Details (Hidden by default) -->
                                <div class="mt-4 hidden order-details" id="details-{{ $order->id }}">
                                    <div class="border-t pt-4">
                                        <h4 class="font-medium text-gray-900 mb-2">Articles de la commande:</h4>
                                        <div class="space-y-2">
                                            @foreach($order->items as $item)
                                                <div class="flex justify-between text-sm">
                                                    <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                                                    <span>{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="border-t mt-2 pt-2 space-y-1">
                                            <div class="flex justify-between text-sm">
                                                <span>Sous-total:</span>
                                                <span>{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                                            </div>
                                            <div class="flex justify-between text-sm">
                                                <span>TVA (20%):</span>
                                                <span>{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                                            </div>
                                            <div class="flex justify-between font-medium">
                                                <span>Total:</span>
                                                <span>{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune commande disponible</h3>
                        <p class="mt-1 text-sm text-gray-500">Toutes les commandes ont déjà été facturées ou aucune commande n'existe.</p>
                        <div class="mt-6">
                            <a href="{{ route('orders.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Créer une commande
                            </a>
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Invoice Details -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Détails de la facture</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-1">Numéro de facture</label>
                        <input type="text" id="invoice_number" name="invoice_number" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="FAC-2026-001" value="FAC-{{ date('Y') }}-{{ str_pad(($invoicesCount ?? 0) + 1, 3, '0', STR_PAD_LEFT) }}">
                        @error('invoice_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="issue_date" class="block text-sm font-medium text-gray-700 mb-1">Date d'émission</label>
                        <input type="date" id="issue_date" name="issue_date" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ date('Y-m-d') }}">
                        @error('issue_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance</label>
                        <input type="date" id="due_date" name="due_date" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                        @error('due_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select id="status" name="status" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="sent">Envoyée</option>
                            <option value="paid">Payée</option>
                            <option value="overdue">En retard</option>
                            <option value="cancelled">Annulée</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex justify-between">
                <a href="{{ route('invoices.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition">
                    Annuler
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition" {{ $orders->isEmpty() ? 'disabled' : '' }}>
                    Créer la facture
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle order details
    document.querySelectorAll('.order-selection').forEach(function(element) {
        element.addEventListener('click', function(e) {
            if (e.target.type !== 'radio') {
                const orderId = this.dataset.orderId;
                const details = document.getElementById('details-' + orderId);
                details.classList.toggle('hidden');
                
                // Check the radio button
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
            }
        });
    });
    
    // Auto-generate invoice number
    const invoiceNumberInput = document.getElementById('invoice_number');
    const today = new Date();
    const year = today.getFullYear();
    const randomNum = Math.floor(Math.random() * 900) + 100;
    
    if (!invoiceNumberInput.value) {
        invoiceNumberInput.value = `FAC-${year}-${randomNum}`;
    }
});
</script>
@endsection
