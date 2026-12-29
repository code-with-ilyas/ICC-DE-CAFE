<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_settings', function (Blueprint $table) {
            $table->id();
            
            // Contact Information
            $table->string('contact_phone_1')->nullable();
            $table->string('contact_phone_2')->nullable();
            $table->string('contact_landline')->nullable();
            $table->string('contact_email_1')->nullable();
            $table->string('contact_email_2')->nullable();
            $table->text('contact_address')->nullable();
            
            // Business Hours
            $table->string('business_hours_weekdays')->nullable();
            $table->string('business_hours_saturday')->nullable();
            $table->string('business_hours_sunday')->nullable();
            $table->string('delivery_time')->nullable();
            
            // Footer Content
            $table->text('footer_tagline')->nullable();
            $table->string('footer_facebook_url')->nullable();
            $table->string('footer_instagram_url')->nullable();
            $table->string('footer_twitter_url')->nullable();
            $table->string('footer_whatsapp_url')->nullable();
            
            // Badges
            $table->string('badge_secure_order')->default('Secure Order');
            $table->string('badge_fast_delivery')->default('Fast Delivery');
            $table->string('badge_247_support')->default('24/7 Support');
            
            // Developer Info
            $table->string('developer_name')->nullable();
            $table->string('developer_url')->nullable();
            
            // Contact Section Title
            $table->string('contact_section_title')->default('𝒞𝒪𝒩𝒯𝒜𝒞𝒯 𝒰𝒮');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_settings');
    }
};