@extends('layouts.auth')

@section('page_title', 'Settings')

@section('content')
<style>
.us-wrap{max-width:1180px;margin:0 auto;padding:16px 8px 32px;color:#e2e8f0;font-family:inherit}
.us-head{background:#1e293b;border:1px solid #334155;border-radius:16px;padding:20px 24px;display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between}
.us-head h1{font-size:24px;font-weight:800;color:#fff;margin:0}
.us-head p{color:#94a3b8;font-size:13px;margin:4px 0 0}
.us-save{background:linear-gradient(135deg,#FDE047,#EAB308);color:#0B1613;border:0;border-radius:12px;padding:11px 24px;font-size:14px;font-weight:800;cursor:pointer}
.us-save:hover{filter:brightness(1.06)}
.us-tabs{display:flex;flex-wrap:wrap;gap:8px;margin:18px 0 0}
.us-tab{background:#0f172a;border:1px solid #334155;color:#cbd5e1;border-radius:999px;padding:10px 20px;font-size:14px;font-weight:700;cursor:pointer}
.us-tab.active{background:linear-gradient(135deg,#FDE047,#EAB308);color:#0B1613;border-color:transparent}
.us-panel{display:none;background:#1e293b;border:1px solid #334155;border-radius:16px;padding:24px;margin-top:14px}
.us-panel.active{display:block}
.us-grid{display:grid;grid-template-columns:1fr;gap:16px}
@media(min-width:768px){.us-grid{grid-template-columns:1fr 1fr}.us-wide{grid-column:span 2}}
@media(min-width:1100px){.us-grid3{grid-template-columns:1fr 1fr 1fr}.us-grid3 .us-wide{grid-column:span 3}}
.us-field label{display:block;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:#cbd5e1;margin-bottom:6px}
.us-field input[type=text],.us-field input[type=email],.us-field input[type=number],.us-field textarea,.us-field select{width:100%;box-sizing:border-box;background:#0f172a;border:1px solid #334155;color:#f1f5f9;border-radius:12px;padding:10px 14px;font-size:14px}
.us-note{font-size:11px;color:#94a3b8;margin-top:4px;display:block}
.us-media{display:grid;grid-template-columns:1fr;gap:16px;margin-top:18px}
@media(min-width:1000px){.us-media{grid-template-columns:1fr 1fr 1fr}}
.us-card{background:#0f172a;border:1px solid #334155;border-radius:16px;padding:16px}
.us-card h3{margin:0 0 12px;font-size:12px;text-transform:uppercase;letter-spacing:.06em;color:#fcd34d}
.us-card img{width:64px;height:64px;border-radius:14px;object-fit:cover;border:1px solid rgba(251,191,36,.3);background:#08110E}
.us-reset{font-size:11px;color:#94a3b8;display:inline-flex;gap:6px;align-items:center;cursor:pointer;margin-top:10px}
.us-alert{border-radius:12px;padding:14px 16px;font-size:14px;margin-top:16px}
.us-ok{background:rgba(16,185,129,.15);border-left:4px solid #10b981;color:#6ee7b7}
.us-err{background:rgba(239,68,68,.15);border-left:4px solid #ef4444;color:#fca5a5}
.us-check{display:inline-flex;align-items:center;gap:12px;cursor:pointer;background:#0f172a;border:1px solid #334155;border-radius:12px;padding:12px 16px}
.us-receipt{background:#fff;color:#000;border-radius:12px;padding:16px;font-family:monospace;font-size:12px;max-width:300px;margin:18px auto 0}
</style>

<div class="us-wrap">
    <form id="unifiedSettingsForm" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="us-head">
            <div>
                <h1>Settings</h1>
                <p>Brand, contact, POS, daily cutoff, receipt &amp; footer — sab ek hi page se.</p>
            </div>
            <button type="submit" class="us-save"><i class="fas fa-save"></i> Save All Settings</button>
        </div>

        @if(session('success'))
            <div class="us-alert us-ok">{{ session('success') }}</div>
        @endif
        @if(isset($errors) && $errors->any())
            <div class="us-alert us-err">
                @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
            </div>
        @endif

        <div class="us-tabs" role="tablist">
            <button type="button" class="us-tab active" data-us-tab="brand">Brand &amp; Logo</button>
            <button type="button" class="us-tab" data-us-tab="contact">Contact &amp; Hours</button>
            <button type="button" class="us-tab" data-us-tab="pos">POS &amp; Daily</button>
            <button type="button" class="us-tab" data-us-tab="receipt">Receipt &amp; Footer</button>
        </div>

        {{-- 1. Brand & Logo --}}
        <section class="us-panel active" data-us-panel="brand">
            <div class="us-grid">
                <div class="us-field">
                    <label>Cafe / Software Name *</label>
                    <input type="text" name="cafe_name" required value="{{ old('cafe_name', $settings['cafe_name'] ?? 'ICC De Cafe') }}">
                </div>
                <div class="us-field">
                    <label>Tagline</label>
                    <input type="text" name="cafe_tagline" value="{{ old('cafe_tagline', $settings['cafe_tagline'] ?? '') }}">
                </div>
                <div class="us-field">
                    <label>Navbar / Sidebar Subtitle</label>
                    <input type="text" name="site_subtitle" value="{{ old('site_subtitle', $settings['site_subtitle'] ?? 'POS & Kitchen Suite') }}">
                </div>
                <div class="us-field">
                    <label>SEO / Meta Description</label>
                    <input type="text" name="site_description" value="{{ old('site_description', $settings['site_description'] ?? '') }}">
                </div>
            </div>
            <div class="us-media">
                <div class="us-card">
                    <h3>Main Logo</h3>
                    <img id="previewSiteLogo" src="{{ \App\Models\CafeSetting::logoUrl() }}" alt="Logo Preview">
                    <input type="file" name="site_logo" accept="image/*" onchange="previewUpload(this, 'previewSiteLogo')" style="display:block;margin-top:12px;font-size:12px;color:#cbd5e1">
                    <label class="us-reset"><input type="checkbox" name="reset_logo" value="1"> Reset default</label>
                    <span class="us-note">Recommended square PNG/WEBP/SVG (512&times;512px).</span>
                </div>
                <div class="us-card">
                    <h3>Browser Favicon</h3>
                    <img id="previewSiteFavicon" src="{{ \App\Models\CafeSetting::faviconUrl() }}" alt="Favicon Preview">
                    <input type="file" name="site_favicon" accept=".ico,.png,.jpg,.jpeg,.webp,.svg" onchange="previewUpload(this, 'previewSiteFavicon')" style="display:block;margin-top:12px;font-size:12px;color:#cbd5e1">
                    <label class="us-reset"><input type="checkbox" name="reset_favicon" value="1"> Reset default</label>
                    <span class="us-note">Appears in browser tab (.png, .ico, .svg up to 1MB).</span>
                </div>
                <div class="us-card">
                    <h3>Login Showcase Photo</h3>
                    <img id="previewLoginHero" src="{{ \App\Models\CafeSetting::heroUrl() }}" alt="Hero Preview">
                    <input type="file" name="login_hero_image" accept="image/*" onchange="previewUpload(this, 'previewLoginHero')" style="display:block;margin-top:12px;font-size:12px;color:#cbd5e1">
                    <label class="us-reset"><input type="checkbox" name="reset_hero" value="1"> Use theme default</label>
                    <span class="us-note">Shown on the Login &amp; Register showcase.</span>
                </div>
            </div>
        </section>

        {{-- 2. Contact & Hours --}}
        <section class="us-panel" data-us-panel="contact">
            <div class="us-grid us-grid3">
                <div class="us-field">
                    <label>Contact Phone *</label>
                    <input type="text" name="cafe_phone" required value="{{ old('cafe_phone', $settings['cafe_phone'] ?? '0325-0206666') }}">
                </div>
                <div class="us-field">
                    <label>Secondary / Landline Phone</label>
                    <input type="text" name="contact_phone_2" value="{{ old('contact_phone_2', $footer->contact_phone_2 ?? '(0943) 480-406') }}">
                </div>
                <div class="us-field">
                    <label>Landline Extra</label>
                    <input type="text" name="contact_landline" value="{{ old('contact_landline', $footer->contact_landline ?? '') }}">
                </div>
                <div class="us-field">
                    <label>Primary Email</label>
                    <input type="email" name="contact_email_1" value="{{ old('contact_email_1', $footer->contact_email_1 ?? ($settings['site_email'] ?? 'hello@iccdecafe.com')) }}">
                </div>
                <div class="us-field">
                    <label>Support / Secondary Email</label>
                    <input type="email" name="contact_email_2" value="{{ old('contact_email_2', $footer->contact_email_2 ?? '') }}">
                </div>
                <div class="us-field">
                    <label>Contact Heading Title</label>
                    <input type="text" name="contact_section_title" value="{{ old('contact_section_title', $footer->contact_section_title ?? 'CONTACT US') }}">
                </div>
                <div class="us-field us-wide">
                    <label>Cafe Address (Shown on Receipt) *</label>
                    <textarea name="cafe_address" rows="2" required>{{ old('cafe_address', $settings['cafe_address'] ?? '') }}</textarea>
                </div>
                <div class="us-field">
                    <label>Mon – Fri Hours</label>
                    <input type="text" name="business_hours_weekdays" value="{{ old('business_hours_weekdays', $footer->business_hours_weekdays ?? '1:00 PM - 1:00 AM') }}">
                </div>
                <div class="us-field">
                    <label>Saturday Hours</label>
                    <input type="text" name="business_hours_saturday" value="{{ old('business_hours_saturday', $footer->business_hours_saturday ?? '1:00 PM - 2:00 AM') }}">
                </div>
                <div class="us-field">
                    <label>Sunday Hours</label>
                    <input type="text" name="business_hours_sunday" value="{{ old('business_hours_sunday', $footer->business_hours_sunday ?? '1:00 PM - 2:00 AM') }}">
                </div>
                <div class="us-field">
                    <label>Delivery Time</label>
                    <input type="text" name="delivery_time" value="{{ old('delivery_time', $footer->delivery_time ?? '30-45 mins') }}">
                </div>
                <div class="us-field">
                    <label>Facebook URL</label>
                    <input type="text" name="footer_facebook_url" value="{{ old('footer_facebook_url', $footer->footer_facebook_url ?? '#') }}">
                </div>
                <div class="us-field">
                    <label>Instagram URL</label>
                    <input type="text" name="footer_instagram_url" value="{{ old('footer_instagram_url', $footer->footer_instagram_url ?? '#') }}">
                </div>
                <div class="us-field">
                    <label>Twitter / X URL</label>
                    <input type="text" name="footer_twitter_url" value="{{ old('footer_twitter_url', $footer->footer_twitter_url ?? '#') }}">
                </div>
                <div class="us-field">
                    <label>WhatsApp URL</label>
                    <input type="text" name="footer_whatsapp_url" value="{{ old('footer_whatsapp_url', $footer->footer_whatsapp_url ?? '#') }}">
                </div>
            </div>
        </section>

        {{-- 3. POS & Daily --}}
        <section class="us-panel" data-us-panel="pos">
            <div class="us-grid us-grid3">
                <div class="us-field">
                    <label>Currency Symbol *</label>
                    <input type="text" name="currency_symbol" required value="{{ old('currency_symbol', $settings['currency_symbol'] ?? 'Rs') }}">
                </div>
                <div class="us-field">
                    <label>Currency Code *</label>
                    <input type="text" name="currency_code" required value="{{ old('currency_code', $settings['currency_code'] ?? 'PKR') }}">
                </div>
                <div class="us-field">
                    <label>Default Tax / GST (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="tax_rate" required value="{{ old('tax_rate', $settings['tax_rate'] ?? '0') }}">
                </div>
                <div class="us-field">
                    <label>Service Charge (%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="service_charge_rate" required value="{{ old('service_charge_rate', $settings['service_charge_rate'] ?? '0') }}">
                </div>
                <div class="us-field">
                    <label>Business Day Cutoff Hour (0-23)</label>
                    <input type="number" min="0" max="23" name="business_day_cutoff_hour" required value="{{ old('business_day_cutoff_hour', $settings['business_day_cutoff_hour'] ?? '1') }}">
                    <span class="us-note">e.g. 1 = business day closes at 1:00 AM — daily tables/stats isi time reset hote hain.</span>
                </div>
                <div class="us-field">
                    <label>Low Stock Alert Threshold</label>
                    <input type="number" step="0.5" min="0" name="low_stock_threshold" required value="{{ old('low_stock_threshold', $settings['low_stock_threshold'] ?? '5') }}">
                </div>
                <div class="us-wide">
                    <label class="us-check">
                        <input type="checkbox" name="online_ordering_enabled" value="1" {{ old('online_ordering_enabled', $settings['online_ordering_enabled'] ?? '1') == '1' ? 'checked' : '' }} style="width:16px;height:16px;accent-color:#fbbf24">
                        <span><strong style="color:#fff;font-size:14px">Online Ordering Active</strong><br>
                        <span style="color:#94a3b8;font-size:12px">Allow public customers to place orders from /cafe/menu</span></span>
                    </label>
                </div>
            </div>
        </section>

        {{-- 4. Receipt & Footer --}}
        <section class="us-panel" data-us-panel="receipt">
            <div class="us-grid">
                <div class="us-field">
                    <label>Thermal Paper Width *</label>
                    <select name="receipt_paper_width">
                        <option value="80mm" {{ ($settings['receipt_paper_width'] ?? '80mm') === '80mm' ? 'selected' : '' }}>80mm Standard Thermal</option>
                        <option value="58mm" {{ ($settings['receipt_paper_width'] ?? '80mm') === '58mm' ? 'selected' : '' }}>58mm Compact Thermal</option>
                    </select>
                </div>
                <div class="us-field">
                    <label>Receipt Copy Label</label>
                    <input type="text" name="receipt_header_note" value="{{ old('receipt_header_note', $settings['receipt_header_note'] ?? 'Customer Copy') }}">
                </div>
                <div class="us-field us-wide">
                    <label>Receipt Footer Greeting</label>
                    <input type="text" name="receipt_footer_message" value="{{ old('receipt_footer_message', $settings['receipt_footer_message'] ?? 'Thank You for your kind visit.') }}">
                </div>
                <div class="us-field">
                    <label>Powered By Line</label>
                    <input type="text" name="receipt_powered_by" value="{{ old('receipt_powered_by', $settings['receipt_powered_by'] ?? 'Powered by : M.ilyas') }}">
                </div>
                <div class="us-field">
                    <label>Support / Developer Contact</label>
                    <input type="text" name="receipt_powered_contact" value="{{ old('receipt_powered_contact', $settings['receipt_powered_contact'] ?? 'Contact : 03497871912') }}">
                </div>
                <div class="us-field us-wide">
                    <label>Footer Brand Tagline</label>
                    <textarea name="footer_tagline" rows="2">{{ old('footer_tagline', $footer->footer_tagline ?? 'Fresh taste, cheesy bites, and unforgettable moments. Handcrafted pizzas, zingers, soups & shakes made to order.') }}</textarea>
                </div>
                <div class="us-field">
                    <label>Developer / Powered By Name</label>
                    <input type="text" name="developer_name" value="{{ old('developer_name', $footer->developer_name ?? 'Muhammad Ilyas') }}">
                </div>
                <div class="us-field">
                    <label>Developer URL</label>
                    <input type="text" name="developer_url" value="{{ old('developer_url', $footer->developer_url ?? '#') }}">
                </div>
                <div class="us-field">
                    <label>Copyright Text</label>
                    <input type="text" name="copyright_text" value="{{ old('copyright_text', $settings['copyright_text'] ?? 'All rights reserved.') }}">
                </div>
                <div class="us-field">
                    <label>Badge 1</label>
                    <input type="text" name="badge_secure_order" value="{{ old('badge_secure_order', $footer->badge_secure_order ?? 'Secure Order') }}">
                </div>
                <div class="us-field">
                    <label>Badge 2</label>
                    <input type="text" name="badge_fast_delivery" value="{{ old('badge_fast_delivery', $footer->badge_fast_delivery ?? 'Fast Delivery') }}">
                </div>
                <div class="us-field">
                    <label>Badge 3</label>
                    <input type="text" name="badge_247_support" value="{{ old('badge_247_support', $footer->badge_247_support ?? '24/7 Support') }}">
                </div>
            </div>

            <div class="us-receipt">
                <div style="text-align:center;border-bottom:1px dashed #000;padding-bottom:8px;margin-bottom:8px">
                    <div style="font-size:16px;font-weight:900;text-transform:uppercase">{{ $settings['cafe_name'] ?? 'ICC De Cafe' }}</div>
                    <div style="font-size:10px;font-weight:700">{{ $settings['cafe_address'] ?? '' }}</div>
                    <div style="font-size:10px;font-weight:700">Contact: {{ $settings['cafe_phone'] ?? '' }}</div>
                    <div style="font-size:11px;font-weight:900">{{ $settings['receipt_header_note'] ?? 'Customer Copy' }}</div>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:10px;font-weight:700"><span>Bill #: 8937</span><span>Date: {{ now()->format('d-m-Y') }}</span></div>
                <div style="border-top:1px dashed #000;border-bottom:1px dashed #000;padding:6px 0;margin:6px 0">
                    <div style="display:flex;justify-content:space-between"><span>1x Zinger Burger</span><span>{{ $settings['currency_symbol'] ?? 'Rs' }} 550</span></div>
                    <div style="display:flex;justify-content:space-between"><span>2x Mint Margarita</span><span>{{ $settings['currency_symbol'] ?? 'Rs' }} 400</span></div>
                </div>
                <div style="display:flex;justify-content:space-between;font-weight:900;font-size:14px"><span>TOTAL</span><span>{{ $settings['currency_symbol'] ?? 'Rs' }} {{ number_format(950 * (1 + ((float)($settings['tax_rate'] ?? 0) + (float)($settings['service_charge_rate'] ?? 0)) / 100), 0) }}</span></div>
                <div style="text-align:center;border-top:1px dashed #000;padding-top:8px;margin-top:8px;font-size:10px;font-weight:700">
                    <div>{{ $settings['receipt_footer_message'] ?? 'Thank You for your kind visit.' }}</div>
                    <div>{{ $settings['receipt_powered_by'] ?? '' }}</div>
                    <div>{{ $settings['receipt_powered_contact'] ?? '' }}</div>
                </div>
            </div>
        </section>

        <div style="display:flex;justify-content:flex-end;margin-top:18px">
            <button type="submit" class="us-save"><i class="fas fa-save"></i> Save All Settings</button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('[data-us-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('[data-us-tab]').forEach(function (t) { t.classList.toggle('active', t === tab); });
            document.querySelectorAll('[data-us-panel]').forEach(function (p) {
                p.classList.toggle('active', p.getAttribute('data-us-panel') === tab.getAttribute('data-us-tab'));
            });
        });
    });
    function previewUpload(input, imgId) {
        const file = input.files && input.files[0];
        const img = document.getElementById(imgId);
        if (!file || !img) return;
        const reader = new FileReader();
        reader.onload = function (e) { img.src = e.target.result; };
        reader.readAsDataURL(file);
    }
</script>
@endsection
