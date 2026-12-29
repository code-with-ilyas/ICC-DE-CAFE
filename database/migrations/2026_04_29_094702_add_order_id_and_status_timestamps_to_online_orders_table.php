<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('online_orders', function (Blueprint $table) {
            // Add order_id to link with order_items table
            $table->foreignId('order_id')->nullable()->after('id')
                  ->constrained('orders')->onDelete('set null');
            
            // Add status timeline timestamps
            $table->timestamp('confirmed_at')->nullable()->after('order_status');
            $table->timestamp('preparing_at')->nullable()->after('confirmed_at');
            $table->timestamp('ready_at')->nullable()->after('preparing_at');
            
            // Add processed_by field
            $table->foreignId('processed_by')->nullable()->after('cancelled_at')
                  ->constrained('users')->onDelete('set null');
            
            // Add index for faster queries
            $table->index('order_status');
            $table->index('ordered_at');
            $table->index('order_number');
        });
    }

    public function down()
    {
        Schema::table('online_orders', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropForeign(['processed_by']);
            $table->dropColumn([
                'order_id',
                'confirmed_at',
                'preparing_at',
                'ready_at',
                'processed_by'
            ]);
            $table->dropIndex(['order_status']);
            $table->dropIndex(['ordered_at']);
            $table->dropIndex(['order_number']);
        });
    }
};