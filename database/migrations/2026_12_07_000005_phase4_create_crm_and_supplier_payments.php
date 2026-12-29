<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone', 40)->nullable()->unique();
                $table->string('email')->nullable();
                $table->text('address')->nullable();
                $table->integer('loyalty_points')->default(0);
                $table->decimal('credit_balance', 10, 2)->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('supplier_payments')) {
            Schema::create('supplier_payments', function (Blueprint $table) {
                $table->id();
                $table->string('supplier_name')->index();
                $table->string('supplier_phone', 40)->nullable();
                $table->foreignId('purchase_id')->nullable()->constrained('purchases')->nullOnDelete();
                $table->decimal('amount', 10, 2);
                $table->string('payment_method', 30)->default('cash');
                $table->date('payment_date');
                $table->string('reference', 120)->nullable();
                $table->text('notes')->nullable();
                $table->string('recorded_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_payments');
        Schema::dropIfExists('customers');
    }
};
