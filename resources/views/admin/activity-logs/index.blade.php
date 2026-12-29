@extends('layouts.auth')

@section('content')
<div class="container mx-auto px-4 py-6 space-y-6">

    <!-- Header -->
    <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-10 h-10 rounded-xl bg-yellow-500 flex items-center justify-center shadow">
                        <i class="fas fa-clipboard-list text-slate-900 text-lg"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white">Activity Logs &amp; Audit Trails</h1>
                </div>
                <p class="text-slate-400 text-sm">Track order edits, discounts, deletions, purchases, expenses, role updates &amp; backups.</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-slate-800 rounded-2xl p-4 border border-slate-700">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-400 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Description, user, module..."
                       class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Module</label>
                <select name="module" class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                    <option value="">All</option>
                    @foreach($modules as $m)
                        <option value="{{ $m }}" {{ request('module') === $m ? 'selected' : '' }}>{{ ucfirst($m) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}"
                       class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}"
                       class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm">Filter</button>
                <a href="{{ route('admin.activity-logs.index') }}" class="px-3 py-2 bg-slate-700 text-white rounded-xl text-sm">Reset</a>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-300">
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Time</th>
                        <th class="px-4 py-3 text-left">User</th>
                        <th class="px-4 py-3 text-left">Module / Action</th>
                        <th class="px-4 py-3 text-left">Description</th>
                        <th class="px-4 py-3 text-left">IP</th>
                        <th class="px-4 py-3 text-center">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-700/40 transition">
                            <td class="px-4 py-3 text-xs text-slate-400 whitespace-nowrap">
                                {{ $log->created_at ? $log->created_at->format('d M Y, h:i A') : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-white">{{ $log->user_name ?? 'System' }}</div>
                                <div class="text-[11px] text-yellow-400">{{ $log->user_role ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-slate-900 text-yellow-400 text-xs font-bold uppercase">{{ $log->module }}</span>
                                <span class="ml-1 px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 text-xs font-semibold">{{ $log->action }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-200">{{ $log->description }}</td>
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $log->ip_address ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($log->old_values || $log->new_values)
                                    <button type="button"
                                            onclick='showLogDiff(@json($log->old_values), @json($log->new_values))'
                                            class="px-2.5 py-1 bg-slate-700 hover:bg-slate-600 text-white rounded-lg text-xs">
                                        View
                                    </button>
                                @else
                                    <span class="text-slate-600 text-xs">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-slate-400">No activity logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-700">{{ $logs->links() }}</div>
    </div>
</div>

<!-- Diff Modal -->
<div id="logDiffModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-2xl p-6 shadow-2xl">
        <div class="flex justify-between items-center pb-3 border-b border-slate-700 mb-4">
            <h3 class="text-lg font-bold text-white">Change Snapshot</h3>
            <button type="button" onclick="closeDiffModal()" class="text-slate-400 hover:text-white text-xl">&times;</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <div class="text-xs font-bold text-red-400 uppercase mb-1">Before</div>
                <pre id="diffOld" class="bg-slate-900 p-3 rounded-xl text-xs text-slate-300 overflow-auto max-h-72"></pre>
            </div>
            <div>
                <div class="text-xs font-bold text-emerald-400 uppercase mb-1">After</div>
                <pre id="diffNew" class="bg-slate-900 p-3 rounded-xl text-xs text-slate-300 overflow-auto max-h-72"></pre>
            </div>
        </div>
    </div>
</div>

<script>
    function showLogDiff(oldVal, newVal) {
        document.getElementById('diffOld').textContent = oldVal ? JSON.stringify(oldVal, null, 2) : '—';
        document.getElementById('diffNew').textContent = newVal ? JSON.stringify(newVal, null, 2) : '—';
        document.getElementById('logDiffModal').classList.remove('hidden');
        document.getElementById('logDiffModal').classList.add('flex');
    }
    function closeDiffModal() {
        document.getElementById('logDiffModal').classList.add('hidden');
        document.getElementById('logDiffModal').classList.remove('flex');
    }
</script>
@endsection
