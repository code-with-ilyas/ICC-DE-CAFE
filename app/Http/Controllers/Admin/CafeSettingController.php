<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CafeSetting;
use App\Models\FooterSetting;
use Illuminate\Http\Request;

/**
 * One unified Settings page (4 tabs): Brand & Logo, Contact & Hours,
 * POS & Daily, Receipt & Footer. Duplicate cafe name / phone / address
 * exist once here and are synced to both cafe_settings and
 * footer_settings so every surface stays consistent. No data is
 * deleted or migrated; both tables keep working as before.
 */
class CafeSettingController extends Controller
{
    public function index()
    {
        $settings = CafeSetting::allCached();
        $site = $settings;
        $footer = FooterSetting::getInstance();

        return view('admin.settings.index', compact('settings', 'site', 'footer'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            // Brand & Logo
            'cafe_name' => 'required|string|max:120',
            'cafe_tagline' => 'nullable|string|max:255',
            'site_subtitle' => 'nullable|string|max:120',
            'site_description' => 'nullable|string|max:500',
            'site_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif|max:2048',
            'site_favicon' => 'nullable|file|mimes:jpg,jpeg,png,webp,ico,svg|max:1024',
            'login_hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

            // Contact & Hours (phone/address once, synced below)
            'cafe_phone' => 'required|string|max:50',
            'cafe_address' => 'required|string|max:500',
            'contact_section_title' => 'nullable|string|max:120',
            'contact_phone_2' => 'nullable|string|max:50',
            'contact_landline' => 'nullable|string|max:50',
            'contact_email_1' => 'nullable|email|max:150',
            'contact_email_2' => 'nullable|email|max:150',
            'business_hours_weekdays' => 'nullable|string|max:100',
            'business_hours_saturday' => 'nullable|string|max:100',
            'business_hours_sunday' => 'nullable|string|max:100',
            'delivery_time' => 'nullable|string|max:80',
            'footer_facebook_url' => 'nullable|string|max:255',
            'footer_instagram_url' => 'nullable|string|max:255',
            'footer_twitter_url' => 'nullable|string|max:255',
            'footer_whatsapp_url' => 'nullable|string|max:255',

            // POS & Daily
            'currency_symbol' => 'required|string|max:12',
            'currency_code' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'service_charge_rate' => 'required|numeric|min:0|max:100',
            'business_day_cutoff_hour' => 'required|integer|min:0|max:23',
            'low_stock_threshold' => 'required|numeric|min:0|max:100000',

            // Receipt & Footer
            'receipt_header_note' => 'nullable|string|max:100',
            'receipt_footer_message' => 'nullable|string|max:255',
            'receipt_powered_by' => 'nullable|string|max:120',
            'receipt_powered_contact' => 'nullable|string|max:120',
            'receipt_paper_width' => 'required|in:58mm,80mm',
            'footer_tagline' => 'nullable|string|max:500',
            'copyright_text' => 'nullable|string|max:200',
            'badge_secure_order' => 'nullable|string|max:100',
            'badge_fast_delivery' => 'nullable|string|max:100',
            'badge_247_support' => 'nullable|string|max:100',
            'developer_name' => 'nullable|string|max:120',
            'developer_url' => 'nullable|string|max:255',
        ]);

        // --- cafe_settings ---
        $cafeUpdates = [
            'cafe_name' => $validated['cafe_name'],
            'cafe_tagline' => $validated['cafe_tagline'] ?? '',
            'site_subtitle' => $validated['site_subtitle'] ?? 'POS & Kitchen Suite',
            'site_description' => $validated['site_description'] ?? '',
            'copyright_text' => $validated['copyright_text'] ?? 'All rights reserved.',
            'cafe_phone' => $validated['cafe_phone'],
            'cafe_address' => $validated['cafe_address'],
            'currency_symbol' => $validated['currency_symbol'],
            'currency_code' => $validated['currency_code'],
            'tax_rate' => $validated['tax_rate'],
            'service_charge_rate' => $validated['service_charge_rate'],
            'business_day_cutoff_hour' => $validated['business_day_cutoff_hour'],
            'low_stock_threshold' => $validated['low_stock_threshold'],
            'receipt_header_note' => $validated['receipt_header_note'] ?? '',
            'receipt_footer_message' => $validated['receipt_footer_message'] ?? '',
            'receipt_powered_by' => $validated['receipt_powered_by'] ?? '',
            'receipt_powered_contact' => $validated['receipt_powered_contact'] ?? '',
            'receipt_paper_width' => $validated['receipt_paper_width'],
            'online_ordering_enabled' => $request->has('online_ordering_enabled') ? '1' : '0',
        ];
        if (! empty($validated['contact_email_1'])) {
            $cafeUpdates['site_email'] = $validated['contact_email_1'];
        }

        // Branding uploads (same handling as the old Site & Brand page)
        $dir = public_path('uploads/branding');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $uploadMap = [
            'site_logo' => ['reset' => 'reset_logo', 'default' => 'assets/imgs/GreenBurger.png', 'prefix' => 'logo'],
            'site_favicon' => ['reset' => 'reset_favicon', 'default' => 'assets/imgs/GreenBurger.png', 'prefix' => 'favicon'],
            'login_hero_image' => ['reset' => 'reset_hero', 'default' => '', 'prefix' => 'hero'],
        ];
        foreach ($uploadMap as $field => $cfg) {
            $current = (string) CafeSetting::get($field, $cfg['default']);
            if ($request->boolean($cfg['reset'])) {
                if ($current !== '' && str_starts_with($current, 'uploads/branding/') && file_exists(public_path($current))) {
                    @unlink(public_path($current));
                }
                $cafeUpdates[$field] = $cfg['default'];
            }
            if ($request->hasFile($field)) {
                if ($current !== '' && str_starts_with($current, 'uploads/branding/') && file_exists(public_path($current))) {
                    @unlink(public_path($current));
                }
                $file = $request->file($field);
                $ext = $file->getClientOriginalExtension() ?: 'png';
                $filename = $cfg['prefix'] . '_' . time() . '.' . $ext;
                $file->move($dir, $filename);
                $cafeUpdates[$field] = 'uploads/branding/' . $filename;
            }
        }

        $old = CafeSetting::allCached();
        CafeSetting::setMany($cafeUpdates);
        $new = CafeSetting::allCached();

        // --- footer_settings (phone/address synced from the single fields) ---
        $footer = FooterSetting::first() ?? new FooterSetting();
        $footerPayload = [];
        foreach ($footer->getFillable() as $col) {
            if (array_key_exists($col, $validated)) {
                $footerPayload[$col] = $validated[$col];
            }
        }
        $footerPayload['contact_phone_1'] = $validated['cafe_phone'];
        $footerPayload['contact_address'] = $validated['cafe_address'];
        $footer->fill($footerPayload);
        $footer->save();

        $changedOld = [];
        $changedNew = [];
        foreach ($cafeUpdates as $k => $v) {
            if (($old[$k] ?? null) !== ($new[$k] ?? null)) {
                $changedOld[$k] = $old[$k] ?? null;
                $changedNew[$k] = $new[$k] ?? null;
            }
        }

        ActivityLog::record(
            'settings',
            'updated',
            'Updated unified Settings page (' . count($changedNew) . ' fields changed)',
            null,
            $changedOld ?: null,
            $changedNew ?: null
        );

        return redirect()->route('admin.settings.index')->with('success', 'Settings saved successfully.');
    }
}
