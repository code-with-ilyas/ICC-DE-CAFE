<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('waiters')) {
            Schema::create('waiters', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        } else {
            // Self-healing for a partial/skeleton table: add only what is missing.
            Schema::table('waiters', function (Blueprint $table) {
                if (! Schema::hasColumn('waiters', 'name')) {
                    $table->string('name')->nullable();
                }
                if (! Schema::hasColumn('waiters', 'is_active')) {
                    $table->boolean('is_active')->default(true);
                }
                if (! Schema::hasColumn('waiters', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (! Schema::hasColumn('waiters', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });
        }

        // Backfill waiter names already typed on old orders (data preserved).
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'waiter_name')) {
            $names = DB::table('orders')
                ->whereNotNull('waiter_name')
                ->where('waiter_name', '!=', '')
                ->distinct()
                ->pluck('waiter_name');

            foreach ($names as $name) {
                $name = trim((string) $name);
                if ($name === '') {
                    continue;
                }
                DB::table('waiters')->updateOrInsert(
                    ['name' => $name],
                    ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('waiters');
    }
};
