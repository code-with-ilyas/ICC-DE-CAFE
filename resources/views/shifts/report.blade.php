@extends('layouts.auth')

@section('page_title', 'Shift Z-Report #' . $shift->id)

@section('content')
<div class="container mx-auto px-4 py-4 max-w-lg">
    <div class="flex justify-between items-center mb-4 no-print">
        <a href="{{ route('shifts.index') }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-800 text-white border border-slate-700 hover:bg-slate-700">
            <i class="fas fa-arrow-left mr-1"></i> Back to Shifts
        </a>
        <button type="button" onclick="window.print()"
                class="px-5 py-2 rounded-xl text-xs font-extrabold shadow"
                style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
            <i class="fas fa-print mr-1.5"></i> Print Z-Report
        </button>
    </div>

    <div class="bg-white text-black rounded-2xl p-6 font-mono text-xs shadow-2xl border border-slate-300">
        <div class="text-center border-b-2 border-dashed border-black pb-3 mb-3">
            <div class="text-lg font-black uppercase">{{ $cafeName }}</div>
            <div class="font-bold mt-1">CASHIER SHIFT Z-REPORT (#{{ $shift->id }})</div>
            <div class="text-[11px] uppercase mt-0.5">Status: {{ strtoupper($shift->status) }}</div>
        </div>

        <div class="space-y-1.5 border-b border-dashed border-black pb-3 mb-3">
            <div class="flex justify-between"><span>Opened By:</span><span class="font-bold">{{ $shift->user_name }}</span></div>
            <div class="flex justify-between"><span>Opened At:</span><span>{{ $shift->opened_at->format('d M Y h:i A') }}</span></div>
            <div class="flex justify-between"><span>Closed At:</span><span>{{ $shift->closed_at ? $shift->closed_at->format('d M Y h:i A') : 'ACTIVE' }}</span></div>
            @if($shift->closed_by_name)
                <div class="flex justify-between"><span>Closed By:</span><span class="font-bold">{{ $shift->closed_by_name }}</span></div>
            @endif
        </div>

        <div class="space-y-1.5 border-b border-dashed border-black pb-3 mb-3">
            <div class="flex justify-between"><span>Orders Count:</span><span class="font-bold">{{ $summary['orders_count'] }}</span></div>
            <div class="flex justify-between"><span>Opening Float:</span><span>{{ $currency }} {{ number_format($shift->opening_float, 2) }}</span></div>
            <div class="flex justify-between"><span>Cash Sales:</span><span>{{ $currency }} {{ number_format($summary['cash_sales_total'], 2) }}</span></div>
            <div class="flex justify-between"><span>Digital / Card Sales:</span><span>{{ $currency }} {{ number_format($summary['digital_sales_total'], 2) }}</span></div>
            <div class="flex justify-between font-bold"><span>Gross Sales Total:</span><span>{{ $currency }} {{ number_format($summary['gross_sales_total'], 2) }}</span></div>
            <div class="flex justify-between"><span>Less Expenses:</span><span>- {{ $currency }} {{ number_format($summary['expenses_total'], 2) }}</span></div>
        </div>

        <div class="space-y-1.5 border-b border-dashed border-black pb-3 mb-3">
            @foreach($summary['by_method'] as $method => $amt)
                @if($amt > 0)
                    <div class="flex justify-between uppercase text-[11px]">
                        <span>{{ $method }}:</span>
                        <span>{{ $currency }} {{ number_format($amt, 2) }}</span>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="space-y-1.5 text-sm">
            <div class="flex justify-between font-bold">
                <span>Expected Drawer Cash:</span>
                <span>{{ $currency }} {{ number_format($shift->expected_cash ?? $summary['expected_cash'], 2) }}</span>
            </div>
            @if($shift->status === 'closed')
                <div class="flex justify-between font-bold">
                    <span>Counted Cash:</span>
                    <span>{{ $currency }} {{ number_format($shift->actual_cash, 2) }}</span>
                </div>
                <div class="flex justify-between font-black border-t border-black pt-1.5">
                    <span>Variance:</span>
                    <span>{{ $shift->variance >= 0 ? '+' : '' }}{{ $currency }} {{ number_format($shift->variance, 2) }}</span>
                </div>
            @endif
        </div>

        @if($shift->notes)
            <div class="mt-3 pt-2 border-t border-dashed border-black text-[11px]">
                <strong>Notes:</strong> {{ $shift->notes }}
            </div>
        @endif

        <div class="mt-6 pt-4 border-t border-dashed border-black text-center text-[10px]">
            Generated {{ now()->format('d M Y h:i A') }} &bull; {{ $cafeName }}
        </div>
    </div>
</div>
@endsection
