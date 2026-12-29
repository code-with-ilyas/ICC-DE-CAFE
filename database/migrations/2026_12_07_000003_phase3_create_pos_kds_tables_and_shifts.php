<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cashier_shifts')) {
            Schema::create('cashier_shifts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('user_name');
                $table->string('status', 20)->default('open')->index();
                $table->timestamp('opened_at');
                $table->timestamp('closed_at')->nullable();
                $table->decimal('opening_float', 10, 2)->default(0);
                $table->decimal('cash_sales_total', 10, 2)->default(0);
                $table->decimal('digital_sales_total', 10, 2)->default(0);
                $table->decimal('expenses_total', 10, 2)->default(0);
                $table->decimal('expected_cash', 10, 2)->nullable();
                $table->decimal('actual_cash', 10, 2)->nullable();
                $table->decimal('variance', 10, 2)->nullable();
                $table->unsignedInteger('orders_count')->default(0);
                $table->text('notes')->nullable();
                $table->string('closed_by_name')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('cafe_tables')) {
            Schema::create('cafe_tables', function (Blueprint $table) {
                $table->id();
                $table->string('code', 30)->unique();
                $table->string('name', 60);
                $table->unsignedInteger('capacity')->default(4);
                $table->string('section', 60)->default('Main Hall');
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'order_type')) {
                $table->string('order_type', 20)->default('dine_in')->after('table_number');
            }
            if (! Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method', 30)->default('cash')->after('order_type');
            }
            if (! Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status', 20)->default('paid')->after('payment_method');
            }
            if (! Schema::hasColumn('orders', 'cash_received')) {
                $table->decimal('cash_received', 10, 2)->nullable()->after('total_amount');
            }
            if (! Schema::hasColumn('orders', 'change_returned')) {
                $table->decimal('change_returned', 10, 2)->default(0)->after('cash_received');
            }
            if (! Schema::hasColumn('orders', 'tax_amount')) {
                $table->decimal('tax_amount', 10, 2)->default(0)->after('subtotal');
            }
            if (! Schema::hasColumn('orders', 'service_charge_amount')) {
                $table->decimal('service_charge_amount', 10, 2)->default(0)->after('tax_amount');
            }
            if (! Schema::hasColumn('orders', 'kitchen_status')) {
                $table->string('kitchen_status', 20)->default('pending')->after('printed')->index();
            }
            if (! Schema::hasColumn('orders', 'kitchen_started_at')) {
                $table->timestamp('kitchen_started_at')->nullable()->after('kitchen_status');
            }
            if (! Schema::hasColumn('orders', 'kitchen_ready_at')) {
                $table->timestamp('kitchen_ready_at')->nullable()->after('kitchen_started_at');
            }
            if (! Schema::hasColumn('orders', 'cashier_shift_id')) {
                $table->unsignedBigInteger('cashier_shift_id')->nullable()->after('kitchen_ready_at')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = [
                'order_type', 'payment_method', 'payment_status',
                'cash_received', 'change_returned', 'tax_amount', 'service_charge_amount',
                'kitchen_status', 'kitchen_started_at', 'kitchen_ready_at', 'cashier_shift_id',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('cafe_tables');
        Schema::dropIfExists('cashier_shifts');
    }
};
