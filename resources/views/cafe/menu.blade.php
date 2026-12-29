<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Online Ordering | {{ \App\Models\CafeSetting::brandName() }}</title>
    <link rel="icon" type="image/png" href="{{ \App\Models\CafeSetting::faviconUrl() }}">

    <!-- Tailwind CSS v3 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; min-height: 100vh; }
        .font-display { font-family: 'Playfair Display', Georgia, serif; }
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: var(--t-bg); }
        .custom-scroll::-webkit-scrollbar-thumb { background: var(--t-accent); border-radius: 99px; }

        .category-active {
            background: linear-gradient(135deg, var(--t-accent-2) 0%, var(--t-accent) 100%) !important;
            color: var(--t-accent-ink) !important;
            border-color: var(--t-accent) !important;
            box-shadow: 0 8px 20px -6px color-mix(in srgb, var(--t-accent) 45%, transparent);
        }

        .product-card {
            background: var(--t-surface);
            border: 1px solid var(--t-border);
            transition: all 0.28s ease;
        }
        .product-card:hover {
            transform: translateY(-4px);
            border-color: var(--t-accent);
            box-shadow: 0 20px 35px -15px rgba(0, 0, 0, 0.35);
        }
        .product-card:hover .product-photo { transform: scale(1.06); }
        .product-photo { transition: transform 0.45s cubic-bezier(0.2, 0.9, 0.4, 1); }

        .spinner {
            border: 3px solid var(--t-surface-2);
            border-top: 3px solid var(--t-accent);
            border-radius: 50%;
            width: 38px;
            height: 38px;
            animation: spin 0.9s linear infinite;
            margin: 0 auto;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        #toastMsg { animation: slideIn 0.25s ease-out; }
    </style>
    @include('partials.theme_styles')
</head>

<body class="min-h-screen t-bg t-text antialiased">

    <!-- Unified Navbar -->
    <nav class="sticky top-0 z-50 t-nav backdrop-blur-xl border-b t-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl p-0.5 shadow-lg" style="background: linear-gradient(135deg, var(--t-accent-2), var(--t-accent));">
                    <img src="{{ \App\Models\CafeSetting::logoUrl() }}" alt="{{ \App\Models\CafeSetting::brandName() }}"
                         class="w-full h-full rounded-[14px] object-cover t-bg">
                </div>
                <div>
                    <div class="text-xl font-extrabold t-text tracking-tight leading-none">
                        {{ \App\Models\CafeSetting::brandName() }}
                    </div>
                    <div class="text-[11px] uppercase tracking-widest t-text-muted mt-1">Online Ordering Menu</div>
                </div>
            </a>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <a href="{{ route('home') }}"
                   class="t-btn-secondary inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition">
                    <i class="fas fa-home t-accent"></i> <span class="hidden sm:inline">Home</span>
                </a>
                <a href="{{ route('cafe.track.order') }}"
                   class="t-btn-secondary inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition">
                    <i class="fas fa-location-dot t-accent"></i> <span class="hidden sm:inline">Track Order</span>
                </a>
                <button type="button" onclick="openCartDrawer()"
                        class="t-btn-primary relative inline-flex items-center gap-2 font-extrabold px-4 sm:px-5 py-2.5 rounded-full text-xs sm:text-sm transition">
                    <i class="fas fa-bag-shopping"></i>
                    <span class="hidden sm:inline">Cart</span>
                    <span id="cartCount" class="t-bg t-accent text-xs font-extrabold rounded-full min-w-[22px] h-[22px] px-1.5 flex items-center justify-center">0</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Header & Search -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-14">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8 pb-6 border-b t-border">
            <div>
                <span class="t-pill-badge inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Fresh Kitchen Open
                </span>
                <h1 class="font-display text-4xl sm:text-5xl font-extrabold t-text leading-tight">
                    ICC De Cafe <span class="t-accent">Menu</span>
                </h1>
                <p class="t-text-soft text-sm sm:text-base mt-2 max-w-2xl">
                    Browse our complete menu and order freshly crafted pizzas, burgers, soups, chai &amp; shakes online.
                </p>
            </div>

            <div class="w-full lg:w-80 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 t-accent text-sm"></i>
                <input type="text" id="menuSearchInput"
                       placeholder="Search pizza, zinger, chai, shake..."
                       class="t-input w-full pl-11 pr-4 py-3 rounded-full text-sm">
            </div>
        </div>

        <!-- Category Filter Bar -->
        <div id="categoriesSection" class="mb-8 text-center">
            <div class="flex justify-center py-4"><div class="spinner"></div></div>
        </div>

        <!-- Products Grid -->
        <div id="productsSection">
            <div class="text-center py-12">
                <div class="spinner"></div>
                <p class="mt-3 t-text-soft text-sm">Loading delicious items...</p>
            </div>
        </div>
    </div>

    <!-- Cart Drawer -->
    <div id="cartOverlay" class="fixed inset-0 bg-black/75 z-[100] hidden backdrop-blur-sm transition-all" onclick="closeCartDrawer()"></div>
    <div id="cartSidebar" class="fixed top-0 right-0 w-full sm:w-[430px] h-full t-bg-alt border-l t-border shadow-2xl z-[150] transform translate-x-full transition-transform duration-300 flex flex-col">
        <div class="t-bg px-5 py-4 flex justify-between items-center border-b t-border">
            <div>
                <h4 class="font-display text-2xl font-bold t-text">Your Order Bag</h4>
                <p class="text-xs t-text-muted">ICC De Cafe &bull; Fresh Kitchen</p>
            </div>
            <button type="button" class="t-btn-secondary w-9 h-9 rounded-full flex items-center justify-center transition" onclick="closeCartDrawer()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="cartItemsList" class="flex-1 overflow-y-auto custom-scroll px-4 py-4">
            <div class="text-center py-14">
                <i class="fas fa-bag-shopping text-5xl t-text-muted mb-3"></i>
                <p class="t-text-soft font-medium">Your cart is empty</p>
                <small class="t-text-muted">Select dishes from the menu to start your order</small>
            </div>
        </div>

        <div id="cartTotalSection" style="display: none;" class="border-t t-border t-bg p-5">
            <div class="space-y-2.5">
                <div class="flex justify-between text-sm t-text-soft">
                    <span>Subtotal</span>
                    <span id="cartSubtotal" class="font-bold t-text">Rs 0.00</span>
                </div>
                <div class="flex justify-between text-xs text-emerald-500">
                    <span><i class="fas fa-fire-burner mr-1"></i> Freshly prepared on order</span>
                    <span>Included</span>
                </div>
                <div class="h-px border-t t-border my-2"></div>
                <div class="flex justify-between text-lg font-extrabold">
                    <span class="t-text">Estimated Total</span>
                    <span id="cartTotal" class="t-accent">Rs 0.00</span>
                </div>
                <a href="{{ route('cafe.checkout') }}"
                   class="t-btn-primary block w-full text-center font-extrabold py-3.5 rounded-full transition mt-3">
                    Proceed to Checkout &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastMsg" class="fixed bottom-6 right-6 t-card t-text px-5 py-3 rounded-full shadow-2xl z-[200] hidden items-center gap-2.5 text-sm font-semibold">
        <i class="fas fa-check-circle t-accent"></i>
        <span id="toastMessage"></span>
    </div>

    <script>
        let activeCategory = null;
        let allLoadedProducts = [];
        let currentQuantities = {};

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function showToast(message, isError = false) {
            const toast = document.getElementById('toastMsg');
            const msgSpan = document.getElementById('toastMessage');
            const icon = toast.querySelector('i');
            msgSpan.textContent = message;
            if (isError) {
                toast.style.borderColor = 'rgba(239, 68, 68, 0.7)';
                icon.className = 'fas fa-exclamation-circle text-red-400';
            } else {
                toast.style.borderColor = 'rgba(234, 179, 8, 0.7)';
                icon.className = 'fas fa-check-circle text-yellow-400';
            }
            toast.classList.remove('hidden');
            toast.style.display = 'flex';
            setTimeout(() => {
                toast.style.display = 'none';
                toast.classList.add('hidden');
            }, 2500);
        }

        window.openCartDrawer = function() {
            document.getElementById('cartSidebar')?.classList.remove('translate-x-full');
            document.getElementById('cartOverlay')?.classList.remove('hidden');
            loadCartDisplay();
        };

        window.closeCartDrawer = function() {
            document.getElementById('cartSidebar')?.classList.add('translate-x-full');
            document.getElementById('cartOverlay')?.classList.add('hidden');
        };

        async function loadCartDisplay() {
            try {
                const response = await fetch('{{ route("cafe.get.cart") }}');
                const data = await response.json();
                let items = (data.cart && typeof data.cart === 'object') ? Object.values(data.cart) : [];
                let total = data.cart_total || 0;
                updateCartDisplay(items, total);
            } catch (error) {
                console.error('Error loading cart:', error);
            }
        }

        function updateCartDisplay(cartItems, totalAmount) {
            const cartCountSpan = document.getElementById('cartCount');
            const cartItemsDiv = document.getElementById('cartItemsList');
            const cartTotalDiv = document.getElementById('cartTotalSection');
            const subtotalSpan = document.getElementById('cartSubtotal');
            const totalSpan = document.getElementById('cartTotal');

            const itemCount = cartItems.reduce((sum, item) => sum + (parseInt(item.quantity) || 0), 0);
            if (cartCountSpan) cartCountSpan.innerText = itemCount;

            if (cartItems.length === 0 || itemCount === 0) {
                cartItemsDiv.innerHTML = `
                    <div class="text-center py-14">
                        <i class="fas fa-bag-shopping text-5xl text-slate-600 mb-3"></i>
                        <p class="text-slate-300 font-medium">Your cart is empty</p>
                        <small class="text-slate-400">Select dishes from the menu to start your order</small>
                    </div>`;
                cartTotalDiv.style.display = 'none';
                if (subtotalSpan) subtotalSpan.innerText = 'Rs 0.00';
                if (totalSpan) totalSpan.innerText = 'Rs 0.00';
                return;
            }

            let cartHtml = `<div class="space-y-3">`;
            cartItems.forEach(item => {
                const productId = item.id;
                const productName = item.name;
                const productPrice = parseFloat(item.price) || 0;
                const productQty = parseInt(item.quantity) || 0;
                const itemTotal = productPrice * productQty;
                const imgHtml = item.image_url
                    ? `<img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(productName)}" class="w-12 h-12 rounded-xl object-cover border border-white/15 flex-shrink-0">`
                    : `<div class="w-12 h-12 rounded-xl bg-slate-800 flex items-center justify-center text-yellow-400 flex-shrink-0"><i class="fas fa-utensils"></i></div>`;

                cartHtml += `
                    <div id="cart-item-${productId}" class="cart-item bg-[#161E2E] rounded-2xl p-3 border border-white/10" data-price="${productPrice}">
                        <div class="flex gap-3 items-start">
                            ${imgHtml}
                            <div class="flex-1 min-w-0">
                                <h6 class="font-bold text-sm text-white truncate">${escapeHtml(productName)}</h6>
                                <div class="text-slate-400 text-[11px] mb-2">Rs ${productPrice.toFixed(0)} each</div>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="cart-minus-btn bg-white/10 hover:bg-red-600 w-7 h-7 rounded-full text-yellow-400 hover:text-white font-bold transition text-xs" data-id="${productId}" data-price="${productPrice}">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <span class="cart-qty-display font-bold w-6 text-center text-white text-sm" data-id="${productId}">${productQty}</span>
                                    <button type="button" class="cart-plus-btn bg-white/10 hover:bg-yellow-400 w-7 h-7 rounded-full text-yellow-400 hover:text-slate-950 font-bold transition text-xs" data-id="${productId}" data-price="${productPrice}">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                    <button type="button" class="cart-remove-btn bg-white/10 hover:bg-red-600 w-7 h-7 rounded-full text-red-400 hover:text-white ml-1 transition text-xs" data-id="${productId}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="cart-item-total font-extrabold text-yellow-400 text-sm">Rs ${itemTotal.toFixed(0)}</div>
                            </div>
                        </div>
                    </div>`;
            });
            cartHtml += `</div>`;
            cartItemsDiv.innerHTML = cartHtml;

            subtotalSpan.innerText = `Rs ${parseFloat(totalAmount).toFixed(2)}`;
            totalSpan.innerText = `Rs ${parseFloat(totalAmount).toFixed(2)}`;
            cartTotalDiv.style.display = 'block';

            attachCartButtonEvents();
        }

        function attachCartButtonEvents() {
            document.querySelectorAll('.cart-minus-btn').forEach(btn => {
                btn.onclick = function() {
                    const productId = this.getAttribute('data-id');
                    const price = parseFloat(this.getAttribute('data-price'));
                    const qtySpan = document.querySelector(`.cart-qty-display[data-id="${productId}"]`);
                    const currentQty = parseInt(qtySpan.innerText);
                    if (currentQty > 1) {
                        updateCartItemUI(productId, currentQty - 1, price);
                        updateCartOnServer(productId, currentQty - 1);
                    } else {
                        removeCartItemUI(productId);
                        removeCartItemFromServer(productId);
                    }
                };
            });

            document.querySelectorAll('.cart-plus-btn').forEach(btn => {
                btn.onclick = function() {
                    const productId = this.getAttribute('data-id');
                    const price = parseFloat(this.getAttribute('data-price'));
                    const qtySpan = document.querySelector(`.cart-qty-display[data-id="${productId}"]`);
                    const currentQty = parseInt(qtySpan.innerText);
                    updateCartItemUI(productId, currentQty + 1, price);
                    updateCartOnServer(productId, currentQty + 1);
                };
            });

            document.querySelectorAll('.cart-remove-btn').forEach(btn => {
                btn.onclick = function() {
                    const productId = this.getAttribute('data-id');
                    removeCartItemUI(productId);
                    removeCartItemFromServer(productId);
                };
            });
        }

        function updateCartItemUI(productId, newQuantity, price) {
            const qtySpan = document.querySelector(`.cart-qty-display[data-id="${productId}"]`);
            if (qtySpan) qtySpan.textContent = newQuantity;
            const itemTotalSpan = document.querySelector(`#cart-item-${productId} .cart-item-total`);
            if (itemTotalSpan) itemTotalSpan.textContent = `Rs ${(price * newQuantity).toFixed(0)}`;
            calculateAndUpdateTotals();
        }

        function removeCartItemUI(productId) {
            document.getElementById(`cart-item-${productId}`)?.remove();
            if (document.querySelectorAll('#cartItemsList .cart-item').length === 0) {
                updateCartDisplay([], 0);
            } else {
                calculateAndUpdateTotals();
            }
        }

        function calculateAndUpdateTotals() {
            let subtotal = 0;
            let itemCount = 0;
            document.querySelectorAll('#cartItemsList .cart-item').forEach(row => {
                const qty = parseInt(row.querySelector('.cart-qty-display')?.innerText || 0);
                const price = parseFloat(row.getAttribute('data-price') || 0);
                subtotal += qty * price;
                itemCount += qty;
            });
            document.getElementById('cartCount').innerText = itemCount;
            document.getElementById('cartSubtotal').innerText = `Rs ${subtotal.toFixed(2)}`;
            document.getElementById('cartTotal').innerText = `Rs ${subtotal.toFixed(2)}`;
        }

        async function updateCartOnServer(productId, quantity) {
            try {
                const response = await fetch('{{ route("cafe.update.cart") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ product_id: productId, quantity: quantity })
                });
                const data = await response.json();
                if (!data.success) loadCartDisplay();
            } catch (e) { console.error(e); }
        }

        async function removeCartItemFromServer(productId) {
            try {
                const response = await fetch('{{ route("cafe.remove.from.cart") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ product_id: productId })
                });
                const data = await response.json();
                if (data.success) showToast('Item removed from cart');
            } catch (e) { loadCartDisplay(); }
        }

        window.addToCart = async function(productId, event) {
            if (event) { event.preventDefault(); event.stopPropagation(); }
            const quantity = currentQuantities[productId] || 1;
            try {
                const response = await fetch('{{ route("cafe.add.to.cart") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ product_id: productId, quantity: quantity })
                });
                const data = await response.json();
                if (data.success) {
                    currentQuantities[productId] = 1;
                    const qtySpan = document.getElementById(`qty-${productId}`);
                    if (qtySpan) qtySpan.textContent = 1;
                    showToast(`${quantity}x item added to your bag!`);
                    await loadCartDisplay();
                } else {
                    showToast(data.message || 'Error adding to cart', true);
                }
            } catch (e) {
                showToast('Error adding to cart', true);
            }
        };

        window.changeQuantity = function(productId, change, event) {
            if (event) { event.preventDefault(); event.stopPropagation(); }
            let newQty = (currentQuantities[productId] || 1) + change;
            if (newQty < 1) newQty = 1;
            if (newQty > 99) newQty = 99;
            currentQuantities[productId] = newQty;
            const qtySpan = document.getElementById(`qty-${productId}`);
            if (qtySpan) qtySpan.textContent = newQty;
        };

        function renderProductsGrid(products) {
            const query = (document.getElementById('menuSearchInput')?.value || '').trim().toLowerCase();
            const filtered = products.filter(p => {
                if (!query) return true;
                return (p.name || '').toLowerCase().includes(query)
                    || (p.description || '').toLowerCase().includes(query)
                    || (p.category_name || '').toLowerCase().includes(query);
            });

            if (filtered.length === 0) {
                document.getElementById('productsSection').innerHTML = `
                    <div class="text-center py-16 bg-[#131A26] rounded-3xl border border-white/10">
                        <i class="fas fa-utensils text-5xl text-slate-600 mb-3"></i>
                        <h4 class="text-white font-bold text-lg">No items matched</h4>
                        <p class="text-slate-400 text-sm mt-1">Try another search keyword or category</p>
                    </div>`;
                return;
            }

            let html = `<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">`;
            filtered.forEach(product => {
                if (!currentQuantities[product.id]) currentQuantities[product.id] = 1;
                html += `
                <div class="product-card rounded-2xl overflow-hidden flex flex-col h-full">
                    <div class="relative h-48 overflow-hidden t-bg">
                        <img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}"
                             loading="lazy" class="product-photo w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-black/20"></div>
                        <span class="absolute top-3 left-3 bg-black/80 backdrop-blur-sm text-amber-300 border border-white/15 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full">
                            ${escapeHtml(product.category_name || 'Menu')}
                        </span>
                        <span class="t-btn-primary absolute bottom-2.5 right-3 text-sm font-extrabold px-3 py-1 rounded-full shadow">
                            Rs ${parseFloat(product.price).toFixed(0)}
                        </span>
                    </div>
                    <div class="p-4 flex flex-col flex-grow justify-between">
                        <div>
                            <h3 class="font-bold text-base t-text line-clamp-1">${escapeHtml(product.name)}</h3>
                            <p class="t-text-soft text-xs mt-1.5 line-clamp-2 min-h-[32px]">
                                ${escapeHtml(product.description) || 'Freshly prepared to order with signature ICC De Cafe ingredients.'}
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t t-border flex items-center justify-between gap-2">
                            <div class="flex items-center t-bg border t-border rounded-full px-1.5 py-1">
                                <button type="button" class="t-btn-secondary w-7 h-7 flex items-center justify-center rounded-full transition text-xs" onclick="changeQuantity(${product.id}, -1, event)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="w-7 text-center font-bold t-text text-sm" id="qty-${product.id}">${currentQuantities[product.id]}</span>
                                <button type="button" class="t-btn-secondary w-7 h-7 flex items-center justify-center rounded-full transition text-xs" onclick="changeQuantity(${product.id}, 1, event)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <button type="button" class="t-btn-primary flex-1 font-extrabold py-2 px-3 rounded-full text-xs sm:text-sm transition flex items-center justify-center gap-1.5" onclick="addToCart(${product.id}, event)">
                                <i class="fas fa-cart-plus"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>`;
            });
            html += `</div>`;
            document.getElementById('productsSection').innerHTML = html;
        }

        function loadCategories() {
            fetch('{{ route("cafe.get.categories") }}')
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.categories) {
                        let html = `<div class="t-card inline-flex flex-wrap justify-center gap-2 p-2 rounded-3xl">`;
                        html += `<button type="button" class="category-btn text-xs sm:text-sm font-semibold py-2 px-4 rounded-full t-text-soft transition" onclick="loadProducts(null)">All Items</button>`;
                        data.categories.forEach(category => {
                            html += `<button type="button" class="category-btn text-xs sm:text-sm font-semibold py-2 px-4 rounded-full t-text-soft transition" onclick="loadProducts(${category.id})">${escapeHtml(category.name)}</button>`;
                        });
                        html += `</div>`;
                        document.getElementById('categoriesSection').innerHTML = html;
                        loadProducts(null);
                    }
                })
                .catch(() => showToast('Error loading categories', true));
        }

        window.loadProducts = function(categoryId) {
            activeCategory = categoryId;
            let url = '{{ route("cafe.get.products") }}';
            if (categoryId) url += '?category=' + categoryId;

            document.getElementById('productsSection').innerHTML = '<div class="text-center py-12"><div class="spinner"></div><p class="mt-3 text-slate-300 text-sm">Loading items...</p></div>';

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    allLoadedProducts = (data.success && data.products) ? data.products : [];
                    renderProductsGrid(allLoadedProducts);

                    document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('category-active'));
                    if (categoryId === null) {
                        document.querySelector('.category-btn')?.classList.add('category-active');
                    } else {
                        const targetBtn = Array.from(document.querySelectorAll('.category-btn'))
                            .find(b => b.getAttribute('onclick')?.includes(`loadProducts(${categoryId})`));
                        if (targetBtn) targetBtn.classList.add('category-active');
                    }
                })
                .catch(() => showToast('Error loading products', true));
        };

        document.addEventListener('DOMContentLoaded', () => {
            loadCategories();
            loadCartDisplay();
            document.getElementById('menuSearchInput')?.addEventListener('input', () => {
                renderProductsGrid(allLoadedProducts);
            });
        });
    </script>
</body>

</html>
