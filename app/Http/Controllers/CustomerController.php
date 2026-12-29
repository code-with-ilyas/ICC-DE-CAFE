<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CafeSetting;
use App\Models\Customer;
use App\Models\OnlineOrder;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        if ($request->boolean('credit_only')) {
            $query->where('credit_balance', '>', 0);
        }

        $customers = $query->orderByDesc('loyalty_points')->orderBy('name')->paginate(25)->withQueryString();

        $unpaidCreditOrders = Order::where('payment_status', 'unpaid')
            ->latest('id')
            ->limit(30)
            ->get();

        $stats = [
            'total_customers' => Customer::count(),
            'total_points' => (int) Customer::sum('loyalty_points'),
            'total_credit_balance' => (float) Customer::sum('credit_balance'),
            'unpaid_pos_credit' => (float) Order::where('payment_status', 'unpaid')->sum('total_amount'),
        ];

        $currency = CafeSetting::get('currency_symbol', 'Rs');

        return view('customers.index', compact('customers', 'unpaidCreditOrders', 'stats', 'currency'));
    }

    public function show(Customer $customer)
    {
        $onlineOrders = OnlineOrder::where(function ($q) use ($customer) {
            if (! empty($customer->phone)) {
                $q->where('customer_phone', $customer->phone);
            } else {
                $q->where('customer_name', $customer->name);
            }
        })->latest('id')->limit(30)->get();

        $posOrders = Order::where('customer_name', 'like', '%' . $customer->name . '%')
            ->latest('id')
            ->limit(30)
            ->get();

        $currency = CafeSetting::get('currency_symbol', 'Rs');

        return view('customers.show', compact('customer', 'onlineOrders', 'posOrders', 'currency'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:40|unique:customers,phone',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'loyalty_points' => 'nullable|integer|min:0',
            'credit_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        $customer = Customer::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?: null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'loyalty_points' => $validated['loyalty_points'] ?? 0,
            'credit_balance' => $validated['credit_balance'] ?? 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        ActivityLog::record('customers', 'created', "Added customer {$customer->name}", $customer);

        return redirect()->route('customers.index')->with('success', "Customer {$customer->name} added.");
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['nullable', 'string', 'max:40', Rule::unique('customers', 'phone')->ignore($customer->id)],
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'loyalty_points' => 'nullable|integer|min:0',
            'credit_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        $old = ['name' => $customer->name, 'loyalty_points' => $customer->loyalty_points, 'credit_balance' => $customer->credit_balance];
        $customer->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?: null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'loyalty_points' => $validated['loyalty_points'] ?? 0,
            'credit_balance' => $validated['credit_balance'] ?? 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        ActivityLog::record('customers', 'updated', "Updated customer {$customer->name}", $customer, $old, [
            'loyalty_points' => $customer->loyalty_points,
            'credit_balance' => $customer->credit_balance,
        ]);

        return redirect()->route('customers.index')->with('success', "Customer {$customer->name} updated.");
    }

    public function destroy(Customer $customer)
    {
        $name = $customer->name;
        $customer->delete();
        ActivityLog::record('customers', 'deleted', "Removed customer {$name}");

        return redirect()->route('customers.index')->with('success', "Customer {$name} deleted.");
    }

    public function syncFromOrders()
    {
        $imported = 0;

        // 1. Import from Online Orders grouped by phone
        $onlineRows = OnlineOrder::whereNotNull('customer_phone')
            ->where('customer_phone', '!=', '')
            ->select(
                'customer_phone',
                DB::raw('MAX(customer_name) as customer_name'),
                DB::raw('MAX(customer_email) as customer_email'),
                DB::raw('MAX(delivery_address) as delivery_address'),
                DB::raw('COUNT(*) as ord_count'),
                DB::raw('SUM(total_amount) as spent')
            )
            ->groupBy('customer_phone')
            ->get();

        foreach ($onlineRows as $row) {
            $phone = trim((string) $row->customer_phone);
            if ($phone === '') {
                continue;
            }
            $exists = Customer::where('phone', $phone)->first();
            if (! $exists) {
                Customer::create([
                    'name' => $row->customer_name ?: 'Online Customer',
                    'phone' => $phone,
                    'email' => $row->customer_email,
                    'address' => $row->delivery_address,
                    'loyalty_points' => (int) floor(((float) $row->spent) / 100),
                ]);
                $imported++;
            }
        }

        // 2. Import POS Credit Orders that aren't walk-in
        $creditOrders = Order::where('payment_status', 'unpaid')
            ->select('customer_name', DB::raw('SUM(total_amount) as due'))
            ->groupBy('customer_name')
            ->get();

        foreach ($creditOrders as $co) {
            $cname = trim((string) $co->customer_name);
            if ($cname === '' || stripos($cname, 'walk-in') !== false) {
                continue;
            }
            if (! Customer::where('name', $cname)->exists()) {
                Customer::create([
                    'name' => $cname,
                    'credit_balance' => (float) $co->due,
                ]);
                $imported++;
            }
        }

        ActivityLog::record('customers', 'created', "Synced {$imported} customers from live orders");

        return redirect()->route('customers.index')->with('success', "Sync complete: {$imported} new customer profiles imported.");
    }

    public function markOrderPaid(Order $order)
    {
        $order->update(['payment_status' => 'paid', 'cash_received' => $order->total_amount]);
        ActivityLog::record('customers', 'updated', "Marked Credit Order #{$order->id} ({$order->customer_name}) as PAID", $order);

        return back()->with('success', "Order #{$order->id} marked as Paid.");
    }
}
