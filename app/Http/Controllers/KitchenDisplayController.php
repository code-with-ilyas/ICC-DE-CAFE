<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\OnlineOrder;
use App\Models\Order;
use Illuminate\Http\Request;

class KitchenDisplayController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->input('status', 'active');
        $statuses = $statusFilter === 'active'
            ? ['pending', 'preparing', 'ready']
            : [$statusFilter];

        $posTickets = Order::getBusinessDayOrders()
            ->whereIn('kitchen_status', $statuses)
            ->with('items.product')
            ->orderBy('created_at', 'asc')
            ->get();

        $onlineStatuses = $statusFilter === 'active'
            ? ['pending', 'confirmed', 'preparing', 'ready']
            : ($statusFilter === 'pending' ? ['pending', 'confirmed'] : [$statusFilter]);

        $onlineTickets = OnlineOrder::whereIn('order_status', $onlineStatuses)
            ->orderBy('created_at', 'asc')
            ->get();

        $counts = [
            'pending' => Order::getBusinessDayOrders()->where('kitchen_status', 'pending')->count()
                + OnlineOrder::whereIn('order_status', ['pending', 'confirmed'])->count(),
            'preparing' => Order::getBusinessDayOrders()->where('kitchen_status', 'preparing')->count()
                + OnlineOrder::where('order_status', 'preparing')->count(),
            'ready' => Order::getBusinessDayOrders()->where('kitchen_status', 'ready')->count()
                + OnlineOrder::where('order_status', 'ready')->count(),
        ];

        return view('kds.index', compact('posTickets', 'onlineTickets', 'statusFilter', 'counts'));
    }

    public function updatePosStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'kitchen_status' => 'required|in:pending,preparing,ready,served',
        ]);

        $old = $order->kitchen_status;
        $next = $validated['kitchen_status'];

        $updates = ['kitchen_status' => $next];
        if ($next === 'preparing' && ! $order->kitchen_started_at) {
            $updates['kitchen_started_at'] = now();
        }
        if ($next === 'ready' && ! $order->kitchen_ready_at) {
            $updates['kitchen_ready_at'] = now();
        }

        $order->update($updates);

        ActivityLog::record(
            'kds',
            'updated',
            "KDS updated POS Order #{$order->id} status from {$old} to {$next}",
            $order,
            ['kitchen_status' => $old],
            ['kitchen_status' => $next]
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'kitchen_status' => $next]);
        }

        return redirect()->route('kds.index', $request->only('status'))
            ->with('success', "Order #{$order->id} marked as " . ucfirst($next) . ".");
    }

    public function updateOnlineStatus(Request $request, OnlineOrder $onlineOrder)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:confirmed,preparing,ready,completed',
        ]);

        $old = $onlineOrder->order_status;
        $next = $validated['order_status'];

        $updates = ['order_status' => $next, 'processed_by' => auth()->id()];
        if ($next === 'confirmed' && ! $onlineOrder->confirmed_at) {
            $updates['confirmed_at'] = now();
        }
        if ($next === 'preparing' && ! $onlineOrder->preparing_at) {
            $updates['preparing_at'] = now();
        }
        if ($next === 'ready' && ! $onlineOrder->ready_at) {
            $updates['ready_at'] = now();
        }
        if ($next === 'completed' && ! $onlineOrder->completed_at) {
            $updates['completed_at'] = now();
        }

        $onlineOrder->update($updates);

        ActivityLog::record(
            'kds',
            'updated',
            "KDS updated Online Order {$onlineOrder->order_number} from {$old} to {$next}",
            $onlineOrder,
            ['order_status' => $old],
            ['order_status' => $next]
        );

        return redirect()->route('kds.index', $request->only('status'))
            ->with('success', "Online Order {$onlineOrder->order_number} marked as " . ucfirst($next) . ".");
    }
}
