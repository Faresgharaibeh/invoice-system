@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Client Details</h2>
            <small class="text-muted">
                {{ $client->name }}
            </small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('clients.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Total Invoices</h6>
                <h3 class="mb-0">{{ $totalInvoicesCount }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Invoices Amount</h6>
                <h3 class="mb-0">{{ number_format($totalInvoicesAmount, 2) }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Paid Amount</h6>
                <h3 class="mb-0">{{ number_format($totalPaidAmount, 2) }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Remaining Amount</h6>
                <h3 class="mb-0">{{ number_format($totalRemainingAmount, 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="card shadow-sm p-4 mb-4">
        <h4 class="mb-3">Client Information</h4>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Name:</strong></div>
            <div class="col-md-9">
                <span class="badge bg-primary">{{ $client->name }}</span>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Email:</strong></div>
            <div class="col-md-9">{{ $client->email ?? '-' }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Phone:</strong></div>
            <div class="col-md-9">{{ $client->phone ?? '-' }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Company Name:</strong></div>
            <div class="col-md-9">{{ $client->company_name ?? '-' }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><strong>Address:</strong></div>
            <div class="col-md-9">{{ $client->address ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="col-md-3"><strong>Notes:</strong></div>
            <div class="col-md-9">{{ $client->notes ?? '-' }}</div>
        </div>
    </div>

    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Client Invoices</h4>

            {{-- 🔥 أهم تعديل --}}
            <a href="{{ route('invoices.create', ['client_id' => $client->id]) }}" class="btn btn-primary btn-sm">
                + Create Invoice
            </a>
        </div>

        @if($client->invoices->count())
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Invoice Number</th>
                            <th>Issue Date</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Remaining</th>
                            <th>Status</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($client->invoices->sortByDesc('id') as $invoice)
                            <tr>
                                <td>{{ $invoice->id }}</td>

                                <td>
                                    <a href="{{ route('invoices.show', $invoice) }}" class="text-decoration-none">
                                        {{ $invoice->invoice_number }}
                                    </a>
                                </td>

                                <td>{{ $invoice->issue_date->format('Y-m-d') }}</td>
                                <td>{{ number_format($invoice->total, 2) }}</td>
                                <td>{{ number_format($invoice->paid_amount, 2) }}</td>
                                <td>{{ number_format($invoice->remaining_amount, 2) }}</td>

                                <td>
                                    @if($invoice->status === 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($invoice->status === 'partial')
                                        <span class="badge bg-warning text-dark">Partial</span>
                                    @elseif($invoice->status === 'overdue')
                                        <span class="badge bg-danger">Overdue</span>
                                    @else
                                        <span class="badge bg-secondary">Unpaid</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-warning">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{--  UX --}}
            <div class="alert alert-light border text-center mb-0">
                No invoices found for this client.
                <br><br>
                <a href="{{ route('invoices.create', ['client_id' => $client->id]) }}" class="btn btn-primary btn-sm">
                    Create First Invoice
                </a>
            </div>
        @endif
    </div>
@endsection