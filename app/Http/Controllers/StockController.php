<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CafeSetting;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $threshold = (float) CafeSetting::get('low_stock_threshold', 5);
        $query = Stock::query();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('unit')) {
            $query->where('unit', $request->unit);
        }

        if ($request->input('stock_level') === 'low') {
            $query->whereRaw(
                "CASE WHEN unit IN ('kg', 'liter') THEN quantity / 1000 ELSE quantity END <= ?",
                [$threshold]
            );
        }

        $stocks = $query->latest()->paginate(20)->withQueryString();
        return view('stocks.index', compact('stocks', 'threshold'));
    }

    public function create()
    {
        return view('stocks.create');
    }

    /**
     * STORE STOCK (convert to base unit)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|in:kg,liter,pcs',
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $quantity = $this->toBaseUnit($request->quantity, $request->unit);

        $stock = Stock::create([
            'name' => $request->name,
            'quantity' => $quantity, // ✅ base unit only
            'unit' => $request->unit,
            'price' => $request->price,
            'description' => $request->description, // <-- add this
        ]);

        ActivityLog::record('stocks', 'created', "Added stock '{$stock->name}' ({$stock->displayQuantity()})", $stock);

        return redirect()->route('stocks.index')
            ->with('success', 'Stock added successfully');
    }

    public function show(Stock $stock)
    {
        return view('stocks.show', compact('stock'));
    }

    public function edit(Stock $stock)
    {
        return view('stocks.edit', compact('stock'));
    }

    /**
     * UPDATE STOCK (convert to base unit AGAIN)
     */
    public function update(Request $request, Stock $stock)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|in:kg,liter,pcs',
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $quantity = $this->toBaseUnit($request->quantity, $request->unit);

        $old = ['name' => $stock->name, 'quantity' => $stock->quantity, 'price' => $stock->price];
        $stock->update([
            'name' => $request->name,
            'quantity' => $quantity, // ✅ base unit
            'unit' => $request->unit,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        ActivityLog::record('stocks', 'updated', "Updated stock '{$stock->name}' ({$stock->displayQuantity()})", $stock, $old, ['name' => $stock->name, 'quantity' => $stock->quantity, 'price' => $stock->price]);

        return redirect()->route('stocks.index')
            ->with('success', 'Stock updated successfully.');
    }

    public function destroy(Stock $stock)
    {
        $snap = ['name' => $stock->name, 'quantity' => $stock->quantity];
        $stock->delete();
        ActivityLog::record('stocks', 'deleted', "Deleted stock '{$snap['name']}'", null, $snap, null);

        return redirect()->route('stocks.index')
            ->with('success', 'Stock deleted successfully.');
    }

    /**
     * 🔑 Helper: convert input to base unit
     */
    private function toBaseUnit(float $qty, string $unit): float
    {
        return match ($unit) {
            'kg', 'liter' => $qty * 1000, // kg → g, liter → ml
            default => $qty,              // pcs
        };
    }
}
