@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Edit Invoice</h2>

            <div class="alert alert-warning mt-2 mb-0 py-2 px-3">
                Editing invoice for:
                <strong>{{ $invoice->client->name }}</strong>
            </div>
        </div>

        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card shadow-sm p-4">
        <form action="{{ route('invoices.update', $invoice) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Client <span class="text-danger">*</span></label>
                    <select name="client_id" class="form-control" required>
                        <option value="">Select Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Issue Date <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        name="issue_date"
                        class="form-control"
                        value="{{ old('issue_date', $invoice->issue_date->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Due Date</label>
                    <input
                        type="date"
                        name="due_date"
                        class="form-control"
                        value="{{ old('due_date', $invoice->due_date ? $invoice->due_date->format('Y-m-d') : '') }}"
                    >
                </div>

                <div class="col-md-12 mb-4">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $invoice->notes) }}</textarea>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Invoice Items</h4>
                <button type="button" class="btn btn-primary btn-sm" id="add-item-btn">+ Add Item</button>
            </div>

            <div id="items-wrapper">
                @php
                    $oldItems = old('items', $invoice->items->map(function ($item) {
                        return [
                            'item_name' => $item->item_name,
                            'description' => $item->description,
                            'quantity' => $item->quantity,
                            'unit_price' => $item->unit_price,
                        ];
                    })->toArray());
                @endphp

                @foreach($oldItems as $index => $item)
                    <div class="row item-row border rounded p-3 mb-3">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Item Name</label>
                            <input
                                type="text"
                                name="items[{{ $index }}][item_name]"
                                class="form-control"
                                value="{{ $item['item_name'] }}"
                                required
                            >
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Description</label>
                            <input
                                type="text"
                                name="items[{{ $index }}][description]"
                                class="form-control"
                                value="{{ $item['description'] }}"
                            >
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Quantity</label>
                            <input
                                type="number"
                                name="items[{{ $index }}][quantity]"
                                class="form-control item-quantity"
                                min="1"
                                value="{{ $item['quantity'] }}"
                                required
                            >
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Unit Price</label>
                            <input
                                type="number"
                                step="0.01"
                                name="items[{{ $index }}][unit_price]"
                                class="form-control item-unit-price"
                                min="0"
                                value="{{ $item['unit_price'] }}"
                                required
                            >
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Line Total</label>
                            <input type="text" class="form-control item-total" value="0.00" readonly>
                        </div>

                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-danger btn-sm remove-item-btn">Remove</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <hr class="my-4">

            <div class="row justify-content-end">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Subtotal</label>
                        <input type="text" id="subtotal-display" class="form-control" value="0.00" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tax</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="tax"
                            id="tax-input"
                            class="form-control"
                            value="{{ old('tax', $invoice->tax) }}"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Discount</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="discount"
                            id="discount-input"
                            class="form-control"
                            value="{{ old('discount', $invoice->discount) }}"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total</label>
                        <input type="text" id="final-total-display" class="form-control" value="0.00" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Already Paid</label>
                        <input
                            type="text"
                            class="form-control"
                            value="{{ number_format($invoice->paid_amount, 2) }}"
                            readonly
                        >
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Update Invoice</button>
        </form>
    </div>

    <script>
        let itemIndex = {{ count($oldItems) }};

        function recalculateTotals() {
            let subtotal = 0;

            document.querySelectorAll('.item-row').forEach(function(row) {
                const quantity = parseFloat(row.querySelector('.item-quantity')?.value) || 0;
                const unitPrice = parseFloat(row.querySelector('.item-unit-price')?.value) || 0;
                const lineTotal = quantity * unitPrice;

                const totalField = row.querySelector('.item-total');
                if (totalField) {
                    totalField.value = lineTotal.toFixed(2);
                }

                subtotal += lineTotal;
            });

            const tax = parseFloat(document.getElementById('tax-input')?.value) || 0;
            const discount = parseFloat(document.getElementById('discount-input')?.value) || 0;

            let finalTotal = subtotal + tax - discount;

            if (finalTotal < 0) {
                finalTotal = 0;
            }

            document.getElementById('subtotal-display').value = subtotal.toFixed(2);
            document.getElementById('final-total-display').value = finalTotal.toFixed(2);
        }

        document.getElementById('add-item-btn').addEventListener('click', function() {
            const wrapper = document.getElementById('items-wrapper');

            const row = document.createElement('div');
            row.className = 'row item-row border rounded p-3 mb-3';

            row.innerHTML = `
                <div class="col-md-3 mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" name="items[${itemIndex}][item_name]" class="form-control" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="items[${itemIndex}][description]" class="form-control">
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="items[${itemIndex}][quantity]" class="form-control item-quantity" min="1" value="1" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label">Unit Price</label>
                    <input type="number" step="0.01" name="items[${itemIndex}][unit_price]" class="form-control item-unit-price" min="0" value="0" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label">Line Total</label>
                    <input type="text" class="form-control item-total" value="0.00" readonly>
                </div>

                <div class="col-md-12 text-end">
                    <button type="button" class="btn btn-danger btn-sm remove-item-btn">Remove</button>
                </div>
            `;

            wrapper.appendChild(row);
            itemIndex++;
            recalculateTotals();
        });

        document.addEventListener('input', function(e) {
            if (
                e.target.classList.contains('item-quantity') ||
                e.target.classList.contains('item-unit-price') ||
                e.target.id === 'tax-input' ||
                e.target.id === 'discount-input'
            ) {
                recalculateTotals();
            }
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item-btn')) {
                const rows = document.querySelectorAll('.item-row');

                if (rows.length > 1) {
                    e.target.closest('.item-row').remove();
                    recalculateTotals();
                }
            }
        });

        recalculateTotals();
    </script>
@endsection