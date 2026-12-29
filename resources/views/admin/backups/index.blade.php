@extends('layouts.auth')

@section('content')
<div class="container mx-auto px-4 py-6 space-y-6">

    <!-- Header -->
    <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-10 h-10 rounded-xl bg-yellow-500 flex items-center justify-center shadow">
                        <i class="fas fa-database text-slate-900 text-lg"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white">Database Backup &amp; Restore</h1>
                </div>
                <p class="text-slate-400 text-sm">Create manual `.sql` backups, download archives, or restore safely (auto pre-restore snapshot included).</p>
            </div>

            @if(auth()->user()->hasPermission('backups.create'))
                <form method="POST" action="{{ route('admin.backups.store') }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="label" placeholder="Optional label (e.g. nightly)"
                           class="px-3.5 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                    <button type="submit" class="px-5 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm transition shadow flex items-center gap-2">
                        <i class="fas fa-plus-circle"></i> Create Backup Now
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/15 border-l-4 border-emerald-500 text-emerald-300 p-4 rounded-xl text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-500/15 border-l-4 border-red-500 text-red-300 p-4 rounded-xl text-sm">{{ session('error') }}</div>
    @endif

    @if(isset($health))
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
                <div class="text-xs text-slate-400">Runtime Stack</div>
                <div class="text-sm font-bold text-white mt-1">PHP {{ $health['php_version'] }} &bull; Laravel {{ $health['laravel_version'] }}</div>
            </div>
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
                <div class="text-xs text-slate-400">Database &amp; Tables</div>
                <div class="text-sm font-bold text-emerald-400 mt-1">{{ $health['db_name'] }} ({{ $health['db_tables'] }} tables)</div>
            </div>
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
                <div class="text-xs text-slate-400">Disk Free Space</div>
                <div class="text-sm font-bold text-amber-300 mt-1">{{ $health['disk_free_gb'] }} GB Available</div>
            </div>
            <div class="bg-slate-800 rounded-2xl border border-slate-700 p-4">
                <div class="text-xs text-slate-400">Daily Auto-Backup Schedule</div>
                <div class="text-xs font-mono font-semibold text-slate-200 mt-1">03:00 AM (`icc:backup`)</div>
            </div>
        </div>
    @endif

    <!-- Backups Table -->
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-300">
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Backup File</th>
                        <th class="px-4 py-3 text-left">Created At</th>
                        <th class="px-4 py-3 text-right">Size</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($files as $file)
                        <tr class="hover:bg-slate-700/40 transition">
                            <td class="px-4 py-3 font-semibold text-white">
                                <i class="fas fa-file-code text-yellow-400 mr-2"></i>{{ $file['name'] }}
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $file['modified'] }}</td>
                            <td class="px-4 py-3 text-right font-mono text-xs text-slate-200">
                                {{ number_format($file['size'] / 1024, 1) }} KB
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center items-center gap-2">
                                    @if(auth()->user()->hasPermission('backups.create'))
                                        <a href="{{ route('admin.backups.download', $file['name']) }}"
                                           class="px-3 py-1 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-semibold transition">
                                            <i class="fas fa-download mr-1"></i> Download
                                        </a>
                                    @endif

                                    @if(auth()->user()->hasPermission('backups.restore'))
                                        <form method="POST" action="{{ route('admin.backups.restore', $file['name']) }}"
                                              onsubmit="return confirm('Restore database from {{ $file['name'] }}? A safety snapshot of current data will be taken automatically first.')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-amber-600 hover:bg-amber-500 text-white rounded-lg text-xs font-semibold transition">
                                                <i class="fas fa-rotate-left mr-1"></i> Restore
                                            </button>
                                        </form>
                                    @endif

                                    @if(auth()->user()->hasPermission('backups.delete'))
                                        <form method="POST" action="{{ route('admin.backups.destroy', $file['name']) }}"
                                              onsubmit="return confirm('Permanently delete backup {{ $file['name'] }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-500 text-white rounded-lg text-xs font-semibold transition">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center text-slate-400">No backup files found in storage/app/backups.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
