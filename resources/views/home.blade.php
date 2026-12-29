@extends('layouts.master')

@section('title', 'ICC De Cafe | Fresh Flavors & Online Ordering')

@section('content')
    @php
        $footerSettings = $footerSettings ?? \App\Models\FooterSetting::getInstance();
        $activeKey = config('cafe_theme.active', 'theme1');
        $activeTheme = config("cafe_theme.themes.{$activeKey}") ?? config('cafe_theme.themes.theme1');
        $heroImg = $activeTheme['hero_img'] ?? 'assets/imgs/7.jpg';
    @endphp

    <!-- 1. MODERN EDITORIAL HERO -->
    <section id="home" class="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-28 t-bg">
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full blur-3xl opacity-20"
             style="background: var(--t-accent);"></div>
        <div class="pointer-events-none absolute bottom-0 right-0 w-[28rem] h-[28rem] rounded-full blur-3xl opacity-15"
             style="background: var(--t-crimson);"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Left: Hero Copy & CTAs -->
                <div class="lg:col-span-6 text-center lg:text-left">
                    <div class="t-pill-badge inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full text-xs font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Open Now &bull; Dine-In, Takeaway &amp; Delivery</span>
                    </div>

                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight t-text leading-[1.08] mb-6">
                        Hot, Cheesy &amp;<br>
                        <span class="t-grad-text">Crafted Fresh Daily</span>
                    </h1>

                    <p class="text-base sm:text-lg t-text-soft leading-relaxed max-w-xl mx-auto lg:mx-0 mb-8">
                        Welcome to <strong class="t-text">ICC De Cafe</strong>. Bite into loaded wood-style pizzas, crispy zinger burgers, creamy soups, and thick ice cream shakes prepared fresh to order.
                    </p>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3.5 mb-10">
                        <a href="{{ route('cafe.menu') }}"
                           class="t-btn-primary inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full text-sm font-extrabold transition transform hover:-translate-y-0.5">
                            <i class="fas fa-bag-shopping"></i> Order Online Now
                        </a>
                        <a href="#menu"
                           class="t-btn-secondary inline-flex items-center gap-2 px-6 py-3.5 rounded-full text-sm font-semibold transition">
                            <i class="fas fa-utensils t-accent"></i> Explore Menu
                        </a>
                        <a href="{{ route('cafe.track.order') }}"
                           class="t-btn-secondary inline-flex items-center gap-2 px-5 py-3.5 rounded-full text-sm font-semibold transition">
                            <i class="fas fa-location-dot t-accent"></i> Track Order
                        </a>
                    </div>

                    <!-- Clean Real Stats Bar -->
                    <div class="grid grid-cols-3 gap-4 max-w-lg mx-auto lg:mx-0 pt-7 border-t t-border">
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold t-accent">{{ number_format($stats['orders_served'] ?? 0) }}+</div>
                            <div class="text-xs uppercase tracking-wider t-text-muted mt-1">Orders Served</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold t-text">{{ $stats['products_count'] ?? 0 }}</div>
                            <div class="text-xs uppercase tracking-wider t-text-muted mt-1">Menu Items</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold t-accent">{{ $stats['categories_count'] ?? 0 }}</div>
                            <div class="text-xs uppercase tracking-wider t-text-muted mt-1">Categories</div>
                        </div>
                    </div>
                </div>

                <!-- Right: Dramatic Food Photography Showcase -->
                <div class="lg:col-span-6">
                    <div class="relative rounded-3xl overflow-hidden border t-border t-surface shadow-2xl">
                        <img src="{{ asset($heroImg) }}" alt="ICC De Cafe Signature Burger"
                             class="w-full h-[380px] sm:h-[460px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                        <div class="absolute top-5 left-5 right-5 flex justify-between items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-black/75 backdrop-blur-md border border-white/15 text-xs font-bold text-amber-300">
                                <i class="fas fa-star text-amber-400"></i> ICC De Cafe Signature Kitchen
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-black/75 backdrop-blur-md border border-white/15 text-xs font-semibold text-white">
                                <i class="fas fa-motorcycle text-amber-400"></i> {{ $footerSettings->delivery_time ?? '30–45 Min' }}
                            </span>
                        </div>

                        <div class="absolute bottom-5 left-5 right-5 rounded-2xl t-nav backdrop-blur-xl border t-border p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <div class="text-xs font-bold uppercase tracking-wider t-accent">Fresh From Our Grill</div>
                                <div class="text-base sm:text-lg font-bold t-text mt-0.5">Burgers, Pizzas, Soups &amp; Shakes</div>
                                <div class="text-xs t-text-soft mt-0.5">100% Halal ingredients &bull; Prepared live on order</div>
                            </div>
                            <a href="{{ route('cafe.menu') }}"
                               class="t-btn-primary shrink-0 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs transition">
                                View Menu <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SIGNATURE LIVE MENU (EVERY ITEM WITH ITS OWN IMAGE) -->
    <section id="menu" class="py-20 t-bg-alt border-y t-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                <div>
                    <span class="t-pill-badge inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                        <i class="fas fa-utensils"></i> Live Kitchen Menu
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold t-text">
                        Explore Our <span class="t-accent">Popular Dishes</span>
                    </h2>
                    <p class="t-text-soft text-sm sm:text-base mt-2 max-w-2xl">
                        Real items and live PKR pricing directly from our ICC De Cafe menu.
                    </p>
                </div>

                <div class="w-full lg:w-80 relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 t-accent text-sm"></i>
                    <input type="text" id="homeMenuSearch"
                           placeholder="Search pizza, zinger, chai, shake..."
                           class="t-input w-full pl-11 pr-4 py-3 rounded-full text-sm">
                </div>
            </div>

            <!-- Category Pills -->
            <div class="flex flex-wrap gap-2 mb-8" id="homeCategoryFilters">
                <button type="button" data-category="all"
                        class="cat-pill t-btn-primary px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition">
                    All Highlights ({{ $menuProducts->count() }})
                </button>
                @foreach($categories as $category)
                    @if($category->products_count > 0)
                        <button type="button" data-category="{{ $category->category_id }}"
                                class="cat-pill t-btn-secondary px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition">
                            {{ $category->name }} ({{ $category->products_count }})
                        </button>
                    @endif
                @endforeach
            </div>

            <!-- Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" id="homeMenuGrid">
                @forelse($menuProducts as $idx => $product)
                    <div class="home-menu-item {{ $idx >= 8 ? 'hidden' : '' }} group t-card rounded-2xl overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl"
                         data-category="{{ $product->category_id }}"
                         data-name="{{ strtolower($product->name . ' ' . ($product->description ?? '') . ' ' . ($product->category->name ?? '')) }}">
                        <div class="relative h-44 overflow-hidden t-bg">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-black/20"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-black/80 backdrop-blur-sm border border-white/15 text-[10px] font-bold uppercase tracking-wider text-amber-300">
                                {{ $product->category->name ?? 'Menu' }}
                            </span>
                            <span class="t-btn-primary absolute bottom-2.5 right-3 px-3 py-1 rounded-full text-xs font-extrabold shadow">
                                Rs {{ number_format($product->price, 0) }}
                            </span>
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-base t-text line-clamp-1">{{ $product->name }}</h3>
                                <p class="text-xs t-text-soft mt-1.5 line-clamp-2 leading-relaxed">
                                    {{ $product->description ?: 'Freshly prepared to order with signature ICC De Cafe spices and quality ingredients.' }}
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t t-border flex items-center justify-between">
                                <span class="text-xs font-semibold text-emerald-500">
                                    <i class="fas fa-circle-check mr-1"></i> Available
                                </span>
                                <a href="{{ route('cafe.menu') }}" class="text-xs font-bold t-accent hover:opacity-80 inline-flex items-center gap-1">
                                    Order Online <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 t-text-soft">
                        Menu items are currently being updated.
                    </div>
                @endforelse
            </div>

            <div id="homeMenuEmpty" class="hidden text-center py-14">
                <i class="fas fa-bowl-food text-4xl t-accent mb-3"></i>
                <p class="t-text-soft font-medium">No dishes matched your search. Try another keyword or category.</p>
            </div>

            <div class="mt-10 flex flex-wrap justify-center gap-3">
                @if($menuProducts->count() > 8)
                    <button type="button" id="toggleAllMenuBtn"
                            class="t-btn-secondary px-6 py-3 rounded-full text-sm font-semibold transition">
                        <i class="fas fa-grid-2 mr-1.5 t-accent"></i> Show All {{ $menuProducts->count() }} Items
                    </button>
                @endif
                <a href="{{ route('cafe.menu') }}"
                   class="t-btn-primary inline-flex items-center gap-2 px-7 py-3 rounded-full text-sm font-extrabold transition">
                    <i class="fas fa-cart-shopping"></i> Open Full Online Ordering Menu
                </a>
            </div>
        </div>
    </section>

    <!-- 3. WHY ICC DE CAFE -->
    <section class="py-20 t-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl t-card overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-xl">
                <div class="lg:col-span-5 relative min-h-[300px]">
                    <img src="{{ asset('assets/imgs/about-section.jpg') }}" alt="ICC De Cafe Experience"
                         class="w-full h-full object-cover">
                </div>
                <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
                    <span class="t-pill-badge inline-flex self-start items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">
                        <i class="fas fa-award"></i> Why ICC De Cafe
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold t-text mb-4">
                        Quality You Can Taste in <span class="t-accent">Every Bite</span>
                    </h2>
                    <p class="t-text-soft text-sm sm:text-base leading-relaxed mb-8">
                        Whether you're dining in with family, picking up a quick takeaway, or ordering online from home, our kitchen prepares every meal fresh with premium halal ingredients.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-4 rounded-2xl t-surface-2 border t-border">
                            <i class="fas fa-leaf t-accent text-xl mb-2.5"></i>
                            <h4 class="font-bold t-text text-sm">100% Fresh</h4>
                            <p class="text-xs t-text-soft mt-1">Daily sourced halal cuts, crisp veggies &amp; real cheese.</p>
                        </div>
                        <div class="p-4 rounded-2xl t-surface-2 border t-border">
                            <i class="fas fa-fire-burner t-crimson text-xl mb-2.5"></i>
                            <h4 class="font-bold t-text text-sm">Made to Order</h4>
                            <p class="text-xs t-text-soft mt-1">Hot from the oven &amp; fryer straight to your table.</p>
                        </div>
                        <div class="p-4 rounded-2xl t-surface-2 border t-border">
                            <i class="fas fa-location-crosshairs t-accent text-xl mb-2.5"></i>
                            <h4 class="font-bold t-text text-sm">Live Tracking</h4>
                            <p class="text-xs t-text-soft mt-1">Track your online order preparation step by step.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. FOOD GALLERY -->
    <section id="gallery" class="py-20 t-bg-alt border-y t-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="t-pill-badge inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                        <i class="fas fa-camera"></i> Food Gallery
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold t-text">
                        Fresh From <span class="t-accent">ICC De Cafe Kitchen</span>
                    </h2>
                </div>
                <a href="{{ route('cafe.menu') }}" class="text-sm font-bold t-accent hover:opacity-80 inline-flex items-center gap-2">
                    Order any dish online <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            @php
                $galleryItems = [
                    ['img' => 'Burger1.jpg', 'title' => 'Signature Zinger Burger', 'tag' => 'Burgers'],
                    ['img' => 'pizza.jpg', 'title' => 'Chicken Tikka Pizza', 'tag' => 'Pizzas'],
                    ['img' => 'alfaredo pasta.jpg', 'title' => 'Creamy Alfredo Pasta', 'tag' => 'Pasta'],
                    ['img' => 'burger3.jpg', 'title' => 'Zinger Cheese Crunch', 'tag' => 'Burgers'],
                    ['img' => 'club sandwich.jpg', 'title' => 'Toasted Club Sandwich', 'tag' => 'Sandwiches'],
                    ['img' => 'shwarma.jpg', 'title' => 'Cheese Chicken Shawarma', 'tag' => 'Wraps'],
                    ['img' => 'wings.jpg', 'title' => 'Crispy Hot Wings', 'tag' => 'Starters'],
                    ['img' => 'french fries.jpg', 'title' => 'Golden French Fries', 'tag' => 'Sides'],
                    ['img' => 'soup.jpg', 'title' => 'Chicken Corn &amp; Hot Sour Soup', 'tag' => 'Soups'],
                    ['img' => 'hot-drinks.jpg', 'title' => 'Karak &amp; Cardamom Chai', 'tag' => 'Hot Drinks'],
                    ['img' => 'ice cream shake.jpg', 'title' => 'Thick Ice Cream Shakes', 'tag' => 'Shakes'],
                    ['img' => 'ice-cream.jpg', 'title' => 'Artisan Ice Cream Scoops', 'tag' => 'Desserts'],
                ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($galleryItems as $item)
                    <button type="button"
                            onclick="openGalleryModal('{{ asset('assets/imgs/' . $item['img']) }}', '{!! addslashes($item['title']) !!}')"
                            class="group relative aspect-[4/3] rounded-2xl overflow-hidden border t-border t-card text-left focus:outline-none">
                        <img src="{{ asset('assets/imgs/' . $item['img']) }}" alt="{!! $item['title'] !!}" loading="lazy"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                            <span class="t-btn-primary self-start px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase mb-1">{{ $item['tag'] }}</span>
                            <span class="text-sm font-bold text-white">{!! $item['title'] !!}</span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. GUEST REVIEWS -->
    <section id="reviews" class="py-20 t-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="t-pill-badge inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                    <i class="fas fa-star"></i> Guest Reviews
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold t-text">
                    What Our <span class="t-accent">Customers Say</span>
                </h2>
                <p class="t-text-soft text-sm mt-2">Real feedback from families and regulars who love ICC De Cafe.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="t-card rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="t-accent text-sm mb-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="t-text-soft text-sm leading-relaxed italic mb-6">"Best Crown Crust and Chicken Tikka pizza in town! Crust stays crispy and cheese is always generous."</p>
                    </div>
                    <div class="pt-4 border-t t-border flex items-center gap-3">
                        <div class="t-pill-badge w-10 h-10 rounded-full flex items-center justify-center"><i class="fas fa-user"></i></div>
                        <div>
                            <div class="text-sm font-bold t-text">Ahmed Raza</div>
                            <div class="text-xs t-text-muted">Dine-In Regular</div>
                        </div>
                    </div>
                </div>

                <div class="t-card rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="t-accent text-sm mb-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="t-text-soft text-sm leading-relaxed italic mb-6">"Love their Zinger with Cheese, loaded fries, and evening Karak Chai. Always quick and friendly service."</p>
                    </div>
                    <div class="pt-4 border-t t-border flex items-center gap-3">
                        <div class="t-pill-badge w-10 h-10 rounded-full flex items-center justify-center"><i class="fas fa-user"></i></div>
                        <div>
                            <div class="text-sm font-bold t-text">Sanaullah Khan</div>
                            <div class="text-xs t-text-muted">Family Customer</div>
                        </div>
                    </div>
                </div>

                <div class="t-card rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="t-accent text-sm mb-3"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="t-text-soft text-sm leading-relaxed italic mb-6">"Online ordering and tracking work cleanly. Food arrives hot and neatly packed every single time."</p>
                    </div>
                    <div class="pt-4 border-t t-border flex items-center gap-3">
                        <div class="t-pill-badge w-10 h-10 rounded-full flex items-center justify-center"><i class="fas fa-user"></i></div>
                        <div>
                            <div class="text-sm font-bold t-text">Bilal Memon</div>
                            <div class="text-xs t-text-muted">Online Customer</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. CONTACT & VISIT -->
    <section id="contact" class="py-20 t-bg-alt border-t t-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="t-card rounded-3xl p-8 sm:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center shadow-xl">
                <div class="lg:col-span-7">
                    <span class="t-pill-badge inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                        <i class="fas fa-headset"></i> Visit or Call {{ \App\Models\CafeSetting::brandName() }}
                    </span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold t-text mb-3">
                        Craving Something <span class="t-accent">Cheezy Tonight?</span>
                    </h2>
                    <p class="t-text-soft text-sm sm:text-base mb-6 max-w-xl">
                        Order online in seconds for fast delivery or call our counter directly for table reservations and takeaway pickups.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('cafe.menu') }}"
                           class="t-btn-primary inline-flex items-center gap-2 px-6 py-3 rounded-full text-sm font-extrabold transition shadow-lg">
                            <i class="fas fa-bag-shopping"></i> Order Online Now
                        </a>
                        <a href="tel:{{ $footerSettings->contact_phone_1 ?? '+923250206666' }}"
                           class="t-btn-secondary inline-flex items-center gap-2 px-6 py-3 rounded-full text-sm font-semibold transition">
                            <i class="fas fa-phone-alt t-accent"></i> {{ $footerSettings->contact_phone_1 ?? '+92 325 0206666' }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-1 gap-3.5">
                    <div class="p-4 rounded-2xl t-surface-2 border t-border flex items-start gap-3.5">
                        <div class="t-pill-badge w-10 h-10 rounded-xl flex items-center justify-center shrink-0"><i class="fas fa-location-dot"></i></div>
                        <div>
                            <div class="text-xs uppercase tracking-wider t-text-muted font-semibold">Address</div>
                            <div class="text-sm font-semibold t-text mt-0.5">{{ $footerSettings->contact_address ?? 'Piryalo, Sindh, Pakistan' }}</div>
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl t-surface-2 border t-border flex items-start gap-3.5">
                        <div class="t-pill-badge w-10 h-10 rounded-xl flex items-center justify-center shrink-0"><i class="fas fa-envelope"></i></div>
                        <div>
                            <div class="text-xs uppercase tracking-wider t-text-muted font-semibold">Email</div>
                            <div class="text-sm font-semibold t-text mt-0.5">{{ $footerSettings->contact_email_1 ?? 'hello@cheezyhut.com' }}</div>
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl t-surface-2 border t-border flex items-start gap-3.5">
                        <div class="t-pill-badge w-10 h-10 rounded-xl flex items-center justify-center shrink-0"><i class="fas fa-clock"></i></div>
                        <div>
                            <div class="text-xs uppercase tracking-wider t-text-muted font-semibold">Daily Hours</div>
                            <div class="text-sm font-semibold t-text mt-0.5">{{ $footerSettings->business_hours_weekdays ?? '1:00 PM – 1:00 AM' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="galleryModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/85 backdrop-blur-sm p-4" onclick="closeGalleryModal()">
        <div class="relative max-w-3xl w-full t-card rounded-3xl overflow-hidden shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-6 py-4 border-b t-border">
                <h3 id="galleryModalTitle" class="text-lg font-bold t-text">Dish Preview</h3>
                <button type="button" onclick="closeGalleryModal()" class="t-btn-secondary w-9 h-9 rounded-full flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="bg-black flex items-center justify-center">
                <img id="galleryModalImg" src="" alt="Preview" class="max-h-[75vh] w-full object-contain">
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openGalleryModal(imgSrc, title) {
        const modal = document.getElementById('galleryModal');
        document.getElementById('galleryModalImg').src = imgSrc;
        document.getElementById('galleryModalTitle').textContent = title;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeGalleryModal() {
        const modal = document.getElementById('galleryModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const pills = document.querySelectorAll('#homeCategoryFilters .cat-pill');
        const items = document.querySelectorAll('.home-menu-item');
        const searchInput = document.getElementById('homeMenuSearch');
        const emptyState = document.getElementById('homeMenuEmpty');
        const toggleBtn = document.getElementById('toggleAllMenuBtn');

        let activeCat = 'all';
        let showAll = false;

        function filterMenu() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let shown = 0;

            items.forEach(card => {
                const catMatch = activeCat === 'all' || card.dataset.category === activeCat;
                const searchMatch = !q || (card.dataset.name || '').includes(q);

                if (catMatch && searchMatch) {
                    const underLimit = showAll || activeCat !== 'all' || q !== '' || shown < 8;
                    if (underLimit) {
                        card.classList.remove('hidden');
                        shown++;
                    } else {
                        card.classList.add('hidden');
                    }
                } else {
                    card.classList.add('hidden');
                }
            });

            emptyState?.classList.toggle('hidden', shown > 0);
            if (toggleBtn) {
                toggleBtn.classList.toggle('hidden', activeCat !== 'all' || q !== '');
            }
        }

        pills.forEach(pill => {
            pill.addEventListener('click', function () {
                pills.forEach(p => {
                    p.classList.remove('t-btn-primary', 'font-bold');
                    p.classList.add('t-btn-secondary', 'font-semibold');
                });
                this.classList.remove('t-btn-secondary', 'font-semibold');
                this.classList.add('t-btn-primary', 'font-bold');
                activeCat = this.dataset.category;
                filterMenu();
            });
        });

        searchInput?.addEventListener('input', filterMenu);

        toggleBtn?.addEventListener('click', function () {
            showAll = !showAll;
            this.innerHTML = showAll
                ? '<i class="fas fa-compress mr-1.5 t-accent"></i> Show Top Highlights'
                : '<i class="fas fa-grid-2 mr-1.5 t-accent"></i> Show All {{ $menuProducts->count() }} Items';
            filterMenu();
        });
    });
</script>
@endpush
