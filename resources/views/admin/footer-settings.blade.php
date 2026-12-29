@extends('layouts.auth')

@section('page_title', 'Site & Brand Settings')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">

    <!-- Header -->
    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow"
                     style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                    <i class="fas fa-globe text-lg"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Site, Brand &amp; Footer Settings</h1>
                    <p class="text-slate-400 text-xs sm:text-sm">Control software name, logos, favicon, phone numbers, emails, address, business hours &amp; footer credits from one place.</p>
                </div>
            </div>

            <button type="submit" form="siteSettingsForm"
                    class="px-6 py-2.5 rounded-xl text-sm font-extrabold shadow-lg transition hover:brightness-105 flex items-center gap-2"
                    style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                <i class="fas fa-save"></i> Save All Site Settings
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/15 border-l-4 border-emerald-500 text-emerald-300 p-4 rounded-xl text-sm flex items-center gap-2">
            <i class="fas fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="bg-red-500/15 border-l-4 border-red-500 text-red-300 p-4 rounded-xl text-sm space-y-1">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form id="siteSettingsForm" method="POST" action="{{ route('admin.footer-settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 1. Software Name, Subtitle, Logos & Favicon -->
        <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                <i class="fas fa-palette text-amber-400"></i>
                <div>
                    <h2 class="text-base font-bold text-white">Software Identity, Logos &amp; Favicon</h2>
                    <p class="text-xs text-slate-400">Applies globally across Website, Login/Register, Admin Sidebar, Browser Tab Favicon &amp; Thermal Receipts.</p>
                </div>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Software / Cafe Name *</label>
                        <input type="text" name="cafe_name" required
                               value="{{ old('cafe_name', $site['cafe_name'] ?? 'ICC De Cafe') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Navbar / Sidebar Subtitle</label>
                        <input type="text" name="site_subtitle"
                               value="{{ old('site_subtitle', $site['site_subtitle'] ?? 'POS & Kitchen Suite') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">SEO / Meta Description</label>
                        <input type="text" name="site_description"
                               value="{{ old('site_description', $site['site_description'] ?? '') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                </div>

                <!-- Media Upload Cards -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <!-- Main Logo -->
                    <div class="p-4 rounded-2xl bg-slate-900 border border-slate-700 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Main Logo</span>
                            <label class="inline-flex items-center gap-1.5 text-[11px] text-slate-400 cursor-pointer">
                                <input type="checkbox" name="reset_logo" value="1" class="accent-red-500"> Reset default
                            </label>
                        </div>
                        <div class="flex items-center gap-3">
                            <img id="previewSiteLogo" src="{{ \App\Models\CafeSetting::logoUrl() }}" alt="Logo Preview"
                                 class="w-16 h-16 rounded-2xl object-cover border border-amber-400/30 bg-[#08110E] shrink-0">
                            <input type="file" name="site_logo" accept="image/*"
                                   onchange="previewUpload(this, 'previewSiteLogo')"
                                   class="text-xs text-slate-300 w-full file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yellow-500 file:text-slate-900 cursor-pointer">
                        </div>
                        <p class="text-[11px] text-slate-400">Recommended square PNG/WEBP/SVG (e.g. 512&times;512px).</p>
                    </div>

                    <!-- Browser Favicon -->
                    <div class="p-4 rounded-2xl bg-slate-900 border border-slate-700 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Browser Favicon</span>
                            <label class="inline-flex items-center gap-1.5 text-[11px] text-slate-400 cursor-pointer">
                                <input type="checkbox" name="reset_favicon" value="1" class="accent-red-500"> Reset default
                            </label>
                        </div>
                        <div class="flex items-center gap-3">
                            <img id="previewSiteFavicon" src="{{ \App\Models\CafeSetting::faviconUrl() }}" alt="Favicon Preview"
                                 class="w-14 h-14 rounded-xl object-contain border border-amber-400/30 bg-[#08110E] p-1 shrink-0">
                            <input type="file" name="site_favicon" accept=".ico,.png,.jpg,.jpeg,.webp,.svg"
                                   onchange="previewUpload(this, 'previewSiteFavicon')"
                                   class="text-xs text-slate-300 w-full file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yellow-500 file:text-slate-900 cursor-pointer">
                        </div>
                        <p class="text-[11px] text-slate-400">Appears in browser tab (.png, .ico, .svg up to 1MB).</p>
                    </div>

                    <!-- Login Showcase Background -->
                    <div class="p-4 rounded-2xl bg-slate-900 border border-slate-700 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Login Showcase Photo</span>
                            <label class="inline-flex items-center gap-1.5 text-[11px] text-slate-400 cursor-pointer">
                                <input type="checkbox" name="reset_hero" value="1" class="accent-red-500"> Use theme default
                            </label>
                        </div>
                        <div class="flex items-center gap-3">
                            <img id="previewLoginHero" src="{{ \App\Models\CafeSetting::heroUrl() }}" alt="Hero Preview"
                                 class="w-16 h-16 rounded-xl object-cover border border-amber-400/30 bg-[#08110E] shrink-0">
                            <input type="file" name="login_hero_image" accept="image/*"
                                   onchange="previewUpload(this, 'previewLoginHero')"
                                   class="text-xs text-slate-300 w-full file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yellow-500 file:text-slate-900 cursor-pointer">
                        </div>
                        <p class="text-[11px] text-slate-400">Shown on the left split showcase on Login &amp; Register.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Contact Numbers, Emails & Address -->
        <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                <i class="fas fa-phone-volume text-amber-400"></i>
                <h2 class="text-base font-bold text-white">Contact Numbers, Emails &amp; Branch Address</h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Contact Heading Title</label>
                    <input type="text" name="contact_section_title"
                           value="{{ old('contact_section_title', $footer->contact_section_title ?? 'CONTACT US') }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Primary Mobile / Order Phone</label>
                    <input type="text" name="contact_phone_1"
                           value="{{ old('contact_phone_1', $footer->contact_phone_1 ?? ($site['cafe_phone'] ?? '0325-0206666')) }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Secondary / Landline Phone</label>
                    <input type="text" name="contact_phone_2"
                           value="{{ old('contact_phone_2', $footer->contact_phone_2 ?? '(0943) 480-406') }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Primary Email</label>
                    <input type="email" name="contact_email_1"
                           value="{{ old('contact_email_1', $footer->contact_email_1 ?? ($site['site_email'] ?? 'hello@iccdecafe.com')) }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Support / Secondary Email</label>
                    <input type="email" name="contact_email_2"
                           value="{{ old('contact_email_2', $footer->contact_email_2 ?? '') }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Landline Extra</label>
                    <input type="text" name="contact_landline"
                           value="{{ old('contact_landline', $footer->contact_landline ?? '') }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div class="md:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Cafe / Restaurant Address</label>
                    <textarea name="contact_address" rows="2"
                              class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">{{ old('contact_address', $footer->contact_address ?? ($site['cafe_address'] ?? '')) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 3. Business Hours & Delivery -->
        <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                <i class="fas fa-clock text-amber-400"></i>
                <h2 class="text-base font-bold text-white">Opening Hours &amp; Delivery Time</h2>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Mon – Fri</label>
                    <input type="text" name="business_hours_weekdays"
                           value="{{ old('business_hours_weekdays', $footer->business_hours_weekdays ?? '1:00 PM - 1:00 AM') }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Saturday</label>
                    <input type="text" name="business_hours_saturday"
                           value="{{ old('business_hours_saturday', $footer->business_hours_saturday ?? '1:00 PM - 2:00 AM') }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Sunday</label>
                    <input type="text" name="business_hours_sunday"
                           value="{{ old('business_hours_sunday', $footer->business_hours_sunday ?? '1:00 PM - 2:00 AM') }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Delivery Time</label>
                    <input type="text" name="delivery_time"
                           value="{{ old('delivery_time', $footer->delivery_time ?? '30-45 mins') }}"
                           class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
            </div>
        </div>

        <!-- 4. Footer Content, Social Links & Credits -->
        <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                <i class="fas fa-share-nodes text-amber-400"></i>
                <h2 class="text-base font-bold text-white">Footer Content, Social Links &amp; Credits</h2>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Footer Brand Tagline</label>
                    <textarea name="footer_tagline" rows="2"
                              class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">{{ old('footer_tagline', $footer->footer_tagline ?? 'Fresh taste, cheesy bites, and unforgettable moments. Handcrafted pizzas, zingers, soups & shakes made to order.') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Facebook URL</label>
                        <input type="text" name="footer_facebook_url"
                               value="{{ old('footer_facebook_url', $footer->footer_facebook_url ?? '#') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Instagram URL</label>
                        <input type="text" name="footer_instagram_url"
                               value="{{ old('footer_instagram_url', $footer->footer_instagram_url ?? '#') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Twitter / X URL</label>
                        <input type="text" name="footer_twitter_url"
                               value="{{ old('footer_twitter_url', $footer->footer_twitter_url ?? '#') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">WhatsApp URL</label>
                        <input type="text" name="footer_whatsapp_url"
                               value="{{ old('footer_whatsapp_url', $footer->footer_whatsapp_url ?? '#') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Developer / Powered By Name</label>
                        <input type="text" name="developer_name"
                               value="{{ old('developer_name', $footer->developer_name ?? 'Muhammad Ilyas') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Developer URL</label>
                        <input type="text" name="developer_url"
                               value="{{ old('developer_url', $footer->developer_url ?? '#') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Copyright Text</label>
                        <input type="text" name="copyright_text"
                               value="{{ old('copyright_text', $site['copyright_text'] ?? 'All rights reserved.') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Badge 1</label>
                        <input type="text" name="badge_secure_order"
                               value="{{ old('badge_secure_order', $footer->badge_secure_order ?? 'Secure Order') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Badge 2</label>
                        <input type="text" name="badge_fast_delivery"
                               value="{{ old('badge_fast_delivery', $footer->badge_fast_delivery ?? 'Fast Delivery') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Badge 3</label>
                        <input type="text" name="badge_247_support"
                               value="{{ old('badge_247_support', $footer->badge_247_support ?? '24/7 Support') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                </div>

                <div class="flex justify-end pt-3 border-t border-slate-700">
                    <button type="submit"
                            class="px-7 py-3 rounded-xl text-sm font-extrabold shadow-lg transition hover:brightness-105 flex items-center gap-2"
                            style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                        <i class="fas fa-save"></i> Save All Site Settings
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function previewUpload(input, imgId) {
        const file = input.files && input.files[0];
        const img = document.getElementById(imgId);
        if (!file || !img) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
</script>
@endsection
