@extends('layouts.auth')

@section('content')
<div class="container mx-auto px-4 py-6 space-y-6">

    <!-- Header -->
    <div class="bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl shadow-xl p-6 border border-slate-700">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-10 h-10 rounded-xl bg-yellow-500 flex items-center justify-center shadow">
                        <i class="fas fa-users-cog text-slate-900 text-lg"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white">Staff &amp; User Accounts</h1>
                </div>
                <p class="text-slate-400 text-sm">Manage staff logins, assign any of the 9 cafe roles, and control account status.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                @if(auth()->user()->hasPermission('roles.view'))
                    <a href="{{ route('admin.roles.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-xl text-sm font-semibold transition flex items-center gap-2">
                        <i class="fas fa-shield-halved text-yellow-400"></i> Role Permissions
                    </a>
                @endif
                @if(auth()->user()->hasPermission('users.create'))
                    <button type="button" onclick="openCreateUserModal()" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 rounded-xl text-sm font-bold transition shadow flex items-center gap-2">
                        <i class="fas fa-user-plus"></i> Add Staff User
                    </button>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/15 border-l-4 border-emerald-500 text-emerald-300 p-4 rounded-xl text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-500/15 border-l-4 border-red-500 text-red-300 p-4 rounded-xl text-sm">{{ session('error') }}</div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="bg-red-500/15 border-l-4 border-red-500 text-red-300 p-4 rounded-xl text-sm space-y-1">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <!-- Search & Filter Bar -->
    <div class="bg-slate-800 rounded-2xl p-4 border border-slate-700">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[220px]">
                <label class="block text-xs text-slate-400 mb-1">Search User</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email or phone..."
                       class="w-full px-3.5 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-yellow-500">
            </div>
            <div class="w-56">
                <label class="block text-xs text-slate-400 mb-1">Filter by Role</label>
                <select name="role_id" class="w-full px-3.5 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <option value="">All Roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-5 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm transition">
                <i class="fas fa-search mr-1"></i> Filter
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-xl text-sm transition">Reset</a>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-300">
                <thead class="bg-slate-900 text-[11px] uppercase tracking-wider text-yellow-500">
                    <tr>
                        <th class="px-4 py-3 text-left">User</th>
                        <th class="px-4 py-3 text-left">Email &amp; Phone</th>
                        <th class="px-4 py-3 text-left">Assigned Role</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-left">Last Login</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-700/40 transition">
                            <td class="px-4 py-3">
                                <div class="font-bold text-white">{{ $u->name }}</div>
                                <div class="text-[11px] text-slate-400">ID #{{ $u->id }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-slate-200">{{ $u->email }}</div>
                                <div class="text-xs text-slate-400">{{ $u->phone ?? '—' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-500/15 text-yellow-400 border border-yellow-500/30">
                                    {{ $u->roleRecord->display_name ?? ucwords(str_replace('_', ' ', $u->role_slug)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($u->is_active ?? true)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400">Active</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-500/15 text-red-400">Inactive</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-400">
                                {{ $u->last_login_at ? $u->last_login_at->diffForHumans() : 'Never' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center items-center gap-2">
                                    @if(auth()->user()->hasPermission('users.edit'))
                                        <button type="button"
                                                data-update-url="{{ route('admin.users.update', $u) }}"
                                                data-user="{{ json_encode([
                                                    'id' => $u->id,
                                                    'name' => $u->name,
                                                    'phone' => $u->phone,
                                                    'email' => $u->email,
                                                    'role_id' => $u->role_id,
                                                    'is_active' => (bool) ($u->is_active ?? true),
                                                ]) }}"
                                                onclick="openEditUserModal(this)"
                                                class="px-3 py-1 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-semibold transition">
                                            Edit
                                        </button>
                                    @endif
                                    @if(auth()->user()->hasPermission('users.delete') && $u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Delete user {{ $u->name }}?')">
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
                            <td colspan="6" class="px-4 py-10 text-center text-slate-400">No users matched your filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-700">{{ $users->links() }}</div>
    </div>
</div>

<!-- Create User Modal -->
<div id="createUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-lg p-6 shadow-2xl">
        <div class="flex justify-between items-center pb-3 border-b border-slate-700 mb-4">
            <h3 class="text-lg font-bold text-white">Add Staff User</h3>
            <button type="button" onclick="closeModal('createUserModal')" class="text-slate-400 hover:text-white text-xl">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3.5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Full Name *</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Phone</label>
                    <input type="text" name="phone" class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Email *</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Role *</label>
                    <select name="role_id" required class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Password *</label>
                    <input type="password" name="password" required minlength="6" class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required minlength="6" class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-300">
                <input type="checkbox" name="is_active" value="1" checked class="accent-yellow-500"> Active account
            </label>
            <div class="flex justify-end gap-2 pt-3 border-t border-slate-700">
                <button type="button" onclick="closeModal('createUserModal')" class="px-4 py-2 bg-slate-700 text-white rounded-xl text-sm">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm">Create User</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4">
    <div class="bg-slate-800 border border-slate-700 rounded-2xl w-full max-w-lg p-6 shadow-2xl">
        <div class="flex justify-between items-center pb-3 border-b border-slate-700 mb-4">
            <h3 class="text-lg font-bold text-white">Edit Staff User</h3>
            <button type="button" onclick="closeModal('editUserModal')" class="text-slate-400 hover:text-white text-xl">&times;</button>
        </div>
        <form id="editUserForm" method="POST" action="" class="space-y-3.5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Full Name *</label>
                    <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Phone</label>
                    <input type="text" id="edit_phone" name="phone" class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Email *</label>
                    <input type="email" id="edit_email" name="email" required class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Role *</label>
                    <select id="edit_role_id" name="role_id" required class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">New Password (Optional)</label>
                    <input type="password" name="password" minlength="6" class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" minlength="6" class="w-full px-3 py-2 bg-slate-900 border border-slate-600 rounded-xl text-white text-sm">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-300">
                <input type="checkbox" id="edit_is_active" name="is_active" value="1" class="accent-yellow-500"> Active account
            </label>
            <div class="flex justify-end gap-2 pt-3 border-t border-slate-700">
                <button type="button" onclick="closeModal('editUserModal')" class="px-4 py-2 bg-slate-700 text-white rounded-xl text-sm">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-yellow-500 hover:bg-yellow-400 text-slate-900 font-bold rounded-xl text-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateUserModal() {
        document.getElementById('createUserModal').classList.remove('hidden');
        document.getElementById('createUserModal').classList.add('flex');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.getElementById(id).classList.remove('flex');
    }
    function openEditUserModal(button) {
        const updateUrl = button.getAttribute('data-update-url');
        const user = JSON.parse(button.getAttribute('data-user') || '{}');
        document.getElementById('editUserForm').action = updateUrl;
        document.getElementById('edit_name').value = user.name || '';
        document.getElementById('edit_phone').value = user.phone || '';
        document.getElementById('edit_email').value = user.email || '';
        document.getElementById('edit_role_id').value = user.role_id || '';
        document.getElementById('edit_is_active').checked = user.is_active !== false && user.is_active !== 0;
        document.getElementById('editUserModal').classList.remove('hidden');
        document.getElementById('editUserModal').classList.add('flex');
    }
</script>
@endsection
