@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Invoice Details</h2>
            <small class="text-muted">
                Client:
                <a href="{{ route('clients.show', $invoice->client) }}" class="text-decoration-none">
                    {{ $invoice->client->name }}
                </a>
            </small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('invoices.create', ['client_id' => $invoice->client->id]) }}" class="btn btn-primary">
                Create New Invoice
            </a>
            <a href="{{ route('invoices.downloadPdf', $invoice) }}" class="btn btn-danger">Download PDF</a>
            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card shadow-sm p-4 mb-4">
        <div class="row mb-3">
            <div class="col-md-3"><strong>Invoice Number:</strong></div>
            <div class="col-md-9">{{ $invoice->invoice_number }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Client:</strong></div>
            <div class="col-md-9">
                <a href="{{ route('clients.show', $invoice->client) }}" class="text-decoration-none">
                    {{ $invoice->client->name }}
                </a>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Issue Date:</strong></div>
            <div class="col-md-9">{{ $invoice->issue_date->format('Y-m-d') }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Due Date:</strong></div>
            <div class="col-md-9">{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '-' }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Status:</strong></div>
            <div class="col-md-9">
                @if($invoice->status === 'paid')
                    <span class="badge bg-success">Paid</span>
                @elseif($invoice->status === 'partial')
                    <span class="badge bg-warning text-dark">Partial</span>
                @elseif($invoice->status === 'overdue')
                    <span class="badge bg-danger">Overdue</span>
                @else
                    <span class="badge bg-secondary">Unpaid</span>
                @endif
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Notes:</strong></div>
            <div class="col-md-9">{{ $invoice->notes ?? '-' }}</div>
        </div>
    </div>

    <div class="card shadow-sm p-4 mb-4">
        <h4 class="mb-3">Items</h4>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Item Name</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                        <tr>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->description ?? '-' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm p-4 mb-4">
        <h4 class="mb-3">Summary</h4>

        <div class="row mb-2">
            <div class="col-md-3"><strong>Subtotal:</strong></div>
            <div class="col-md-9">{{ number_format($invoice->subtotal, 2) }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3"><strong>Tax:</strong></div>
            <div class="col-md-9">{{ number_format($invoice->tax, 2) }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3"><strong>Discount:</strong></div>
            <div class="col-md-9">{{ number_format($invoice->discount, 2) }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3"><strong>Total:</strong></div>
            <div class="col-md-9">{{ number_format($invoice->total, 2) }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-3"><strong>Paid Amount:</strong></div>
            <div class="col-md-9">{{ number_format($invoice->paid_amount, 2) }}</div>
        </div>

        <div class="row">
            <div class="col-md-3"><strong>Remaining Amount:</strong></div>
            <div class="col-md-9">{{ number_format($invoice->remaining_amount, 2) }}</div>
        </div>
    </div>

    <div class="card shadow-sm p-4 mb-4">
        <h4 class="mb-3">Add Payment</h4>

        @if($invoice->remaining_amount > 0)
            <form action="{{ route('payments.store', $invoice) }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            max="{{ $invoice->remaining_amount }}"
                            name="amount"
                            class="form-control"
                            value="{{ old('amount') }}"
                            required
                        >
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                        <input
                            type="date"
                            name="payment_date"
                            class="form-control"
                            value="{{ old('payment_date', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Payment Method</label>
                        <input
                            type="text"
                            name="payment_method"
                            class="form-control"
                            value="{{ old('payment_method') }}"
                            placeholder="Cash / Bank / Card"
                        >
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Reference</label>
                        <input
                            type="text"
                            name="reference"
                            class="form-control"
                            value="{{ old('reference') }}"
                            placeholder="Transaction ID"
                        >
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Add Payment</button>
            </form>
        @else
            <div class="alert alert-success mb-0">
                This invoice has been fully paid.
            </div>
        @endif
    </div>

    <div class="card shadow-sm p-4">
        <h4 class="mb-3">Payments History</h4>

        @if($invoice->payments->count())
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Amount</th>
                            <th>Payment Date</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>{{ number_format($payment->amount, 2) }}</td>
                                <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                                <td>{{ $payment->payment_method ?? '-' }}</td>
                                <td>{{ $payment->reference ?? '-' }}</td>
                                <td>{{ $payment->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mb-0">No payments added yet.</p>
        @endif
    </div>
@endsection