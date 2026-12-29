<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_purchases_table.php
public function up()
{
    Schema::create('purchases', function (Blueprint $table) {
        $table->id();
        $table->string('purchase_number')->unique();
        $table->string('supplier_name')->nullable();
        $table->string('supplier_phone')->nullable();
        $table->date('purchase_date');
        $table->decimal('total_amount', 10, 2)->default(0);
        $table->decimal('discount', 10, 2)->default(0);
        $table->decimal('paid_amount', 10, 2)->default(0);
        $table->decimal('due_amount', 10, 2)->default(0);
        $table->text('notes')->nullable();
        $table->string('status')->default('pending'); // pending, completed, cancelled
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
