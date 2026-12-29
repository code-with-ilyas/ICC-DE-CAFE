<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::query();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }

        $month = $request->input('month');
        $year = $request->input('year');

        // If month selected and year is empty, set year to current year
        if ($month && !$year) {
            $year = now()->year;
        }

        if ($month) {
            $query->whereMonth('date', $month);
        }

        if ($year) {
            $query->whereYear('date', $year);
        }

        $expenses = $query->latest()->paginate(100)->withQueryString();
        $total = (clone $query)->sum('amount');

        return view('expenses.index', compact('expenses', 'total'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'amount' => 'required|numeric',
            'date' => 'required|date',
        ]);

        $expense = Expense::create($request->all());
        ActivityLog::record('expenses', 'created', "Added expense '{$expense->name}' (Rs " . number_format($expense->amount, 2) . ")", $expense);

        return redirect()->route('expenses.index')->with('success', 'Expense created successfully.');
    }

    public function show(Expense $expense)
    {
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'name' => 'required|string',
            'amount' => 'required|numeric',
            'date' => 'required|date',
        ]);

        $old = ['name' => $expense->name, 'amount' => $expense->amount, 'date' => $expense->date];
        $expense->update($request->all());
        ActivityLog::record('expenses', 'updated', "Updated expense '{$expense->name}' (Rs " . number_format($expense->amount, 2) . ")", $expense, $old, ['name' => $expense->name, 'amount' => $expense->amount, 'date' => $expense->date]);

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        $snap = ['name' => $expense->name, 'amount' => $expense->amount, 'date' => $expense->date];
        $expense->delete();
        ActivityLog::record('expenses', 'deleted', "Deleted expense '{$snap['name']}'", null, $snap, null);

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
    }
}
