@extends('layouts.app')

@section('title', 'Modifier la Commande #' . $order->id)
@section('header', 'Modifier la Commande #' . $order->id)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Modifier la Commande #{{ $order->id }}</h1>
        
        <form method="POST" action="{{ route('orders.update', $order) }}" id="orderForm">
            @csrf
            @method('PUT')
            
            <!-- Client Selection -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Client</h2>
                <div>
                    <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-1">Sélectionner un client</label>
                    <select id="customer_id" name="customer_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Choisir un client...</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ $order->customer_id == $customer->id ? 'selected' : '' }}>
                                {{ $customer->first_name }} {{ $customer->last_name }}
                                @if($customer->company_name) - {{ $customer->company_name }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <!-- Order Status -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Statut de la commande</h2>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select id="status" name="status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>En traitement</option>
                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Expédiée</option>
                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Livrée</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Articles</h2>
                    <button type="button" id="addItem" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm">
                        + Ajouter un article
                    </button>
                </div>
                
                <div id="itemsContainer" class="space-y-4">
                    @foreach($order->items as $index => $item)
                        <div class="item-row border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-sm font-medium text-gray-700">Article {{ $index + 1 }}</h3>
                                <button type="button" onclick="this.closest('.item-row').remove()" class="text-red-600 hover:text-red-800 text-sm">
                                    Supprimer
                                </button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Produit</label>
                                    <select name="items[{{ $index }}][product_id]" required class="product-select w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="">Choisir un produit...</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}"
                                                    {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }} - {{ number_format($product->price, 2, ',', ' ') }} €
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantité</label>
                                    <input type="number" name="items[{{ $index }}][quantity]" required min="1" value="{{ $item->quantity }}"
                                           class="quantity-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix unitaire</label>
                                    <input type="text" readonly class="price-display w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50" value="{{ number_format($item->price, 2, ',', ' ') }} €">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Total</label>
                                    <input type="text" readonly class="total-display w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 font-semibold" value="{{ number_format($item->total, 2, ',', ' ') }} €">
                                </div>
                            </div>
                            <div class="mt-2 text-sm text-gray-500 stock-info">
                                Stock disponible: <span class="stock-quantity">{{ $item->product->stock }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Récapitulatif</h2>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Sous-total:</span>
                        <span id="subtotal" class="font-semibold">{{ number_format($order->subtotal, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">TVA (20%):</span>
                        <span id="tax" class="font-semibold">{{ number_format($order->tax_amount, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="border-t pt-2 flex justify-between text-lg">
                        <span class="font-bold">Total:</span>
                        <span id="total" class="font-bold text-green-600">{{ number_format($order->total, 2, ',', ' ') }} €</span>
                    </div>
                </div>
            </div>
            
            <!-- Notes -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Notes</h2>
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes de commande</label>
                    <textarea id="notes" name="notes" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Notes additionnelles sur la commande...">{{ old('notes', $order->notes) }}</textarea>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex justify-between">
                <a href="{{ route('orders.show', $order) }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition">
                    Annuler
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    Mettre à jour la commande
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let itemCount = {{ $order->items->count() }};

document.getElementById('addItem').addEventListener('click', function() {
    const container = document.getElementById('itemsContainer');
    const newItem = document.createElement('div');
    newItem.className = 'item-row border border-gray-200 rounded-lg p-4';
    newItem.innerHTML = `
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-sm font-medium text-gray-700">Article ${itemCount + 1}</h3>
            <button type="button" onclick="this.closest('.item-row').remove()" class="text-red-600 hover:text-red-800 text-sm">
                Supprimer
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Produit</label>
                <select name="items[${itemCount}][product_id]" required class="product-select w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Choisir un produit...</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                            {{ $product->name }} - {{ number_format($product->price, 2, ',', ' ') }} €
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantité</label>
                <input type="number" name="items[${itemCount}][quantity]" required min="1" value="1"
                       class="quantity-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prix unitaire</label>
                <input type="text" readonly class="price-display w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50" value="0.00 €">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Total</label>
                <input type="text" readonly class="total-display w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 font-semibold" value="0.00 €">
            </div>
        </div>
        <div class="mt-2 text-sm text-gray-500 stock-info">
            Stock disponible: <span class="stock-quantity">-</span>
        </div>
    `;
    container.appendChild(newItem);
    attachItemListeners(newItem);
    itemCount++;
});

function attachItemListeners(itemRow) {
    const productSelect = itemRow.querySelector('.product-select');
    const quantityInput = itemRow.querySelector('.quantity-input');
    const priceDisplay = itemRow.querySelector('.price-display');
    const totalDisplay = itemRow.querySelector('.total-display');
    const stockQuantity = itemRow.querySelector('.stock-quantity');
    
    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const price = parseFloat(selectedOption.dataset.price) || 0;
        const stock = parseInt(selectedOption.dataset.stock) || 0;
        
        priceDisplay.value = price.toFixed(2) + ' €';
        stockQuantity.textContent = stock;
        
        updateItemTotal(itemRow);
        updateOrderTotal();
    });
    
    quantityInput.addEventListener('input', function() {
        updateItemTotal(itemRow);
        updateOrderTotal();
    });
}

function updateItemTotal(itemRow) {
    const priceDisplay = itemRow.querySelector('.price-display');
    const quantityInput = itemRow.querySelector('.quantity-input');
    const totalDisplay = itemRow.querySelector('.total-display');
    
    const price = parseFloat(priceDisplay.value.replace(' €', '').replace(',', '.')) || 0;
    const quantity = parseInt(quantityInput.value) || 0;
    const total = price * quantity;
    
    totalDisplay.value = total.toFixed(2) + ' €';
}

function updateOrderTotal() {
    let subtotal = 0;
    document.querySelectorAll('.total-display').forEach(display => {
        subtotal += parseFloat(display.value.replace(' €', '').replace(',', '.')) || 0;
    });
    
    const tax = subtotal * 0.20;
    const total = subtotal + tax;
    
    document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' €';
    document.getElementById('tax').textContent = tax.toFixed(2) + ' €';
    document.getElementById('total').textContent = total.toFixed(2) + ' €';
}

// Attach listeners to existing items
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.item-row').forEach(attachItemListeners);
});
</script>
@endsection
