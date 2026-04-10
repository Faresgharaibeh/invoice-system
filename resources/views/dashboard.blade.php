@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Dashboard</h2>
    </div>

    @if($overdueInvoices > 0)
        <div class="alert alert-warning">
            <strong>Warning:</strong>
            There are {{ $overdueInvoices }} overdue invoice{{ $overdueInvoices > 1 ? 's' : '' }} that need attention.
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Total Clients</h6>
                <h3 class="mb-0">{{ $totalClients }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Total Invoices</h6>
                <h3 class="mb-0">{{ $totalInvoices }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Paid Invoices</h6>
                <h3 class="mb-0">{{ $paidInvoices }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Overdue Invoices</h6>
                <h3 class="mb-0">{{ $overdueInvoices }}</h3>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Total Sales</h6>
                <h3 class="mb-0">{{ number_format($totalSales, 2) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Total Collected</h6>
                <h3 class="mb-0">{{ number_format($totalCollected, 2) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Total Remaining</h6>
                <h3 class="mb-0">{{ number_format($totalRemaining, 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Unpaid Invoices</h6>
                <h3 class="mb-0">{{ $unpaidInvoices }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Partial Invoices</h6>
                <h3 class="mb-0">{{ $partialInvoices }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted mb-2">Invoice Performance</h6>
                <p class="mb-0">
                    Paid: {{ $paidInvoices }} /
                    Partial: {{ $partialInvoices }} /
                    Overdue: {{ $overdueInvoices }}
                </p>
            </div>
        </div>
    </div>

    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Latest Invoices</h4>
            <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-primary">View All</a>
        </div>

        @if($latestInvoices->count())
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Invoice Number</th>
                            <th>Client</th>
                            <th>Issue Date</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestInvoices as $invoice)
                            <tr>
                                <td>{{ $invoice->id }}</td>
                                <td>{{ $invoice->invoice_number }}</td>
                                <td>{{ $invoice->client->name }}</td>
                                <td>{{ $invoice->issue_date->format('Y-m-d') }}</td>
                                <td>{{ number_format($invoice->total, 2) }}</td>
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
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mb-0">No invoices found yet.</p>
        @endif
    </div>
@endsection