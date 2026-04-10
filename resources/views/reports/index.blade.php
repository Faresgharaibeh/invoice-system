@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Reports</h2>
    </div>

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
                <h6 class="text-muted mb-2">Collection Rate</h6>
                <h3 class="mb-0">
                    {{ $totalSales > 0 ? number_format(($totalCollected / $totalSales) * 100, 2) : '0.00' }}%
                </h3>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Monthly Sales Chart</h4>
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Monthly Collections Chart</h4>
                <canvas id="collectionsChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="card shadow-sm p-4 mb-4">
        <h4 class="mb-3">Monthly Sales Summary</h4>

        @if($monthlySales->count())
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Year</th>
                            <th>Month</th>
                            <th>Total Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthlySales as $row)
                            <tr>
                                <td>{{ $row->year }}</td>
                                <td>{{ $row->month }}</td>
                                <td>{{ number_format($row->total_sales, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mb-0">No sales data available.</p>
        @endif
    </div>

    <div class="card shadow-sm p-4 mb-4">
        <h4 class="mb-3">Monthly Collections Summary</h4>

        @if($monthlyCollections->count())
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Year</th>
                            <th>Month</th>
                            <th>Total Collected</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthlyCollections as $row)
                            <tr>
                                <td>{{ $row->year }}</td>
                                <td>{{ $row->month }}</td>
                                <td>{{ number_format($row->total_collected, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mb-0">No collection data available.</p>
        @endif
    </div>

    <div class="card shadow-sm p-4">
        <h4 class="mb-3">Latest Overdue Invoices</h4>

        @if($latestOverdueInvoices->count())
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Invoice Number</th>
                            <th>Client</th>
                            <th>Due Date</th>
                            <th>Total</th>
                            <th>Remaining</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestOverdueInvoices as $invoice)
                            <tr>
                                <td>{{ $invoice->id }}</td>
                                <td>{{ $invoice->invoice_number }}</td>
                                <td>{{ $invoice->client->name }}</td>
                                <td>{{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '-' }}</td>
                                <td>{{ number_format($invoice->total, 2) }}</td>
                                <td>{{ number_format($invoice->remaining_amount, 2) }}</td>
                                <td>
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mb-0">No overdue invoices found.</p>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const salesLabels = @json($salesLabels);
        const salesData = @json($salesData);

        const collectionLabels = @json($collectionLabels);
        const collectionData = @json($collectionData);

        const salesCtx = document.getElementById('salesChart');
        if (salesCtx) {
            new Chart(salesCtx, {
                type: 'bar',
                data: {
                    labels: salesLabels,
                    datasets: [{
                        label: 'Monthly Sales',
                        data: salesData,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        const collectionsCtx = document.getElementById('collectionsChart');
        if (collectionsCtx) {
            new Chart(collectionsCtx, {
                type: 'line',
                data: {
                    labels: collectionLabels,
                    datasets: [{
                        label: 'Monthly Collections',
                        data: collectionData,
                        fill: false,
                        tension: 0.3,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    </script>
@endsection