<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Order;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function processOrderPayment(Order $order, array $data)
    {
        DB::beginTransaction();
        try {
            if ($data['amount'] > $order->total - $order->payments()->sum('amount')) {
                throw new \Exception("Le montant du paiement dépasse le montant dû");
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'payment_date' => $data['payment_date'] ?? now(),
                'status' => $data['status'] ?? 'completed',
                'transaction_id' => $data['transaction_id'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->updateOrderPaymentStatus($order);

            DB::commit();
            return $payment;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function processInvoicePayment(Invoice $invoice, array $data)
    {
        DB::beginTransaction();
        try {
            if ($data['amount'] > $invoice->total - $invoice->payments()->sum('amount')) {
                throw new \Exception("Le montant du paiement dépasse le montant dû");
            }

            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'payment_date' => $data['payment_date'] ?? now(),
                'status' => $data['status'] ?? 'completed',
                'transaction_id' => $data['transaction_id'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->updateInvoicePaymentStatus($invoice);

            DB::commit();
            return $payment;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function refundPayment(Payment $payment, $amount = null, $reason = null)
    {
        DB::beginTransaction();
        try {
            $refundAmount = $amount ?? $payment->amount;

            if ($refundAmount > $payment->amount) {
                throw new \Exception("Le montant du remboursement ne peut pas dépasser le montant du paiement");
            }

            $refund = Payment::create([
                'order_id' => $payment->order_id,
                'invoice_id' => $payment->invoice_id,
                'amount' => -$refundAmount,
                'payment_method' => $payment->payment_method,
                'payment_date' => now(),
                'status' => 'refunded',
                'transaction_id' => $payment->transaction_id . '_REFUND',
                'notes' => $reason ?? 'Remboursement',
                'parent_payment_id' => $payment->id,
            ]);

            $payment->update(['status' => 'partially_refunded']);

            if ($payment->order_id) {
                $this->updateOrderPaymentStatus($payment->order);
            }

            if ($payment->invoice_id) {
                $this->updateInvoicePaymentStatus($payment->invoice);
            }

            DB::commit();
            return $refund;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getPaymentStats($period = 'month')
    {
        $query = Payment::where('status', 'completed');

        switch ($period) {
            case 'day':
                $query->whereDate('payment_date', today());
                break;
            case 'week':
                $query->whereBetween('payment_date', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('payment_date', now()->month)
                      ->whereYear('payment_date', now()->year);
                break;
            case 'year':
                $query->whereYear('payment_date', now()->year);
                break;
        }

        return [
            'total_payments' => $query->count(),
            'total_amount' => $query->sum('amount'),
            'average_payment' => $query->avg('amount'),
            'by_method' => $query->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
                ->groupBy('payment_method')
                ->get(),
        ];
    }

    public function getOutstandingInvoices()
    {
        return Invoice::with(['customer', 'order'])
            ->where('status', '!=', 'paid')
            ->where('due_date', '<', now())
            ->orderBy('due_date')
            ->get();
    }

    public function getCustomerPaymentHistory($customerId, $limit = 20)
    {
        return Payment::whereHas('order', function($query) use ($customerId) {
                $query->where('customer_id', $customerId);
            })
            ->orWhereHas('invoice', function($query) use ($customerId) {
                $query->where('customer_id', $customerId);
            })
            ->with(['order.customer', 'invoice.customer'])
            ->orderBy('payment_date', 'desc')
            ->paginate($limit);
    }

    public function exportPayments($format = 'csv', $filters = [])
    {
        $query = Payment::with(['order.customer', 'invoice.customer']);

        if (isset($filters['date_from'])) {
            $query->whereDate('payment_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('payment_date', '<=', $filters['date_to']);
        }

        if (isset($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        $payments = $query->orderBy('payment_date', 'desc')->get();

        if ($format === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="payments.csv"',
            ];

            $callback = function() use ($payments) {
                $file = fopen('php://output', 'w');
                
                fputcsv($file, [
                    'ID', 'Date', 'Montant', 'Méthode', 'Statut', 
                    'ID Commande', 'ID Facture', 'Client', 'Transaction ID'
                ]);

                foreach ($payments as $payment) {
                    $customer = $payment->order?->customer ?? $payment->invoice?->customer;
                    
                    fputcsv($file, [
                        $payment->id,
                        $payment->payment_date->format('Y-m-d H:i:s'),
                        $payment->amount,
                        $payment->payment_method,
                        $payment->status,
                        $payment->order_id,
                        $payment->invoice_id,
                        $customer?->full_name ?? 'N/A',
                        $payment->transaction_id
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        throw new \Exception("Format non supporté");
    }

    private function updateOrderPaymentStatus(Order $order)
    {
        $totalPaid = $order->payments()->where('status', 'completed')->sum('amount');
        $totalRefunded = $order->payments()->where('status', 'refunded')->sum('amount');
        $netPaid = $totalPaid + $totalRefunded;

        if ($netPaid >= $order->total) {
            $order->update(['status' => 'paid']);
        } elseif ($netPaid > 0) {
            $order->update(['status' => 'partially_paid']);
        }
    }

    private function updateInvoicePaymentStatus(Invoice $invoice)
    {
        $totalPaid = $invoice->payments()->where('status', 'completed')->sum('amount');
        $totalRefunded = $invoice->payments()->where('status', 'refunded')->sum('amount');
        $netPaid = $totalPaid + $totalRefunded;

        if ($netPaid >= $invoice->total) {
            $invoice->update(['status' => 'paid']);
        } elseif ($netPaid > 0) {
            $invoice->update(['status' => 'partially_paid']);
        }
    }

    public function getPaymentMethods()
    {
        return [
            'cash' => 'Espèces',
            'card' => 'Carte bancaire',
            'bank_transfer' => 'Virement bancaire',
            'check' => 'Chèque',
            'paypal' => 'PayPal',
            'stripe' => 'Stripe',
            'other' => 'Autre',
        ];
    }

    public function validatePaymentMethod($method)
    {
        $methods = $this->getPaymentMethods();
        return isset($methods[$method]);
    }
}
