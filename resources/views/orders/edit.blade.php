
@extends('layouts.auth')

@section('content')
<div class="flex justify-center py-6 bg-white-900 min-h-screen">
    <form action="{{ route('orders.update', $order->id) }}" method="POST"
        class="w-full max-w-5xl bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-6 overflow-y-auto"
        style="max-height: 85vh;">
        @csrf
        @method('PUT')

        {{-- Header --}}
        <div class="flex justify-between items-center border-b border-slate-700 pb-4 mb-6">
            <a href="{{ route('orders.index') }}"
                class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-arrow-left mr-1"></i> Show Orders List
            </a>
            <button type="submit"
                class="px-5 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition flex items-center gap-2 shadow-md">
                <i class="fas fa-save"></i> Update Order
            </button>
        </div>

        {{-- Customer & Table --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="customer_name" class="block text-slate-300 text-sm font-medium mb-2">Customer Name</label>
                <input type="text" id="customer_name" name="customer_name"
                    value="{{ old('customer_name', $order->customer_name) }}"
                    required
                    class="w-full px-4 py-2.5 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
            </div>
            <div>
                <label for="table_number" class="block text-slate-300 text-sm font-medium mb-2">Table Number</label>
                <input type="text" id="table_number" name="table_number"
                    value="{{ old('table_number', $order->table_number) }}"
                    class="w-full px-4 py-2.5 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
            </div>
        </div>

        <div>
            <label for="waiter_name" class="block text-slate-300 text-sm font-medium mb-2">Waiter</label>
            <select id="waiter_name" name="waiter_name"
                class="w-full px-4 py-2.5 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                <option value="">Select Waiter</option>
                @php $selectedWaiter = old('waiter_name', $order->waiter_name ?? ''); @endphp
                @foreach($waiters ?? [] as $waiter)
                    <option value="{{ $waiter->name }}" {{ $selectedWaiter === $waiter->name ? 'selected' : '' }}>{{ $waiter->name }}</option>
                @endforeach
                @if($selectedWaiter && !($waiters ?? collect())->contains('name', $selectedWaiter))
                    <option value="{{ $selectedWaiter }}" selected>{{ $selectedWaiter }} (old)</option>
                @endif
            </select>
        </div>

        <br>

        {{-- Order Items Section --}}
        <div class="border border-yellow-500/30 rounded-xl p-4 mb-6 bg-slate-800">
            <div class="flex justify-between items-center mb-3">
                <h6 class="text-slate-300 font-semibold text-sm flex items-center gap-2">
                    <i class="fas fa-shopping-cart text-yellow-500"></i> Order Items
                </h6>
                <button type="button" id="add-item"
                    class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition flex items-center gap-2 shadow-md">
                    <i class="fas fa-plus"></i> Add Item
                </button>
            </div>
            <hr class="border-slate-700 mb-4">

            <div id="order-items-container" class="space-y-3">
                @foreach($order->items as $index => $item)
                <div class="order-item grid grid-cols-12 gap-3 items-center" data-item-id="{{ $item->id }}">
                    <div class="col-span-5 relative">
                        <!-- Search Input -->
                        <input type="text"
                            class="product-search w-full px-3 py-2 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                            placeholder="Search products..."
                            value="{{ $item->product->name ?? '' }}"
                            autocomplete="off">

                        <!-- Hidden Select for storing product_id -->
                        <select class="product-select hidden" name="items[{{ $index }}][product_id]" required>
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                            <option value="{{ $product->product_id }}" data-price="{{ $product->price }}"
                                @if($item->product_id == $product->product_id) selected @endif>
                                {{ $product->name }} - Rs {{ number_format($product->price, 2) }}
                            </option>
                            @endforeach
                        </select>

                        <!-- Search Results Dropdown -->
                        <div class="product-search-results absolute top-full left-0 w-full bg-slate-700 border border-slate-600 rounded-lg shadow-lg mt-1 z-50 max-h-48 overflow-y-auto hidden"></div>

                        <!-- Hidden fields for product data -->
                        <input type="hidden" class="product-name" name="items[{{ $index }}][product_name]" value="{{ $item->product->name ?? '' }}">
                        <input type="hidden" class="product-price" name="items[{{ $index }}][price]" value="{{ $item->price ?? 0 }}">
                        
                        <!-- Hidden field to track existing items -->
                        <input type="hidden" class="item-id" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                        
                        <!-- Flag to identify this is an existing item -->
                        <input type="hidden" class="is-existing" value="1">
                    </div>

                    <div class="col-span-2">
                        <input type="number"
                            class="quantity w-full px-3 py-2 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500"
                            name="items[{{ $index }}][quantity]"
                            min="1"
                            value="{{ $item->quantity }}"
                            required>
                    </div>

                    <div class="col-span-2">
                        <input type="text"
                            class="price w-full px-3 py-2 text-sm bg-slate-700 border border-slate-600 text-slate-300 rounded-lg"
                            readonly
                            placeholder="Price"
                            value="{{ number_format($item->price ?? 0, 2) }}">
                    </div>

                    <div class="col-span-2">
                        <input type="text"
                            class="subtotal w-full px-3 py-2 text-sm bg-slate-700 border border-slate-600 text-yellow-500 rounded-lg font-semibold"
                            readonly
                            value="{{ number_format($item->subtotal ?? 0, 2) }}">
                        <input type="hidden" class="hidden-subtotal" name="items[{{ $index }}][subtotal]" value="{{ $item->subtotal ?? 0 }}">
                    </div>

                    <div class="col-span-1 flex justify-center">
                        <button type="button" class="remove-item w-full px-2 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition" title="Remove Item">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Grand Total --}}
        <div class="flex justify-end mt-4 pt-3 border-t border-slate-700">
            <div class="bg-yellow-500 rounded-xl px-5 py-3 shadow-lg flex justify-between items-center gap-6">
                <span class="font-semibold text-slate-900 text-sm uppercase tracking-wide">Grand Total :</span>
                <span id="total-amount" class="font-bold text-slate-900 text-xl">Rs 0.00</span>
            </div>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    let itemIndex = {{ count($order->items) }};
    const container = document.getElementById('order-items-container');

    // ========== PRODUCT SEARCH FUNCTIONALITY ==========
    document.addEventListener('input', function(e) {

        if (!e.target.classList.contains('product-search')) return;

        const input = e.target;
        const row = input.closest('.order-item');
        const select = row.querySelector('.product-select');
        const results = row.querySelector('.product-search-results');
        const term = input.value.toLowerCase();

        if (!term || term.length < 1) {
            results.classList.add('hidden');
            results.innerHTML = '';
            return;
        }

        results.innerHTML = '';

        const matchingOptions = Array.from(select.options).filter(option =>
            option.textContent.toLowerCase().includes(term) && option.value
        );

        if (matchingOptions.length === 0) {
            results.classList.add('hidden');
            return;
        }

        matchingOptions.forEach(option => {

            const div = document.createElement('div');

            div.className =
                'p-2 hover:bg-yellow-500/20 cursor-pointer text-white text-sm border-b border-slate-600';

            div.textContent = option.textContent;

            div.addEventListener('click', function() {

                select.value = option.value;

                const productName = option.textContent.split(' - ')[0];
                const price = parseFloat(option.dataset.price) || 0;

                input.value = productName;

                row.querySelector('.product-name').value = productName;
                row.querySelector('.product-price').value = price;
                row.querySelector('.price').value = price.toFixed(2);

                const qty =
                    parseInt(row.querySelector('.quantity').value) || 1;

                const subtotal = price * qty;

                row.querySelector('.subtotal').value =
                    subtotal.toFixed(2);

                row.querySelector('.hidden-subtotal').value =
                    subtotal.toFixed(2);

                results.classList.add('hidden');
                results.innerHTML = '';

                calculateTotal();
            });

            results.appendChild(div);
        });

        results.classList.remove('hidden');

    });


    // Close dropdown
    document.addEventListener('click', function(e) {

        if (!e.target.classList.contains('product-search')) {

            document.querySelectorAll('.product-search-results')
                .forEach(el => el.classList.add('hidden'));

        }

    });


    // ========== ADD NEW ITEM ==========
    document.getElementById('add-item').addEventListener('click', function() {

        const template = container.querySelector('.order-item');

        if (!template) {
            console.error('Order item template not found');
            return;
        }

        const newItem = template.cloneNode(true);

        // Reset search
        newItem.querySelector('.product-search').value = '';

        // Reset select
        const select = newItem.querySelector('.product-select');
        select.name = `items[${itemIndex}][product_id]`;
        select.selectedIndex = 0;

        // Product name
        const productName = newItem.querySelector('.product-name');
        productName.name = `items[${itemIndex}][product_name]`;
        productName.value = '';

        // Product price hidden
        const productPrice = newItem.querySelector('.product-price');
        productPrice.name = `items[${itemIndex}][price]`;
        productPrice.value = '';

        // Display price
        newItem.querySelector('.price').value = '';

        // Quantity
        const quantity = newItem.querySelector('.quantity');
        quantity.name = `items[${itemIndex}][quantity]`;
        quantity.value = 1;

        // Subtotal
        newItem.querySelector('.subtotal').value = '0.00';

        const hiddenSubtotal = newItem.querySelector('.hidden-subtotal');
        hiddenSubtotal.name = `items[${itemIndex}][subtotal]`;
        hiddenSubtotal.value = '0';

        // Clear dropdown
        const results = newItem.querySelector('.product-search-results');
        results.innerHTML = '';
        results.classList.add('hidden');

        // ========== IMPORTANT: Remove item-id for new items ==========
        const itemIdInput = newItem.querySelector('.item-id');
        if (itemIdInput) {
            itemIdInput.remove();
        }
        
        // ========== IMPORTANT: Mark as new (not existing) ==========
        const isExistingInput = newItem.querySelector('.is-existing');
        if (isExistingInput) {
            isExistingInput.value = '0';
        }
        
        // ========== IMPORTANT: Add hidden flag for new item ==========
        const newItemFlag = document.createElement('input');
        newItemFlag.type = 'hidden';
        newItemFlag.name = `items[${itemIndex}][is_new]`;
        newItemFlag.value = '1';
        newItemFlag.className = 'is-new-flag';
        newItem.appendChild(newItemFlag);
        
        // ========== IMPORTANT: Remove data-item-id attribute ==========
        newItem.removeAttribute('data-item-id');

        itemIndex++;
        container.appendChild(newItem);
        calculateTotal();

    });


    // ========== REMOVE ITEM ==========
    document.addEventListener('click', function(e) {

        const button = e.target.closest('.remove-item');

        if (!button) return;

        const items = container.querySelectorAll('.order-item');

        if (items.length > 1) {

            button.closest('.order-item').remove();
            calculateTotal();

        } else {

            Swal.fire({
                icon: 'warning',
                title: 'Cannot Remove',
                text: 'At least one item is required!',
                background: '#1e293b',
                color: '#fff'
            });

        }

    });


    // ========== QUANTITY CHANGE ==========
    document.addEventListener('change', function(e) {

        if (!e.target.classList.contains('quantity')) return;

        const row = e.target.closest('.order-item');
        const price = parseFloat(row.querySelector('.product-price').value) || 0;
        const qty = parseInt(e.target.value) || 0;
        const subtotal = price * qty;

        row.querySelector('.subtotal').value = subtotal.toFixed(2);
        row.querySelector('.hidden-subtotal').value = subtotal.toFixed(2);

        calculateTotal();

    });


    // ========== GRAND TOTAL ==========
    function calculateTotal() {

        let total = 0;

        container.querySelectorAll('.hidden-subtotal')
            .forEach(input => {
                total += parseFloat(input.value) || 0;
            });

        document.getElementById('total-amount').textContent =
            'Rs ' + total.toFixed(2);

    }


    // Initial calculation
    calculateTotal();

});
</script>

<style>
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-track {
        background: #1e293b;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: #eab308;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #ca8a04;
    }

    /* Number input spinner styling */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        opacity: 0.5;
    }

    /* Placeholder color */
    ::placeholder {
        color: #64748b;
        opacity: 1;
    }

    /* Select dropdown styling */
    select option {
        background-color: #1e293b;
        color: white;
    }

    select option:hover {
        background-color: #eab308;
        color: #0f172a;
    }
</style>
@endsection