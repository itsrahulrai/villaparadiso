@extends('layouts.admin')
@section('title', 'My Profile')

@section('content')
@php
    $adminName = trim(($admin->userTitle ?? '') . ' ' . ($admin->userName ?? $admin->loginName));
    $adminInitials = collect(explode(' ', trim((string) ($admin->userName ?: $admin->loginName))))
        ->filter()
        ->map(fn ($p) => strtoupper(mb_substr($p, 0, 1)))
        ->take(2)
        ->implode('') ?: 'A';
@endphp

<!-- Executive Profile Header Banner -->
<div class="bg-[#141618] text-white rounded-2xl p-6 mb-6 shadow-md border border-stone-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <div class="w-16 h-16 rounded-2xl bg-[#C59B45]/20 border-2 border-[#C59B45] text-[#E6C782] font-display text-xl font-bold flex items-center justify-center flex-shrink-0">
            {{ $adminInitials }}
        </div>
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="font-display text-xl font-bold text-white">{{ $adminName }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/10 text-stone-200 font-mono">{{ '@' . $admin->loginName }}</span>
            </div>
            <div class="text-xs text-stone-300 mt-1 flex flex-wrap items-center gap-x-4 gap-y-1">
                <span>{{ $admin->email ?: 'No email set' }}</span>
                @if(!empty($admin->mobile))
                    <span>&bull; {{ $admin->mobile }}</span>
                @endif
                @if(!empty($admin->dateCreated))
                    <span>&bull; Active since {{ $admin->dateCreated }}</span>
                @endif
            </div>
        </div>
    </div>
    <span class="inline-flex items-center gap-1.5 self-start sm:self-center px-3 py-1 rounded-full text-xs font-bold {{ ($admin->status ?? 'permitted') === 'permitted' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-rose-500/20 text-rose-300 border border-rose-400/30' }}">
        <span class="w-1.5 h-1.5 rounded-full {{ ($admin->status ?? 'permitted') === 'permitted' ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
        {{ ucfirst($admin->status ?? 'permitted') }}
    </span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Profile Details -->
    <div class="lg:col-span-7 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3]">
            <h3 class="text-base font-bold text-forest-900">Profile Information</h3>
            <p class="text-xs text-stone-400">Update your display name, email, and contact number</p>
        </div>
        <form action="{{ route('admin.profile.update') }}" method="POST" class="p-6 space-y-4 text-sm">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">Title</label>
                    <select name="userTitle" class="w-full px-3 py-2 text-xs font-semibold">
                        <option value="Mr." {{ ($admin->userTitle ?? '') === 'Mr.' ? 'selected' : '' }}>Mr.</option>
                        <option value="Mrs." {{ ($admin->userTitle ?? '') === 'Mrs.' ? 'selected' : '' }}>Mrs.</option>
                        <option value="Ms." {{ ($admin->userTitle ?? '') === 'Ms.' ? 'selected' : '' }}>Ms.</option>
                        <option value="Dr." {{ ($admin->userTitle ?? '') === 'Dr.' ? 'selected' : '' }}>Dr.</option>
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">Full Name</label>
                    <input type="text" name="userName" value="{{ old('userName', $admin->userName) }}" required class="w-full px-3.5 py-2 text-xs font-semibold">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">Login Username</label>
                    <input type="text" value="{{ $admin->loginName }}" disabled class="w-full px-3.5 py-2 text-xs bg-stone-100 text-stone-500 cursor-not-allowed font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">Mobile Number</label>
                    <input type="text" name="mobile" value="{{ old('mobile', $admin->mobile) }}" placeholder="e.g. +91 9876543210" class="w-full px-3.5 py-2 text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}" placeholder="admin@villaparadiso.in" class="w-full px-3.5 py-2 text-xs">
            </div>

            <div class="pt-3 border-t border-stone-100 flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                    Save Profile Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Change Password -->
    <div class="lg:col-span-5 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden h-fit">
        <div class="px-6 py-4 border-b border-stone-800 bg-[#141618] text-white flex items-center justify-between">
            <div>
                <h3 class="font-display text-base font-bold">Account Security</h3>
                <p class="text-[11px] text-stone-300">Update your admin login password</p>
            </div>
            <span class="w-9 h-9 rounded-lg bg-[#C59B45]/20 text-[#E6C782] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </span>
        </div>
        <form action="{{ route('admin.profile.password') }}" method="POST" class="p-6 space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Current Password</label>
                <div class="relative">
                    <input type="password" name="current_password" id="curPwd" placeholder="Enter current password" required class="w-full px-3.5 py-2 pr-14 text-xs">
                    <button type="button" onclick="togglePwd('curPwd', this)" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-stone-400 hover:text-[#141618] cursor-pointer">Show</button>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">New Password</label>
                <div class="relative">
                    <input type="password" name="new_password" id="newPwd" placeholder="Minimum 4 characters" required minlength="4" class="w-full px-3.5 py-2 pr-14 text-xs">
                    <button type="button" onclick="togglePwd('newPwd', this)" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-stone-400 hover:text-[#141618] cursor-pointer">Show</button>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Confirm New Password</label>
                <div class="relative">
                    <input type="password" name="new_password_confirmation" id="confPwd" placeholder="Re-enter new password" required minlength="4" class="w-full px-3.5 py-2 pr-14 text-xs">
                    <button type="button" onclick="togglePwd('confPwd', this)" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-stone-400 hover:text-[#141618] cursor-pointer">Show</button>
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#C59B45] hover:bg-[#B87E08] text-[#141618] text-xs font-bold rounded-lg transition cursor-pointer shadow-xs">
                Update Password
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function togglePwd(id, btn) {
        const el = document.getElementById(id);
        if (!el) return;
        const isPwd = el.type === 'password';
        el.type = isPwd ? 'text' : 'password';
        btn.textContent = isPwd ? 'Hide' : 'Show';
    }
</script>
@endpush
@endsection
