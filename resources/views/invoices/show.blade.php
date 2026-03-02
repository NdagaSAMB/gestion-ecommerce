@extends('layouts.app')

@section('title', 'Détails de la Facture')
@section('header', 'Détails de la Facture')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Facture #{{ $invoice->id }}</h1>
            <div class="flex space-x-2">
                <a href="{{ route('invoices.edit', $invoice) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Modifier
                </a>
                <button onclick="window.print()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    Imprimer
                </button>
            </div>
        </div>

        <!-- Invoice Card -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <!-- Invoice Header -->
            <div class="border-b pb-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">FACTURE</h2>
                        <p class="text-gray-600 mb-1">Numéro: {{ $invoice->invoice_number }}</p>
                        <p class="text-gray-600 mb-1">Date d'émission: {{ $invoice->issue_date->format('d/m/Y') }}</p>
                        <p class="text-gray-600 mb-1">Date d'échéance: {{ $invoice->due_date->format('d/m/Y') }}</p>
                        <div class="mt-2">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-800' : ($invoice->status === 'sent' ? 'bg-blue-100 text-blue-800' : ($invoice->status === 'overdue' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ $invoice->status === 'paid' ? 'Payée' : ($invoice->status === 'sent' ? 'Envoyée' : ($invoice->status === 'overdue' ? 'En retard' : 'Annulée')) }}
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Adresse de facturation</h3>
                        @if($invoice->order)
                            <p class="text-gray-600">{{ $invoice->order->customer->first_name }} {{ $invoice->order->customer->last_name }}</p>
                            @if($invoice->order->customer->company_name)
                                <p class="text-gray-600 font-medium">{{ $invoice->order->customer->company_name }}</p>
                            @endif
                            @if($invoice->order->customer->address)
                                <p class="text-gray-600">{{ $invoice->order->customer->address }}</p>
                            @endif
                            @if($invoice->order->customer->postal_code && $invoice->order->customer->city)
                                <p class="text-gray-600">{{ $invoice->order->customer->postal_code }} {{ $invoice->order->customer->city }}</p>
                            @endif
                            @if($invoice->order->customer->country)
                                <p class="text-gray-600">{{ $invoice->order->customer->country }}</p>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            <!-- Order Information -->
            @if($invoice->order)
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Référence de commande</h3>
                    <p class="text-gray-600">Commande #{{ $invoice->order->id }} du {{ $invoice->order->created_at->format('d/m/Y') }}</p>
                </div>
            @endif

            <!-- Items Table -->
            <div class="mb-6">
                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 text-gray-700">Article</th>
                            <th class="text-center py-2 text-gray-700">Quantité</th>
                            <th class="text-right py-2 text-gray-700">Prix unitaire</th>
                            <th class="text-right py-2 text-gray-700">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($invoice->order)
                            @foreach($invoice->order->items as $item)
                                <tr class="border-b">
                                    <td class="py-3">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $item->product->name }}</p>
                                            @if($item->product->sku)
                                                <p class="text-sm text-gray-500">SKU: {{ $item->product->sku }}</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">{{ $item->quantity }}</td>
                                    <td class="py-3 text-right">{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</td>
                                    <td class="py-3 text-right font-medium">{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="border-t pt-4">
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Sous-total:</span>
                        <span>{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">TVA (20%):</span>
                        <span>{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold pt-2 border-t">
                        <span>Total:</span>
                        <span>{{ number_format(number_format($product->price, 0, ',', ' ')) }}  XOF</span>
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            @if($invoice->status === 'sent' || $invoice->status === 'overdue')
                <div class="border-t pt-6 mt-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Informations de paiement</h3>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-sm text-blue-800">
                            Veuillez effectuer le paiement avant le {{ $invoice->due_date->format('d/m/Y') }}.
                        </p>
                        <div class="mt-2 text-sm text-blue-700">
                            <p>IBAN: FR76 3000 4000 4000 4000 4000 123</p>
                            <p>BIC: BNPAFRPPXXX</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Notes -->
            @if($invoice->order && $invoice->order->notes)
                <div class="border-t pt-6 mt-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Notes</h3>
                    <p class="text-gray-600">{{ $invoice->order->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="mt-6 flex justify-between">
            <a href="{{ route('invoices.index') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition">
                Retour à la liste
            </a>
            @if($invoice->status === 'sent')
                <form method="POST" action="{{ route('invoices.mark-paid', $invoice) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                        Marquer comme payée
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
