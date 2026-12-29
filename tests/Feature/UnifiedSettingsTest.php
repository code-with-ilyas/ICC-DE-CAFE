<?php

it('has one unified settings page with four tabs and one save', function () {
    $blade = file_get_contents(resource_path('views/admin/settings/index.blade.php'));

    foreach (['Brand &amp; Logo', 'Contact &amp; Hours', 'POS &amp; Daily', 'Receipt &amp; Footer'] as $tab) {
        expect($blade)->toContain($tab);
    }
    expect(substr_count($blade, 'id="unifiedSettingsForm"'))->toBe(1)
        ->and($blade)->toContain("route('admin.settings.update')")
        ->and($blade)->toContain('enctype="multipart/form-data"');
});

it('keeps every old settings field exactly once, duplicates removed', function () {
    $blade = file_get_contents(resource_path('views/admin/settings/index.blade.php'));

    foreach ([
        'cafe_name', 'cafe_tagline', 'site_subtitle', 'site_description',
        'site_logo', 'site_favicon', 'login_hero_image',
        'cafe_phone', 'cafe_address', 'contact_phone_2', 'contact_landline',
        'contact_email_1', 'contact_email_2', 'contact_section_title',
        'business_hours_weekdays', 'business_hours_saturday', 'business_hours_sunday',
        'delivery_time', 'footer_facebook_url', 'footer_instagram_url',
        'footer_twitter_url', 'footer_whatsapp_url',
        'currency_symbol', 'currency_code', 'tax_rate', 'service_charge_rate',
        'business_day_cutoff_hour', 'low_stock_threshold', 'online_ordering_enabled',
        'receipt_paper_width', 'receipt_header_note', 'receipt_footer_message',
        'receipt_powered_by', 'receipt_powered_contact', 'footer_tagline',
        'copyright_text', 'badge_secure_order', 'badge_fast_delivery',
        'badge_247_support', 'developer_name', 'developer_url',
    ] as $field) {
        expect(substr_count($blade, 'name="' . $field . '"'))->toBe(1, $field);
    }
    // duplicate phone/address inputs are gone; single fields sync instead
    expect($blade)->not->toContain('name="contact_phone_1"')
        ->and($blade)->not->toContain('name="contact_address"');
});

it('syncs single phone and address to footer settings and redirects old links', function () {
    $cafe = file_get_contents(app_path('Http/Controllers/Admin/CafeSettingController.php'));
    $footer = file_get_contents(app_path('Http/Controllers/Admin/FooterSettingController.php'));
    $layout = file_get_contents(resource_path('views/layouts/auth.blade.php'));

    expect($cafe)->toContain("\$footerPayload['contact_phone_1'] = \$validated['cafe_phone']")
        ->and($cafe)->toContain("\$footerPayload['contact_address'] = \$validated['cafe_address']")
        ->and($cafe)->toContain("'business_day_cutoff_hour'")
        ->and($footer)->toContain("redirect()->route('admin.settings.index')")
        ->and($layout)->not->toContain('admin.footer-settings.index')
        ->and($layout)->toContain('sidebar-label truncate">Settings</span>');
});
