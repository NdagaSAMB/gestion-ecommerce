@extends('layouts.app')

@section('title', 'Ajustement de Masse')
@section('header', 'Ajustement de Masse des Stocks')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Ajustement de Masse des Stocks</h1>
        <a href="{{ route('stock.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
            ← Retour aux stocks
        </a>
    </div>

    <!-- Bulk Adjustment Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('stock.store-bulk-adjustment') }}" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Raison de l'ajustement</label>
                <input type="text" name="reason" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Ex: Inventaire annuel, Correction d'erreur, etc.">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes (optionnel)</label>
                <textarea name="notes" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Notes additionnelles sur l'ajustement..."></textarea>
            </div>

            <!-- Products Table -->
            <div class="mb-4">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Produits à ajuster</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <input type="checkbox" id="selectAll" onchange="toggleAll(this)">
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock Actuel</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nouveau Stock</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Différence</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" name="adjustments[{{ $loop->index }}][product_id]" 
                                               value="{{ $product->id }}" 
                                               class="rounded border-gray-300">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $product->sku }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500">{{ $product->stock }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="number" name="adjustments[{{ $loop->index }}][new_stock]" 
                                               value="{{ $product->stock }}" 
                                               min="0"
                                               class="w-24 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span id="diff-{{ $loop->index }}" class="text-sm font-medium text-gray-600">0</span>
                                    </td>
                                </tr>
                            @endforelse
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Appliquer les ajustements
                </button>
            </div>
        </form>
    </div>

    <script>
    function toggleAll(checkbox) {
        const checkboxes = document.querySelectorAll('input[name^="adjustments"][product_id]');
        checkboxes.forEach(cb => cb.checked = checkbox.checked);
    }

    document.querySelectorAll('input[name^="adjustments"][new_stock]').forEach((input, index) => {
        input.addEventListener('input', function() {
            const currentStock = parseInt(document.querySelector(`input[name="adjustments[${index}][product_id]`).closest('tr').querySelector('td:nth-child(4)').textContent.trim());
            const newStock = parseInt(this.value);
            const diff = newStock - currentStock;
            
            const diffElement = document.getElementById(`diff-${index}`);
            diffElement.textContent = diff;
            diffElement.className = `text-sm font-medium ${diff > 0 ? 'text-red-600' : diff < 0 ? 'text-green-600' : 'text-gray-600'}`;
        });
    });
</script>
@endsection
