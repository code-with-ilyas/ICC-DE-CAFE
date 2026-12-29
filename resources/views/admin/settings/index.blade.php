@extends('layouts.auth')

@section('page_title', 'Cafe & POS Settings')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">

    <!-- Header -->
    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center shadow"
                         style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                        <i class="fas fa-sliders text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Cafe, POS &amp; Receipt Settings</h1>
                        <p class="text-slate-400 text-xs sm:text-sm">Centralized configuration for brand identity, currency, tax/service charge, stock alerts &amp; thermal receipts.</p>
                    </div>
                </div>
            </div>

            <button type="submit" form="cafeSettingsForm"
                    class="px-6 py-2.5 rounded-xl text-sm font-extrabold transition shadow-lg flex items-center gap-2 hover:brightness-105"
                    style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                <i class="fas fa-save"></i> Save All Settings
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
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form id="cafeSettingsForm" method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        @csrf

        <!-- Left 8 columns: Settings Cards -->
        <div class="xl:col-span-8 space-y-6">

            <!-- Brand & Receipt Identity -->
            <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
                <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                    <i class="fas fa-store text-amber-400"></i>
                    <h2 class="text-base font-bold text-white">Brand &amp; Branch Identity</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Cafe Brand Name *</label>
                        <input type="text" name="cafe_name" required
                               value="{{ old('cafe_name', $settings['cafe_name'] ?? 'ICC De Cafe') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Contact Phone *</label>
                        <input type="text" name="cafe_phone" required
                               value="{{ old('cafe_phone', $settings['cafe_phone'] ?? '0325-0206666') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Tagline</label>
                        <input type="text" name="cafe_tagline"
                               value="{{ old('cafe_tagline', $settings['cafe_tagline'] ?? '') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Branch Address (Shown on Receipt) *</label>
                        <textarea name="cafe_address" rows="2" required
                                  class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">{{ old('cafe_address', $settings['cafe_address'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Currency, Tax & Operations -->
            <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
                <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                    <i class="fas fa-coins text-amber-400"></i>
                    <h2 class="text-base font-bold text-white">Currency, Tax &amp; Operations</h2>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Currency Symbol *</label>
                        <input type="text" name="currency_symbol" required
                               value="{{ old('currency_symbol', $settings['currency_symbol'] ?? 'Rs') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Currency Code *</label>
                        <input type="text" name="currency_code" required
                               value="{{ old('currency_code', $settings['currency_code'] ?? 'PKR') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Default Tax / GST (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="tax_rate" required
                               value="{{ old('tax_rate', $settings['tax_rate'] ?? '0') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Service Charge (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="service_charge_rate" required
                               value="{{ old('service_charge_rate', $settings['service_charge_rate'] ?? '0') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Business Day Cutoff Hour (0-23)</label>
                        <input type="number" min="0" max="23" name="business_day_cutoff_hour" required
                               value="{{ old('business_day_cutoff_hour', $settings['business_day_cutoff_hour'] ?? '1') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                        <span class="text-[11px] text-slate-400">e.g. 1 = business day closes at 1:00 AM</span>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Low Stock Alert Threshold</label>
                        <input type="number" step="0.5" min="0" name="low_stock_threshold" required
                               value="{{ old('low_stock_threshold', $settings['low_stock_threshold'] ?? '5') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>

                    <div class="sm:col-span-2 md:col-span-3 pt-2">
                        <label class="inline-flex items-center gap-3 cursor-pointer select-none px-4 py-3 rounded-xl bg-slate-900 border border-slate-700">
                            <input type="checkbox" name="online_ordering_enabled" value="1"
                                   {{ old('online_ordering_enabled', $settings['online_ordering_enabled'] ?? '1') == '1' ? 'checked' : '' }}
                                   class="w-4 h-4 accent-amber-400">
                            <div>
                                <div class="text-sm font-bold text-white">Online Ordering Active</div>
                                <div class="text-xs text-slate-400">Allow public customers to place orders from /cafe/menu</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Thermal Receipt Settings -->
            <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
                <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                    <i class="fas fa-receipt text-amber-400"></i>
                    <h2 class="text-base font-bold text-white">Thermal Receipt Layout &amp; Print Copy</h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Thermal Paper Width *</label>
                        <select name="receipt_paper_width" class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                            <option value="80mm" {{ ($settings['receipt_paper_width'] ?? '80mm') === '80mm' ? 'selected' : '' }}>80mm Standard Thermal</option>
                            <option value="58mm" {{ ($settings['receipt_paper_width'] ?? '80mm') === '58mm' ? 'selected' : '' }}>58mm Compact Thermal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Receipt Copy Label</label>
                        <input type="text" name="receipt_header_note"
                               value="{{ old('receipt_header_note', $settings['receipt_header_note'] ?? 'Customer Copy') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Receipt Footer Greeting</label>
                        <input type="text" name="receipt_footer_message"
                               value="{{ old('receipt_footer_message', $settings['receipt_footer_message'] ?? 'Thank You for your kind visit.') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Powered By Line</label>
                        <input type="text" name="receipt_powered_by"
                               value="{{ old('receipt_powered_by', $settings['receipt_powered_by'] ?? 'Powered by : M.ilyas') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Support / Developer Contact</label>
                        <input type="text" name="receipt_powered_contact"
                               value="{{ old('receipt_powered_contact', $settings['receipt_powered_contact'] ?? 'Contact : 03497871912') }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Right 4 columns: Live Receipt Preview -->
        <div class="xl:col-span-4">
            <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 p-5 sticky top-24">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <i class="fas fa-print text-amber-400"></i> Live Receipt Preview
                    </h3>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-400/15 text-amber-300">
                        {{ $settings['receipt_paper_width'] ?? '80mm' }}
                    </span>
                </div>

                <div class="bg-white text-black rounded-xl p-4 font-mono text-xs shadow-inner border border-slate-300 mx-auto max-w-[300px]">
                    <div class="text-center border-b border-dashed border-black pb-2 mb-2">
                        <div class="text-base font-black tracking-wide uppercase">{{ $settings['cafe_name'] ?? 'ICC De Cafe' }}</div>
                        <div class="text-[10px] font-bold mt-1 leading-snug">{{ $settings['cafe_address'] ?? '' }}</div>
                        <div class="text-[10px] font-bold mt-1">Contact: {{ $settings['cafe_phone'] ?? '' }}</div>
                        <div class="text-[11px] font-black mt-1">{{ $settings['receipt_header_note'] ?? 'Customer Copy' }}</div>
                    </div>
                    <div class="flex justify-between text-[10px] font-bold py-0.5">
                        <span>Bill #: 8937</span><span>Date: {{ now()->format('d-m-Y') }}</span>
                    </div>
                    <div class="border-t border-b border-dashed border-black py-1.5 my-1.5 space-y-1">
                        <div class="flex justify-between"><span>1x Zinger Burger</span><span>{{ $settings['currency_symbol'] ?? 'Rs' }} 550</span></div>
                        <div class="flex justify-between"><span>2x Mint Margarita</span><span>{{ $settings['currency_symbol'] ?? 'Rs' }} 400</span></div>
                    </div>
                    @if((float)($settings['tax_rate'] ?? 0) > 0)
                        <div class="flex justify-between text-[10px]"><span>GST ({{ $settings['tax_rate'] }}%)</span><span>{{ $settings['currency_symbol'] ?? 'Rs' }} {{ number_format(950 * ((float)$settings['tax_rate'] / 100), 0) }}</span></div>
                    @endif
                    <div class="flex justify-between font-black text-sm pt-1 border-t border-black mt-1">
                        <span>TOTAL</span>
                        <span>{{ $settings['currency_symbol'] ?? 'Rs' }} {{ number_format(950 * (1 + ((float)($settings['tax_rate'] ?? 0) + (float)($settings['service_charge_rate'] ?? 0)) / 100), 0) }}</span>
                    </div>
                    <div class="text-center border-t border-dashed border-black pt-2 mt-2 text-[10px] font-bold">
                        <div>{{ $settings['receipt_footer_message'] ?? 'Thank You for your kind visit.' }}</div>
                        <div class="mt-1">{{ $settings['receipt_powered_by'] ?? '' }}</div>
                        <div>{{ $settings['receipt_powered_contact'] ?? '' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
