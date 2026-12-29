<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CafeSetting;
use App\Models\CashierShift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $activeShift = CashierShift::currentOpen();
        $liveSummary = $activeShift ? $activeShift->computeLiveSummary() : null;
        $shifts = CashierShift::orderByDesc('id')->paginate(20);
        $currency = CafeSetting::get('currency_symbol', 'Rs');

        return view('shifts.index', compact('activeShift', 'liveSummary', 'shifts', 'currency'));
    }

    public function open(Request $request)
    {
        if (CashierShift::currentOpen()) {
            return back()->with('error', 'A cashier shift is already open. Please close the active shift first.');
        }

        $validated = $request->validate([
            'opening_float' => 'required|numeric|min:0|max:9999999',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $shift = CashierShift::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'status' => 'open',
            'opened_at' => now(),
            'opening_float' => $validated['opening_float'],
            'notes' => $validated['notes'] ?? null,
        ]);

        ActivityLog::record(
            'shifts',
            'created',
            "Opened Cashier Shift #{$shift->id} with float Rs " . number_format($shift->opening_float, 2),
            $shift,
            null,
            ['opening_float' => $shift->opening_float]
        );

        return redirect()->route('shifts.index')->with('success', "Shift #{$shift->id} opened successfully.");
    }

    public function close(Request $request, CashierShift $shift)
    {
        if ($shift->status === 'closed') {
            return back()->with('error', 'This shift has already been closed.');
        }

        $validated = $request->validate([
            'actual_cash' => 'required|numeric|min:0|max:9999999',
            'notes' => 'nullable|string|max:500',
        ]);

        $summary = $shift->computeLiveSummary();
        $actualCash = (float) $validated['actual_cash'];
        $expectedCash = (float) $summary['expected_cash'];
        $variance = round($actualCash - $expectedCash, 2);

        $shift->update([
            'status' => 'closed',
            'closed_at' => now(),
            'cash_sales_total' => $summary['cash_sales_total'],
            'digital_sales_total' => $summary['digital_sales_total'],
            'expenses_total' => $summary['expenses_total'],
            'expected_cash' => $expectedCash,
            'actual_cash' => $actualCash,
            'variance' => $variance,
            'orders_count' => $summary['orders_count'],
            'notes' => $validated['notes'] ?? $shift->notes,
            'closed_by_name' => auth()->user()->name,
        ]);

        ActivityLog::record(
            'shifts',
            'updated',
            "Closed Shift #{$shift->id} | Expected: Rs " . number_format($expectedCash, 2) . " | Counted: Rs " . number_format($actualCash, 2) . " | Variance: Rs " . number_format($variance, 2),
            $shift,
            ['status' => 'open'],
            [
                'status' => 'closed',
                'expected_cash' => $expectedCash,
                'actual_cash' => $actualCash,
                'variance' => $variance,
            ]
        );

        return redirect()->route('shifts.report', $shift)->with('success', "Shift #{$shift->id} closed and Z-Report generated.");
    }

    public function report(CashierShift $shift)
    {
        $summary = $shift->computeLiveSummary();
        $currency = CafeSetting::get('currency_symbol', 'Rs');
        $cafeName = CafeSetting::get('cafe_name', 'ICC De Cafe');

        return view('shifts.report', compact('shift', 'summary', 'currency', 'cafeName'));
    }
}
