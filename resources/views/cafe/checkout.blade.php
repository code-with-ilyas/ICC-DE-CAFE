<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ \App\Models\CafeSetting::brandName() }} | Checkout</title>
    <link rel="icon" type="image/png" href="{{ \App\Models\CafeSetting::faviconUrl() }}">

    <!-- Tailwind CSS v3 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif; }
    </style>
    @include('partials.theme_styles')
    <style>
        body {
            background: var(--t-bg) !important;
            min-height: 100vh;
            color: var(--t-text) !important;
        }
        .checkout-card {
            background: var(--t-surface) !important;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            border: 1px solid var(--t-border) !important;
        }
        .checkout-header {
            background: var(--t-surface-2) !important;
            color: var(--t-text) !important;
            padding: 24px 28px;
            border-bottom: 1px solid var(--t-accent) !important;
        }
        .form-section {
            padding: 28px;
            border-bottom: 1px solid var(--t-border) !important;
        }
        .form-section h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--t-accent-2) !important;
        }
        .form-control, .form-select {
            border-radius: 14px;
            border: 1.5px solid var(--t-border) !important;
            background: var(--t-input-bg) !important;
            padding: 12px 16px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            color: var(--t-text) !important;
        }
        .order-summary {
            background: var(--t-surface) !important;
            border-radius: 20px;
            padding: 24px;
            position: sticky;
            top: 20px;
            border: 1px solid var(--t-border) !important;
        }
        .payment-option, .order-type-option {
            border: 2px solid var(--t-border) !important;
            border-radius: 16px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--t-surface-2) !important;
        }
        .payment-option.selected, .order-type-option.selected {
            border-color: var(--t-accent) !important;
        }
        .btn-submit {
            background: linear-gradient(135deg, var(--t-accent-2) 0%, var(--t-accent) 100%) !important;
            color: var(--t-accent-ink) !important;
            border: none;
            padding: 16px;
            border-radius: 60px;
            font-weight: 700;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(234, 179, 8, 0.3);
        }

        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .loading.show {
            display: flex;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(234, 179, 8, 0.3);
            border-radius: 50%;
            border-top-color: #eab308;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .success-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 20000;
            display: none;
            justify-content: center;
            align-items: center;
        }

        .success-modal.show {
            display: flex;
        }

        .success-content {
            background: #1e293b;
            border-radius: 32px;
            padding: 40px;
            text-align: center;
            max-width: 400px;
            animation: bounceIn 0.5s ease;
            border: 1px solid #eab308;
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.3);
                opacity: 0;
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .checkmark-circle {
            width: 80px;
            height: 80px;
            background: #eab308;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .checkmark-circle i {
            font-size: 45px;
            color: #0f172a;
        }

        .order-number-box {
            background: #0f172a;
            padding: 15px;
            border-radius: 16px;
            margin: 20px 0;
            border: 1px solid #334155;
        }

        .order-number-box p:first-child {
            color: #eab308;
        }

        .order-number-box p:last-child {
            color: #fef08a;
        }

        .btn-custom {
            background: linear-gradient(135deg, #eab308 0%, #ca8a04 100%);
            color: #0f172a;
            padding: 12px 25px;
            border-radius: 60px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            margin: 5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(234, 179, 8, 0.3);
        }

        .btn-secondary-custom {
            background: #334155;
            color: white;
            padding: 12px 25px;
            border-radius: 60px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            margin: 5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-secondary-custom:hover {
            background: #475569;
            transform: translateY(-2px);
        }

        .toast-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #eab308;
            color: #0f172a;
            padding: 14px 28px;
            border-radius: 60px;
            z-index: 10000;
            display: none;
            animation: slideIn 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            font-weight: 500;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 768px) {
            .order-summary {
                margin-top: 20px;
            }

            .form-section {
                padding: 20px;
            }

            .nav-links {
                gap: 1rem !important;
            }

            .nav-links a {
                font-size: 0.9rem;
            }
        }

        .cart-item-removable {
            position: relative;
            transition: all 0.2s ease;
        }

        .cart-item-removable:hover {
            background: #0f172a;
        }

        .refresh-cart-btn {
            background: #eab308;
            color: #0f172a;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 600;
        }

        .refresh-cart-btn:hover {
            background: #ca8a04;
            transform: scale(1.02);
        }
    </style>
</head>

<body>

    <!-- FORCE CART SYNC ON PAGE LOAD -->
    <script>
        (async function() {
            try {
                const response = await fetch('{{ route("cafe.get.cart") }}?force=' + Date.now());
                const data = await response.json();
                console.log('Checkout page - Cart loaded:', data);

                if (!data.cart || Object.keys(data.cart).length === 0) {
                    const warningDiv = document.createElement('div');
                    warningDiv.className = 'fixed top-20 left-1/2 transform -translate-x-1/2 bg-red-600 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                    warningDiv.innerHTML = '⚠️ Your cart is empty! <a href="/cafe/menu" class="underline font-bold">Go to Menu</a>';
                    document.body.appendChild(warningDiv);
                    setTimeout(() => warningDiv.remove(), 5000);
                }
            } catch (e) {
                console.error('Cart sync error:', e);
            }
        })();
    </script>

    <!-- Unified Navigation -->
    <nav class="sticky top-0 z-50 t-nav backdrop-blur-xl border-b t-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl p-0.5 shadow-lg" style="background: linear-gradient(135deg, var(--t-accent-2), var(--t-accent));">
                    <img src="{{ \App\Models\CafeSetting::logoUrl() }}" alt="{{ \App\Models\CafeSetting::brandName() }}"
                         class="w-full h-full rounded-[14px] object-cover t-bg">
                </div>
                <div>
                    <div class="text-xl font-extrabold t-text tracking-tight leading-none">
                        {{ \App\Models\CafeSetting::brandName() }}
                    </div>
                    <div class="text-[11px] uppercase tracking-widest t-text-muted mt-1">Secure Checkout</div>
                </div>
            </a>
            <div class="flex items-center gap-3 nav-links">
                <a class="t-btn-secondary px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition flex items-center gap-2" href="{{ route('cafe.menu') }}">
                    <i class="fas fa-utensils t-accent"></i> <span>Cafe Menu</span>
                </a>
                <a class="t-btn-secondary px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition flex items-center gap-2" href="{{ route('cafe.track.order') }}">
                    <i class="fas fa-location-dot t-accent"></i> <span>Track Order</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading">
        <div class="spinner"></div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="success-modal">
        <div class="success-content">
            <div class="checkmark-circle">
                <i class="fas fa-check"></i>
            </div>
            <h2 style="color: #eab308;">Order Placed Successfully!</h2>
            <p style="color: #94a3b8; margin-bottom: 15px;">Thank you for ordering from ICC De Cafe!</p>
            <div class="order-number-box">
                <p style="font-size: 12px; margin-bottom: 5px; font-weight: 600;">Order Number</p>
                <p style="font-size: 28px; font-weight: 800;" id="successOrderNumber">-</p>
            </div>
            <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <button onclick="closeSuccessModalAndStay()" class="btn-custom"><i class="fas fa-shopping-bag me-2"></i>Order More</button>
                <button onclick="clearCartAndReload()" class="btn-secondary-custom"><i class="fas fa-sync me-2"></i>Start Fresh</button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-6 md:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Checkout Form - Left Side -->
            <div class="lg:col-span-7">
                <div class="checkout-card">
                    <div class="checkout-header">
                        <h2 class="text-2xl font-bold mb-0"><i class="fas fa-clipboard-list mr-2 text-yellow-500"></i>Complete Your Order</h2>
                        <p class="text-slate-400 mt-1 text-sm">Please fill in your details to place order</p>
                    </div>

                    <form id="checkoutForm" action="{{ route('cafe.place.order') }}" method="POST">
                        @csrf

                        <!-- Customer Information -->
                        <div class="form-section">
                            <h3><i class="fas fa-user mr-2"></i>Customer Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-slate-300 mb-2">Full Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="customer_name" class="form-control w-full" required placeholder="Enter your full name">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-300 mb-2">Phone Number <span class="text-red-500">*</span></label>
                                    <input type="tel" name="customer_phone" class="form-control w-full" required placeholder="03XXXXXXXXX">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-bold text-slate-300 mb-2">Email (Optional)</label>
                                    <input type="email" name="customer_email" class="form-control w-full" placeholder="your@email.com">
                                </div>
                            </div>
                        </div>

                        <!-- Order Type -->
                        <div class="form-section">
                            <h3><i class="fas fa-truck mr-2"></i>Order Type</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="order-type-option text-center" data-type="takeaway" onclick="selectOrderType('takeaway')">
                                    <i class="fas fa-box"></i>
                                    <h5 class="font-bold mt-1 mb-0">Takeaway</h5>
                                    <p class="text-xs mt-1">Pick up from store</p>
                                </div>
                                <div class="order-type-option text-center" data-type="dine_in" onclick="selectOrderType('dine_in')">
                                    <i class="fas fa-utensils"></i>
                                    <h5 class="font-bold mt-1 mb-0">Dine In</h5>
                                    <p class="text-xs mt-1">Eat at restaurant</p>
                                </div>
                                <div class="order-type-option text-center" data-type="delivery" onclick="selectOrderType('delivery')">
                                    <i class="fas fa-motorcycle"></i>
                                    <h5 class="font-bold mt-1 mb-0">Delivery</h5>
                                    <p class="text-xs mt-1">Delivered to door</p>
                                </div>
                            </div>
                            <input type="hidden" name="order_type" id="order_type" value="takeaway">

                            <!-- Table Number Field (Dine In) -->
                            <div id="tableNumberField" class="mt-4" style="display: none;">
                                <label class="block text-sm font-bold text-slate-300 mb-2">Table Number <span class="text-red-500">*</span></label>
                                <input type="text" name="table_number" class="form-control w-full" placeholder="Enter table number">
                            </div>

                            <!-- Delivery Address Field (Delivery) -->
                            <div id="deliveryAddressField" class="mt-4" style="display: none;">
                                <label class="block text-sm font-bold text-slate-300 mb-2">Delivery Address <span class="text-red-500">*</span></label>
                                <textarea name="delivery_address" class="form-control w-full" rows="3" placeholder="Enter your complete delivery address"></textarea>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="form-section">
                            <h3><i class="fas fa-credit-card mr-2"></i>Payment Method</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="payment-option" data-method="cash" onclick="selectPayment('cash')">
                                    <div class="flex items-center gap-2">
                                        <input class="form-check-input w-4 h-4 accent-yellow-500" type="radio" name="payment_method" value="cash" checked>
                                        <label class="font-bold cursor-pointer text-slate-300">💵 Cash</label>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-2 ml-6">Pay when you receive</p>
                                </div>
                                <div class="payment-option" data-method="card" onclick="selectPayment('card')">
                                    <div class="flex items-center gap-2">
                                        <input class="form-check-input w-4 h-4 accent-yellow-500" type="radio" name="payment_method" value="card">
                                        <label class="font-bold cursor-pointer text-slate-300">💳 Card</label>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-2 ml-6">Pay with card</p>
                                </div>
                                <div class="payment-option" data-method="online" onclick="selectPayment('online')">
                                    <div class="flex items-center gap-2">
                                        <input class="form-check-input w-4 h-4 accent-yellow-500" type="radio" name="payment_method" value="online">
                                        <label class="font-bold cursor-pointer text-slate-300">📱 Online</label>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-2 ml-6">Mobile banking</p>
                                </div>
                            </div>
                        </div>

                        <!-- Special Instructions -->
                        <div class="form-section">
                            <h3><i class="fas fa-pencil-alt mr-2"></i>Special Instructions</h3>
                            <textarea name="special_instructions" class="form-control w-full" rows="2" placeholder="Any special requests? (e.g., no onions, extra sauce, etc.)"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="p-6">
                            <button type="submit" class="btn-submit"><i class="fas fa-check-circle mr-2"></i>Place Order</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Summary - Right Side -->
            <div class="lg:col-span-5">
                <div class="order-summary">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xl font-bold t-text"><i class="fas fa-shopping-cart mr-2 t-accent"></i>Order Summary</h4>
                        <button onclick="refreshCart()" class="t-btn-primary px-4 py-1.5 rounded-full text-xs font-bold">
                            <i class="fas fa-sync-alt mr-1"></i> Refresh
                        </button>
                    </div>
                    <div id="cartItemsList">
                        <div class="text-center py-8">
                            <i class="fas fa-spinner fa-spin text-3xl t-accent"></i>
                            <p class="t-text-muted mt-3">Loading cart...</p>
                        </div>
                    </div>
                    <hr class="my-4 t-border">
                    <div class="flex justify-between mb-2">
                        <span class="t-text-muted">Subtotal:</span>
                        <strong id="subtotal" class="t-text">Rs 0.00</strong>
                    </div>
                    <div id="deliveryChargeRow" class="flex justify-between mb-2">
                        <span class="t-text-muted">Delivery Charge:</span>
                        <strong id="deliveryCharge" class="t-text">Rs 0.00</strong>
                    </div>
                    <hr class="my-3 t-border">
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold t-text">Total:</span>
                        <strong class="text-2xl font-black t-accent" id="total">Rs 0.00</strong>
                    </div>

                    <!-- Cart Status Info -->
                    <div id="cartEmptyWarning" class="mt-4 p-3 bg-red-500/10 border border-red-500/30 rounded-lg hidden">
                        <p class="text-red-400 text-sm text-center">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Your cart is empty! <a href="{{ route('cafe.menu') }}" class="underline font-bold text-yellow-500">Browse Menu</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastMsg" class="toast-notification"></div>

    <script>
        let cartData = {};

        document.addEventListener('DOMContentLoaded', function() {
            loadCart(true);
            setTimeout(() => {
                document.querySelector('.order-type-option[data-type="takeaway"]').classList.add('selected');
                document.querySelector('.payment-option[data-method="cash"]').classList.add('selected');
            }, 100);
        });

        async function loadCart(showLoading = true) {
            try {
                const timestamp = Date.now();
                const response = await fetch('{{ route("cafe.get.cart") }}?nocache=' + timestamp, {
                    method: 'GET',
                    headers: {
                        'Cache-Control': 'no-cache, no-store, must-revalidate',
                        'Pragma': 'no-cache',
                        'Expires': '0'
                    }
                });
                const data = await response.json();

                console.log('LOADED CART:', data);

                if (data.cart && typeof data.cart === 'object') {
                    cartData = data.cart;
                } else {
                    cartData = {};
                }

                updateOrderSummary();

                if (Object.keys(cartData).length === 0) {
                    document.getElementById('cartEmptyWarning').classList.remove('hidden');
                } else {
                    document.getElementById('cartEmptyWarning').classList.add('hidden');
                }

            } catch (error) {
                console.error('Error loading cart:', error);
                document.getElementById('cartItemsList').innerHTML = '<div class="text-center py-8 text-red-400">Error loading cart. <button onclick="refreshCart()" class="underline text-yellow-500">Click to Refresh</button></div>';
            }
        }

        window.refreshCart = function() {
            loadCart(true);
            showToast('Refreshing cart...', 'info');
        };

        function updateOrderSummary() {
            const items = Object.values(cartData);
            const itemsListDiv = document.getElementById('cartItemsList');
            const emptyWarning = document.getElementById('cartEmptyWarning');

            if (items.length === 0) {
                itemsListDiv.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-shopping-basket text-5xl text-slate-600 mb-3"></i>
                        <p class="text-slate-400 font-medium">Your cart is empty</p>
                        <a href="{{ route('cafe.menu') }}" class="inline-block mt-3 px-4 py-2 bg-yellow-500 text-slate-900 rounded-full text-sm font-semibold hover:bg-yellow-600 transition">Browse Menu</a>
                    </div>
                `;
                if (emptyWarning) emptyWarning.classList.remove('hidden');
                updateTotals();
                return;
            }

            if (emptyWarning) emptyWarning.classList.add('hidden');

            let itemsHtml = '<div class="space-y-3">';
            items.forEach(item => {
                const itemTotal = (item.price * item.quantity).toFixed(2);
                itemsHtml += `
                    <div class="cart-item-removable flex justify-between items-start pb-3 border-b t-border">
                        <div class="flex-1">
                            <h6 class="font-bold t-text mb-1">${escapeHtml(item.name)}</h6>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-yellow-500 font-semibold">Quantity: ${item.quantity}</span>
                                <span class="text-xs text-slate-500">× Rs ${parseFloat(item.price).toFixed(2)}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <strong class="text-yellow-500 text-lg">Rs ${itemTotal}</strong>
                        </div>
                    </div>
                `;
            });
            itemsHtml += '</div>';
            itemsListDiv.innerHTML = itemsHtml;
            updateTotals();
        }

        function updateTotals() {
            const items = Object.values(cartData);
            const subtotal = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const orderType = document.getElementById('order_type').value;
            const deliveryCharge = orderType === 'delivery' ? 50 : 0;
            const total = subtotal + deliveryCharge;

            document.getElementById('subtotal').innerText = `Rs ${subtotal.toFixed(2)}`;
            document.getElementById('deliveryCharge').innerText = `Rs ${deliveryCharge.toFixed(2)}`;
            document.getElementById('total').innerText = `Rs ${total.toFixed(2)}`;
        }

        function selectOrderType(type) {
            document.getElementById('order_type').value = type;
            document.querySelectorAll('.order-type-option').forEach(option => option.classList.remove('selected'));
            document.querySelector(`.order-type-option[data-type="${type}"]`).classList.add('selected');

            const tableField = document.getElementById('tableNumberField');
            const deliveryField = document.getElementById('deliveryAddressField');

            if (type === 'dine_in') {
                tableField.style.display = 'block';
                deliveryField.style.display = 'none';
            } else if (type === 'delivery') {
                tableField.style.display = 'none';
                deliveryField.style.display = 'block';
            } else {
                tableField.style.display = 'none';
                deliveryField.style.display = 'none';
            }
            updateTotals();
        }

        function selectPayment(method) {
            document.querySelectorAll('.payment-option').forEach(option => option.classList.remove('selected'));
            document.querySelector(`.payment-option[data-method="${method}"]`).classList.add('selected');
            const radio = document.querySelector(`input[name="payment_method"][value="${method}"]`);
            if (radio) radio.checked = true;
        }

        function showSuccessModal(orderNumber) {
            document.getElementById('successOrderNumber').innerText = orderNumber;
            document.getElementById('successModal').classList.add('show');
        }

        function closeSuccessModalAndStay() {
            document.getElementById('successModal').classList.remove('show');
            loadCart(true);
            document.getElementById('checkoutForm').reset();
            selectOrderType('takeaway');
            selectPayment('cash');
        }

        function clearCartAndReload() {
            fetch('{{ route("cafe.clear.cart") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(() => window.location.reload())
                .catch(() => window.location.reload());
        }

        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const items = Object.values(cartData);
            if (items.length === 0) {
                showToast('Your cart is empty. Please add items to continue.', 'error');
                return;
            }

            const name = document.querySelector('input[name="customer_name"]').value;
            const phone = document.querySelector('input[name="customer_phone"]').value;
            const orderType = document.getElementById('order_type').value;

            if (!name || !phone) {
                showToast('Please fill in all required fields', 'error');
                return;
            }

            if (orderType === 'dine_in') {
                const tableNumber = document.querySelector('input[name="table_number"]').value;
                if (!tableNumber) {
                    showToast('Please enter table number', 'error');
                    return;
                }
            }

            if (orderType === 'delivery') {
                const address = document.querySelector('textarea[name="delivery_address"]').value;
                if (!address) {
                    showToast('Please enter delivery address', 'error');
                    return;
                }
            }

            const loading = document.getElementById('loadingOverlay');
            loading.classList.add('show');

            const formData = new FormData(this);

            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    loading.classList.remove('show');
                    if (data.success) {
                        showSuccessModal(data.order_number);
                        cartData = {};
                        updateOrderSummary();
                        showToast('Order placed successfully!', 'success');
                    } else {
                        showToast(data.error || 'Something went wrong', 'error');
                    }
                })
                .catch(error => {
                    loading.classList.remove('show');
                    console.error('Error:', error);
                    showToast('Something went wrong. Please try again.', 'error');
                });
        });

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toastMsg');
            toast.textContent = message;
            if (type === 'error') {
                toast.style.background = '#dc2626';
                toast.style.color = 'white';
            } else if (type === 'info') {
                toast.style.background = '#3b82f6';
                toast.style.color = 'white';
            } else {
                toast.style.background = '#eab308';
                toast.style.color = '#0f172a';
            }
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>

</html>