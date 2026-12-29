<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CafeSetting;
use App\Models\FooterSetting;
use Illuminate\Http\Request;

class FooterSettingController extends Controller
{
    public function index()
    {
        $footer = FooterSetting::getInstance();
        $site = CafeSetting::allCached();

        return view('admin.footer-settings', compact('footer', 'site'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            // Software / Site Branding
            'cafe_name' => 'required|string|max:120',
            'site_subtitle' => 'nullable|string|max:120',
            'site_description' => 'nullable|string|max:500',
            'copyright_text' => 'nullable|string|max:200',
            'site_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif|max:2048',
            'site_favicon' => 'nullable|file|mimes:jpg,jpeg,png,webp,ico,svg|max:1024',
            'login_hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

            // Contact Information
            'contact_phone_1' => 'nullable|string|max:50',
            'contact_phone_2' => 'nullable|string|max:50',
            'contact_landline' => 'nullable|string|max:50',
            'contact_email_1' => 'nullable|email|max:150',
            'contact_email_2' => 'nullable|email|max:150',
            'contact_address' => 'nullable|string|max:500',

            // Business Hours
            'business_hours_weekdays' => 'nullable|string|max:100',
            'business_hours_saturday' => 'nullable|string|max:100',
            'business_hours_sunday' => 'nullable|string|max:100',
            'delivery_time' => 'nullable|string|max:80',

            // Footer Content & Social URLs
            'footer_tagline' => 'nullable|string|max:500',
            'footer_facebook_url' => 'nullable|string|max:255',
            'footer_instagram_url' => 'nullable|string|max:255',
            'footer_twitter_url' => 'nullable|string|max:255',
            'footer_whatsapp_url' => 'nullable|string|max:255',

            // Badges & Developer Credits
            'badge_secure_order' => 'nullable|string|max:100',
            'badge_fast_delivery' => 'nullable|string|max:100',
            'badge_247_support' => 'nullable|string|max:100',
            'developer_name' => 'nullable|string|max:120',
            'developer_url' => 'nullable|string|max:255',
            'contact_section_title' => 'nullable|string|max:120',
        ]);

        // Handle Branding Media Uploads
        $dir = public_path('uploads/branding');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $siteUpdates = [
            'cafe_name' => $validated['cafe_name'],
            'site_subtitle' => $validated['site_subtitle'] ?? 'POS & Kitchen Suite',
            'site_description' => $validated['site_description'] ?? '',
            'copyright_text' => $validated['copyright_text'] ?? 'All rights reserved.',
        ];

        if (! empty($validated['contact_phone_1'])) {
            $siteUpdates['cafe_phone'] = $validated['contact_phone_1'];
        }
        if (! empty($validated['contact_address'])) {
            $siteUpdates['cafe_address'] = $validated['contact_address'];
        }
        if (! empty($validated['contact_email_1'])) {
            $siteUpdates['site_email'] = $validated['contact_email_1'];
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
                $siteUpdates[$field] = $cfg['default'];
            }

            if ($request->hasFile($field)) {
                if ($current !== '' && str_starts_with($current, 'uploads/branding/') && file_exists(public_path($current))) {
                    @unlink(public_path($current));
                }
                $file = $request->file($field);
                $ext = $file->getClientOriginalExtension() ?: 'png';
                $filename = $cfg['prefix'] . '_' . time() . '.' . $ext;
                $file->move($dir, $filename);
                $siteUpdates[$field] = 'uploads/branding/' . $filename;
            }
        }

        CafeSetting::setMany($siteUpdates);

        // Save Footer & Contact Settings Table
        $footer = FooterSetting::first() ?? new FooterSetting();
        $footerFields = $footer->getFillable();
        $footerPayload = [];
        foreach ($footerFields as $col) {
            if (array_key_exists($col, $validated)) {
                $footerPayload[$col] = $validated[$col];
            }
        }
        $footer->fill($footerPayload);
        $footer->save();

        ActivityLog::record(
            'settings',
            'updated',
            "Updated Site & Brand Settings ({$validated['cafe_name']}, logos, favicon, contact & footer)",
            $footer,
            null,
            $siteUpdates
        );

        return redirect()->back()->with('success', 'Site, Branding, Logos, Favicon & Footer settings saved across the entire system!');
    }
}
