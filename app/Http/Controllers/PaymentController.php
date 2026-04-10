<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['nullable', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        if ((float) $validated['amount'] > (float) $invoice->remaining_amount) {
            return back()
                ->withInput()
                ->withErrors([
                    'amount' => 'Payment amount cannot be greater than the remaining invoice amount.',
                ]);
        }

        $invoice->payments()->create($validated);
        $invoice->refreshStatus();

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Payment added successfully.');
    }
}