<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('order_source')->default('manual'); // 'manual' or 'online'
            $table->string('online_order_id')->nullable(); // Reference to online_orders table
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['order_source', 'online_order_id']);
        });
    }
};