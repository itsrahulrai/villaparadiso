@extends('layouts.admin')
@section('title', 'Admin Users & Registered Guests')

@section('content')
<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-[#141618] text-white rounded-xl p-4 shadow-md border border-stone-800 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#C59B45]">Staff Admin Accounts</div>
            <div class="font-display text-2xl font-bold mt-1 tabular-nums">{{ number_format($admins->count()) }}</div>
        </div>
        <span class="w-10 h-10 rounded-xl bg-white/10 text-[#E6C782] flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </span>
    </div>
    <div class="bg-gradient-to-br from-emerald-600 to-emerald-700 text-white rounded-xl p-4 shadow-md border border-emerald-700 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Active / Permitted</div>
            <div class="font-display text-2xl font-bold mt-1 tabular-nums">{{ number_format($admins->where('status', 'permitted')->count()) }}</div>
        </div>
        <span class="w-10 h-10 rounded-xl bg-white/15 text-white flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </span>
    </div>
    <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 text-white rounded-xl p-4 shadow-md border border-indigo-700 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-indigo-100">Registered Guests</div>
            <div class="font-display text-2xl font-bold mt-1 tabular-nums">{{ number_format($guests->total()) }}</div>
        </div>
        <span class="w-10 h-10 rounded-xl bg-white/15 text-white flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Create Admin -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden h-fit lg:sticky lg:top-24">
        <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#141618] text-white">
            <h2 class="font-display text-base font-bold">Create Admin User</h2>
            <p class="text-[11px] text-stone-300">Grant dashboard access to front-desk or staff</p>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-5 space-y-3.5 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Login Username</label>
                <input type="text" name="loginName" placeholder="e.g. frontdesk" required class="w-full px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Full Name</label>
                <input type="text" name="userName" placeholder="Staff Full Name" required class="w-full px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Email Address</label>
                <input type="email" name="email" placeholder="staff@villaparadiso.in" required class="w-full px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Password</label>
                <input type="password" name="password" placeholder="Minimum 4 characters" required class="w-full px-3 py-2">
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">Create Admin</button>
        </form>
    </div>

    <!-- Lists -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3] flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-forest-900">Admin Accounts</h2>
                    <p class="text-[11px] text-stone-400">Click status badge to permit or block staff access</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-white border border-[#E8E4DA] text-stone-600 tabular-nums">{{ $admins->count() }} accounts</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-[13px] text-left">
                    <thead class="bg-stone-50/90 text-[11px] uppercase tracking-wider text-stone-500 border-b border-[#E8E4DA]">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Staff Account</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold text-right">Reset Password</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($admins as $a)
                        @php
                            $aName = trim((string) ($a->userName ?: $a->loginName));
                            $aInit = collect(explode(' ', $aName))->filter()->map(fn($p) => strtoupper(mb_substr($p, 0, 1)))->take(2)->implode('') ?: 'A';
                        @endphp
                        <tr class="hover:bg-brand-50/30 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#141618] to-stone-700 text-[#E6C782] text-xs font-bold flex items-center justify-center flex-shrink-0">
                                        {{ $aInit }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-forest-900">{{ $a->userName }} <span class="text-xs font-mono text-stone-400 font-normal">({{ $a->loginName }})</span></div>
                                        <div class="text-xs text-stone-400">{{ $a->email ?: 'No email' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <form action="{{ route('admin.users.toggle', $a->userId) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold cursor-pointer transition {{ $a->status === 'permitted' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $a->status === 'permitted' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                        {{ ucfirst($a->status) }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <form action="{{ route('admin.users.password', $a->userId) }}" method="POST" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    <input type="password" name="password" placeholder="New password" required class="px-2.5 py-1.5 text-xs w-32">
                                    <button type="submit" class="px-3.5 py-1.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">Set</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3] flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-forest-900">Registered Guests</h2>
                    <p class="text-[11px] text-stone-400">Website customer accounts</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-white border border-[#E8E4DA] text-stone-600 tabular-nums">{{ number_format($guests->total()) }} total</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-[13px] text-left">
                    <thead class="bg-stone-50/90 text-[11px] uppercase tracking-wider text-stone-500 border-b border-[#E8E4DA]">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Guest</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-5 py-3 font-semibold text-right">Mobile</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($guests as $g)
                        @php
                            $gFull = trim(($g->firstName ?? '') . ' ' . ($g->lastName ?? '')) ?: 'Guest';
                            $gInit = collect(explode(' ', $gFull))->filter()->map(fn($p) => strtoupper(mb_substr($p, 0, 1)))->take(2)->implode('') ?: 'G';
                        @endphp
                        <tr class="hover:bg-brand-50/30 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-indigo-50 border border-indigo-200/80 text-indigo-700 text-xs font-bold flex items-center justify-center flex-shrink-0">
                                        {{ $gInit }}
                                    </div>
                                    <span class="font-semibold text-forest-900">{{ $gFull }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-stone-600">{{ $g->email ?: '—' }}</td>
                            <td class="px-5 py-3.5 text-right font-medium text-stone-700 tabular-nums">{{ $g->mobileNo ?: '—' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-xs text-stone-400">No registered guests yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($guests->hasPages())
            <div class="p-4 border-t border-[#E8E4DA] bg-[#FAF8F3] flex items-center justify-between flex-wrap gap-3">
                <div class="text-xs text-stone-500 tabular-nums">Showing {{ $guests->firstItem() }}–{{ $guests->lastItem() }} of {{ $guests->total() }} guests</div>
                <div>{{ $guests->links() }}</div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
