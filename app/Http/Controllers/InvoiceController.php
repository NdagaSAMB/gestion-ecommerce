<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('customer', 'order')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $orders = Order::whereDoesntHave('invoice')
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $invoicesCount = \App\Models\Invoice::count();
        
        return view('invoices.create', compact('orders', 'invoicesCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id|unique:invoices,order_id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after:issue_date',
            'notes' => 'nullable|string'
        ]);

        $order = Order::findOrFail($validated['order_id']);
        
        $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad($order->id, 6, '0', STR_PAD_LEFT);
        
        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'subtotal' => $order->subtotal,
            'tax_amount' => $order->tax_amount,
            'total' => $order->total,
            'status' => 'sent',
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'] ?? null
        ]);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Facture créée avec succès.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('customer', 'order.items.product', 'payments');
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return redirect()->back()
                ->with('error', 'Impossible de modifier une facture déjà payée.');
        }

        return view('invoices.edit', compact('invoice'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return redirect()->back()
                ->with('error', 'Impossible de modifier une facture déjà payée.');
        }

        $validated = $request->validate([
            'status' => 'required|in:draft,sent,paid,overdue,cancelled',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after:issue_date',
            'notes' => 'nullable|string'
        ]);

        $invoice->update($validated);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Facture mise à jour avec succès.');
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer une facture déjà payée.');
        }

        $invoice->delete();
        return redirect()->route('invoices.index')
            ->with('success', 'Facture supprimée avec succès.');
    }

    public function addPayment(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $invoice->remaining_amount,
            'method' => 'required|in:cash,card,bank_transfer,paypal,stripe,other',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $payment = $invoice->payments()->create([
            'order_id' => $invoice->order_id,
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'status' => 'completed',
            'transaction_id' => $validated['transaction_id'],
            'notes' => $validated['notes']
        ]);

        // Mettre à jour le montant payé de la facture
        $invoice->update([
            'paid_amount' => $invoice->paid_amount + $validated['amount']
        ]);

        // Si la facture est entièrement payée, changer le statut
        if ($invoice->paid_amount >= $invoice->total) {
            $invoice->update([
                'status' => 'paid',
                'paid_date' => now()
            ]);
        }

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Paiement enregistré avec succès.');
    }

    public function download(Invoice $invoice)
    {
        // TODO: Implémenter la génération de PDF
        return response()->json(['message' => 'Fonctionnalité de téléchargement PDF à implémenter']);
    }
}
