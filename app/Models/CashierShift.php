<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashierShift extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'status',
        'opened_at',
        'closed_at',
        'opening_float',
        'cash_sales_total',
        'digital_sales_total',
        'expenses_total',
        'expected_cash',
        'actual_cash',
        'variance',
        'orders_count',
        'notes',
        'closed_by_name',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'opening_float' => 'float',
        'cash_sales_total' => 'float',
        'digital_sales_total' => 'float',
        'expenses_total' => 'float',
        'expected_cash' => 'float',
        'actual_cash' => 'float',
        'variance' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'cashier_shift_id');
    }

    public static function currentOpen(): ?self
    {
        return self::where('status', 'open')->latest('id')->first();
    }

    /**
     * Compute live cash, digital, online, expense & expected drawer totals during this shift window.
     */
    public function computeLiveSummary(): array
    {
        $endTime = $this->closed_at ?? now();

        $posOrders = Order::where(function ($q) use ($endTime) {
            $q->where('cashier_shift_id', $this->id)
              ->orWhere(function ($sq) use ($endTime) {
                  $sq->whereNull('cashier_shift_id')
                     ->where('created_at', '>=', $this->opened_at)
                     ->where('created_at', '<=', $endTime);
              });
        })->get();

        $cashSales = 0.0;
        $digitalSales = 0.0;
        $byMethod = [
            'cash' => 0.0,
            'card' => 0.0,
            'easypaisa' => 0.0,
            'jazzcash' => 0.0,
            'split' => 0.0,
            'credit' => 0.0,
        ];

        foreach ($posOrders as $order) {
            $method = strtolower((string) ($order->payment_method ?? 'cash'));
            $amount = (float) $order->total_amount;
            $byMethod[$method] = ($byMethod[$method] ?? 0.0) + $amount;

            if ($method === 'cash' || $method === '') {
                $cashSales += $amount;
            } elseif ($method === 'split') {
                $cashPart = min($amount, max(0.0, (float) ($order->cash_received ?? 0)));
                $cashSales += $cashPart;
                $digitalSales += max(0.0, $amount - $cashPart);
            } else {
                $digitalSales += $amount;
            }
        }

        $expensesTotal = (float) Expense::whereDate('date', '>=', $this->opened_at->toDateString())
            ->whereDate('date', '<=', $endTime->toDateString())
            ->sum('amount');

        $expectedCash = (float) $this->opening_float + $cashSales - $expensesTotal;

        return [
            'orders_count' => $posOrders->count(),
            'cash_sales_total' => round($cashSales, 2),
            'digital_sales_total' => round($digitalSales, 2),
            'gross_sales_total' => round($cashSales + $digitalSales, 2),
            'expenses_total' => round($expensesTotal, 2),
            'expected_cash' => round($expectedCash, 2),
            'by_method' => $byMethod,
        ];
    }
}
