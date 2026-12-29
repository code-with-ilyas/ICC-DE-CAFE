<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountFieldsToOrdersAndOrderItems extends Migration
{
    public function up()
    {
        // Add to orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->default(0)->after('table_number');
            $table->decimal('total_discount', 10, 2)->default(0)->after('subtotal');
            $table->decimal('global_discount_percent', 5, 2)->default(0)->after('total_discount');
        });

        // Add to order_items table
        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('discount_percent', 5, 2)->default(0)->after('subtotal');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('discount_percent');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'total_discount', 'global_discount_percent']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['discount_percent', 'discount_amount']);
        });
    }
}
