<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function indexExists(string $table, string $indexName): bool
    {
        $database = DB::getDatabaseName();
        $result = DB::select(
            'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$database, $table, $indexName]
        );

        return !empty($result);
    }

    private function addIndexIfMissing(string $table, string $column, string $indexName): void
    {
        if (Schema::hasTable($table) && Schema::hasColumn($table, $column) && !$this->indexExists($table, $indexName)) {
            Schema::table($table, function (Blueprint $blueprint) use ($column, $indexName) {
                $blueprint->index($column, $indexName);
            });
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (Schema::hasTable($table) && $this->indexExists($table, $indexName)) {
            Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
                $blueprint->dropIndex($indexName);
            });
        }
    }

    public function up(): void
    {
        if (Schema::hasTable('purchase_items')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                if (!Schema::hasColumn('purchase_items', 'product_name')) {
                    $table->string('product_name')->nullable()->after('product_id');
                }
                $table->unsignedBigInteger('product_id')->nullable()->change();
            });
        }

        $this->addIndexIfMissing('orders', 'created_at', 'idx_orders_created_at');
        $this->addIndexIfMissing('orders', 'printed', 'idx_orders_printed');
        $this->addIndexIfMissing('orders', 'deleted_at', 'idx_orders_deleted_at');
        $this->addIndexIfMissing('orders', 'customer_name', 'idx_orders_customer_name');

        $this->addIndexIfMissing('order_items', 'deleted_at', 'idx_order_items_deleted_at');

        $this->addIndexIfMissing('products', 'category_id', 'idx_products_category_id');
        $this->addIndexIfMissing('products', 'is_available', 'idx_products_is_available');

        $this->addIndexIfMissing('expenses', 'date', 'idx_expenses_date');
        $this->addIndexIfMissing('purchase_stocks', 'date', 'idx_purchase_stocks_date');
    }

    public function down(): void
    {
        $this->dropIndexIfExists('orders', 'idx_orders_created_at');
        $this->dropIndexIfExists('orders', 'idx_orders_printed');
        $this->dropIndexIfExists('orders', 'idx_orders_deleted_at');
        $this->dropIndexIfExists('orders', 'idx_orders_customer_name');

        $this->dropIndexIfExists('order_items', 'idx_order_items_deleted_at');

        $this->dropIndexIfExists('products', 'idx_products_category_id');
        $this->dropIndexIfExists('products', 'idx_products_is_available');

        $this->dropIndexIfExists('expenses', 'idx_expenses_date');
        $this->dropIndexIfExists('purchase_stocks', 'idx_purchase_stocks_date');

        if (Schema::hasTable('purchase_items') && Schema::hasColumn('purchase_items', 'product_name')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                $table->dropColumn('product_name');
            });
        }
    }
};
