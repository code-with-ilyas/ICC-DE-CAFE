@extends('layouts.auth')

@section('page_title', 'My Profile & Account')

@section('content')
@php
    $roleRecord = $user->roleRecord;
    $initials = $user->initials;
    $avatarUrl = $user->avatar_url;
    $permCount = $user->isSuperAdmin()
        ? \App\Models\Permission::count()
        : ($roleRecord ? $roleRecord->permissions()->count() : 0);
    $totalPerms = \App\Models\Permission::count();
@endphp

<div class="container mx-auto px-2 sm:px-4 py-4 space-y-6">

    <!-- Premium Profile Hero Card -->
    <div class="relative overflow-hidden bg-slate-800 rounded-3xl shadow-2xl border border-slate-700 p-6 sm:p-8">
        <div class="absolute -top-28 -right-24 w-80 h-80 rounded-full blur-3xl opacity-20 pointer-events-none"
             style="background: radial-gradient(circle, #FDE047, #EAB308, transparent);"></div>
        <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full blur-3xl opacity-15 pointer-events-none"
             style="background: radial-gradient(circle, #10B981, transparent);"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <!-- Interactive Avatar with Camera Badge -->
                <label for="profile_avatar_input" class="relative group cursor-pointer shrink-0 w-24 h-24 rounded-3xl p-0.5 shadow-2xl block"
                       style="background: linear-gradient(135deg, #FDE047, #EAB308);">
                    <div class="w-full h-full rounded-[22px] overflow-hidden bg-[#08110E] flex items-center justify-center">
                        <img id="heroAvatarImg"
                             src="{{ $avatarUrl ?? '' }}"
                             alt="{{ $user->name }}"
                             class="{{ $avatarUrl ? '' : 'hidden' }} w-full h-full object-cover">
                        <span id="heroAvatarInitials"
                              class="{{ $avatarUrl ? 'hidden' : 'flex' }} w-full h-full items-center justify-center font-display text-3xl font-extrabold text-amber-300">
                            {{ $initials }}
                        </span>
                    </div>
                    <span class="absolute -bottom-1.5 -right-1.5 w-8 h-8 rounded-xl flex items-center justify-center shadow-lg transition group-hover:scale-110"
                          style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                        <i class="fas fa-camera text-xs"></i>
                    </span>
                </label>

                <div>
                    <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ $user->name }}</h1>
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-amber-400/15 text-amber-300 border border-amber-400/30">
                            {{ $user->role_display_name }}
                        </span>
                        @if($user->is_active ?? true)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                <i class="fas fa-circle text-[7px] mr-1 align-middle"></i> Active
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs sm:text-sm text-slate-300">
                        <span><i class="fas fa-envelope text-amber-400 mr-1.5"></i>{{ $user->email }}</span>
                        @if($user->phone)
                            <span><i class="fas fa-phone text-amber-400 mr-1.5"></i>{{ $user->phone }}</span>
                        @endif
                        @if($user->hasVerifiedEmail())
                            <span class="text-emerald-400 text-xs font-semibold">
                                <i class="fas fa-circle-check mr-1"></i> Verified
                            </span>
                        @endif
                    </div>

                    <div class="mt-2 text-[11px] text-slate-400">
                        Click the avatar photo anytime to upload a new profile picture (JPG, PNG, WEBP up to 2MB).
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('home') }}"
                   class="px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-slate-900 hover:bg-slate-700 border border-slate-700 transition flex items-center gap-2 text-decoration-none">
                    <i class="fas fa-home text-amber-400"></i> Public Website
                </a>
                @if($user->isStaff())
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2.5 rounded-xl text-xs font-extrabold transition shadow flex items-center gap-2 text-decoration-none hover:brightness-105"
                       style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main 2-Column Workspace -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

        <!-- Left Column: Account Overview + Access + Recent Activity -->
        <div class="xl:col-span-4 space-y-6">
            <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
                <div class="px-5 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                    <i class="fas fa-id-card text-amber-400"></i>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-white">Account Overview</h2>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div class="flex items-center justify-between py-2 border-b border-slate-700">
                        <span class="text-slate-400 text-xs">Account ID</span>
                        <span class="font-mono font-bold text-white">#{{ $user->id }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-slate-700">
                        <span class="text-slate-400 text-xs">Role</span>
                        <span class="font-bold text-amber-300">{{ $user->role_display_name }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-slate-700">
                        <span class="text-slate-400 text-xs">Module Access</span>
                        <span class="font-bold text-emerald-400">{{ $permCount }} / {{ $totalPerms }} Permissions</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-slate-700">
                        <span class="text-slate-400 text-xs">Last Sign In</span>
                        <span class="text-xs text-slate-200 font-semibold">
                            {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Active now' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <span class="text-slate-400 text-xs">Member Since</span>
                        <span class="text-xs text-slate-200 font-semibold">
                            {{ $user->created_at ? $user->created_at->format('d M Y') : '—' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Recent Account Activity -->
            <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
                <div class="px-5 py-4 bg-slate-900 border-b border-slate-700 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-clock-rotate-left text-amber-400"></i>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-white">Recent Activity</h2>
                    </div>
                    @if($user->hasPermission('audit_logs.view'))
                        <a href="{{ route('admin.activity-logs.index') }}" class="text-[11px] font-semibold text-amber-300 hover:underline">View All</a>
                    @endif
                </div>
                <div class="p-4 space-y-2.5">
                    @forelse($recentActivities ?? [] as $act)
                        <div class="p-3 rounded-xl bg-slate-900 border border-slate-700/80 text-xs">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded bg-amber-400/15 text-amber-300 text-[10px] font-bold uppercase">
                                    {{ $act->module }}:{{ $act->action }}
                                </span>
                                <span class="text-[10px] text-slate-400">
                                    {{ $act->created_at ? $act->created_at->diffForHumans() : '' }}
                                </span>
                            </div>
                            <div class="text-slate-300 leading-snug">{{ $act->description }}</div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 text-center py-4">No recent activity recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Forms -->
        <div class="xl:col-span-8 space-y-6">

            <!-- Profile Details & Photo Upload Form -->
            <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
                <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                    <i class="fas fa-user-pen text-amber-400"></i>
                    <div>
                        <h2 class="text-base font-bold text-white">Profile Details &amp; Photo</h2>
                        <p class="text-xs text-slate-400">Customize your avatar photo, display name, email address, and phone number.</p>
                    </div>
                </div>

                <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                    @csrf
                </form>

                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf
                    @method('patch')

                    @if (session('status') === 'profile-updated')
                        <div class="bg-emerald-500/15 border-l-4 border-emerald-500 text-emerald-300 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center gap-2">
                            <i class="fas fa-circle-check"></i>
                            <span>Profile &amp; photo updated successfully.</span>
                        </div>
                    @endif

                    <!-- Profile Photo Picker -->
                    <div class="p-4 rounded-2xl bg-slate-900 border border-slate-700 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl overflow-hidden bg-[#08110E] border border-amber-400/30 flex items-center justify-center shrink-0">
                            <img id="formAvatarPreview"
                                 src="{{ $avatarUrl ?? '' }}"
                                 alt="{{ $user->name }}"
                                 class="{{ $avatarUrl ? '' : 'hidden' }} w-full h-full object-cover">
                            <span id="formAvatarInitials"
                                  class="{{ $avatarUrl ? 'hidden' : 'flex' }} w-full h-full items-center justify-center font-bold text-lg text-amber-300">
                                {{ $initials }}
                            </span>
                        </div>

                        <div class="flex-1 min-w-0 space-y-2">
                            <label for="profile_avatar_input" class="block text-xs font-bold uppercase tracking-wider text-slate-300">
                                Profile Image (Avatar)
                            </label>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <input id="profile_avatar_input" name="avatar" type="file" accept="image/*"
                                       class="text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yellow-500 file:text-slate-900 hover:file:bg-yellow-400 cursor-pointer">

                                @if($avatarUrl)
                                    <label class="inline-flex items-center gap-1.5 text-xs text-red-400 cursor-pointer select-none ml-auto">
                                        <input type="checkbox" name="remove_avatar" value="1" class="accent-red-500">
                                        <span>Remove current photo</span>
                                    </label>
                                @endif
                            </div>
                            @if($errors->get('avatar'))
                                <p class="text-xs text-red-400">{{ implode(', ', $errors->get('avatar')) }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="profile_name" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Full Name *</label>
                            <input id="profile_name" name="name" type="text" required autocomplete="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                            @if($errors->get('name'))
                                <p class="mt-1.5 text-xs text-red-400">{{ implode(', ', $errors->get('name')) }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="profile_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Phone Number</label>
                            <input id="profile_phone" name="phone" type="text" autocomplete="tel"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="03XX-XXXXXXX"
                                   class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                            @if($errors->get('phone'))
                                <p class="mt-1.5 text-xs text-red-400">{{ implode(', ', $errors->get('phone')) }}</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label for="profile_email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Email Address *</label>
                        <input id="profile_email" name="email" type="email" required autocomplete="username"
                               value="{{ old('email', $user->email) }}"
                               class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                        @if($errors->get('email'))
                            <p class="mt-1.5 text-xs text-red-400">{{ implode(', ', $errors->get('email')) }}</p>
                        @endif

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2 p-3 rounded-xl bg-amber-500/10 border border-amber-500/30 text-xs text-amber-300">
                                Your email address is unverified.
                                <button form="send-verification" class="underline font-bold ml-1 hover:text-white">
                                    Re-send verification email
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition shadow-lg hover:brightness-105 flex items-center gap-2"
                                style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                            <i class="fas fa-save"></i> Save Profile &amp; Photo
                        </button>
                    </div>
                </form>
            </div>

            <!-- Security / Password Card -->
            <div class="bg-slate-800 rounded-2xl shadow-xl border border-slate-700 overflow-hidden">
                <div class="px-6 py-4 bg-slate-900 border-b border-slate-700 flex items-center gap-2.5">
                    <i class="fas fa-key text-amber-400"></i>
                    <div>
                        <h2 class="text-base font-bold text-white">Security &amp; Password</h2>
                        <p class="text-xs text-slate-400">Keep your admin/staff login protected with a strong password.</p>
                    </div>
                </div>

                <form method="post" action="{{ route('password.update') }}" class="p-6 space-y-4">
                    @csrf
                    @method('put')

                    @if (session('status') === 'password-updated')
                        <div class="bg-emerald-500/15 border-l-4 border-emerald-500 text-emerald-300 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center gap-2">
                            <i class="fas fa-circle-check"></i>
                            <span>Password updated successfully.</span>
                        </div>
                    @endif

                    <div>
                        <label for="update_password_current_password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Current Password *</label>
                        <div class="relative">
                            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                                   class="t-input w-full px-3.5 pr-11 py-2.5 rounded-xl text-sm">
                            <button type="button" onclick="togglePwdField('update_password_current_password', this)"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-amber-400">
                                <i class="fas fa-eye-slash text-xs"></i>
                            </button>
                        </div>
                        @if($errors->updatePassword->get('current_password'))
                            <p class="mt-1.5 text-xs text-red-400">{{ implode(', ', $errors->updatePassword->get('current_password')) }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="update_password_password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">New Password *</label>
                            <div class="relative">
                                <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                                       class="t-input w-full px-3.5 pr-11 py-2.5 rounded-xl text-sm">
                                <button type="button" onclick="togglePwdField('update_password_password', this)"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-amber-400">
                                    <i class="fas fa-eye-slash text-xs"></i>
                                </button>
                            </div>
                            <div class="mt-2 flex items-center gap-2">
                                <div class="flex-1 h-1.5 rounded-full bg-slate-900 overflow-hidden">
                                    <div id="pwdStrengthBar" class="h-full w-0 transition-all duration-300 bg-red-500"></div>
                                </div>
                                <span id="pwdStrengthLabel" class="text-[10px] font-bold text-slate-400"></span>
                            </div>
                            @if($errors->updatePassword->get('password'))
                                <p class="mt-1.5 text-xs text-red-400">{{ implode(', ', $errors->updatePassword->get('password')) }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="update_password_password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Confirm New Password *</label>
                            <div class="relative">
                                <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                                       class="t-input w-full px-3.5 pr-11 py-2.5 rounded-xl text-sm">
                                <button type="button" onclick="togglePwdField('update_password_password_confirmation', this)"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-amber-400">
                                    <i class="fas fa-eye-slash text-xs"></i>
                                </button>
                            </div>
                            @if($errors->updatePassword->get('password_confirmation'))
                                <p class="mt-1.5 text-xs text-red-400">{{ implode(', ', $errors->updatePassword->get('password_confirmation')) }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition shadow-lg hover:brightness-105 flex items-center gap-2"
                                style="background: linear-gradient(135deg, #FDE047, #EAB308); color: #0B1613;">
                            <i class="fas fa-lock"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Danger Zone: Delete Account -->
            <div class="bg-slate-800 rounded-2xl shadow-xl border border-red-500/30 overflow-hidden">
                <div class="px-6 py-4 bg-red-500/10 border-b border-red-500/20 flex items-center gap-2.5">
                    <i class="fas fa-triangle-exclamation text-red-400"></i>
                    <div>
                        <h2 class="text-base font-bold text-red-300">Danger Zone — Delete Account</h2>
                        <p class="text-xs text-slate-400">Once deleted, your login credentials and session access will be permanently removed.</p>
                    </div>
                </div>
                <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <p class="text-xs text-slate-300 leading-relaxed max-w-xl">
                        Deleting your account requires entering your current password for confirmation. All orders, invoices, and business reports remain safely preserved.
                    </p>
                    <button type="button" onclick="openDeleteProfileModal()"
                            class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-red-600 hover:bg-red-500 transition shrink-0 shadow">
                        <i class="fas fa-trash-alt mr-1.5"></i> Delete Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Account Deletion Modal -->
<div id="deleteProfileModal"
     class="fixed inset-0 z-50 {{ $errors->userDeletion->isNotEmpty() ? 'flex' : 'hidden' }} items-center justify-center bg-black/75 backdrop-blur-sm p-4">
    <div class="bg-slate-800 border border-red-500/40 rounded-2xl w-full max-w-md p-6 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-700 mb-4">
            <h3 class="text-base font-bold text-red-300 flex items-center gap-2">
                <i class="fas fa-triangle-exclamation"></i> Confirm Account Deletion
            </h3>
            <button type="button" onclick="closeDeleteProfileModal()" class="text-slate-400 hover:text-white text-xl">&times;</button>
        </div>

        <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
            @csrf
            @method('delete')

            <p class="text-xs text-slate-300 leading-relaxed">
                Are you sure you want to delete your account (<strong class="text-white">{{ $user->email }}</strong>)? Please enter your password to confirm.
            </p>

            <div>
                <label for="delete_account_password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Password *</label>
                <input id="delete_account_password" name="password" type="password" required
                       placeholder="Enter your current password"
                       class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                @if($errors->userDeletion->get('password'))
                    <p class="mt-1.5 text-xs text-red-400">{{ implode(', ', $errors->userDeletion->get('password')) }}</p>
                @endif
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-700">
                <button type="button" onclick="closeDeleteProfileModal()"
                        class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-700 hover:bg-slate-600 text-white transition">
                    Cancel
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-xl text-xs font-bold bg-red-600 hover:bg-red-500 text-white transition">
                    Confirm Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePwdField(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn ? btn.querySelector('i') : null;
        if (!input) return;
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        if (icon) {
            icon.classList.toggle('fa-eye', hidden);
            icon.classList.toggle('fa-eye-slash', !hidden);
        }
    }

    function openDeleteProfileModal() {
        const m = document.getElementById('deleteProfileModal');
        if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
    }

    function closeDeleteProfileModal() {
        const m = document.getElementById('deleteProfileModal');
        if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Live Avatar Preview
        const avatarInput = document.getElementById('profile_avatar_input');
        if (avatarInput) {
            avatarInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function (e) {
                    ['heroAvatarImg', 'formAvatarPreview'].forEach(id => {
                        const img = document.getElementById(id);
                        if (img) { img.src = e.target.result; img.classList.remove('hidden'); }
                    });
                    ['heroAvatarInitials', 'formAvatarInitials'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
                    });
                };
                reader.readAsDataURL(file);
            });
        }

        // Password strength indicator
        const pwd = document.getElementById('update_password_password');
        const bar = document.getElementById('pwdStrengthBar');
        const lbl = document.getElementById('pwdStrengthLabel');
        if (pwd && bar && lbl) {
            pwd.addEventListener('input', function () {
                const v = this.value;
                let score = 0;
                if (v.length >= 6) score++;
                if (v.length >= 10) score++;
                if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
                if (/[0-9]/.test(v) && /[^A-Za-z0-9]/.test(v)) score++;
                const cfg = [
                    { w: '0%', cls: 'bg-red-500', txt: '' },
                    { w: '25%', cls: 'bg-red-500', txt: 'Weak' },
                    { w: '50%', cls: 'bg-amber-400', txt: 'Fair' },
                    { w: '75%', cls: 'bg-sky-400', txt: 'Good' },
                    { w: '100%', cls: 'bg-emerald-400', txt: 'Strong' },
                ][score];
                bar.className = 'h-full transition-all duration-300 ' + cfg.cls;
                bar.style.width = cfg.w;
                lbl.textContent = cfg.txt;
            });
        }
    });
</script>
@endsection
