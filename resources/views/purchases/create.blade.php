@extends('layouts.auth')

@section('content')
<div class="p-6 bg-white min-h-screen">
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">

        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-700">
            <h2 class="text-lg font-bold text-white tracking-tight">Add Purchase Order</h2>
            <a href="{{ route('purchases.index') }}"
                class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-slate-600 hover:bg-slate-700 rounded-lg transition">
                ← Back
            </a>
        </div>

        <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
            @csrf

            <div class="p-6 space-y-6">
                {{-- Supplier Info --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1">Supplier Name</label>
                        <input type="text" name="supplier_name"
                            class="w-full px-3 py-2 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                            placeholder="Enter supplier name">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1">Supplier Phone</label>
                        <input type="text" name="supplier_phone"
                            class="w-full px-3 py-2 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                            placeholder="Enter phone number">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1">Purchase Date</label>
                        <input type="date" name="purchase_date"
                            class="w-full px-3 py-2 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                            value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                {{-- Products Table --}}
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-semibold text-yellow-500">Products</h3>
                        <button type="button" onclick="addProductRow()"
                            class="px-3 py-1 text-sm font-semibold text-slate-900 bg-yellow-500 hover:bg-yellow-600 rounded-lg transition">
                            + Add Product
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-300">
                            <thead class="bg-slate-900 text-[11px] uppercase text-yellow-500">
                                <tr>
                                    <th class="px-3 py-2 text-left" style="width: 40%;">Product Name</th>
                                    <th class="px-3 py-2 text-center" style="width: 15%;">Quantity</th>
                                    <th class="px-3 py-2 text-center" style="width: 15%;">Price</th>
                                    <th class="px-3 py-2 text-right" style="width: 20%;">Subtotal</th>
                                    <th class="px-3 py-2 text-center" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="productRows">
                                <tr class="product-row">
                                    <td class="px-3 py-2">
                                        <input type="text" 
                                               name="products[0][product_name]" 
                                               class="product-name w-full px-2 py-1 bg-slate-700 border border-slate-600 rounded text-white text-sm"
                                               placeholder="Enter product name..." required>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <input type="number" 
                                               name="products[0][quantity]" 
                                               class="product-qty w-20 px-2 py-1 bg-slate-700 border border-slate-600 rounded text-white text-center"
                                               value="1" min="1" required>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <input type="number" 
                                               name="products[0][price]" 
                                               class="product-price w-28 px-2 py-1 bg-slate-700 border border-slate-600 rounded text-white text-right"
                                               value="0" step="0.01" min="0" required>
                                    </td>
                                    <td class="px-3 py-2 text-right font-semibold text-yellow-500 product-subtotal">
                                        Rs 0.00
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <button type="button" onclick="removeProductRow(this)"
                                            class="text-red-400 hover:text-red-300 text-lg font-bold">×</button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="px-3 py-3 text-right font-bold text-white">Total Amount</td>
                                    <td class="px-3 py-3 text-right font-bold text-yellow-500 text-lg" id="grandTotal">
                                        Rs 0.00
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Payment Details --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1">Discount</label>
                        <input type="number" name="discount" id="discount"
                            class="w-full px-3 py-2 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-yellow-500"
                            value="0" step="0.01" min="0" oninput="calculateFinalTotal()">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1">Paid Amount</label>
                        <input type="number" name="paid_amount" id="paidAmount"
                            class="w-full px-3 py-2 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-yellow-500"
                            value="0" step="0.01" min="0" oninput="calculateFinalTotal()">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-1">Status</label>
                        <select name="status"
                            class="w-full px-3 py-2 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-yellow-500">
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                {{-- Due Amount Display --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-slate-700/50 rounded-lg p-3 text-center">
                        <div class="text-xs text-slate-400 uppercase">Total Amount</div>
                        <div class="text-lg font-bold text-yellow-500" id="displayTotal">Rs 0.00</div>
                    </div>
                    <div class="bg-slate-700/50 rounded-lg p-3 text-center">
                        <div class="text-xs text-slate-400 uppercase">Discount</div>
                        <div class="text-lg font-bold text-white" id="displayDiscount">Rs 0.00</div>
                    </div>
                    <div class="bg-slate-700/50 rounded-lg p-3 text-center">
                        <div class="text-xs text-slate-400 uppercase">Due Amount</div>
                        <div class="text-lg font-bold text-red-400" id="displayDue">Rs 0.00</div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-1">Notes</label>
                    <textarea name="notes" rows="2"
                        class="w-full px-3 py-2 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-yellow-500"
                        placeholder="Additional notes..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="px-6 py-2 bg-yellow-500 hover:bg-yellow-600 text-slate-900 font-bold rounded-lg transition shadow-md">
                        💾 Save Purchase
                    </button>
                    <a href="{{ route('purchases.index') }}"
                        class="px-6 py-2 bg-slate-600 hover:bg-slate-700 text-white font-bold rounded-lg transition">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let rowCount = 1;

    function addProductRow() {
        const tbody = document.getElementById('productRows');
        const row = document.createElement('tr');
        row.className = 'product-row';
        row.innerHTML = `
            <td class="px-3 py-2">
                <input type="text" 
                       name="products[${rowCount}][product_name]" 
                       class="product-name w-full px-2 py-1 bg-slate-700 border border-slate-600 rounded text-white text-sm"
                       placeholder="Enter product name..." required>
            </td>
            <td class="px-3 py-2 text-center">
                <input type="number" 
                       name="products[${rowCount}][quantity]" 
                       class="product-qty w-20 px-2 py-1 bg-slate-700 border border-slate-600 rounded text-white text-center"
                       value="1" min="1" required>
            </td>
            <td class="px-3 py-2 text-center">
                <input type="number" 
                       name="products[${rowCount}][price]" 
                       class="product-price w-28 px-2 py-1 bg-slate-700 border border-slate-600 rounded text-white text-right"
                       value="0" step="0.01" min="0" required>
            </td>
            <td class="px-3 py-2 text-right font-semibold text-yellow-500 product-subtotal">Rs 0.00</td>
            <td class="px-3 py-2 text-center">
                <button type="button" onclick="removeProductRow(this)" class="text-red-400 hover:text-red-300 text-lg font-bold">×</button>
            </td>
        `;
        tbody.appendChild(row);
        rowCount++;
        attachRowEvents(row);
    }

    function removeProductRow(btn) {
        const row = btn.closest('tr');
        if (document.querySelectorAll('.product-row').length > 1) {
            row.remove();
            calculateTotal();
            calculateFinalTotal();
        }
    }

    function attachRowEvents(row) {
        const name = row.querySelector('.product-name');
        const qty = row.querySelector('.product-qty');
        const price = row.querySelector('.product-price');

        qty.addEventListener('input', function() { calculateRow(row); });
        price.addEventListener('input', function() { calculateRow(row); });
        name.addEventListener('input', function() { /* Optional: auto-suggest */ });
    }

    function calculateRow(row) {
        const qty = parseFloat(row.querySelector('.product-qty').value) || 0;
        const price = parseFloat(row.querySelector('.product-price').value) || 0;
        const subtotal = qty * price;
        row.querySelector('.product-subtotal').textContent = 'Rs ' + subtotal.toFixed(2);
        calculateTotal();
        calculateFinalTotal();
    }

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.product-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.product-qty').value) || 0;
            const price = parseFloat(row.querySelector('.product-price').value) || 0;
            total += qty * price;
        });
        document.getElementById('grandTotal').textContent = 'Rs ' + total.toFixed(2);
        document.getElementById('displayTotal').textContent = 'Rs ' + total.toFixed(2);
        return total;
    }

    function calculateFinalTotal() {
        const total = calculateTotal();
        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
        const due = (total - discount) - paid;
        
        document.getElementById('displayDiscount').textContent = 'Rs ' + discount.toFixed(2);
        document.getElementById('displayDue').textContent = 'Rs ' + (due > 0 ? due.toFixed(2) : '0.00');
    }

    // Attach events to initial row
    document.addEventListener('DOMContentLoaded', function() {
        const initialRows = document.querySelectorAll('.product-row');
        initialRows.forEach(row => attachRowEvents(row));
        calculateFinalTotal();
    });
</script>
@endsection