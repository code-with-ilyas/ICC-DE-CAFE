<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    protected $table = 'footer_settings';
    
    protected $fillable = [
        'contact_phone_1',
        'contact_phone_2',
        'contact_landline',
        'contact_email_1',
        'contact_email_2',
        'contact_address',
        'business_hours_weekdays',
        'business_hours_saturday',
        'business_hours_sunday',
        'delivery_time',
        'footer_tagline',
        'footer_facebook_url',
        'footer_instagram_url',
        'footer_twitter_url',
        'footer_whatsapp_url',
        'badge_secure_order',
        'badge_fast_delivery',
        'badge_247_support',
        'developer_name',
        'developer_url',
        'contact_section_title',
    ];
    
    // Get the first record (singleton pattern)
    public static function getInstance()
    {
        return self::first() ?? new self();
    }
}