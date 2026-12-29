@extends('layouts.auth')

@section('pos_full_width', '1')

@section('content')
<div class="min-h-screen w-full" style="background:#0f172a">
    <form action="{{ route('orders.store') }}" method="POST"
        class="w-full max-w-none p-4 sm:p-6" id="posSaleForm"
        >
        @csrf

        {{-- Prevent duplicate order submission --}}
        <input type="hidden" name="order_token" value="{{ session()->getId() }}-{{ \Illuminate\Support\Str::uuid() }}">

        {{-- Header: Design 1 revised picture, no sidebar/bar on POS --}}
        <div class="flex flex-wrap justify-between items-start gap-3 pb-4 mb-4">
            <div>
                <h1 class="text-white font-extrabold text-2xl tracking-wide">{{ \App\Models\CafeSetting::brandName() }}</h1>
                <p class="text-yellow-400 font-bold text-sm mt-0.5">POS Sale</p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('orders.index') }}"
                    class="px-5 py-2.5 text-sm font-bold text-white border border-yellow-500 rounded-xl hover:bg-yellow-500/10 transition">
                    Show Orders
                </a>
                <button type="submit" id="create-order-btn"
                    class="px-6 py-2.5 text-sm font-extrabold text-slate-900 bg-yellow-400 rounded-xl hover:bg-yellow-300 transition flex items-center gap-2 shadow-md">
                    <i class="fas fa-save"></i>
                    <span id="create-order-text">Create Order</span>
                </button>
            </div>
        </div>

        {{-- Customer, Table, Waiter & Order Type: one line like picture --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
            <div>
                <label for="customer_name" class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-1.5">
                    Customer Name *
                </label>

                <input type="text" id="customer_name" name="customer_name" list="crmCustomerSuggestions" required
                    value="{{ old('customer_name', !empty($preselectedTable) ? 'Table ' . $preselectedTable : 'Walk-in Guest') }}"
                    class="w-full px-3.5 py-3 text-sm font-semibold bg-slate-800 border border-slate-600 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                <datalist id="crmCustomerSuggestions">
                    @foreach($crmCustomers ?? [] as $cc)
                        <option value="{{ $cc->name }}">{{ $cc->name }}{{ $cc->phone ? ' (' . $cc->phone . ')' : '' }}</option>
                    @endforeach
                </datalist>
            </div>

            <div>
                <label for="table_number" class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-1.5">
                    Table Number
                </label>
                <div class="relative searchable-select" data-searchable-select>
                    <input type="hidden" id="table_number" name="table_number" value="{{ old('table_number', $preselectedTable ?? '') }}">
                    <input type="text" id="table_search" autocomplete="off" placeholder="Select Table"
                        value="{{ old('table_number', $preselectedTable ?? '') }}"
                        class="searchable-select-input w-full px-3.5 py-3 pr-9 text-sm font-semibold bg-slate-800 border border-slate-600 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <i class="fas fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                    <div class="searchable-select-results absolute top-full left-0 w-full bg-slate-900 border border-yellow-500/60 rounded-xl shadow-2xl mt-1 z-50 max-h-64 overflow-y-auto hidden">
                        <button type="button" class="searchable-select-option block w-full text-left px-4 py-2.5 text-sm text-slate-300 hover:bg-yellow-500/20" data-value="" data-label="" data-search="">No Table</button>
                        @foreach($tables ?? [] as $tbl)
                            <button type="button" class="searchable-select-option block w-full text-left px-4 py-2.5 text-sm text-white hover:bg-yellow-500/20" data-value="{{ $tbl->code }}" data-label="{{ $tbl->code }}" data-search="{{ strtolower($tbl->code . ' ' . $tbl->name . ' ' . $tbl->section) }}">{{ $tbl->code }} <span class="text-slate-400">— {{ $tbl->name }}{{ $tbl->section ? ' (' . $tbl->section . ')' : '' }}</span></button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div>
                <label for="waiter_search" class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-1.5">
                    Waiter
                </label>

                <div class="relative searchable-select" data-searchable-select>
                    <input type="hidden" id="waiter_name" name="waiter_name" value="{{ old('waiter_name', '') }}">
                    <input type="text" id="waiter_search" autocomplete="off" placeholder="Select Waiter"
                        value="{{ old('waiter_name', '') }}"
                        class="searchable-select-input w-full px-3.5 py-3 pr-9 text-sm font-semibold bg-slate-800 border border-slate-600 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <i class="fas fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                    <div class="searchable-select-results absolute top-full left-0 w-full bg-slate-900 border border-yellow-500/60 rounded-xl shadow-2xl mt-1 z-50 max-h-64 overflow-y-auto hidden">
                        <button type="button" class="searchable-select-option block w-full text-left px-4 py-2.5 text-sm text-slate-300 hover:bg-yellow-500/20" data-value="" data-label="" data-search="">Select Waiter</button>
                        @foreach($waiters ?? [] as $waiter)
                            <button type="button" class="searchable-select-option block w-full text-left px-4 py-2.5 text-sm text-white hover:bg-yellow-500/20" data-value="{{ $waiter->name }}" data-label="{{ $waiter->name }}" data-search="{{ strtolower($waiter->name) }}">{{ $waiter->name }}</button>
                        @endforeach
                    </div>
                </div>
                @if(($waiters ?? collect())->isEmpty())
                    <a href="{{ route('waiters.index') }}" class="text-[11px] text-amber-300 hover:underline">Pehle Waiters page se waiter add karen</a>
                @endif
            </div>

            <div>
                <label for="order_type_search" class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-1.5">
                    Order Type
                </label>
                <div class="relative searchable-select" data-searchable-select>
                    <input type="hidden" id="order_type" name="order_type" value="{{ old('order_type', 'dine_in') }}">
                    <input type="text" id="order_type_search" autocomplete="off" placeholder="Select Order Type"
                        value="{{ ['dine_in' => 'Dine In', 'takeaway' => 'Takeaway', 'delivery' => 'Delivery'][old('order_type', 'dine_in')] ?? 'Dine In' }}"
                        class="searchable-select-input w-full px-3.5 py-3 pr-9 text-sm font-semibold bg-slate-800 border border-slate-600 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <i class="fas fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                    <div class="searchable-select-results absolute top-full left-0 w-full bg-slate-900 border border-yellow-500/60 rounded-xl shadow-2xl mt-1 z-50 max-h-64 overflow-y-auto hidden">
                        <button type="button" class="searchable-select-option block w-full text-left px-4 py-2.5 text-sm text-white hover:bg-yellow-500/20" data-value="dine_in" data-label="Dine In" data-search="dine in dining">Dine In</button>
                        <button type="button" class="searchable-select-option block w-full text-left px-4 py-2.5 text-sm text-white hover:bg-yellow-500/20" data-value="takeaway" data-label="Takeaway" data-search="takeaway take away">Takeaway</button>
                        <button type="button" class="searchable-select-option block w-full text-left px-4 py-2.5 text-sm text-white hover:bg-yellow-500/20" data-value="delivery" data-label="Delivery" data-search="delivery">Delivery</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-10 gap-4 items-start">
            <div class="lg:col-span-7 min-w-0">
        {{-- Order Items Section --}}
        <div class="border border-slate-700 rounded-2xl p-4 bg-slate-800/80 min-h-[520px]">
            <div class="flex justify-between items-center mb-3">
                <h6 class="text-slate-300 font-semibold text-sm flex items-center gap-2">
                    <i class="fas fa-shopping-cart text-yellow-500"></i>
                    ORDER ITEMS
                </h6>
                <span id="posItemsCount" class="text-xs font-bold text-slate-400">0 items</span>
            </div>

            <hr class="border-slate-700 mb-4">
            <div class="relative mb-4">
                
                <div class="relative">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-yellow-500"></i>
                    <input type="text" id="posProductSearch" autocomplete="off" placeholder="Search product by name..."
                        class="w-full pl-10 pr-4 py-3.5 text-sm font-semibold bg-slate-900 border-2 border-yellow-400 text-white rounded-xl focus:outline-none">
                </div>
                <div id="posProductResults" class="absolute top-full left-0 w-full bg-slate-900 border border-slate-600 rounded-xl shadow-2xl mt-1 z-50 max-h-72 overflow-y-auto hidden"></div>
            </div>

            <div class="hidden md:grid grid-cols-12 gap-3 px-1 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                <div class="col-span-5">Product</div><div class="col-span-2">Qty</div><div class="col-span-2">Price</div><div class="col-span-2">Subtotal</div><div class="col-span-1 text-center">Delete</div>
            </div>

            <div id="order-items-container" class="space-y-3">

                {{-- Item Row Template --}}
                <div class="order-item grid grid-cols-12 gap-3 items-center">

                    <div class="col-span-5 relative">
                        <input type="text"
                            class="product-search w-full px-1 py-2 text-sm font-bold bg-transparent border-0 text-white focus:outline-none"
                            placeholder="Search product by name..."
                            autocomplete="off">

                        <select class="product-select hidden w-full mt-1"
                            name="items[0][product_id]" required>
                            <option value="">Select Product</option>

                            @foreach($products as $product)
                                <option value="{{ $product->product_id }}"
                                    data-price="{{ $product->price }}">
                                    {{ $product->name }} - Rs {{ number_format($product->price, 2) }}
                                </option>
                            @endforeach
                        </select>

                        <div class="product-search-results absolute top-full left-0 w-full bg-slate-700 border border-slate-600 rounded-lg shadow-lg mt-1 z-50 max-h-48 overflow-y-auto hidden"></div>

                        <input type="hidden"
                            name="items[0][product_name]"
                            class="product-name">

                        <input type="hidden"
                            name="items[0][price]"
                            class="product-price">
                    </div>

                    <div class="col-span-2">
                        <div class="flex items-center bg-slate-900 border border-slate-600 rounded-lg overflow-hidden">
                        <button type="button" class="qty-minus px-2.5 py-2 text-white font-extrabold hover:text-yellow-400">−</button>
                        <input type="number"
                            class="quantity w-full min-w-0 px-1 py-2 text-center text-sm font-bold bg-transparent border-0 text-white focus:outline-none"
                            name="items[0][quantity]"
                            min="1"
                            value="1"
                            required>
                        <button type="button" class="qty-plus px-2.5 py-2 text-white font-extrabold hover:text-yellow-400">+</button>
                        </div>
                    </div>

                    <div class="col-span-2">
                        <input type="text"
                            class="price w-full px-1 py-2 text-sm bg-transparent border-0 text-slate-200"
                            readonly
                            placeholder="Price">
                    </div>

                    <div class="col-span-2">
                        <input type="text"
                            class="subtotal w-full px-1 py-2 text-sm bg-transparent border-0 text-yellow-400 font-extrabold"
                            name="items[0][subtotal]"
                            readonly
                            value="0.00">
                    </div>

                    <div class="col-span-1 flex justify-center">
                        <button type="button"
                            class="remove-item px-2 py-2 text-base bg-transparent text-red-500 hover:text-red-400 transition"
                            title="Remove Item">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>

                </div>

            </div>

            </div></div>
            <div class="lg:col-span-3 min-w-0">
            {{-- Payment Method, Charges & Cash Change Calculator --}}
            <div class="border border-slate-700 rounded-2xl p-4 bg-slate-800/80 lg:sticky lg:top-4 min-h-[520px]">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-extrabold text-white mb-2">Payment</label>
                        <input type="hidden" name="payment_method" id="payment_method_input" value="cash">
                        <div class="grid grid-cols-3 gap-1.5" id="paymentMethodButtons">
                            @foreach([
                                'cash' => ['Cash', 'fa-money-bill-wave'],
                                'card' => ['Card', 'fa-credit-card'],
                                'easypaisa' => ['EasyPaisa', 'fa-mobile-screen'],
                                'jazzcash' => ['JazzCash', 'fa-mobile-screen-button'],
                                'split' => ['Split', 'fa-divide'],
                                'credit' => ['Credit', 'fa-clock'],
                            ] as $mKey => $mMeta)
                                <button type="button"
                                        data-method="{{ $mKey }}"
                                        onclick="selectPaymentMethod('{{ $mKey }}')"
                                        class="pay-method-btn px-2 py-2.5 rounded-lg text-xs font-extrabold border transition {{ $mKey === 'cash' ? 'bg-yellow-400 text-slate-900 border-yellow-400' : 'bg-slate-900 text-white border-slate-600 hover:border-yellow-400' }}">
                                    {{ $mMeta[0] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div id="cashCalculatorRow" class="flex flex-wrap items-center gap-3 pt-16">
                        <div class="w-full">
                            <label for="cash_received" class="block text-[11px] text-slate-400 mb-1">Cash Received ({{ $currency ?? 'Rs' }})</label>
                            <input type="number" step="0.01" min="0" id="cash_received" name="cash_received"
                                   placeholder="Exact amount"
                                   class="w-full px-3.5 py-3 text-base font-bold bg-slate-900 border border-slate-600 text-white rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        </div>
                        <div class="w-full flex gap-1.5">
                            <button type="button" onclick="setQuickCash('exact')" class="flex-1 px-2 py-2 rounded-lg bg-slate-900 border border-slate-600 hover:border-yellow-400 text-xs font-bold text-white">Exact</button>
                            <button type="button" onclick="setQuickCash(500)" class="flex-1 px-2 py-2 rounded-lg bg-slate-900 border border-slate-600 hover:border-yellow-400 text-xs font-bold text-white">500</button>
                            <button type="button" onclick="setQuickCash(1000)" class="flex-1 px-2 py-2 rounded-lg bg-slate-900 border border-slate-600 hover:border-yellow-400 text-xs font-bold text-white">1000</button>
                            <button type="button" onclick="setQuickCash(5000)" class="flex-1 px-2 py-2 rounded-lg bg-slate-900 border border-slate-600 hover:border-yellow-400 text-xs font-bold text-white">5000</button>
                        </div>
                        <div class="w-full flex justify-between items-center pt-1">
                            <span class="text-xs text-slate-400">Change Return</span>
                            <span id="change-return-display" class="text-base font-extrabold text-emerald-400">{{ $currency ?? 'Rs' }} 0.00</span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 flex flex-col items-end space-y-2">
                    <div class="text-sm text-slate-300 space-y-1 w-full">
                            <div class="flex justify-between"><span>Items Subtotal:</span><span id="items-subtotal-display">{{ $currency ?? 'Rs' }} 0.00</span></div>
                            @if(($taxRate ?? 0) > 0)
                                <div class="flex justify-between text-amber-300"><span>Tax ({{ $taxRate }}%):</span><span id="tax-amount-display">{{ $currency ?? 'Rs' }} 0.00</span></div>
                            @endif
                            @if(($serviceRate ?? 0) > 0)
                                <div class="flex justify-between text-amber-300"><span>Service ({{ $serviceRate }}%):</span><span id="service-amount-display">{{ $currency ?? 'Rs' }} 0.00</span></div>
                            @endif
                        </div>
                    <div class="bg-yellow-400 rounded-xl px-5 py-3 shadow-lg flex justify-between items-center gap-6 w-full max-w-xs">
                        <span class="font-extrabold text-slate-900 text-xs uppercase tracking-wide">
                            Grand Total
                        </span>
                        <span id="total-amount" class="font-extrabold text-slate-900 text-2xl">
                            {{ $currency ?? 'Rs' }} 0.00
                        </span>
                    </div>
                </div>
            </div>
            </div>
        </div>

    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        /*
        |--------------------------------------------------------------------------
        | Prevent Multiple Create Order Clicks
        |--------------------------------------------------------------------------
        */

        const orderForm = document.querySelector('form[action="{{ route('orders.store') }}"]');
        const createOrderBtn = document.getElementById('create-order-btn');
        const createOrderText = document.getElementById('create-order-text');

        let orderSubmitted = false;

        orderForm.addEventListener('submit', function(e) {

            // If already submitted, completely stop another submission
            if (orderSubmitted) {
                e.preventDefault();
                return false;
            }

            // Mark as submitted immediately
            orderSubmitted = true;

            // Disable Create Order button
            createOrderBtn.disabled = true;

            // Change button appearance
            createOrderBtn.classList.remove('hover:bg-yellow-600');
            createOrderBtn.classList.add('opacity-70', 'cursor-not-allowed');

            // Change button text
            createOrderText.textContent = 'Creating Order...';

            // Change icon to loading spinner
            createOrderBtn.querySelector('i').className = 'fas fa-spinner fa-spin';
        });


        let itemIndex = 1;

        const container = document.getElementById('order-items-container');

        // Add a new empty cart row (used when a product is selected from search)
        function addCartRow() {

            const newItem = container.querySelector('.order-item').cloneNode(true);

            // Clear search input and results
            newItem.querySelector('.product-search').value = '';
            newItem.querySelector('.product-search-results').innerHTML = '';

            // Update names
            newItem.querySelector('.product-select').name = `items[${itemIndex}][product_id]`;
            newItem.querySelector('.quantity').name = `items[${itemIndex}][quantity]`;
            newItem.querySelector('.product-name').name = `items[${itemIndex}][product_name]`;
            newItem.querySelector('.product-price').name = `items[${itemIndex}][price]`;
            newItem.querySelector('.subtotal').name = `items[${itemIndex}][subtotal]`;

            // Reset values
            newItem.querySelector('.quantity').value = 1;
            newItem.querySelector('.price').value = '';
            newItem.querySelector('.subtotal').value = '0.00';
            newItem.querySelector('.product-select').selectedIndex = 0;
            newItem.querySelector('.product-name').value = '';
            newItem.querySelector('.product-price').value = '';

            itemIndex++;

            container.appendChild(newItem);
            return newItem;
        }


        // Remove item (trash icon)
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-item');
            if (!btn) return;
            const row = btn.closest('.order-item');
            if (container.querySelectorAll('.order-item').length > 1) {
                row.remove();
            } else {
                row.querySelector('.product-search').value = '';
                row.querySelector('.product-select').selectedIndex = 0;
                row.querySelector('.product-name').value = '';
                row.querySelector('.product-price').value = '';
                row.querySelector('.quantity').value = 1;
                row.querySelector('.price').value = '';
                row.querySelector('.subtotal').value = '0.00';
            }
            calculateTotal();
        });


        // Product search functionality
        function showProductResults(e) {

            if (!e.target.classList.contains('product-search')) return;

            const input = e.target;
            const row = input.closest('.order-item');
            const select = row.querySelector('.product-select');
            const results = row.querySelector('.product-search-results');
            const term = input.value.toLowerCase();


            results.innerHTML = '';

            const matchingOptions = Array.from(select.options).filter(opt =>
                opt.value && (!term || opt.textContent.toLowerCase().includes(term))
            );

            if (matchingOptions.length === 0) {

                results.classList.add('hidden');

                return;
            }

            matchingOptions.forEach(option => {

                const div = document.createElement('div');

                div.className =
                    'p-2 hover:bg-yellow-500/20 cursor-pointer text-white text-sm border-b border-slate-600 last:border-0 transition';

                div.textContent = option.textContent;

                div.addEventListener('click', () => {

                    select.value = option.value;

                    select.dispatchEvent(new Event('change'));

                    input.value = option.textContent.split(' - ')[0];

                    row.querySelector('.product-name').value =
                        option.textContent.split(' - ')[0];

                    const price = option.getAttribute('data-price');

                    row.querySelector('.product-price').value = price;

                    row.querySelector('.price').value =
                        'Rs ' + parseFloat(price).toFixed(2);

                    const qty =
                        parseInt(row.querySelector('.quantity').value) || 1;

                    row.querySelector('.subtotal').value =
                        (price * qty).toFixed(2);

                    results.classList.add('hidden');
                    results.innerHTML = '';

                    calculateTotal();
                });

                results.appendChild(div);
            });

            results.classList.remove('hidden');
        }
        document.addEventListener('input', showProductResults);
        document.addEventListener('focusin', showProductResults);
        document.addEventListener('click', showProductResults);


        // Close search results when clicking outside
        document.addEventListener('click', function(e) {

            if (!e.target.classList.contains('product-search')) {
                document.querySelectorAll('.product-search-results')
                    .forEach(el => el.classList.add('hidden'));
            }
            const mainSearch = document.getElementById('posProductSearch');
            const mainResults = document.getElementById('posProductResults');
            if (mainResults && e.target !== mainSearch && !mainResults.contains(e.target)) {
                mainResults.classList.add('hidden');
            }
        });


        // Quantity change
        document.addEventListener('input', function(e) {

            if (e.target.classList.contains('quantity')) {

                const row = e.target.closest('.order-item');

                const price =
                    parseFloat(row.querySelector('.product-price').value) || 0;

                const qty =
                    parseInt(e.target.value) || 0;

                row.querySelector('.subtotal').value =
                    (price * qty).toFixed(2);

                calculateTotal();
            }
        });


        // Calculate total amount + tax/service/change
        const TAX_RATE = {{ (float) ($taxRate ?? 0) }};
        const SERVICE_RATE = {{ (float) ($serviceRate ?? 0) }};
        const CURRENCY_SYM = @json($currency ?? 'Rs');
        let currentGrandTotal = 0;

        window.calculateTotal = function () {
            let subtotal = 0;
            document.querySelectorAll('.subtotal').forEach(sub => {
                subtotal += parseFloat(sub.value) || 0;
            });

            const tax = (subtotal * TAX_RATE) / 100;
            const service = (subtotal * SERVICE_RATE) / 100;
            currentGrandTotal = subtotal + tax + service;

            const subEl = document.getElementById('items-subtotal-display');
            const taxEl = document.getElementById('tax-amount-display');
            const srvEl = document.getElementById('service-amount-display');
            if (subEl) subEl.textContent = CURRENCY_SYM + ' ' + subtotal.toFixed(2);
            if (taxEl) taxEl.textContent = CURRENCY_SYM + ' ' + tax.toFixed(2);
            if (srvEl) srvEl.textContent = CURRENCY_SYM + ' ' + service.toFixed(2);

            const filledItems = Array.from(document.querySelectorAll('.product-select')).filter(sel => sel.value).length;
            const countEl = document.getElementById('posItemsCount');
            if (countEl) countEl.textContent = filledItems + (filledItems === 1 ? ' item' : ' items');
            document.getElementById('total-amount').textContent =
                CURRENCY_SYM + ' ' + currentGrandTotal.toFixed(2);

            updateChangeReturn();
        };

        window.updateChangeReturn = function () {
            const cashInput = document.getElementById('cash_received');
            const out = document.getElementById('change-return-display');
            if (!cashInput || !out) return;
            const received = parseFloat(cashInput.value) || 0;
            const change = Math.max(0, received - currentGrandTotal);
            out.textContent = CURRENCY_SYM + ' ' + change.toFixed(2);
        };

        window.selectPaymentMethod = function (method) {
            document.getElementById('payment_method_input').value = method;
            document.querySelectorAll('.pay-method-btn').forEach(btn => {
                const active = btn.getAttribute('data-method') === method;
                btn.className = 'pay-method-btn px-2 py-2.5 rounded-lg text-xs font-extrabold border transition ' +
                    (active
                        ? 'bg-yellow-400 text-slate-900 border-yellow-400'
                        : 'bg-slate-900 text-white border-slate-600 hover:border-yellow-400');
            });
            const calcRow = document.getElementById('cashCalculatorRow');
            if (calcRow) {
                calcRow.style.display = (method === 'cash' || method === 'split') ? 'flex' : 'none';
            }
        };

        window.setQuickCash = function (val) {
            const input = document.getElementById('cash_received');
            if (!input) return;
            if (val === 'exact') {
                input.value = currentGrandTotal.toFixed(2);
            } else {
                input.value = (parseFloat(val) || 0).toFixed(2);
            }
            updateChangeReturn();
        };

        const cashRecEl = document.getElementById('cash_received');
        if (cashRecEl) {
            cashRecEl.addEventListener('input', updateChangeReturn);
        }

        // Main product search: click opens full dropdown, typing filters by name,
        // selecting an item adds it to the cart (no product blocks).
        const POS_PRODUCTS = @json(collect($products)->map(fn($pr) => ['id' => (int) $pr->product_id, 'name' => $pr->name, 'price' => (float) $pr->price])->values());
        const mainSearchInput = document.getElementById('posProductSearch');
        const mainResultsBox = document.getElementById('posProductResults');

        function renderMainResults() {
            const term = mainSearchInput.value.trim().toLowerCase();
            const matches = POS_PRODUCTS.filter(pr => !term || pr.name.toLowerCase().includes(term));
            mainResultsBox.innerHTML = '';
            if (!matches.length) {
                mainResultsBox.innerHTML = '<div class="p-3 text-sm text-slate-400">No product found</div>';
            }
            matches.forEach(pr => {
                const div = document.createElement('div');
                div.className = 'flex justify-between items-center gap-3 px-4 py-2.5 hover:bg-yellow-500/20 cursor-pointer text-white text-sm border-b border-slate-700 last:border-0 transition';
                const nameSpan = document.createElement('span');
                nameSpan.className = 'font-semibold';
                nameSpan.textContent = pr.name;
                const priceSpan = document.createElement('span');
                priceSpan.className = 'font-extrabold text-amber-400 shrink-0';
                priceSpan.textContent = CURRENCY_SYM + ' ' + pr.price.toFixed(2);
                div.appendChild(nameSpan);
                div.appendChild(priceSpan);
                div.addEventListener('click', () => {
                    addProductToCart(pr.id, pr.name, pr.price);
                    mainSearchInput.value = '';
                    mainResultsBox.classList.add('hidden');
                    mainSearchInput.focus();
                });
                mainResultsBox.appendChild(div);
            });
            mainResultsBox.classList.remove('hidden');
        }
        if (mainSearchInput) {
            mainSearchInput.addEventListener('focus', renderMainResults);
            mainSearchInput.addEventListener('click', renderMainResults);
            mainSearchInput.addEventListener('input', renderMainResults);
        }

        function addProductToCart(productId, productName, price) {
            const rows = Array.from(container.querySelectorAll('.order-item'));
            for (const r of rows) {
                const sel = r.querySelector('.product-select');
                if (sel && String(sel.value) === String(productId)) {
                    const qInput = r.querySelector('.quantity');
                    const nextQ = (parseInt(qInput.value) || 0) + 1;
                    qInput.value = nextQ;
                    r.querySelector('.subtotal').value = (price * nextQ).toFixed(2);
                    calculateTotal();
                    return;
                }
            }
            let targetRow = rows.find(r => !r.querySelector('.product-select').value);
            if (!targetRow) targetRow = addCartRow();
            targetRow.querySelector('.product-select').value = String(productId);
            targetRow.querySelector('.product-search').value = productName;
            targetRow.querySelector('.product-name').value = productName;
            targetRow.querySelector('.product-price').value = price;
            targetRow.querySelector('.price').value = CURRENCY_SYM + ' ' + parseFloat(price).toFixed(2);
            targetRow.querySelector('.quantity').value = 1;
            targetRow.querySelector('.subtotal').value = parseFloat(price).toFixed(2);
            calculateTotal();
        }

        // Searchable dropdowns: Table, Waiter, Order Type (Dining) — same design, search in all.
        document.querySelectorAll('[data-searchable-select]').forEach(function (wrap) {
            const input = wrap.querySelector('.searchable-select-input');
            const hidden = wrap.querySelector('input[type="hidden"]');
            const box = wrap.querySelector('.searchable-select-results');
            const options = Array.from(wrap.querySelectorAll('.searchable-select-option'));
            function render() {
                const term = input.value.trim().toLowerCase();
                let any = false;
                options.forEach(function (opt) {
                    const show = !term || (opt.dataset.search || '').includes(term) || opt.textContent.toLowerCase().includes(term);
                    opt.classList.toggle('hidden', !show);
                    if (show) any = true;
                });
                box.classList.toggle('hidden', !any);
            }
            function choose(opt) {
                hidden.value = opt.dataset.value;
                input.value = opt.dataset.label;
                box.classList.add('hidden');
                hidden.dispatchEvent(new Event('change', { bubbles: true }));
            }
            wrap._chooseFirstVisible = function () {
                const first = options.find(o => !o.classList.contains('hidden'));
                if (first) { choose(first); return true; }
                // Free text allowed for Table only (custom table code).
                if (hidden.id === 'table_number') { hidden.value = input.value.trim(); box.classList.add('hidden'); return true; }
                return false;
            };
            input.addEventListener('focus', render);
            input.addEventListener('click', render);
            input.addEventListener('input', function () { hidden.value = ''; render(); });
            options.forEach(opt => opt.addEventListener('click', function () { choose(opt); focusNextField(input); }));
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('[data-searchable-select]')) {
                document.querySelectorAll('.searchable-select-results').forEach(el => el.classList.add('hidden'));
            }
        });

        // Qty - / + buttons (picture style)
        document.addEventListener('click', function (e) {
            const minus = e.target.closest('.qty-minus');
            const plus = e.target.closest('.qty-plus');
            if (!minus && !plus) return;
            const row = e.target.closest('.order-item');
            const q = row.querySelector('.quantity');
            q.value = Math.max(1, (parseInt(q.value) || 1) + (plus ? 1 : -1));
            q.dispatchEvent(new Event('input', { bubbles: true }));
        });

        // Enter flow: every field Enter -> next field, dropdown select -> next.
        function enterFields() {
            return Array.from(orderForm.querySelectorAll('input, select, textarea')).filter(function (el) {
                return el.type !== 'hidden' && !el.disabled && !el.readOnly && el.offsetParent !== null && !el.classList.contains('product-select');
            });
        }
        function focusNextField(current) {
            const fields = enterFields();
            const idx = fields.indexOf(current);
            const next = fields[idx + 1];
            if (next) { next.focus(); if (next.select) next.select(); }
            else if (createOrderBtn) createOrderBtn.focus();
        }
        orderForm.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter') return;
            if (e.target === createOrderBtn) return; // last Enter creates order
            if (e.target.tagName === 'TEXTAREA') return;
            e.preventDefault();
            const wrap = e.target.closest('[data-searchable-select]');
            if (wrap && wrap._chooseFirstVisible) {
                wrap._chooseFirstVisible();
                focusNextField(e.target);
                return;
            }
            if (e.target.id === 'posProductSearch') {
                const first = mainResultsBox.querySelector('div.cursor-pointer');
                if (first) { first.click(); }
                return;
            }
            if (e.target.classList && e.target.classList.contains('product-search')) {
                const row = e.target.closest('.order-item');
                const first = row.querySelector('.product-search-results div');
                if (first) { first.click(); focusNextField(row.querySelector('.quantity')); return; }
                focusNextField(e.target);
                return;
            }
            focusNextField(e.target);
        });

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
</style>
@endsection