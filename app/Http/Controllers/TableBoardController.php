<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CafeSetting;
use App\Models\CafeTable;
use App\Models\Order;
use Illuminate\Http\Request;

class TableBoardController extends Controller
{
    public function index()
    {
        $tables = CafeTable::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $activeOrders = Order::getBusinessDayOrders()
            ->where('printed', false)
            ->with('items.product')
            ->get();

        $ordersByTable = [];
        foreach ($activeOrders as $ord) {
            $key = strtolower(trim((string) ($ord->table_number ?? '')));
            if ($key !== '') {
                $ordersByTable[$key][] = $ord;
            }
        }

        $currency = CafeSetting::get('currency_symbol', 'Rs');

        return view('tables.index', compact('tables', 'ordersByTable', 'currency'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:cafe_tables,code',
            'name' => 'required|string|max:60',
            'capacity' => 'required|integer|min:1|max:50',
            'section' => 'required|string|max:60',
        ]);

        $maxSort = (int) CafeTable::max('sort_order');
        $table = CafeTable::create($validated + [
            'is_active' => true,
            'sort_order' => $maxSort + 1,
        ]);

        ActivityLog::record('tables', 'created', "Added table {$table->name} ({$table->code})", $table);

        return redirect()->route('tables.index')->with('success', "Table {$table->name} added.");
    }

    public function destroy(CafeTable $table)
    {
        $name = $table->name;
        $table->delete();
        ActivityLog::record('tables', 'deleted', "Removed table {$name}");

        return redirect()->route('tables.index')->with('success', "Table {$name} removed.");
    }
}
