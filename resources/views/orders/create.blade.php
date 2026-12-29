@extends('layouts.auth')

@section('content')
<div class="flex justify-center py-6 bg-white-900 min-h-screen">
    <form action="{{ route('orders.store') }}" method="POST"
        class="w-full max-w-5xl bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-6 overflow-y-auto"
        style="max-height: 85vh;">
        @csrf

        {{-- Prevent duplicate order submission --}}
        <input type="hidden" name="order_token" value="{{ session()->getId() }}-{{ \Illuminate\Support\Str::uuid() }}">

        {{-- Header --}}
        <div class="flex justify-between items-center border-b border-slate-700 pb-4 mb-6">
            <a href="{{ route('orders.index') }}"
                class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition shadow-md">
                <i class="fas fa-arrow-left mr-1"></i> Show Orders
            </a>

            <button type="submit" id="create-order-btn"
                class="px-5 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition flex items-center gap-2 shadow-md">
                <i class="fas fa-save"></i>
                <span id="create-order-text">Create Order</span>
            </button>
        </div>

        {{-- Customer, Table & Order Type --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-5">
            <div>
                <label for="customer_name" class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-1.5">
                    Customer Name *
                </label>

                <input type="text" id="customer_name" name="customer_name" list="crmCustomerSuggestions" required
                    value="{{ old('customer_name', !empty($preselectedTable) ? 'Table ' . $preselectedTable : 'Walk-in Guest') }}"
                    class="w-full px-3.5 py-2.5 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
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
                <div class="flex gap-1.5">
                    <input type="text" id="table_number" name="table_number" list="cafeTableSuggestions"
                        value="{{ old('table_number', $preselectedTable ?? '') }}"
                        placeholder="e.g. 1, VIP-1"
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <datalist id="cafeTableSuggestions">
                        @foreach($tables ?? [] as $tbl)
                            <option value="{{ $tbl->code }}">{{ $tbl->name }} ({{ $tbl->section }})</option>
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div>
                <label for="waiter_name" class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-1.5">
                    Waiter
                </label>

                <select id="waiter_name" name="waiter_name"
                    class="w-full px-3.5 py-2.5 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <option value="">Select Waiter</option>
                    @foreach($waiters ?? [] as $waiter)
                        <option value="{{ $waiter->name }}" {{ old('waiter_name') === $waiter->name ? 'selected' : '' }}>{{ $waiter->name }}</option>
                    @endforeach
                </select>
                @if(($waiters ?? collect())->isEmpty())
                    <a href="{{ route('waiters.index') }}" class="text-[11px] text-amber-300 hover:underline">Pehle Waiters page se waiter add karen</a>
                @endif
            </div>

            <div>
                <label for="order_type" class="block text-slate-300 text-xs font-bold uppercase tracking-wider mb-1.5">
                    Order Type
                </label>
                <select id="order_type" name="order_type"
                    class="w-full px-3.5 py-2.5 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <option value="dine_in" selected>Dine In</option>
                    <option value="takeaway">Takeaway</option>
                    <option value="delivery">Delivery</option>
                </select>
            </div>
        </div>

        {{-- Quick-Tap Visual Menu Palette --}}
        <div class="border border-slate-700 rounded-xl p-4 mb-5 bg-slate-900/60">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h6 class="text-slate-200 font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                    <i class="fas fa-bolt text-yellow-500"></i> Quick-Tap Visual Menu
                </h6>
                <input type="text" id="posVisualMenuSearch" placeholder="Instant filter menu items..."
                       class="px-3 py-1.5 text-xs bg-slate-800 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-1 focus:ring-yellow-500 w-56">
            </div>

            <div class="flex gap-1.5 overflow-x-auto pb-2 mb-3" id="posCatTabs">
                <button type="button" onclick="filterPosMenuCat('all', this)"
                        class="pos-cat-tab px-3 py-1 rounded-full text-[11px] font-bold bg-yellow-500 text-slate-900 shrink-0">
                    All Items
                </button>
                @foreach($categories ?? [] as $cat)
                    @if($cat->products->count() > 0)
                        <button type="button" onclick="filterPosMenuCat('{{ $cat->category_id }}', this)"
                                class="pos-cat-tab px-3 py-1 rounded-full text-[11px] font-semibold bg-slate-800 text-slate-300 border border-slate-700 hover:border-yellow-500/50 shrink-0">
                            {{ $cat->name }}
                        </button>
                    @endif
                @endforeach
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2 max-h-48 overflow-y-auto pr-1" id="posVisualGrid">
                @foreach($categories ?? [] as $cat)
                    @foreach($cat->products as $vp)
                        <button type="button"
                                data-cat-id="{{ $cat->category_id }}"
                                data-name="{{ strtolower($vp->name) }}"
                                onclick='quickAddProduct({{ (int)$vp->product_id }}, @json($vp->name), {{ (float)$vp->price }})'
                                class="pos-visual-card text-left p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 hover:border-yellow-500 transition flex flex-col justify-between">
                            <span class="text-xs font-bold text-white line-clamp-2 leading-snug">{{ $vp->name }}</span>
                            <span class="text-[11px] font-extrabold text-amber-400 mt-1">{{ $currency ?? 'Rs' }} {{ number_format($vp->price, 0) }}</span>
                        </button>
                    @endforeach
                @endforeach
            </div>
        </div>

        {{-- Order Items Section --}}
        <div class="border border-yellow-500/30 rounded-xl p-4 mb-6 bg-slate-800">
            <div class="flex justify-between items-center mb-3">
                <h6 class="text-slate-300 font-semibold text-sm flex items-center gap-2">
                    <i class="fas fa-shopping-cart text-yellow-500"></i>
                    Order Items
                </h6>

                <button type="button" id="add-item"
                    class="px-4 py-2 text-sm font-semibold text-slate-900 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition flex items-center gap-2 shadow-md">
                    <i class="fas fa-plus"></i>
                    Add Item
                </button>
            </div>

            <hr class="border-slate-700 mb-4">

            <div id="order-items-container" class="space-y-3">

                {{-- Item Row Template --}}
                <div class="order-item grid grid-cols-12 gap-3 items-center">

                    <div class="col-span-5 relative">
                        <input type="text"
                            class="product-search w-full px-3 py-2 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                            placeholder="Search products..."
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
                        <input type="number"
                            class="quantity w-full px-3 py-2 text-sm bg-slate-700 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500"
                            name="items[0][quantity]"
                            min="1"
                            value="1"
                            required>
                    </div>

                    <div class="col-span-2">
                        <input type="text"
                            class="price w-full px-3 py-2 text-sm bg-slate-700 border border-slate-600 text-slate-300 rounded-lg"
                            readonly
                            placeholder="Price">
                    </div>

                    <div class="col-span-2">
                        <input type="text"
                            class="subtotal w-full px-3 py-2 text-sm bg-slate-700 border border-slate-600 text-yellow-500 rounded-lg font-semibold"
                            name="items[0][subtotal]"
                            readonly
                            value="0.00">
                    </div>

                    <div class="col-span-1 flex justify-center">
                        <button type="button"
                            class="remove-item w-full px-2 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition"
                            title="Remove Item">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>

                </div>

            </div>

            {{-- Payment Method, Charges & Cash Change Calculator --}}
            <div class="mt-5 pt-4 border-t border-slate-700 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-bold text-slate-400 mb-1.5">Payment Method</label>
                        <input type="hidden" name="payment_method" id="payment_method_input" value="cash">
                        <div class="flex flex-wrap gap-2" id="paymentMethodButtons">
                            @foreach([
                                'cash' => ['Cash', 'fa-money-bill-wave'],
                                'card' => ['Card', 'fa-credit-card'],
                                'easypaisa' => ['EasyPaisa', 'fa-mobile-screen'],
                                'jazzcash' => ['JazzCash', 'fa-mobile-screen-button'],
                                'split' => ['Split', 'fa-divide'],
                                'credit' => ['Credit / Due', 'fa-clock'],
                            ] as $mKey => $mMeta)
                                <button type="button"
                                        data-method="{{ $mKey }}"
                                        onclick="selectPaymentMethod('{{ $mKey }}')"
                                        class="pay-method-btn px-3 py-1.5 rounded-lg text-xs font-bold border transition flex items-center gap-1.5 {{ $mKey === 'cash' ? 'bg-yellow-500 text-slate-900 border-yellow-500' : 'bg-slate-700 text-slate-200 border-slate-600 hover:border-yellow-500/60' }}">
                                    <i class="fas {{ $mMeta[1] }}"></i> {{ $mMeta[0] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div id="cashCalculatorRow" class="flex flex-wrap items-center gap-3">
                        <div class="w-44">
                            <label for="cash_received" class="block text-[11px] text-slate-400 mb-1">Cash Received ({{ $currency ?? 'Rs' }})</label>
                            <input type="number" step="0.01" min="0" id="cash_received" name="cash_received"
                                   placeholder="Exact amount"
                                   class="w-full px-3 py-1.5 text-sm bg-slate-900 border border-slate-600 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        </div>
                        <div class="pt-4 flex flex-wrap gap-1.5">
                            <button type="button" onclick="setQuickCash('exact')" class="px-2.5 py-1 rounded bg-slate-700 hover:bg-slate-600 text-[11px] font-semibold text-white">Exact</button>
                            <button type="button" onclick="setQuickCash(500)" class="px-2.5 py-1 rounded bg-slate-700 hover:bg-slate-600 text-[11px] font-semibold text-white">500</button>
                            <button type="button" onclick="setQuickCash(1000)" class="px-2.5 py-1 rounded bg-slate-700 hover:bg-slate-600 text-[11px] font-semibold text-white">1000</button>
                            <button type="button" onclick="setQuickCash(5000)" class="px-2.5 py-1 rounded bg-slate-700 hover:bg-slate-600 text-[11px] font-semibold text-white">5000</button>
                        </div>
                        <div class="ml-auto sm:ml-2 pt-3">
                            <span class="text-[11px] text-slate-400 block">Change Return</span>
                            <span id="change-return-display" class="text-sm font-extrabold text-emerald-400">{{ $currency ?? 'Rs' }} 0.00</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 flex flex-col items-end space-y-2">
                    @if(($taxRate ?? 0) > 0 || ($serviceRate ?? 0) > 0)
                        <div class="text-xs text-slate-300 space-y-0.5 text-right w-full max-w-xs">
                            <div class="flex justify-between"><span>Items Subtotal:</span><span id="items-subtotal-display">{{ $currency ?? 'Rs' }} 0.00</span></div>
                            @if(($taxRate ?? 0) > 0)
                                <div class="flex justify-between text-amber-300"><span>Tax ({{ $taxRate }}%):</span><span id="tax-amount-display">{{ $currency ?? 'Rs' }} 0.00</span></div>
                            @endif
                            @if(($serviceRate ?? 0) > 0)
                                <div class="flex justify-between text-amber-300"><span>Service ({{ $serviceRate }}%):</span><span id="service-amount-display">{{ $currency ?? 'Rs' }} 0.00</span></div>
                            @endif
                        </div>
                    @endif
                    <div class="bg-yellow-500 rounded-xl px-5 py-3 shadow-lg flex justify-between items-center gap-6 w-full max-w-xs">
                        <span class="font-semibold text-slate-900 text-sm uppercase tracking-wide">
                            Grand Total :
                        </span>
                        <span id="total-amount" class="font-bold text-slate-900 text-xl">
                            {{ $currency ?? 'Rs' }} 0.00
                        </span>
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

        // Add item
        document.getElementById('add-item').addEventListener('click', function() {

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
        });


        // Remove item
        document.addEventListener('click', function(e) {

            if (e.target.closest('.remove-item')) {

                if (container.querySelectorAll('.order-item').length > 1) {

                    e.target.closest('.order-item').remove();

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
            }
        });


        // Product search functionality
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

            const matchingOptions = Array.from(select.options).filter(opt =>
                opt.textContent.toLowerCase().includes(term) && opt.value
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
        });


        // Close search results when clicking outside
        document.addEventListener('click', function(e) {

            if (!e.target.classList.contains('product-search')) {

                document.querySelectorAll('.product-search-results')
                    .forEach(el => {
                        el.classList.add('hidden');
                    });

            }
        });


        // Quantity change
        document.addEventListener('change', function(e) {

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
                btn.className = 'pay-method-btn px-3 py-1.5 rounded-lg text-xs font-bold border transition flex items-center gap-1.5 ' +
                    (active
                        ? 'bg-yellow-500 text-slate-900 border-yellow-500'
                        : 'bg-slate-700 text-slate-200 border-slate-600 hover:border-yellow-500/60');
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

        // Quick-Tap Visual Menu Helpers
        window.filterPosMenuCat = function (catId, btn) {
            document.querySelectorAll('.pos-cat-tab').forEach(b => {
                b.className = 'pos-cat-tab px-3 py-1 rounded-full text-[11px] font-semibold bg-slate-800 text-slate-300 border border-slate-700 hover:border-yellow-500/50 shrink-0';
            });
            if (btn) {
                btn.className = 'pos-cat-tab px-3 py-1 rounded-full text-[11px] font-bold bg-yellow-500 text-slate-900 shrink-0';
            }
            const term = (document.getElementById('posVisualMenuSearch')?.value || '').trim().toLowerCase();
            document.querySelectorAll('.pos-visual-card').forEach(card => {
                const cMatch = catId === 'all' || card.getAttribute('data-cat-id') === String(catId);
                const tMatch = !term || (card.getAttribute('data-name') || '').includes(term);
                card.style.display = (cMatch && tMatch) ? '' : 'none';
            });
            window._activePosCat = catId;
        };

        const vSearch = document.getElementById('posVisualMenuSearch');
        if (vSearch) {
            vSearch.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                const activeCat = window._activePosCat || 'all';
                document.querySelectorAll('.pos-visual-card').forEach(card => {
                    const cMatch = activeCat === 'all' || card.getAttribute('data-cat-id') === String(activeCat);
                    const tMatch = !term || (card.getAttribute('data-name') || '').includes(term);
                    card.style.display = (cMatch && tMatch) ? '' : 'none';
                });
            });
        }

        window.quickAddProduct = function (productId, productName, price) {
            const rows = Array.from(container.querySelectorAll('.order-item'));
            // 1. If product already exists in cart, increment qty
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

            // 2. Use first empty row or spawn a new row
            let targetRow = rows.find(r => !r.querySelector('.product-select').value);
            if (!targetRow) {
                document.getElementById('add-item').click();
                const allRows = container.querySelectorAll('.order-item');
                targetRow = allRows[allRows.length - 1];
            }

            targetRow.querySelector('.product-select').value = String(productId);
            targetRow.querySelector('.product-search').value = productName;
            targetRow.querySelector('.product-name').value = productName;
            targetRow.querySelector('.product-price').value = price;
            targetRow.querySelector('.price').value = CURRENCY_SYM + ' ' + parseFloat(price).toFixed(2);
            targetRow.querySelector('.quantity').value = 1;
            targetRow.querySelector('.subtotal').value = parseFloat(price).toFixed(2);
            calculateTotal();
        };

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