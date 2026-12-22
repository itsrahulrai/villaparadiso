@extends('layouts.admin')
@section('title', 'Bookings & Reservations')

@push('styles')
<style>
    dialog#offlineBookingModal::backdrop,
    dialog#voucherModal::backdrop {
        background: rgba(15, 23, 20, 0.58);
        backdrop-filter: blur(3px);
    }
    dialog#offlineBookingModal[open],
    dialog#voucherModal[open] {
        animation: modalIn 0.16s ease-out;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: translateY(8px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>
@endpush

@section('content')
<!-- Executive Summary KPI Strip -->
@php
    $isAllTab = ($status === null || $status === '');
    $confRate = $bookingSummary['all'] > 0 ? round(($bookingSummary['confirmed'] / $bookingSummary['all']) * 100) : 0;
@endphp
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <a href="{{ route('admin.bookings') }}" class="group bg-gradient-to-br from-indigo-600 to-indigo-700 text-white rounded-2xl border border-indigo-500/40 {{ $isAllTab ? 'ring-2 ring-indigo-300 ring-offset-2' : '' }} p-5 shadow-md hover:shadow-lg transition flex items-center justify-between gap-4">
        <div>
            <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-indigo-100">All Bookings</span>
            <div class="text-2xl font-bold text-white tabular-nums mt-1 leading-none">{{ number_format($bookingSummary['all']) }}</div>
            <span class="block text-[11px] text-indigo-100/80 mt-1.5">Total reservations</span>
        </div>
        <span class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 text-white flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </span>
    </a>

    <a href="{{ route('admin.bookings', ['status' => '1']) }}" class="group bg-gradient-to-br from-emerald-600 to-emerald-700 text-white rounded-2xl border border-emerald-500/40 {{ $status === '1' ? 'ring-2 ring-emerald-300 ring-offset-2' : '' }} p-5 shadow-md hover:shadow-lg transition flex items-center justify-between gap-4">
        <div>
            <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-emerald-100">Confirmed</span>
            <div class="text-2xl font-bold text-white tabular-nums mt-1 leading-none">{{ number_format($bookingSummary['confirmed']) }}</div>
            <span class="block text-[11px] text-emerald-100/85 font-medium mt-1.5">{{ $confRate }}% of total</span>
        </div>
        <span class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 text-white flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </span>
    </a>

    <a href="{{ route('admin.bookings', ['status' => '0']) }}" class="group bg-gradient-to-br from-amber-500 to-amber-600 text-white rounded-2xl border border-amber-400/40 {{ $status === '0' ? 'ring-2 ring-amber-300 ring-offset-2' : '' }} p-5 shadow-md hover:shadow-lg transition flex items-center justify-between gap-4">
        <div>
            <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-amber-50">Pending</span>
            <div class="text-2xl font-bold text-white tabular-nums mt-1 leading-none">{{ number_format($bookingSummary['pending']) }}</div>
            <span class="block text-[11px] text-amber-50/90 font-medium mt-1.5">Awaiting confirmation</span>
        </div>
        <span class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 text-white flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
    </a>

    <div class="bg-[#141618] text-white rounded-2xl border border-[#26292E] border-b-2 border-b-[#C59B45] p-5 shadow-md flex items-center justify-between gap-4">
        <div>
            <span class="block text-[11px] font-bold uppercase tracking-[0.12em] text-[#E2BD6B]">Confirmed Revenue</span>
            <div class="text-2xl font-bold text-white tabular-nums mt-1 leading-none">&#8377;{{ number_format($bookingSummary['revenue']) }}</div>
            <span class="block text-[11px] text-white/65 mt-1.5">Verified booking value</span>
        </div>
        <span class="w-11 h-11 rounded-xl bg-[#E2BD6B]/15 border border-[#E2BD6B]/30 text-[#E2BD6B] flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
    </div>
</div>

<div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
    <!-- Top Filter & Action Toolbar -->
    <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3] flex flex-col xl:flex-row xl:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <div>
                <h2 class="text-base font-bold text-forest-900">All Reservations</h2>
                <p class="text-xs text-stone-400 tabular-nums">{{ number_format($bookings->total()) }} matching records</p>
            </div>
            @php
                $keepParams = fn (array $extra = []) => array_filter(
                    array_merge(['q' => $search, 'room' => $roomFilter], $extra),
                    fn ($v) => $v !== null && $v !== ''
                );
            @endphp
            <div class="inline-flex rounded-lg border border-[#D7D2C7] bg-white p-1 gap-1 text-[13px]">
                <a href="{{ route('admin.bookings', $keepParams()) }}" class="px-3.5 py-1.5 rounded-md font-semibold transition {{ ($status === null || $status === '') ? 'bg-[#141618] !text-white shadow-sm' : 'text-stone-600 hover:text-[#141618] hover:bg-stone-100' }}">All</a>
                <a href="{{ route('admin.bookings', $keepParams(['status' => '1'])) }}" class="px-3.5 py-1.5 rounded-md font-semibold transition {{ $status === '1' ? 'bg-emerald-600 !text-white shadow-sm' : 'text-stone-600 hover:text-emerald-700 hover:bg-emerald-50' }}">Confirmed</a>
                <a href="{{ route('admin.bookings', $keepParams(['status' => '0'])) }}" class="px-3.5 py-1.5 rounded-md font-semibold transition {{ $status === '0' ? 'bg-amber-500 !text-white shadow-sm' : 'text-stone-600 hover:text-amber-700 hover:bg-amber-50' }}">Pending</a>
                <a href="{{ route('admin.bookings', $keepParams(['status' => '2'])) }}" class="px-3.5 py-1.5 rounded-md font-semibold transition {{ $status === '2' ? 'bg-rose-600 !text-white shadow-sm' : 'text-stone-600 hover:text-rose-700 hover:bg-rose-50' }}">Cancelled</a>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                @if($status !== null && $status !== '')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <select name="room" class="px-3 py-2 text-[13px] min-h-[38px]">
                    <option value="">All Rooms</option>
                    @foreach($rooms as $r)
                        <option value="{{ $r->room_name }}" {{ $roomFilter === $r->room_name ? 'selected' : '' }}>{{ $r->room_name }}</option>
                    @endforeach
                </select>
                <div class="relative">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search guest, mobile, #ID..." class="pl-9 pr-3 py-2 text-[13px] min-h-[38px] w-48 sm:w-56">
                </div>
                <button type="submit" class="px-4 py-2 bg-forest-900 hover:bg-brand-500 text-white text-[13px] font-semibold rounded-lg transition cursor-pointer">Filter</button>
                @if($search || $roomFilter)
                    <a href="{{ route('admin.bookings', array_filter(['status' => $status])) }}" class="inline-flex items-center min-h-[38px] px-3.5 py-2 rounded-lg border border-stone-200 bg-white text-[13px] font-semibold text-stone-600 hover:bg-stone-50">Reset</a>
                @endif
            </form>

            <button type="button" onclick="openOfflineModal()" class="inline-flex items-center gap-2 min-h-[38px] px-4 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-[13px] font-semibold shadow-xs transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Create Offline Booking</span>
            </button>
        </div>
    </div>

    <!-- Full-Width Reservations Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-[13px] text-left">
            <thead class="bg-stone-50/90 text-[11px] uppercase tracking-wider text-stone-500 border-b border-[#E8E4DA]">
                <tr>
                    <th class="px-5 py-3 font-semibold">Order</th>
                    <th class="px-4 py-3 font-semibold">Guest</th>
                    <th class="px-4 py-3 font-semibold">Room &amp; Guests</th>
                    <th class="px-4 py-3 font-semibold">Stay Dates</th>
                    <th class="px-4 py-3 font-semibold text-right">Amount</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($bookings as $b)
                @php
                    $fullName = trim(($b->custFirstName ?? '') . ' ' . ($b->custLastName ?? ''));
                    $isAdminWalkin = is_numeric($fullName);
                    $displayName = $isAdminWalkin ? ('Walk-In #' . $fullName) : ($fullName ?: ('Guest #' . $b->orderId));
                    $guestInitials = $isAdminWalkin ? 'WI' : (collect(explode(' ', $displayName))->filter()->map(fn($p) => strtoupper(mb_substr($p, 0, 1)))->take(2)->implode('') ?: 'G');
                    $resolvedRoom = $b->roomId && !is_numeric($b->roomId)
                        ? $b->roomId
                        : ($roomMap[(int) $b->roomId] ?? ($b->roomtype ?: 'Room'));
                    $checkIn = \Carbon\Carbon::parse($b->checkIn);
                    $checkOut = $b->checkOut ? \Carbon\Carbon::parse($b->checkOut) : null;
                    $nights = $checkOut ? max(1, $checkIn->diffInDays($checkOut)) : 1;
                @endphp
                <tr class="hover:bg-brand-50/30 transition">
                    <td class="px-5 py-3 font-semibold text-forest-900 tabular-nums whitespace-nowrap">
                        #{{ $b->orderId }}
                        @if($b->tracking_id)
                            <div class="text-[11px] font-normal text-stone-400">{{ $b->tracking_id }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-stone-100 border border-stone-200/80 text-forest-900 flex items-center justify-center text-[11px] font-bold flex-shrink-0">{{ $guestInitials }}</span>
                            <div class="min-w-0">
                                <div class="font-semibold text-forest-900 truncate max-w-[200px]">{{ $displayName }}</div>
                                <div class="text-xs text-stone-400 truncate max-w-[220px]">{{ $b->CustMobileNo ?: '—' }} @if($b->custEmail) &middot; {{ $b->custEmail }} @endif</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="font-medium text-stone-800">{{ $resolvedRoom }}</div>
                        <div class="text-xs text-stone-400 tabular-nums">{{ $b->totalRoom ?: 1 }} Room &middot; {{ $b->totalAdult ?: 1 }} Adult</div>
                    </td>
                    <td class="px-4 py-3 text-xs whitespace-nowrap">
                        <div class="font-medium text-stone-800 tabular-nums">{{ $checkIn->format('d M') }} &rarr; {{ $checkOut ? $checkOut->format('d M Y') : '—' }}</div>
                        <div class="text-stone-400 tabular-nums">{{ $nights }} Night(s) &middot; {{ $b->payment_mode ?: ($b->payment_status ?: 'Standard') }}</div>
                    </td>
                    <td class="px-4 py-3 text-right font-bold text-forest-900 tabular-nums whitespace-nowrap">&#8377;{{ number_format($b->totalAmount) }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @php
                            $st = (int) $b->booking_status;
                            $stClasses = $st === 1
                                ? 'bg-emerald-50 border-emerald-200 text-emerald-700'
                                : ($st === 2 ? 'bg-red-50 border-red-200 text-red-700' : 'bg-amber-50 border-amber-200 text-amber-800');
                            $dotClass = $st === 1 ? 'bg-emerald-500' : ($st === 2 ? 'bg-red-500' : 'bg-amber-500');
                        @endphp
                        <form action="{{ route('admin.bookings.status', $b->orderId) }}" method="POST" class="inline-block">
                            @csrf
                            <div class="relative inline-flex items-center">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }} absolute left-2.5 pointer-events-none"></span>
                                <select name="booking_status" onchange="this.form.submit()" class="appearance-none !shadow-none !ring-0 rounded-lg border text-[11.5px] font-semibold pl-6 pr-7 py-1.5 cursor-pointer transition {{ $stClasses }}">
                                    <option value="1" {{ $st === 1 ? 'selected' : '' }}>Confirmed</option>
                                    <option value="0" {{ $st === 0 ? 'selected' : '' }}>Pending</option>
                                    <option value="2" {{ $st === 2 ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <svg class="w-3.5 h-3.5 absolute right-2 pointer-events-none opacity-60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </form>
                    </td>
                    <td class="px-5 py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1.5">
                            @php
                                $vStatusLabel = ((int) $b->booking_status === 1) ? 'Confirmed' : (((int) $b->booking_status === 2) ? 'Cancelled' : 'Pending');
                            @endphp
                            <button
                                type="button"
                                onclick="openVoucherModal(this)"
                                data-id="{{ $b->orderId }}"
                                data-tracking="{{ $b->tracking_id ?: 'VP-' . $b->orderId }}"
                                data-guest="{{ $displayName }}"
                                data-mobile="{{ $b->CustMobileNo ?: '—' }}"
                                data-email="{{ $b->custEmail ?: '—' }}"
                                data-room="{{ $resolvedRoom }}"
                                data-rooms="{{ $b->totalRoom ?: 1 }}"
                                data-adults="{{ $b->totalAdult ?: 1 }}"
                                data-kids="{{ $b->totalKids ?: 0 }}"
                                data-checkin="{{ $checkIn->format('d M Y') }}"
                                data-checkout="{{ $checkOut ? $checkOut->format('d M Y') : '—' }}"
                                data-nights="{{ $nights }}"
                                data-payment="{{ $b->payment_mode ?: ($b->payment_status ?: 'Pay at Hotel') }}"
                                data-price="{{ number_format((float) ($b->price ?: $b->totalAmount)) }}"
                                data-tax="{{ number_format((float) ($b->taxFee ?? 0) + (float) ($b->swachhBharat ?? 0)) }}"
                                data-booked="{{ $b->createDate ? \Carbon\Carbon::parse($b->createDate)->format('d M Y') : $checkIn->format('d M Y') }}"
                                data-amount="{{ number_format((float) $b->totalAmount) }}"
                                data-status="{{ $vStatusLabel }}"
                                data-receipt="{{ route('booking.receipt', $b->orderId) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-600 border border-indigo-600 !text-white hover:bg-indigo-700 hover:border-indigo-700 text-xs font-semibold shadow-xs transition cursor-pointer"
                                title="View & Download Voucher"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                <span>Voucher</span>
                            </button>
                            <form action="{{ route('admin.bookings.delete', $b->orderId) }}" method="POST" onsubmit="return confirm('Delete booking #{{ $b->orderId }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 !px-2 cursor-pointer" title="Delete Booking" aria-label="Delete booking #{{ $b->orderId }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-xs text-stone-400">No bookings matched your filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-[#E8E4DA] bg-[#FAF8F3]">
        {{ $bookings->withQueryString()->links() }}
    </div>
</div>

<!-- Create Offline Booking Modal -->
<dialog id="offlineBookingModal" class="w-full max-w-xl rounded-2xl border border-[#DFD7CA] p-0 shadow-2xl m-auto bg-white overflow-hidden">
    <div class="px-6 py-4 bg-[#141618] text-white border-b-2 border-[#C59B45] flex items-center justify-between">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#E6C782] block">Front Desk Entry</span>
            <h3 class="font-display text-base font-bold text-white mt-0.5">Create Offline Booking</h3>
        </div>
        <button type="button" onclick="closeOfflineModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer" aria-label="Close modal">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <form action="{{ route('admin.bookings.offline') }}" method="POST" class="p-6 space-y-4 text-sm">
        @csrf
        <div>
            <div class="flex items-center justify-between mb-1">
                <label class="block text-xs font-semibold text-stone-600">Room Category</label>
                <span id="off_staySummary" class="text-[11px] font-semibold text-[#9A7009] bg-[#FAF8F3] px-2 py-0.5 rounded border border-[#E8E4DA]">1 Night &times; 1 Room</span>
            </div>
            <select name="roomId" id="off_roomId" required class="w-full px-3 py-2.5 text-xs font-semibold">
                @foreach($rooms as $r)
                    @php $rate = $r->prices->first()?->offerRate ?? 0; @endphp
                    <option value="{{ $r->Id }}" data-rate="{{ $rate }}">{{ $r->room_name }} @if($rate)(&#8377;{{ number_format($rate) }}/night)@endif</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">First Name</label>
                <input type="text" name="custFirstName" value="{{ old('custFirstName') }}" placeholder="First Name" required class="w-full px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Last Name</label>
                <input type="text" name="custLastName" value="{{ old('custLastName') }}" placeholder="Last Name" required class="w-full px-3 py-2 text-xs">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Mobile Number</label>
                <input type="tel" name="CustMobileNo" value="{{ old('CustMobileNo') }}" placeholder="10-digit mobile" required class="w-full px-3 py-2 text-xs tabular-nums">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Email Address</label>
                <input type="email" name="custEmail" value="{{ old('custEmail') }}" placeholder="guest@example.com" required class="w-full px-3 py-2 text-xs">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Check-In</label>
                <input type="date" name="checkIn" id="off_checkIn" value="{{ old('checkIn', date('Y-m-d')) }}" required class="w-full px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Check-Out</label>
                <input type="date" name="checkOut" id="off_checkOut" value="{{ old('checkOut', date('Y-m-d', strtotime('+1 day'))) }}" required class="w-full px-3 py-2 text-xs">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Rooms</label>
                <input type="number" name="totalRoom" id="off_totalRoom" value="{{ old('totalRoom', 1) }}" min="1" required class="w-full px-3 py-2 text-xs tabular-nums">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Adults</label>
                <input type="number" name="totalAdult" value="{{ old('totalAdult', 2) }}" min="1" required class="w-full px-3 py-2 text-xs tabular-nums">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Total Amount (&#8377;)</label>
                <input type="number" name="totalAmount" id="off_totalAmount" value="{{ old('totalAmount') }}" placeholder="Auto" required class="w-full px-3 py-2 text-xs font-bold tabular-nums">
            </div>
        </div>

        <!-- Payment Section -->
        <div class="rounded-xl border border-[#E8E4DA] bg-[#FAF8F3] p-4 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Payment Mode</label>
                    <select name="payment_mode" id="off_paymentMode" onchange="toggleOfflinePaymentDetails()" class="w-full px-3 py-2 text-xs font-semibold bg-white">
                        <option value="Cash" {{ old('payment_mode') === 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="UPI / Card" {{ old('payment_mode') === 'UPI / Card' ? 'selected' : '' }}>UPI / Card</option>
                        <option value="Bank Transfer" {{ old('payment_mode') === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Payment Status</label>
                    <select name="payment_status" id="off_paymentStatus" class="w-full px-3 py-2 text-xs font-semibold bg-white">
                        <option value="Confirmed (Offline)" {{ old('payment_status') === 'Confirmed (Offline)' ? 'selected' : '' }}>Paid &amp; Confirmed</option>
                        <option value="Pending (Pay at Desk)" {{ old('payment_status') === 'Pending (Pay at Desk)' ? 'selected' : '' }}>Pending (Pay at Desk)</option>
                    </select>
                </div>
            </div>

            <!-- Dynamic Payment Reference Fields -->
            <div id="off_paymentDetailsBox" class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[#E8E4DA]">
                <div>
                    <label id="off_refLabel" class="block text-[11px] font-semibold text-stone-600 mb-1">Receipt / Reference No. (Optional)</label>
                    <input type="text" name="bank_ref_no" id="off_refInput" value="{{ old('bank_ref_no') }}" placeholder="e.g. Desk Receipt #101" class="w-full px-3 py-2 text-xs bg-white">
                </div>
                <div>
                    <label id="off_bankLabel" class="block text-[11px] font-semibold text-stone-600 mb-1">Collected At / Note (Optional)</label>
                    <input type="text" name="bank_name" id="off_bankInput" value="{{ old('bank_name') }}" placeholder="e.g. Front Desk" class="w-full px-3 py-2 text-xs bg-white">
                </div>
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-2.5">
            <button type="button" onclick="closeOfflineModal()" class="px-4 py-2 rounded-lg border border-stone-200 bg-white text-xs font-semibold text-stone-600 hover:bg-stone-50 cursor-pointer">Cancel</button>
            <button type="submit" class="px-5 py-2.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer shadow-xs">Save Offline Booking</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('offlineBookingModal');
    function openOfflineModal() {
        if (modal) {
            calcOfflineTotal();
            toggleOfflinePaymentDetails();
            modal.showModal();
        }
    }
    function closeOfflineModal() {
        if (modal) modal.close();
    }
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeOfflineModal();
        });
    }

    function toggleOfflinePaymentDetails() {
        const mode = document.getElementById('off_paymentMode')?.value || 'Cash';
        const refLabel = document.getElementById('off_refLabel');
        const refInput = document.getElementById('off_refInput');
        const bankLabel = document.getElementById('off_bankLabel');
        const bankInput = document.getElementById('off_bankInput');
        if (!refLabel || !refInput || !bankLabel || !bankInput) return;

        if (mode === 'UPI / Card') {
            refLabel.textContent = 'UPI Txn ID / Card Auth Code';
            refInput.placeholder = 'e.g. UPI42891055 / Auth 8842';
            bankLabel.textContent = 'UPI App / Card Bank';
            bankInput.placeholder = 'e.g. GPay, PhonePe, HDFC Visa';
        } else if (mode === 'Bank Transfer') {
            refLabel.textContent = 'UTR / NEFT / IMPS Reference No.';
            refInput.placeholder = 'e.g. UTR32910084721';
            bankLabel.textContent = 'Bank Name';
            bankInput.placeholder = 'e.g. SBI, ICICI, Axis Bank';
        } else {
            refLabel.textContent = 'Cash Receipt No. (Optional)';
            refInput.placeholder = 'e.g. Desk Receipt #104';
            bankLabel.textContent = 'Collected By / Counter (Optional)';
            bankInput.placeholder = 'e.g. Front Desk';
        }
    }

    function calcOfflineTotal() {
        const roomSel = document.getElementById('off_roomId');
        const inEl = document.getElementById('off_checkIn');
        const outEl = document.getElementById('off_checkOut');
        const roomsEl = document.getElementById('off_totalRoom');
        const amtEl = document.getElementById('off_totalAmount');
        const summaryEl = document.getElementById('off_staySummary');
        if (!roomSel || !inEl || !outEl || !roomsEl || !amtEl) return;

        const rate = Number(roomSel.options[roomSel.selectedIndex]?.dataset.rate || 0);
        const d1 = new Date(inEl.value);
        const d2 = new Date(outEl.value);
        const nights = (!isNaN(d1) && !isNaN(d2) && d2 > d1) ? Math.round((d2 - d1) / 86400000) : 1;
        const rooms = Math.max(1, Number(roomsEl.value || 1));
        if (summaryEl) {
            summaryEl.textContent = `${nights} Night${nights > 1 ? 's' : ''} × ${rooms} Room${rooms > 1 ? 's' : ''}`;
        }
        if (rate > 0) {
            amtEl.value = rate * nights * rooms;
        }
    }

    ['off_roomId', 'off_checkIn', 'off_checkOut', 'off_totalRoom'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', calcOfflineTotal);
    });

    @if($errors->any())
        openOfflineModal();
    @endif
</script>

<!-- Booking Voucher Modal (Matches Frontend Receipt 1:1) -->
<dialog id="voucherModal" class="m-auto rounded-2xl border border-[#DFD7CA] shadow-2xl p-0 w-full max-w-2xl overflow-hidden">
    <div class="bg-[#141618] text-white px-7 py-5 border-b-3 border-[#C59B45] flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <img src="{{ asset('images/logo.png') }}" alt="Villa Paradiso Logo" class="w-12 h-12 object-contain bg-white/5 border border-[#E2BD6B]/40 rounded-lg p-1.5 shrink-0">
            <div>
                <span class="block text-[10px] font-bold uppercase tracking-[0.18em] text-[#E2BD6B]">Villa Paradiso &bull; McLeod Ganj</span>
                <p class="text-[11.5px] text-white/75 m-0">Potala Road (Old Jogiwara Rd), Dharamsala, HP 176219</p>
                <p class="text-[11.5px] text-white/75 m-0">+91 99107 44466 &bull; query@villaparadiso.in</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right">
                <span id="vmStatusBadge" class="inline-block px-3 py-0.5 rounded-full text-[10.5px] font-bold border">Confirmed Reservation</span>
                <h3 class="text-lg font-bold text-white mt-0.5" id="vmTitle">Receipt #</h3>
                <span class="text-[11px] text-white/70" id="vmTrack">Ref: —</span>
            </div>
            <button type="button" onclick="closeVoucherModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer" aria-label="Close">&times;</button>
        </div>
    </div>

    <div id="voucherPrintableArea" class="p-6 bg-white space-y-4 text-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-[#FAF8F4] border border-[#EAE3D8] rounded-xl p-4">
                <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#9C6D07] mb-1">Guest Details</span>
                <strong class="block text-sm font-bold text-forest-900 mb-2" id="vmGuest">Guest Name</strong>
                <div class="space-y-1 text-stone-600">
                    <div>Mobile: <strong class="text-forest-900" id="vmMobile">—</strong></div>
                    <div>Email: <strong class="text-forest-900" id="vmEmail">—</strong></div>
                    <div>Booking Date: <strong class="text-forest-900" id="vmBooked">—</strong></div>
                </div>
            </div>
            <div class="bg-[#FAF8F4] border border-[#EAE3D8] rounded-xl p-4">
                <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#9C6D07] mb-1">Stay Summary</span>
                <strong class="block text-sm font-bold text-forest-900 mb-2" id="vmRoom">—</strong>
                <div class="space-y-1 text-stone-600">
                    <div>Check-In: <strong class="text-forest-900" id="vmCheckIn">—</strong></div>
                    <div>Check-Out: <strong class="text-forest-900" id="vmCheckOut">—</strong></div>
                    <div>Duration &amp; Guests: <strong class="text-forest-900" id="vmStay">—</strong></div>
                </div>
            </div>
        </div>

        <div class="border border-[#E5DDD0] rounded-xl p-4 space-y-1.5">
            <div class="flex justify-between text-stone-600">
                <span id="vmTariffLbl">Room Tariff</span>
                <strong class="text-forest-900" id="vmPrice">&#8377;0</strong>
            </div>
            <div class="flex justify-between text-stone-600">
                <span>Taxes &amp; GST</span>
                <strong class="text-forest-900" id="vmTax">&#8377;0</strong>
            </div>
            <div class="flex items-baseline justify-between pt-2.5 mt-1.5 border-t border-[#EAE3D8] font-bold text-forest-900">
                <span class="text-sm">Total Payable <small class="font-normal text-stone-500" id="vmPayment">(Pay at Hotel)</small></span>
                <strong class="text-lg text-forest-900" id="vmAmount">&#8377;0</strong>
            </div>
        </div>

        <div class="text-[11px] text-stone-600 bg-[#FAF6EE] border-l-3 border-[#C59B45] px-3.5 py-2.5 rounded-r-lg">
            <strong>Check-In Guidelines:</strong> Valid Government Photo ID is mandatory at check-in. Front desk: <strong>+91 99107 44466</strong>.
        </div>
    </div>

    <div class="px-6 py-4 bg-[#FAF8F3] border-t border-[#E8E4DA] flex flex-wrap items-center justify-between gap-2.5">
        <a href="#" id="vmReceiptLink" target="_blank" class="text-xs font-semibold text-stone-600 hover:text-forest-900 underline">
            Open Full Receipt &nearr;
        </a>
        <div class="flex items-center gap-2">
            <button type="button" onclick="downloadVoucherHtml()" class="px-4 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-forest-900 text-xs font-semibold transition cursor-pointer inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Download Receipt</span>
            </button>
            <button type="button" onclick="printVoucherModal()" class="px-4 py-2 rounded-lg bg-[#E2BD6B] hover:bg-[#141618] text-[#141618] hover:text-white text-xs font-semibold transition cursor-pointer inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print / Save PDF</span>
            </button>
        </div>
    </div>
</dialog>

<script>
    const vModal = document.getElementById('voucherModal');
    let currentVoucherData = {};
    const vpLogoUrl = @json(asset('images/logo.png'));

    function openVoucherModal(btn) {
        currentVoucherData = { ...btn.dataset };
        document.getElementById('vmTitle').textContent = 'Receipt #' + currentVoucherData.id;
        document.getElementById('vmTrack').textContent = 'Ref: ' + currentVoucherData.tracking;
        document.getElementById('vmGuest').textContent = currentVoucherData.guest;
        document.getElementById('vmMobile').textContent = currentVoucherData.mobile;
        document.getElementById('vmEmail').textContent = currentVoucherData.email;
        document.getElementById('vmBooked').textContent = currentVoucherData.booked;
        document.getElementById('vmRoom').textContent = currentVoucherData.room;
        document.getElementById('vmCheckIn').textContent = currentVoucherData.checkin + ' (1:00 PM)';
        document.getElementById('vmCheckOut').textContent = currentVoucherData.checkout + ' (11:00 AM)';
        document.getElementById('vmStay').textContent = currentVoucherData.nights + ' Night(s) • ' + currentVoucherData.rooms + ' Room(s) • ' + currentVoucherData.adults + ' Adult(s)';
        document.getElementById('vmTariffLbl').textContent = 'Room Tariff (' + currentVoucherData.nights + ' Night(s) × ' + currentVoucherData.rooms + ' Room)';
        document.getElementById('vmPrice').textContent = '\u20B9' + currentVoucherData.price;
        document.getElementById('vmTax').textContent = '\u20B9' + currentVoucherData.tax;
        document.getElementById('vmPayment').textContent = '(' + currentVoucherData.payment + ')';
        document.getElementById('vmAmount').textContent = '\u20B9' + currentVoucherData.amount;
        document.getElementById('vmReceiptLink').href = currentVoucherData.receipt || '#';

        const badge = document.getElementById('vmStatusBadge');
        badge.textContent = currentVoucherData.status === 'Confirmed' ? 'Confirmed Reservation' : (currentVoucherData.status === 'Cancelled' ? 'Cancelled' : 'Pending Confirmation');
        badge.className = 'inline-block px-3 py-0.5 rounded-full text-[10.5px] font-bold border ' + (
            currentVoucherData.status === 'Confirmed'
                ? 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40'
                : (currentVoucherData.status === 'Cancelled' ? 'bg-red-500/20 text-red-300 border-red-400/40' : 'bg-amber-500/20 text-amber-300 border-amber-400/40')
        );
        vModal?.showModal();
    }

    function closeVoucherModal() {
        vModal?.close();
    }
    vModal?.addEventListener('click', (e) => {
        if (e.target === vModal) closeVoucherModal();
    });

    function buildVoucherHtml() {
        const d = currentVoucherData;
        const stLabel = d.status === 'Confirmed' ? 'Confirmed Reservation' : (d.status === 'Cancelled' ? 'Cancelled' : 'Pending Confirmation');
        return `<!DOCTYPE html><html><head><meta charset="utf-8"><title>Villa Paradiso Receipt #${d.id}</title>
        <style>
            @page { margin: 14mm; }
            * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            body { font-family: Arial, sans-serif; background: #FAF8F4; padding: 24px; color: #141618; margin: 0; }
            .card { max-width: 780px; margin: 0 auto; background: #fff; border: 1px solid #DFD7CA; border-radius: 12px; overflow: hidden; }
            .hdr { background: #141618; color: #fff; padding: 24px 28px; border-bottom: 3px solid #C59B45; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
            .brand { display: flex; align-items: center; gap: 14px; }
            .logo { width: 54px; height: 54px; object-fit: contain; border: 1px solid rgba(226,189,107,0.4); border-radius: 8px; padding: 4px; background: rgba(255,255,255,0.06); }
            .eyebrow { color: #E2BD6B; font-size: 10.5px; font-weight: 700; letter-spacing: 1.6px; display: block; margin-bottom: 3px; }
            .addr { font-size: 11.5px; color: #d1d5db; margin: 2px 0 0; }
            .hright { text-align: right; }
            .st { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 10.5px; font-weight: 700; background: rgba(226,189,107,0.18); color: #E2BD6B; border: 1px solid rgba(226,189,107,0.45); }
            .title { margin: 5px 0 2px; font-size: 22px; color: #fff; }
            .ref { font-size: 11px; color: #cbd5e1; }
            .body { padding: 26px 28px; }
            .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px; }
            .box { background: #FAF8F4; border: 1px solid #EAE3D8; border-radius: 10px; padding: 16px 18px; }
            .lbl { font-size: 10px; color: #9C6D07; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; display: block; margin-bottom: 5px; }
            .main { font-size: 16px; font-weight: 700; display: block; margin-bottom: 8px; }
            .meta { font-size: 12px; color: #4A443F; line-height: 1.65; }
            .meta strong { color: #141618; }
            .tariff { border: 1px solid #E5DDD0; border-radius: 10px; padding: 16px 18px; margin-bottom: 16px; }
            .trow { display: flex; justify-content: space-between; font-size: 13px; color: #3A3530; padding: 4px 0; }
            .ttot { display: flex; justify-content: space-between; align-items: baseline; font-size: 16px; font-weight: 700; border-top: 1px solid #EAE3D8; padding-top: 10px; margin-top: 8px; }
            .ttot strong { font-size: 21px; }
            .policy { font-size: 11.5px; color: #4A443F; background: #FAF6EE; border-left: 3px solid #C59B45; padding: 10px 14px; line-height: 1.55; }
        </style></head>
        <body><div class="card">
            <div class="hdr">
                <div class="brand">
                    <img src="${vpLogoUrl}" alt="Villa Paradiso" class="logo">
                    <div>
                        <span class="eyebrow">VILLA PARADISO &bull; MCLEOD GANJ</span>
                        <p class="addr">Potala Road (Old Jogiwara Rd), Dharamsala, HP 176219</p>
                        <p class="addr">+91 99107 44466 &bull; query@villaparadiso.in</p>
                    </div>
                </div>
                <div class="hright">
                    <span class="st">${stLabel}</span>
                    <h1 class="title">Receipt #${d.id}</h1>
                    <span class="ref">Ref: ${d.tracking}</span>
                </div>
            </div>
            <div class="body">
                <div class="grid">
                    <div class="box">
                        <span class="lbl">Guest Details</span>
                        <strong class="main">${d.guest}</strong>
                        <div class="meta">
                            <div>Mobile: <strong>${d.mobile}</strong></div>
                            <div>Email: <strong>${d.email}</strong></div>
                            <div>Booking Date: <strong>${d.booked}</strong></div>
                        </div>
                    </div>
                    <div class="box">
                        <span class="lbl">Stay Summary</span>
                        <strong class="main">${d.room}</strong>
                        <div class="meta">
                            <div>Check-In: <strong>${d.checkin} (1:00 PM)</strong></div>
                            <div>Check-Out: <strong>${d.checkout} (11:00 AM)</strong></div>
                            <div>Duration &amp; Guests: <strong>${d.nights} Night(s) &bull; ${d.rooms} Room(s) &bull; ${d.adults} Adult(s)</strong></div>
                        </div>
                    </div>
                </div>
                <div class="tariff">
                    <div class="trow"><span>Room Tariff (${d.nights} Night(s) &times; ${d.rooms} Room)</span><strong>&#8377;${d.price}</strong></div>
                    <div class="trow"><span>Taxes &amp; GST</span><strong>&#8377;${d.tax}</strong></div>
                    <div class="ttot"><span>Total Payable <small style="font-weight:400;color:#6B635B;">(${d.payment})</small></span><strong>&#8377;${d.amount}</strong></div>
                </div>
                <div class="policy">
                    <strong>Check-In Guidelines:</strong> Valid Government Photo ID is mandatory at check-in. For early arrival or travel directions from Gaggal Airport / Pathankot, please call our front desk at <strong>+91 99107 44466</strong>.
                </div>
            </div>
        </div></body></html>`;
    }

    function printVoucherModal() {
        const w = window.open('', '_blank', 'width=860,height=720');
        if (!w) return;
        w.document.write(buildVoucherHtml());
        w.document.close();
        w.focus();
        setTimeout(() => w.print(), 300);
    }

    function downloadVoucherHtml() {
        const blob = new Blob([buildVoucherHtml()], { type: 'text/html;charset=utf-8' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'Villa-Paradiso-Receipt-' + (currentVoucherData.id || 'booking') + '.html';
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(a.href);
    }
</script>
@endpush
