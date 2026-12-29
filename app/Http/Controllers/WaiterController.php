<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Waiter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WaiterController extends Controller
{
    public function index(Request $request)
    {
        $query = Waiter::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . trim($request->search) . '%');
        }
        $waiters = $query->orderBy('name')->paginate(100)->withQueryString();

        return view('waiters.index', compact('waiters'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:waiters,name',
            'is_active' => 'nullable|boolean',
        ]);
        $waiter = Waiter::create([
            'name' => trim($validated['name']),
            'is_active' => $request->boolean('is_active', true),
        ]);
        ActivityLog::record('waiters', 'created', "Added waiter {$waiter->name}", $waiter);

        return redirect()->route('waiters.index')->with('success', "Waiter {$waiter->name} added.");
    }

    public function update(Request $request, Waiter $waiter)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('waiters', 'name')->ignore($waiter->id)],
            'is_active' => 'nullable|boolean',
        ]);
        $waiter->update([
            'name' => trim($validated['name']),
            'is_active' => $request->boolean('is_active'),
        ]);
        ActivityLog::record('waiters', 'updated', "Updated waiter {$waiter->name}", $waiter);

        return redirect()->route('waiters.index')->with('success', "Waiter {$waiter->name} updated.");
    }

    public function destroy(Waiter $waiter)
    {
        $name = $waiter->name;
        // Orders keep waiter_name as history, so deleting a waiter
        // never changes or breaks old orders.
        $waiter->delete();
        ActivityLog::record('waiters', 'deleted', "Deleted waiter {$name}");

        return redirect()->route('waiters.index')->with('success', "Waiter {$name} deleted. Old orders keep the name in history.");
    }
}
