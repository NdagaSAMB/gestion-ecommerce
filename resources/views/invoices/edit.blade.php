@extends('layouts.app')

@section('title', 'Modifier une Facture')
@section('header', 'Modifier une Facture')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Modifier: Facture #{{ $invoice->id }}</h1>
            <a href="{{ route('invoices.show', $invoice) }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                Retour
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <form method="POST" action="{{ route('invoices.update', $invoice) }}">
                @csrf
                @method('PUT')

                <!-- Invoice Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-1">Numéro de facture</label>
                        <input type="text" id="invoice_number" name="invoice_number" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ old('invoice_number', $invoice->invoice_number) }}">
                        @error('invoice_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select id="status" name="status" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="sent" {{ old('status', $invoice->status) == 'sent' ? 'selected' : '' }}>Envoyée</option>
                            <option value="paid" {{ old('status', $invoice->status) == 'paid' ? 'selected' : '' }}>Payée</option>
                            <option value="overdue" {{ old('status', $invoice->status) == 'overdue' ? 'selected' : '' }}>En retard</option>
                            <option value="cancelled" {{ old('status', $invoice->status) == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="issue_date" class="block text-sm font-medium text-gray-700 mb-1">Date d'émission</label>
                        <input type="date" id="issue_date" name="issue_date" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ old('issue_date', $invoice->issue_date->format('Y-m-d')) }}">
                        @error('issue_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance</label>
                        <input type="date" id="due_date" name="due_date" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}">
                        @error('due_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Order Information (Read-only) -->
                @if($invoice->order)
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <h3 class="font-semibold text-gray-900 mb-2">Commande associée</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Commande #{{ $invoice->order->id }}</p>
                                <p class="text-sm text-gray-600">Date: {{ $invoice->order->created_at->format('d/m/Y') }}</p>
                                <p class="text-sm text-gray-600">Client: {{ $invoice->order->customer->first_name }} {{ $invoice->order->customer->last_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Articles: {{ $invoice->order->items->count() }}</p>
                                <p class="text-sm text-gray-600">Total: {{ number_format($invoice->order->total, 2, ',', ' ') }} €</p>
                                <p class="text-sm text-gray-600">Statut: {{ $invoice->order->status }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Financial Information (Read-only) -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Informations financières</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sous-total</label>
                            <div class="text-lg font-medium">{{ number_format($invoice->subtotal, 2, ',', ' ') }} €</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">TVA (20%)</label>
                            <div class="text-lg font-medium">{{ number_format($invoice->tax_amount, 2, ',', ' ') }} €</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Total</label>
                            <div class="text-lg font-bold text-blue-600">{{ number_format($invoice->total, 2, ',', ' ') }} €</div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-between">
                    <a href="{{ route('invoices.show', $invoice) }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition">
                        Annuler
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        Mettre à jour la facture
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
