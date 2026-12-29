<?php

namespace App\Helpers;

use App\Models\OnlineOrder;

class OrderHelper
{
    /**
     * Generate unique order number for online orders
     * Format: ONLINE-YYYYMMDD-0001
     */
    public static function generateOnlineOrderNumber()
    {
        $prefix = 'ONLINE';
        $date = now()->format('Ymd');
        
        // Get the last order for today
        $lastOrder = OnlineOrder::whereDate('created_at', today())
            ->latest()
            ->first();
        
        if ($lastOrder) {
            // Extract the last 4 digits from order number
            $lastNumber = intval(substr($lastOrder->order_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return $prefix . '-' . $date . '-' . $newNumber;
    }
    
    /**
     * Alternative format: CAFE-00001
     */
    public static function generateSimpleOrderNumber()
    {
        $lastOrder = OnlineOrder::latest()->first();
        
        if ($lastOrder) {
            $lastNumber = intval(substr($lastOrder->order_number, -5));
            $newNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '00001';
        }
        
        return 'CAFE-' . $newNumber;
    }
}