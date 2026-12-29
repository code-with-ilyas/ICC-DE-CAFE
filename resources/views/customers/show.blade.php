@extends('layouts.auth')

@section('page_title', 'Customer Profile: ' . $customer->name)

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">
    <div class="bg-slate-800 rounded-2xl shadow-xl p-6 border border-slate-700 flex flex-wrap justify-between items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $customer->name }}</h1>
            <p class="text-xs sm:text-sm text-slate-400">
                {{ $customer->phone ?? 'No phone' }} &bull; {{ $customer->email ?? 'No email' }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 rounded-xl bg-amber-400/15 text-amber-300 text-xs font-bold">{{ $customer->loyalty_points }} Loyalty Pts</span>
            <span class="px-3 py-1.5 rounded-xl bg-red-500/15 text-red-300 text-xs font-bold">Credit: {{ $currency }} {{ number_format($customer->credit_balance, 2) }}</span>
            <a href="{{ route('customers.index') }}" class="px-4 py-2 rounded-xl bg-slate-700 text-white text-xs font-semibold">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
            <div class="px-5 py-3.5 bg-slate-900 border-b border-slate-700 font-bold text-white text-sm">POS Orders ({{ $posOrders->count() }})</div>
            <div class="p-4 space-y-2 text-xs">
                @forelse($posOrders as $po)
                    <div class="flex justify-between p-3 rounded-xl bg-slate-900 border border-slate-700">
                        <div>
                            <div class="font-bold text-white">#{{ $po->id }} ({{ $po->customer_name }})</div>
                            <div class="text-slate-400">{{ $po->created_at->format('d M Y h:i A') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-amber-400">{{ $currency }} {{ number_format($po->total_amount, 0) }}</div>
                            <div class="uppercase text-[10px] text-slate-400">{{ $po->payment_method ?? 'cash' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-slate-400 text-center py-4">No POS orders matched.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
            <div class="px-5 py-3.5 bg-slate-900 border-b border-slate-700 font-bold text-white text-sm">Online Orders ({{ $onlineOrders->count() }})</div>
            <div class="p-4 space-y-2 text-xs">
                @forelse($onlineOrders as $oo)
                    <div class="flex justify-between p-3 rounded-xl bg-slate-900 border border-slate-700">
                        <div>
                            <div class="font-bold text-white">{{ $oo->order_number }}</div>
                            <div class="text-slate-400">{{ $oo->created_at->format('d M Y h:i A') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-emerald-400">{{ $currency }} {{ number_format($oo->total_amount, 0) }}</div>
                            <div class="uppercase text-[10px] text-slate-400">{{ $oo->order_status }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-slate-400 text-center py-4">No online orders matched.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
