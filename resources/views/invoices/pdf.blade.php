<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $invoice->invoice_number }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 30px;
        }

        .header {
            margin-bottom: 30px;
        }

        .title {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .muted {
            color: #666;
        }

        .section {
            margin-bottom: 24px;
        }

        .row {
            width: 100%;
            margin-bottom: 6px;
        }

        .label {
            font-weight: bold;
            width: 180px;
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #dcdcdc;
            padding: 10px;
            vertical-align: middle;
        }

        table th {
            background: #f3f3f3;
            text-align: left;
        }

        .summary {
            margin-top: 20px;
            width: 100%;
        }

        .summary td {
            border: none;
            padding: 6px 0;
        }

        .summary .key {
            width: 180px;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            background: #e9ecef;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="title">Invoice</div>
            <div class="muted">Invoice Number: {{ $invoice->invoice_number }}</div>
        </div>

        <div class="section">
            <div class="row">
                <span class="label">Client:</span>
                {{ $invoice->client->name }}
            </div>
            <div class="row">
                <span class="label">Email:</span>
                {{ $invoice->client->email ?? '-' }}
            </div>
            <div class="row">
                <span class="label">Phone:</span>
                {{ $invoice->client->phone ?? '-' }}
            </div>
            <div class="row">
                <span class="label">Issue Date:</span>
                {{ $invoice->issue_date->format('Y-m-d') }}
            </div>
            <div class="row">
                <span class="label">Due Date:</span>
                {{ $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '-' }}
            </div>
            <div class="row">
                <span class="label">Status:</span>
                <span class="badge">{{ ucfirst($invoice->status) }}</span>
            </div>
        </div>

        <div class="section">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Description</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                        <tr>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->description ?? '-' }}</td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-right">{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <table class="summary">
            <tr>
                <td class="key">Subtotal:</td>
                <td>{{ number_format($invoice->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td class="key">Tax:</td>
                <td>{{ number_format($invoice->tax, 2) }}</td>
            </tr>
            <tr>
                <td class="key">Discount:</td>
                <td>{{ number_format($invoice->discount, 2) }}</td>
            </tr>
            <tr>
                <td class="key">Total:</td>
                <td>{{ number_format($invoice->total, 2) }}</td>
            </tr>
            <tr>
                <td class="key">Paid Amount:</td>
                <td>{{ number_format($invoice->paid_amount, 2) }}</td>
            </tr>
            <tr>
                <td class="key">Remaining Amount:</td>
                <td>{{ number_format($invoice->remaining_amount, 2) }}</td>
            </tr>
        </table>

        <div class="section" style="margin-top: 24px;">
            <div class="row">
                <span class="label">Notes:</span>
                {{ $invoice->notes ?? '-' }}
            </div>
        </div>

        <div class="footer">
            Generated from Invoice System.
        </div>
    </div>
</body>
</html>