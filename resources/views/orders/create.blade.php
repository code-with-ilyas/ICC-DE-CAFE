@extends('layouts.auth')

@section('pos_full_width', '1')

@section('content')
{{-- Design 1 exact style: self-contained CSS so the page matches the picture
     even when the Vite/Tailwind build has not been run on Laragon. --}}
<style>
.pos1{background:#0f172a;height:100dvh;overflow:hidden;width:100%;font-family:inherit;color:#fff}
.pos1 *{box-sizing:border-box}
.pos1 .hidden{display:none!important}
.pos1-form{width:100%;max-width:none;margin:0;padding:12px 20px 14px}
.pos1-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px}
.pos1-brand{font-size:21px;font-weight:800;letter-spacing:.2px;line-height:1.15;color:#fff}
.pos1-sub{color:#facc15;font-weight:700;font-size:12px;margin-top:1px}
.pos1-head-btns{display:flex;gap:10px;align-items:center}
.pos1-btn-outline{display:inline-block;padding:8px 20px;border:1px solid #eab308;border-radius:10px;color:#fff;font-size:14px;font-weight:700;text-decoration:none;background:transparent}
.pos1-btn-outline:hover{background:rgba(234,179,8,.12);color:#fff}
.pos1-btn-yellow{display:inline-flex;align-items:center;gap:8px;padding:8px 22px;border:0;border-radius:10px;background:#facc15;color:#0f172a;font-size:14px;font-weight:800;cursor:pointer}
.pos1-btn-yellow:hover{background:#fde047}
.pos1-fields{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:12px}
.pos1-label{display:block;color:#94a3b8;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px}
.pos1-input{width:100%;padding:9px 12px;font-size:14px;font-weight:600;background:#1e293b;border:1px solid #334155;color:#fff;border-radius:10px;outline:none}
.pos1-input:focus{border-color:#facc15;box-shadow:0 0 0 2px rgba(250,204,21,.35)}
.pos1-input::placeholder{color:#64748b;font-weight:500}
.pos1-select-wrap{position:relative}
.pos1-select-wrap .pos1-input{padding-right:34px}
.pos1-chev{position:absolute;right:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:11px;pointer-events:none}
.pos1-dropdown{position:absolute;top:100%;left:0;width:100%;background:#0f172a;border:1px solid rgba(234,179,8,.65);border-radius:12px;box-shadow:0 24px 48px rgba(0,0,0,.55);margin-top:5px;z-index:60;max-height:264px;overflow-y:auto}
.pos1-option{display:block;width:100%;text-align:left;padding:10px 16px;font-size:14px;color:#fff;background:transparent;border:0;cursor:pointer}
.pos1-option:hover{background:rgba(234,179,8,.18)}
.pos1-option .muted{color:#94a3b8}
.pos1-main{display:grid;grid-template-columns:7fr 3fr;gap:12px;align-items:stretch}
.pos1-card{background:#1e293b;border:1px solid #334155;border-radius:14px;padding:14px;height:calc(100dvh - 178px);min-height:360px;overflow:hidden}
#order-items-container{overflow-y:auto;max-height:calc(100% - 112px);padding-right:4px;scrollbar-width:thin}
.pos1-card-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:9px}
.pos1-card-title{font-size:13px;font-weight:800;letter-spacing:.06em;color:#e2e8f0;text-transform:uppercase}
.pos1-count{font-size:12px;font-weight:700;color:#94a3b8}
.pos1-search-wrap{position:relative;margin-bottom:10px}
.pos1-search{width:100%;padding:10px 40px 10px 14px;font-size:14px;font-weight:600;background:#0f172a;border:2px solid #facc15;color:#fff;border-radius:12px;outline:none}
.pos1-search::placeholder{color:#64748b;font-weight:500}
.pos1-search-chev{position:absolute;right:16px;top:50%;transform:translateY(-50%);color:#facc15;font-size:12px;pointer-events:none}
.pos1-results{position:absolute;top:100%;left:0;width:100%;background:#0f172a;border:1px solid #eab308;border-radius:12px;box-shadow:0 24px 48px rgba(0,0,0,.55);margin-top:5px;z-index:60;max-height:300px;overflow-y:auto;padding:6px}
.pos1-results-head{color:#facc15;font-size:12px;font-weight:700;padding:6px 10px}
.pos1-result{display:flex;justify-content:space-between;align-items:center;gap:14px;padding:10px 12px;border-radius:9px;cursor:pointer;color:#fff;font-size:14px}
.pos1-result:hover{background:rgba(234,179,8,.16)}
.pos1-result .rname{font-weight:700}
.pos1-result .rprice{color:#facc15;font-weight:800;white-space:nowrap}
.pos1-result .rplus{color:#facc15;font-weight:800}
.pos1-cart-head,.pos1-row{display:grid;grid-template-columns:1fr 112px 92px 112px 38px;gap:14px;align-items:center}
.pos1-cart-head{padding:0 2px 6px;color:#94a3b8;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em}
.pos1-row{padding:5px 2px}
.pos1-item-name{width:100%;padding:6px 2px;font-size:15px;font-weight:700;background:transparent;border:0;color:#fff;outline:none}
.pos1-item-name::placeholder{color:#64748b;font-weight:500}
.pos1-qty{display:flex;align-items:center;background:#0f172a;border:1px solid #334155;border-radius:9px;overflow:hidden}
.pos1-qty button{padding:6px 10px;background:transparent;border:0;color:#fff;font-weight:800;font-size:15px;cursor:pointer}
.pos1-qty button:hover{color:#facc15}
.pos1-qty input{width:100%;min-width:0;padding:6px 2px;text-align:center;font-size:14px;font-weight:700;background:transparent;border:0;color:#fff;outline:none;-moz-appearance:textfield;appearance:textfield}
.pos1-qty input::-webkit-inner-spin-button,.pos1-qty input::-webkit-outer-spin-button{-webkit-appearance:none;margin:0}
.pos1-price{width:100%;padding:6px 2px;font-size:14px;background:transparent;border:0;color:#e2e8f0;outline:none}
.pos1-subtotal{width:100%;padding:6px 2px;font-size:15px;font-weight:800;background:transparent;border:0;color:#facc15;outline:none}
.pos1-del{padding:6px;background:transparent;border:0;color:#ef4444;font-size:16px;cursor:pointer;text-align:center}
.pos1-del:hover{color:#f87171}
.pos1-pay-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-bottom:10px}
.pos1-pay-btn{padding:8px 5px;border-radius:9px;font-size:12.5px;font-weight:800;border:1px solid #334155;background:#0f172a;color:#fff;cursor:pointer}
.pos1-pay-btn:hover{border-color:#facc15}
.pos1-pay-btn.active{background:#facc15;color:#0f172a;border-color:#facc15}
.pos1-cash{margin-top:16px}
.pos1-cash-input{width:100%;padding:10px 12px;font-size:16px;font-weight:700;background:#0f172a;border:1px solid #334155;color:#fff;border-radius:11px;outline:none}
.pos1-cash-input:focus{border-color:#facc15;box-shadow:0 0 0 2px rgba(250,204,21,.35)}
.pos1-quick{display:flex;gap:6px;margin-top:7px}
.pos1-quick button{flex:1;padding:7px 4px;border-radius:9px;background:#0f172a;border:1px solid #334155;color:#fff;font-size:12.5px;font-weight:700;cursor:pointer}
.pos1-quick button:hover{border-color:#facc15}
.pos1-line{display:flex;justify-content:space-between;align-items:center;margin-top:10px;font-size:13px;color:#94a3b8}
.pos1-change{font-size:16px;font-weight:800;color:#34d399}
.pos1-sub-line{display:flex;justify-content:space-between;margin-top:7px;font-size:13px;color:#cbd5e1}
.pos1-grand{display:flex;justify-content:space-between;align-items:center;gap:18px;width:100%;background:#facc15;border-radius:12px;padding:11px 16px;margin-top:10px}
.pos1-grand .glabel{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.05em;color:#0f172a}
.pos1-grand .gamount{font-size:22px;font-weight:800;color:#0f172a;white-space:nowrap}
.pos1-waiter-hint{font-size:11px;color:#fcd34d;text-decoration:none}
@media(max-width:1100px){.pos1{height:auto;overflow:visible}.pos1-fields{grid-template-columns:repeat(2,1fr)}.pos1-main{grid-template-columns:1fr}.pos1-card{height:auto;min-height:0;overflow:visible}#order-items-container{max-height:none;overflow:visible}.pos1-cash{margin-top:14px}}
@media(max-width:640px){.pos1-form{padding:16px 14px 28px}.pos1-fields{grid-template-columns:1fr}.pos1-cart-head{display:none}.pos1-row{grid-template-columns:1fr 104px 38px}.pos1-price-cell,.pos1-sub-cell{display:none}}
</style>
<div class="pos1">
    <form action="{{ route('orders.store') }}" method="POST" class="pos1-form" id="posSaleForm">
        @csrf
        <input type="hidden" name="order_token" value="{{ session()->getId() }}-{{ \Illuminate\Support\Str::uuid() }}">

        <div class="pos1-head">
            <div>
                <div class="pos1-brand">{{ \App\Models\CafeSetting::brandName() }}</div>
                <div class="pos1-sub">POS Sale</div>
            </div>
            <div class="pos1-head-btns">
                <a href="{{ route('orders.index') }}" class="pos1-btn-outline">Show Orders</a>
                <button type="submit" id="create-order-btn" class="pos1-btn-yellow">
                    <i class="fas fa-save"></i>
                    <span id="create-order-text">Create Order</span>
                </button>
            </div>
        </div>

        <div class="pos1-fields">
            <div>
                <label for="customer_name" class="pos1-label">Customer Name *</label>
                <input type="text" id="customer_name" name="customer_name" list="crmCustomerSuggestions" required
                    value="{{ old('customer_name', !empty($preselectedTable) ? 'Table ' . $preselectedTable : 'Walk-in Guest') }}"
                    class="pos1-input">
                <datalist id="crmCustomerSuggestions">
                    @foreach($crmCustomers ?? [] as $cc)
                        <option value="{{ $cc->name }}">{{ $cc->name }}{{ $cc->phone ? ' (' . $cc->phone . ')' : '' }}</option>
                    @endforeach
                </datalist>
            </div>

            <div>
                <label for="table_search" class="pos1-label">Table Number</label>
                <div class="pos1-select-wrap searchable-select" data-searchable-select>
                    <input type="hidden" id="table_number" name="table_number" value="{{ old('table_number', $preselectedTable ?? '') }}">
                    <input type="text" id="table_search" autocomplete="off" placeholder="Select Table"
                        value="{{ old('table_number', $preselectedTable ?? '') }}"
                        class="searchable-select-input pos1-input">
                    <i class="fas fa-chevron-down pos1-chev"></i>
                    <div class="searchable-select-results pos1-dropdown hidden">
                        <button type="button" class="searchable-select-option pos1-option" data-value="" data-label="" data-search="">No Table</button>
                        @foreach($tables ?? [] as $tbl)
                            <button type="button" class="searchable-select-option pos1-option" data-value="{{ $tbl->code }}" data-label="{{ $tbl->code }}" data-search="{{ strtolower($tbl->code . ' ' . $tbl->name . ' ' . $tbl->section) }}">{{ $tbl->code }} <span class="muted">— {{ $tbl->name }}{{ $tbl->section ? ' (' . $tbl->section . ')' : '' }}</span></button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div>
                <label for="waiter_search" class="pos1-label">Waiter</label>
                <div class="pos1-select-wrap searchable-select" data-searchable-select>
                    <input type="hidden" id="waiter_name" name="waiter_name" value="{{ old('waiter_name', '') }}">
                    <input type="text" id="waiter_search" autocomplete="off" placeholder="Select Waiter"
                        value="{{ old('waiter_name', '') }}"
                        class="searchable-select-input pos1-input">
                    <i class="fas fa-chevron-down pos1-chev"></i>
                    <div class="searchable-select-results pos1-dropdown hidden">
                        <button type="button" class="searchable-select-option pos1-option" data-value="" data-label="" data-search="">Select Waiter</button>
                        @foreach($waiters ?? [] as $waiter)
                            <button type="button" class="searchable-select-option pos1-option" data-value="{{ $waiter->name }}" data-label="{{ $waiter->name }}" data-search="{{ strtolower($waiter->name) }}">{{ $waiter->name }}</button>
                        @endforeach
                    </div>
                </div>
                @if(($waiters ?? collect())->isEmpty())
                    <a href="{{ route('waiters.index') }}" class="pos1-waiter-hint">Pehle Waiters page se waiter add karen</a>
                @endif
            </div>

            <div>
                <label for="order_type_search" class="pos1-label">Order Type</label>
                <div class="pos1-select-wrap searchable-select" data-searchable-select>
                    <input type="hidden" id="order_type" name="order_type" value="{{ old('order_type', 'dine_in') }}">
                    <input type="text" id="order_type_search" autocomplete="off" placeholder="Select Order Type"
                        value="{{ ['dine_in' => 'Dine In', 'takeaway' => 'Takeaway', 'delivery' => 'Delivery'][old('order_type', 'dine_in')] ?? 'Dine In' }}"
                        class="searchable-select-input pos1-input">
                    <i class="fas fa-chevron-down pos1-chev"></i>
                    <div class="searchable-select-results pos1-dropdown hidden">
                        <button type="button" class="searchable-select-option pos1-option" data-value="dine_in" data-label="Dine In" data-search="dine in dining">Dine In</button>
                        <button type="button" class="searchable-select-option pos1-option" data-value="takeaway" data-label="Takeaway" data-search="takeaway take away">Takeaway</button>
                        <button type="button" class="searchable-select-option pos1-option" data-value="delivery" data-label="Delivery" data-search="delivery">Delivery</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos1-main">
            <div class="pos1-card">
                <div class="pos1-card-head">
                    <span class="pos1-card-title">Order Items</span>
                    <span id="posItemsCount" class="pos1-count">0 items</span>
                </div>

                <div class="pos1-search-wrap">
                    <input type="text" id="posProductSearch" autocomplete="off" placeholder="Search product by name..."
                        class="pos1-search">
                    <i class="fas fa-chevron-down pos1-search-chev"></i>
                    <div id="posProductResults" class="pos1-results hidden"></div>
                </div>

                <div class="pos1-cart-head">
                    <div>Item</div><div>Qty</div><div>Price</div><div>Subtotal</div><div></div>
                </div>

                <div id="order-items-container">
                    <div class="order-item pos1-row">
                        <div style="position:relative;min-width:0">
                            <input type="text" class="product-search pos1-item-name"
                                placeholder="Search product by name..." autocomplete="off">
                            <select class="product-select hidden" name="items[0][product_id]" required>
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->product_id }}" data-price="{{ $product->price }}">
                                        {{ $product->name }} - Rs {{ number_format($product->price, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="product-search-results pos1-dropdown hidden"></div>
                            <input type="hidden" name="items[0][product_name]" class="product-name">
                            <input type="hidden" name="items[0][price]" class="product-price">
                        </div>
                        <div class="pos1-qty">
                            <button type="button" class="qty-minus">−</button>
                            <input type="number" class="quantity" name="items[0][quantity]" min="1" value="1" required>
                            <button type="button" class="qty-plus">+</button>
                        </div>
                        <div class="pos1-price-cell">
                            <input type="text" class="price pos1-price" readonly placeholder="Price">
                        </div>
                        <div class="pos1-sub-cell">
                            <input type="text" class="subtotal pos1-subtotal" name="items[0][subtotal]" readonly value="0.00">
                        </div>
                        <div>
                            <button type="button" class="remove-item pos1-del" title="Remove Item">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pos1-card">
                <div class="pos1-card-head">
                    <span class="pos1-card-title">Payment</span>
                </div>
                <input type="hidden" name="payment_method" id="payment_method_input" value="cash">
                <div class="pos1-pay-grid" id="paymentMethodButtons">
                    @foreach([
                        'cash' => 'Cash',
                        'card' => 'Card',
                        'easypaisa' => 'EasyPaisa',
                        'jazzcash' => 'JazzCash',
                        'split' => 'Split',
                        'credit' => 'Credit',
                    ] as $mKey => $mLabel)
                        <button type="button" data-method="{{ $mKey }}"
                                onclick="selectPaymentMethod('{{ $mKey }}')"
                                class="pay-method-btn pos1-pay-btn {{ $mKey === 'cash' ? 'active' : '' }}">
                            {{ $mLabel }}
                        </button>
                    @endforeach
                </div>

                <div id="cashCalculatorRow" class="pos1-cash">
                    <label for="cash_received" class="pos1-label">Cash Received ({{ $currency ?? 'Rs' }})</label>
                    <input type="number" step="0.01" min="0" id="cash_received" name="cash_received"
                           placeholder="Exact amount" class="pos1-cash-input">
                    <div class="pos1-quick">
                        <button type="button" onclick="setQuickCash('exact')">Exact</button>
                        <button type="button" onclick="setQuickCash(500)">500</button>
                        <button type="button" onclick="setQuickCash(1000)">1000</button>
                        <button type="button" onclick="setQuickCash(5000)">5000</button>
                    </div>
                    <div class="pos1-line">
                        <span>Change Return</span>
                        <span id="change-return-display" class="pos1-change">{{ $currency ?? 'Rs' }} 0.00</span>
                    </div>
                </div>

                <div class="pos1-sub-line">
                    <span>Items Subtotal:</span>
                    <span id="items-subtotal-display">{{ $currency ?? 'Rs' }} 0.00</span>
                </div>
                @if(($taxRate ?? 0) > 0)
                    <div class="pos1-sub-line">
                        <span>Tax ({{ $taxRate }}%):</span>
                        <span id="tax-amount-display">{{ $currency ?? 'Rs' }} 0.00</span>
                    </div>
                @endif
                @if(($serviceRate ?? 0) > 0)
                    <div class="pos1-sub-line">
                        <span>Service ({{ $serviceRate }}%):</span>
                        <span id="service-amount-display">{{ $currency ?? 'Rs' }} 0.00</span>
                    </div>
                @endif
                <div class="pos1-grand">
                    <span class="glabel">Grand Total</span>
                    <span id="total-amount" class="gamount">{{ $currency ?? 'Rs' }} 0.00</span>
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

                div.className = 'pos1-option'; div.style.cursor='pointer';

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
                btn.className = 'pay-method-btn pos1-pay-btn' + (active ? ' active' : '');
            });
            const calcRow = document.getElementById('cashCalculatorRow');
            if (calcRow) {
                calcRow.style.display = (method === 'cash' || method === 'split') ? 'block' : 'none';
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
                mainResultsBox.innerHTML = '<div class="pos1-results-head">No product found</div>';
            }
            if (matches.length) { const hd=document.createElement('div'); hd.className='pos1-results-head'; hd.textContent='Select item - click karte hi cart mein add ho jayega'; mainResultsBox.appendChild(hd); }
            matches.forEach(pr => {
                const div = document.createElement('div');
                div.className = 'pos1-result';
                const nameSpan = document.createElement('span');
                nameSpan.className = 'rname';
                nameSpan.textContent = pr.name;
                const priceSpan = document.createElement('span');
                priceSpan.className = 'rprice';
                priceSpan.textContent = CURRENCY_SYM + ' ' + pr.price.toFixed(2);
                const plusSpan = document.createElement('span');
                plusSpan.className = 'rplus';
                plusSpan.textContent = '+';
                div.appendChild(nameSpan);
                div.appendChild(priceSpan);
                div.appendChild(plusSpan);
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
                const first = mainResultsBox.querySelector('.pos1-result');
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

@endsection
