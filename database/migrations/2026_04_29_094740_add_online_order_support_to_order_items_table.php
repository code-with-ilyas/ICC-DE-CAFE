<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Make order_id nullable to support online orders
            $table->foreignId('order_id')->nullable()->change();
            
            // Add order_source to distinguish between manual and online orders
            $table->enum('order_source', ['manual', 'online'])->nullable()->after('order_id');
            
            // Add index for better performance
            $table->index('order_source');
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Revert order_id to not nullable (this might fail if there are null values)
            $table->foreignId('order_id')->nullable(false)->change();
            
            $table->dropColumn('order_source');
            $table->dropIndex(['order_source']);
        });
    }
};