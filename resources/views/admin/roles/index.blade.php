@extends('layouts.auth')

@section('content')
<div class="container mx-auto px-4 py-6 space-y-6">

    <!-- Header -->
    <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-10 h-10 rounded-xl bg-yellow-500 flex items-center justify-center shadow">
                        <i class="fas fa-shield-halved text-slate-900 text-lg"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white">Roles &amp; Module Permissions</h1>
                </div>
                <p class="text-slate-400 text-sm">Configure module-level CRUD permissions for all 9 cafe roles (enforced on backend routes &amp; sidebar).</p>
            </div>

            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 rounded-xl text-sm font-bold transition flex items-center gap-2">
                <i class="fas fa-users"></i> Manage Staff Users
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/15 border-l-4 border-emerald-500 text-emerald-300 p-4 rounded-xl text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-500/15 border-l-4 border-red-500 text-red-300 p-4 rounded-xl text-sm">{{ session('error') }}</div>
    @endif

    <!-- 9 Role Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($roles as $role)
            <div class="bg-slate-800 border border-slate-700 rounded-2xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-lg font-bold text-white">{{ $role->display_name }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-500/15 text-yellow-400 border border-yellow-500/30">
                            {{ $role->users_count }} users
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">{{ $role->description }}</p>
                </div>

                @if($role->name === 'super_admin')
                    <div class="text-xs font-semibold text-emerald-400 pt-3 border-t border-slate-700">
                        <i class="fas fa-lock-open mr-1"></i> Unrestricted Full System Access
                    </div>
                @else
                    <div class="flex items-center justify-between pt-3 border-t border-slate-700">
                        <span class="text-xs text-slate-300 font-semibold">{{ $role->permissions->count() }} permissions active</span>
                        @if(auth()->user()->hasPermission('roles.manage'))
                            <button type="button"
                                    onclick="toggleRolePanel('role-panel-{{ $role->id }}')"
                                    class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-400 text-slate-900 rounded-lg text-xs font-bold transition">
                                Configure
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Expandable Role Permission Editors -->
    @foreach($roles as $role)
        @if($role->name !== 'super_admin' && auth()->user()->hasPermission('roles.manage'))
            <div id="role-panel-{{ $role->id }}" class="hidden bg-slate-800 border border-yellow-500/40 rounded-2xl p-6 shadow-xl">
                <div class="flex justify-between items-center pb-4 mb-5 border-b border-slate-700">
                    <div>
                        <h3 class="text-xl font-bold text-white">Permissions for <span class="text-yellow-400">{{ $role->display_name }}</span></h3>
                        <p class="text-xs text-slate-400 mt-0.5">Select module actions permitted for this role.</p>
                    </div>
                    <button type="button" onclick="toggleRolePanel('role-panel-{{ $role->id }}')" class="text-slate-400 hover:text-white text-xl">&times;</button>
                </div>

                <form method="POST" action="{{ route('admin.roles.permissions.update', $role) }}">
                    @csrf
                    @method('PUT')

                    @php $rolePermIds = $role->permissions->pluck('id')->all(); @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                        @foreach($permissionsByModule as $module => $perms)
                            <div class="bg-slate-900 border border-slate-700 rounded-xl p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-yellow-400 mb-3">
                                    {{ str_replace('_', ' ', $module) }}
                                </div>
                                <div class="space-y-2">
                                    @foreach($perms as $perm)
                                        <label class="flex items-center gap-2 text-xs text-slate-200 cursor-pointer">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}"
                                                   {{ in_array($perm->id, $rolePermIds) ? 'checked' : '' }}
                                                   class="rounded accent-yellow-500">
                                            <span>{{ $perm->display_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-700">
                        <button type="button" onclick="toggleRolePanel('role-panel-{{ $role->id }}')" class="px-4 py-2 bg-slate-700 text-white rounded-xl text-sm">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm">Save Permissions</button>
                    </div>
                </form>
            </div>
        @endif
    @endforeach
</div>

<script>
    function toggleRolePanel(panelId) {
        const el = document.getElementById(panelId);
        if (!el) return;
        const isHidden = el.classList.contains('hidden');
        document.querySelectorAll('[id^="role-panel-"]').forEach(p => p.classList.add('hidden'));
        if (isHidden) {
            el.classList.remove('hidden');
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
</script>
@endsection
