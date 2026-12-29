@extends('layouts.auth')

@section('content')
<div class="container mx-auto mt-6 px-4">

@php
    $year = request()->filled('start_date')
        ? \Carbon\Carbon::parse(request('start_date'))->year
        : now()->year;

    $icons = [
        'cheese'  => '🧀',
        'chicken' => '🍗',
        'fries'   => '🍟'
    ];

    $displayNames = [
        'cheese'  => 'Cheese Used In Each Pizza (Grams)',
        'chicken' => 'Chicken Used In Each Pizza (Grams)',
        'fries'   => 'French Fries Used In Orders (Grams)'
    ];

    $cheeseHeaderSequence = ['small','medium','large'];

    $monthNames = [
        1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',
        7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'
    ];
@endphp

{{-- Header Section - Charcoal Theme --}}
<div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-xl shadow-lg p-5 mb-6 border border-slate-700">
    <div class="flex justify-between items-center">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <div class="w-10 h-10 rounded-lg bg-yellow-500 flex items-center justify-center">
                    <i class="fas fa-chart-pie text-slate-900 text-xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-white">Ingredients Calculation Report</h2>
            </div>
            <p class="text-slate-400 text-sm">Track ingredient usage and consumption patterns</p>
        </div>
        <div class="text-right">
            <div class="text-2xl font-bold text-yellow-500">{{ $year }}</div>
            <div class="text-xs text-slate-400">Annual Report</div>
        </div>
    </div>
</div>

{{-- PDF Download Button - Yellow Theme --}}
<div class="mb-4 flex justify-end">
    <a href="{{ route('ingredients.pdf', request()->only(['start_date','end_date'])) }}"
       class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-slate-900 text-sm font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
        <i class="fas fa-file-pdf mr-2"></i> Download PDF Report
    </a>
</div>

{{-- Filter Form - Charcoal Theme --}}
<form method="GET" action="{{ route('ingredients.index') }}" class="bg-slate-800 rounded-lg shadow-md p-4 mb-6 border border-slate-700">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-slate-400 font-medium mb-1 text-sm">📅 From Date</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                   class="w-full border border-slate-600 bg-slate-700 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
        </div>

        <div>
            <label class="block text-slate-400 font-medium mb-1 text-sm">📅 To Date</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                   class="w-full border border-slate-600 bg-slate-700 text-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
        </div>

        <div class="flex items-end">
            <button type="submit" class="w-full px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-slate-900 font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                🔍 Apply Filter
            </button>
        </div>
    </div>
</form>

{{-- Active Filter Info --}}
@if(request('start_date') && request('end_date'))
<div class="mb-5 p-3 bg-yellow-500/10 border-l-4 border-yellow-500 text-yellow-500 rounded-lg shadow-sm">
    <div class="flex items-center gap-2">
        <span class="text-lg">📅</span>
        <div>
            <strong class="font-semibold">Custom Date Range:</strong>
            <span class="text-sm">{{ \Carbon\Carbon::parse(request('start_date'))->format('M d, Y') }} - {{ \Carbon\Carbon::parse(request('end_date'))->format('M d, Y') }}</span>
        </div>
    </div>
</div>
@endif

{{-- Ingredient Total Tables - Charcoal Theme --}}
@foreach($ingredients as $ingredient => $data)
<div class="bg-slate-800 rounded-2xl shadow-lg mb-6 overflow-hidden border border-slate-700">

    <div class="px-5 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600">
        <div class="flex items-center gap-2">
            <span class="text-xl">{{ $icons[$ingredient] }}</span>
            <span class="font-bold text-slate-900">{{ $displayNames[$ingredient] }} - {{ $year }}</span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-center border-collapse table-auto">
            <thead class="bg-slate-900 text-slate-400 text-sm uppercase">
                <tr>
                    @php
                        $subKeys = in_array($ingredient,['cheese','chicken'])
                            ? $cheeseHeaderSequence
                            : array_filter(array_keys($data), fn($k)=>$k!=='total');
                    @endphp
                    @foreach($subKeys as $key)
                        <th class="px-4 py-3 border border-slate-700">{{ ucfirst($key) }}</th>
                    @endforeach
                    <th class="px-4 py-3 border border-slate-700 font-semibold text-yellow-500">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-slate-800 hover:bg-slate-700/50 transition">
                    @foreach($subKeys as $key)
                        <td class="px-4 py-3 border border-slate-700">
                            <span class="inline-block bg-yellow-500/20 text-yellow-500 rounded-full px-3 py-1 text-sm font-semibold">
                                {{ $data[$key] ?? 0 }}
                            </span>
                        </td>
                    @endforeach
                    <td class="px-4 py-3 border border-slate-700">
                        <span class="inline-block bg-yellow-500 text-slate-900 rounded-full px-3 py-1 text-sm font-bold">
                            {{ $data['total'] ?? 0 }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endforeach

{{-- Monthly Report Tables - Charcoal Theme --}}
@foreach(['cheese','chicken','fries'] as $ingredient)
<div class="bg-slate-800 rounded-2xl shadow-lg mb-6 overflow-hidden border border-slate-700">

    <div class="px-5 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="text-xl">{{ $icons[$ingredient] }}</span>
                <span class="font-bold text-slate-900">Monthly {{ ucfirst($ingredient) }} Usage</span>
            </div>
            <span class="bg-slate-900/20 text-slate-900 text-xs px-3 py-1 rounded-full font-semibold">{{ $year }}</span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-center border-collapse table-auto">
            <thead class="bg-slate-900 text-slate-400 text-sm">
                <tr>
                    @foreach($monthNames as $m)
                        <th class="px-3 py-3 text-xs font-medium border border-slate-700">{{ $m }}</th>
                    @endforeach
                    <th class="px-3 py-3 text-xs font-semibold border border-slate-700 text-yellow-500">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-slate-800 hover:bg-slate-700/50 transition">
                    @php $grandTotal = 0; @endphp
                    @foreach(range(1,12) as $m)
                        @php
                            $val = $monthlySummary[$m][$ingredient]['total'] ?? 0;
                            $grandTotal += $val;
                        @endphp
                        <td class="px-3 py-2 border border-slate-700">
                            <div class="inline-block bg-yellow-500/20 text-yellow-500 rounded-full px-3 py-1 text-sm font-semibold transition transform hover:-translate-y-1 hover:shadow-lg">
                                {{ $val }}
                            </div>
                        </td>
                    @endforeach
                    <td class="px-3 py-2 border border-slate-700">
                        <div class="inline-block bg-yellow-500 text-slate-900 rounded-full px-3 py-1 text-sm font-bold">
                            {{ $grandTotal }}
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endforeach

</div>

<style>
    /* Custom scrollbar */
    .overflow-x-auto::-webkit-scrollbar {
        height: 6px;
    }
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #1e293b;
        border-radius: 10px;
    }
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #fef08a;
        border-radius: 10px;
    }
    
    /* Print styles */
    @media print {
        .bg-slate-800, .bg-slate-900, .bg-slate-700 {
            background: white !important;
        }
        .text-white, .text-slate-400, .text-slate-300 {
            color: black !important;
        }
        .text-yellow-500 {
            color: black !important;
        }
        .bg-yellow-500, .bg-yellow-600 {
            background: #e5e7eb !important;
        }
        .border-slate-700 {
            border-color: #ddd !important;
        }
        form, .bg-yellow-500\/20 {
            display: none !important;
        }
    }
</style>
@endsection