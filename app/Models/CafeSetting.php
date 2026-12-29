<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class CafeSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public const CACHE_KEY = 'icc_cafe_settings_map';

    public static function defaults(): array
    {
        return [
            'cafe_name' => 'ICC De Cafe',
            'site_subtitle' => 'POS & Kitchen Suite',
            'site_description' => 'ICC De Cafe — Freshly crafted burgers, loaded pizzas, starters, soups, shakes & fast online ordering.',
            'cafe_tagline' => 'Fresh Craft Burgers, Wood-Fired Pizza & Espresso',
            'cafe_phone' => '0325-0206666',
            'site_email' => 'hello@iccdecafe.com',
            'cafe_address' => 'ICC 2 Filling Station Near Lawi Sheshu Pull Tehsil Drosh District Lower Chitral',
            'site_logo' => 'assets/imgs/GreenBurger.png',
            'site_favicon' => 'assets/imgs/GreenBurger.png',
            'login_hero_image' => '',
            'copyright_text' => 'All rights reserved.',
            'currency_symbol' => 'Rs',
            'currency_code' => 'PKR',
            'tax_rate' => '0',
            'service_charge_rate' => '0',
            'business_day_cutoff_hour' => '1',
            'low_stock_threshold' => '5',
            'receipt_header_note' => 'Customer Copy',
            'receipt_footer_message' => 'Thank You for your kind visit.',
            'receipt_powered_by' => 'Powered by : M.ilyas',
            'receipt_powered_contact' => 'Contact : 03497871912',
            'receipt_paper_width' => '80mm',
            'online_ordering_enabled' => '1',
        ];
    }

    public static function groupsMap(): array
    {
        return [
            'cafe_name' => 'identity',
            'site_subtitle' => 'identity',
            'site_description' => 'identity',
            'cafe_tagline' => 'identity',
            'cafe_phone' => 'identity',
            'site_email' => 'identity',
            'cafe_address' => 'identity',
            'site_logo' => 'branding',
            'site_favicon' => 'branding',
            'login_hero_image' => 'branding',
            'copyright_text' => 'identity',
            'currency_symbol' => 'pos',
            'currency_code' => 'pos',
            'tax_rate' => 'pos',
            'service_charge_rate' => 'pos',
            'business_day_cutoff_hour' => 'operations',
            'low_stock_threshold' => 'operations',
            'online_ordering_enabled' => 'operations',
            'receipt_header_note' => 'receipt',
            'receipt_footer_message' => 'receipt',
            'receipt_powered_by' => 'receipt',
            'receipt_powered_contact' => 'receipt',
            'receipt_paper_width' => 'receipt',
        ];
    }

    public static function allCached(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                if (! Schema::hasTable('cafe_settings')) {
                    return self::defaults();
                }

                $stored = self::query()->pluck('value', 'key')->all();

                return array_merge(self::defaults(), $stored);
            });
        } catch (\Throwable $e) {
            return self::defaults();
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::allCached();

        if (array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '') {
            return $all[$key];
        }

        return $default ?? (self::defaults()[$key] ?? null);
    }

    public static function setMany(array $values): void
    {
        $groups = self::groupsMap();

        foreach ($values as $key => $val) {
            self::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $val === null ? '' : (string) $val,
                    'group' => $groups[$key] ?? 'general',
                ]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    public static function seedDefaults(): void
    {
        $groups = self::groupsMap();

        foreach (self::defaults() as $key => $value) {
            self::firstOrCreate(
                ['key' => $key],
                [
                    'value' => (string) $value,
                    'group' => $groups[$key] ?? 'general',
                ]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    public static function brandName(): string
    {
        return (string) self::get('cafe_name', 'ICC De Cafe');
    }

    public static function logoUrl(): string
    {
        $path = (string) self::get('site_logo', 'assets/imgs/GreenBurger.png');
        if ($path !== '' && file_exists(public_path($path))) {
            return asset($path);
        }

        return asset('assets/imgs/GreenBurger.png');
    }

    public static function faviconUrl(): string
    {
        $path = (string) self::get('site_favicon', 'assets/imgs/GreenBurger.png');
        if ($path !== '' && file_exists(public_path($path))) {
            return asset($path);
        }

        return asset('assets/imgs/GreenBurger.png');
    }

    public static function heroUrl(?string $fallback = null): string
    {
        $path = (string) self::get('login_hero_image', '');
        if ($path !== '' && file_exists(public_path($path))) {
            return asset($path);
        }

        return asset($fallback ?: 'assets/imgs/blog-3.jpg');
    }
}
