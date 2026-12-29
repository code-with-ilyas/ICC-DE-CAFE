@extends('layouts.auth')

@section('content')
<div class="min-h-screen bg-white flex items-center justify-center p-6">
    <div class="w-full max-w-3xl bg-slate-800 rounded-2xl shadow-xl border border-slate-700">

        {{-- Header with Back Button --}}
        <div class="px-8 py-6 border-b border-slate-700 flex justify-between items-center">
            <h2 class="text-2xl font-semibold text-white flex items-center gap-2">
                <i class="fas fa-boxes text-yellow-500"></i> Stock Details
            </h2>

            <a href="{{ route('stocks.index') }}"
               class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-slate-900 text-sm font-semibold rounded-lg shadow-md transition">
                <i class="fas fa-arrow-left mr-1"></i> Back to List
            </a>
        </div>

        {{-- Table --}}
        <div class="p-8">
            <table class="w-full text-left border-collapse">
                <tbody class="divide-y divide-slate-700">
                    <tr>
                        <th class="w-1/3 py-3 text-sm font-medium text-yellow-500">
                            Name
                        </th>
                        <td class="py-3 text-white">
                            {{ $stock->name }}
                        </td>
                    </tr>

                    <tr>
                        <th class="py-3 text-sm font-medium text-yellow-500">
                            Quantity
                        </th>
                        <td class="py-3 text-white">
                            <span class="inline-block bg-yellow-500/20 text-yellow-500 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $stock->displayQuantity() }}
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th class="py-3 text-sm font-medium text-yellow-500">
                            Unit
                        </th>
                        <td class="py-3 text-white">
                            {{ $stock->unit }}
                        </td>
                    </tr>

                    <tr>
                        <th class="py-3 text-sm font-medium text-yellow-500">
                            Total Price
                        </th>
                        <td class="py-3 text-yellow-500 font-semibold">
                            {{ $stock->price ? 'Rs ' . number_format($stock->price, 2) : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th class="py-3 text-sm font-medium text-yellow-500">
                            Description
                        </th>
                        <td class="py-3 text-slate-300">
                            {{ $stock->description ?? 'N/A' }}
                        </td>
                    </tr>

                    <tr>
                        <th class="py-3 text-sm font-medium text-yellow-500">
                            Created at
                        </th>
                        <td class="py-3 text-slate-400">
                            {{ $stock->created_at ? $stock->created_at->format('d M Y, h:i A') : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th class="py-3 text-sm font-medium text-yellow-500">
                            Updated at
                        </th>
                        <td class="py-3 text-slate-400">
                            {{ $stock->updated_at ? $stock->updated_at->format('d M Y, h:i A') : '-' }}
                        </td>
                    </tr>

                </tbody>
            </table>

        </div>

    </div>
</div>

<style>
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #1e293b; border-radius: 10px; }
    ::-webkit-scrollbar-thumb { background: #eab308; border-radius: 10px; }
</style>
@endsection