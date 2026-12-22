@extends('layouts.admin')
@section('title', 'Front Desk Overview')

@push('styles')
<style>
    .bookings-wrapper {
        container-type: inline-size;
    }
    @container (width < 640px) {
        .bookings-table,
        .bookings-table thead,
        .bookings-table tbody,
        .bookings-table tr,
        .bookings-table th,
        .bookings-table td {
            display: block;
        }
        .bookings-table thead {
            display: none;
        }
        .bookings-table tbody tr {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #e8e4da;
        }
        .bookings-table tbody td {
            padding: 0.22rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .bookings-table tbody td::before {
            content: attr(data-label);
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #78716c;
        }
    }
</style>
@endpush

@section('content')
<!-- Year Filter Bar -->
<div class="bg-white rounded-xl border border-[#E8E4DA] px-4 py-3 mb-5 flex flex-wrap items-center justify-between gap-3 card-elevated">
    <div class="flex items-center gap-2">
        <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Revenue &amp; Bookings Period:</span>
        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FAF8F3] border border-[#E8E4DA] text-forest-900">
            {{ $selectedYear === 'all' ? 'All Years' : 'Year ' . $selectedYear }}
        </span>
    </div>
    <div class="flex flex-wrap items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1 rounded-lg text-xs font-semibold transition {{ $selectedYear === 'all' ? 'bg-[#141618] !text-white shadow-sm' : 'bg-[#FAF8F3] text-stone-600 hover:text-[#141618] hover:bg-stone-100' }}">All Years</a>
        @foreach($availableYears as $yr)
            <a href="{{ route('admin.dashboard', ['year' => $yr]) }}" class="px-3 py-1 rounded-lg text-xs font-semibold tabular-nums transition {{ (string) $selectedYear === (string) $yr ? 'bg-[#141618] !text-white shadow-sm' : 'bg-[#FAF8F3] text-stone-600 hover:text-[#141618] hover:bg-stone-100' }}">{{ $yr }}</a>
        @endforeach
    </div>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <!-- Featured Revenue Card (Obsidian + Gold) -->
    <div class="bg-[#141618] text-white rounded-xl p-5 shadow-md border border-stone-800 flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#C59B45]">Confirmed Revenue</span>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#C59B45]/20 text-[#E6C782] border border-[#C59B45]/30 tabular-nums">{{ $stats['confirmation_rate'] }}% rate</span>
        </div>
        <div class="font-display text-3xl font-bold tracking-tight mt-3 tabular-nums text-white">&#8377;{{ number_format($stats['total_revenue']) }}</div>
        <div class="text-xs text-stone-300 mt-3 pt-3 border-t border-white/10 flex items-center justify-between">
            <span>Avg. stay value</span>
            <span class="font-bold text-[#E6C782] tabular-nums">&#8377;{{ number_format($stats['avg_booking_value']) }}</span>
        </div>
    </div>

    <!-- Total Bookings (Royal Indigo) -->
    <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 text-white rounded-xl p-5 shadow-md border border-indigo-700 flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-100">Total Bookings</span>
            <span class="w-9 h-9 rounded-lg bg-white/15 text-white flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
        </div>
        <div class="font-display text-3xl font-bold text-white mt-3 tabular-nums">{{ number_format($stats['total_bookings']) }}</div>
        <div class="text-[11px] text-indigo-100 mt-3 pt-3 border-t border-white/15 flex items-center justify-between gap-2 flex-wrap">
            <span class="font-semibold text-white tabular-nums">{{ number_format($stats['confirmed_bookings']) }} confirmed</span>
            <span class="tabular-nums">{{ number_format($stats['pending_bookings']) }} pending @if($stats['cancelled_bookings'] > 0)&middot; {{ number_format($stats['cancelled_bookings']) }} cancelled @endif</span>
        </div>
    </div>

    <!-- Today's Front Desk (Deep Emerald) -->
    <div class="bg-gradient-to-br from-emerald-600 to-emerald-700 text-white rounded-xl p-5 shadow-md border border-emerald-700 flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Today's Front Desk</span>
            <span class="w-9 h-9 rounded-lg bg-white/15 text-white flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            </span>
        </div>
        <div class="font-display text-3xl font-bold text-white mt-3 tabular-nums">
            {{ $stats['today_checkins'] }} <span class="font-sans text-xs font-semibold text-emerald-100">In</span>
            <span class="text-emerald-200/70 mx-1">/</span>
            {{ $stats['today_checkouts'] }} <span class="font-sans text-xs font-semibold text-emerald-100">Out</span>
        </div>
        <div class="text-[11px] text-emerald-100 mt-3 pt-3 border-t border-white/15 flex items-center justify-between">
            <span class="font-semibold text-white tabular-nums">{{ $stats['total_inventory_rooms'] }} Rooms ({{ $stats['total_rooms'] }} types)</span>
            <span>14:00 / 11:00</span>
        </div>
    </div>

    <!-- Guest Reviews (Warm Amber) -->
    <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-white rounded-xl p-5 shadow-md border border-amber-600 flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-50">Guest Reviews</span>
            <span class="w-9 h-9 rounded-lg bg-white/15 text-white flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </span>
        </div>
        <div class="font-display text-3xl font-bold text-white mt-3 tabular-nums">{{ number_format($stats['pending_reviews']) }} <span class="font-sans text-xs font-semibold text-amber-50">pending</span></div>
        <div class="text-[11px] text-amber-50 mt-3 pt-3 border-t border-white/20 flex items-center justify-between">
            <span class="font-semibold text-white tabular-nums">{{ number_format($stats['approved_reviews']) }} published</span>
            <a href="{{ route('admin.reviews') }}" class="px-2.5 py-0.5 rounded-md bg-white text-amber-700 font-bold hover:bg-amber-50 transition">Moderate &rarr;</a>
        </div>
    </div>
</div>

<!-- Chart + Room Categories & Tariffs -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mb-6">
    <!-- Revenue & Bookings Trend Chart -->
    @php
        $peakRevRow = $yearlyTrend->sortByDesc('revenue')->first();
        $peakBookRow = $yearlyTrend->sortByDesc('bookings')->first();
        $latestRow = $yearlyTrend->sortByDesc('yr')->first();
    @endphp
    <div class="xl:col-span-7 bg-white rounded-xl border border-[#E8E4DA] p-5 card-elevated flex flex-col">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="font-display text-lg font-bold text-forest-900">Revenue &amp; Reservation Trend</h2>
                <p class="text-xs text-stone-400">Year-by-year confirmed revenue (&#8377;) &amp; booking count</p>
            </div>
            <div class="inline-flex rounded-lg border border-[#D7D2C7] bg-[#FAF8F3] p-1 gap-1 text-xs self-start sm:self-auto">
                <button type="button" data-chart-mode="both" class="chart-mode-btn px-3 py-1 rounded-md font-semibold bg-[#141618] !text-white shadow-sm transition cursor-pointer">Combined</button>
                <button type="button" data-chart-mode="revenue" class="chart-mode-btn px-3 py-1 rounded-md font-semibold text-stone-600 hover:text-[#141618] hover:bg-white transition cursor-pointer">Revenue (&#8377;)</button>
                <button type="button" data-chart-mode="bookings" class="chart-mode-btn px-3 py-1 rounded-md font-semibold text-stone-600 hover:text-[#141618] hover:bg-white transition cursor-pointer">Bookings</button>
            </div>
        </div>

        <!-- Quick-Read Trend Highlights -->
        <div class="grid grid-cols-3 gap-2.5 mb-4">
            <div class="rounded-lg bg-amber-50/70 border border-amber-200/70 px-3 py-2">
                <div class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Peak Revenue</div>
                <div class="text-sm font-bold text-forest-900 tabular-nums mt-0.5">
                    &#8377;{{ number_format((int) ($peakRevRow->revenue ?? 0)) }}
                    @if($peakRevRow)<span class="text-[11px] font-medium text-stone-500">({{ $peakRevRow->yr }})</span>@endif
                </div>
            </div>
            <div class="rounded-lg bg-indigo-50/70 border border-indigo-200/70 px-3 py-2">
                <div class="text-[10px] font-bold uppercase tracking-wider text-indigo-700">Peak Bookings</div>
                <div class="text-sm font-bold text-forest-900 tabular-nums mt-0.5">
                    {{ number_format((int) ($peakBookRow->bookings ?? 0)) }}
                    @if($peakBookRow)<span class="text-[11px] font-medium text-stone-500">({{ $peakBookRow->yr }})</span>@endif
                </div>
            </div>
            <div class="rounded-lg bg-stone-50 border border-stone-200/80 px-3 py-2">
                <div class="text-[10px] font-bold uppercase tracking-wider text-stone-500">Latest ({{ $latestRow->yr ?? '—' }})</div>
                <div class="text-sm font-bold text-forest-900 tabular-nums mt-0.5">
                    {{ number_format((int) ($latestRow->bookings ?? 0)) }} <span class="text-[11px] font-medium text-stone-500">bookings</span>
                </div>
            </div>
        </div>

        <div class="relative flex-1 min-h-[240px]">
            <canvas id="revenueTrendChart"></canvas>
        </div>

        <!-- Year-wise Breakdown Grid -->
        <div class="mt-4 pt-4 border-t border-[#E8E4DA]">
            <div class="text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-2.5">Year-Wise Confirmed Revenue &amp; Bookings (Click year to filter)</div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2">
                @foreach($yearlyTrend->sortByDesc('yr') as $yRow)
                    <a href="{{ route('admin.dashboard', ['year' => $yRow->yr]) }}"
                       class="rounded-lg border px-3 py-2 transition {{ (string) $selectedYear === (string) $yRow->yr ? 'bg-[#141618] border-[#141618] text-white' : 'bg-[#FAF8F3]/70 border-[#E8E4DA] hover:border-[#C59B45]' }}">
                        <div class="flex items-center justify-between text-[11px] font-bold">
                            <span class="{{ (string) $selectedYear === (string) $yRow->yr ? 'text-[#E6C782]' : 'text-forest-900' }}">{{ $yRow->yr }}</span>
                            <span class="{{ (string) $selectedYear === (string) $yRow->yr ? 'text-stone-300' : 'text-stone-400' }} tabular-nums">{{ (int) $yRow->confirmed_bookings }}/{{ (int) $yRow->bookings }}</span>
                        </div>
                        <div class="text-xs font-bold tabular-nums mt-0.5 {{ (string) $selectedYear === (string) $yRow->yr ? 'text-white' : 'text-forest-900' }}">
                            &#8377;{{ number_format((int) $yRow->revenue) }}
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Room Categories & Live Tariffs with Room Photos -->
    <div class="xl:col-span-5 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-[#E8E4DA] flex items-center justify-between bg-[#FAF8F3]">
            <div>
                <h2 class="font-display text-lg font-bold text-forest-900">Room Inventory &amp; Tariffs</h2>
                <p class="text-xs text-stone-400">{{ $stats['total_rooms'] }} active room categories</p>
            </div>
            <a href="{{ route('admin.rooms') }}" class="px-3 py-1.5 rounded-lg border border-[#D7D2C7] bg-white text-xs font-semibold text-forest-900 hover:border-brand-500 hover:text-brand-600 transition">Edit Rates &rarr;</a>
        </div>
        <div class="divide-y divide-stone-100 flex-1">
            @foreach($rooms as $room)
                @php
                    $price = $room->prices->first();
                    $img = $room->imageName ? asset('hotel-img/' . $room->imageName) : asset('images/logo.png');
                @endphp
                <div class="p-4 flex items-center justify-between gap-3.5 hover:bg-brand-50/30 transition">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <img src="{{ $img }}" alt="{{ $room->room_name }}" class="w-14 h-12 rounded-lg object-cover border border-stone-200 flex-shrink-0 bg-stone-100">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-forest-900 truncate">{{ $room->room_name }}</div>
                            <div class="text-xs text-stone-400 mt-0.5 tabular-nums">
                                {{ $room->total_room }} Rooms &middot; Max {{ $room->max_guest }} Guests
                            </div>
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        @if($price)
                            <div class="flex items-baseline justify-end gap-1.5">
                                <span class="text-xs text-stone-400 line-through tabular-nums">&#8377;{{ number_format($price->rackRate) }}</span>
                                <span class="text-base font-bold text-brand-600 tabular-nums">&#8377;{{ number_format($price->offerRate) }}</span>
                            </div>
                            <div class="text-[11px] text-stone-400 tabular-nums">Extra adult &#8377;{{ number_format($price->extraAdult) }}</div>
                        @else
                            <span class="text-xs text-stone-400">No tariff</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Main Operations Split -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- Recent Reservations Table -->
    <div class="xl:col-span-8 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-[#E8E4DA] flex flex-col md:flex-row md:items-center justify-between gap-3 bg-[#FAF8F3]">
            <div>
                <h2 id="recent-bookings-heading" class="font-display text-lg font-bold text-forest-900">Recent Reservations</h2>
                <p class="text-xs text-stone-400">Latest 10 guest bookings</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="inline-flex rounded-lg border border-[#D7D2C7] bg-white p-1 gap-1 text-xs">
                    <button type="button" data-status-filter="all" class="status-tab px-2.5 py-1 rounded-md font-semibold bg-[#141618] !text-white shadow-sm transition cursor-pointer">All</button>
                    <button type="button" data-status-filter="confirmed" class="status-tab px-2.5 py-1 rounded-md font-semibold text-stone-600 hover:text-[#141618] hover:bg-stone-100 transition cursor-pointer">Confirmed</button>
                    <button type="button" data-status-filter="pending" class="status-tab px-2.5 py-1 rounded-md font-semibold text-stone-600 hover:text-[#141618] hover:bg-stone-100 transition cursor-pointer">Pending</button>
                </div>
                <div class="relative">
                    <svg class="w-3.5 h-3.5 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" id="booking-quick-filter" placeholder="Search guest or #ID..." class="pl-8 pr-3 py-1.5 text-xs w-44 sm:w-48">
                </div>
                <a href="{{ route('admin.bookings') }}" class="px-3 py-1.5 rounded-lg bg-forest-900 hover:bg-forest-800 text-white text-xs font-semibold transition whitespace-nowrap">Manage All &rarr;</a>
            </div>
        </div>

        <div tabindex="0" role="region" aria-labelledby="recent-bookings-heading" class="overflow-x-auto bookings-wrapper flex-1">
            <table class="w-full text-[13px] text-left bookings-table">
                <thead class="bg-stone-50/90 text-[11px] uppercase tracking-wider text-stone-500 border-b border-[#E8E4DA] sticky top-0">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Order</th>
                        <th class="px-4 py-3 font-semibold">Guest</th>
                        <th class="px-4 py-3 font-semibold">Room</th>
                        <th class="px-4 py-3 font-semibold">Check-In</th>
                        <th class="px-4 py-3 font-semibold text-right">Amount</th>
                        <th class="px-5 py-3 font-semibold text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($recentBookings as $b)
                        @php
                            $fullName = trim(($b->custFirstName ?? '') . ' ' . ($b->custLastName ?? ''));
                            $displayName = $fullName ?: ('Guest #' . $b->orderId);
                            $resolvedRoom = $b->roomId && !is_numeric($b->roomId)
                                ? $b->roomId
                                : ($roomMap[(int) $b->roomId] ?? ($roomMap[(int) $b->roomtype] ?? ($b->roomtype ?: 'Room')));
                            $checkIn = \Carbon\Carbon::parse($b->checkIn);
                            $checkOut = $b->checkOut ? \Carbon\Carbon::parse($b->checkOut) : null;
                            $nights = $checkOut ? max(1, $checkIn->diffInDays($checkOut)) : 1;
                            $statusKey = $b->booking_status == 1 ? 'confirmed' : ($b->booking_status == 2 ? 'cancelled' : 'pending');
                        @endphp
                        <tr class="hover:bg-brand-50/35 transition booking-row" data-status="{{ $statusKey }}" data-search="{{ strtolower($b->orderId . ' ' . $displayName . ' ' . $b->custEmail . ' ' . $b->CustMobileNo . ' ' . $resolvedRoom) }}">
                            <td class="px-5 py-3 font-mono text-xs font-semibold text-forest-900 whitespace-nowrap" data-label="Order">
                                #{{ $b->orderId }}
                            </td>
                            <td class="px-4 py-3" data-label="Guest">
                                <div class="font-semibold text-forest-900">{{ $displayName }}</div>
                                <div class="text-xs text-stone-400">{{ $b->custEmail ?: ($b->CustMobileNo ?: '—') }}</div>
                            </td>
                            <td class="px-4 py-3" data-label="Room">
                                <div class="font-medium text-stone-800">{{ $resolvedRoom }}</div>
                                <div class="text-xs text-stone-400 tabular-nums">{{ $b->totalRoom ?: 1 }} Room &middot; {{ $b->totalAdult ?: 1 }} Adult</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap" data-label="Check-In">
                                <div class="text-stone-800 font-medium tabular-nums">{{ $checkIn->format('d M Y') }}</div>
                                <div class="text-xs text-stone-400 tabular-nums">{{ $nights }} Night(s) &middot; {{ $b->payment_mode ?: ($b->payment_status ?: 'Standard') }}</div>
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-forest-900 tabular-nums whitespace-nowrap" data-label="Amount">
                                &#8377;{{ number_format($b->totalAmount) }}
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap" data-label="Status">
                                @if($b->booking_status == 1)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Confirmed
                                    </span>
                                @elseif($b->booking_status == 2)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Cancelled
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-stone-400">No bookings recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column -->
    <div class="xl:col-span-4 space-y-6">
        <!-- Bookings by Room Type -->
        <div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E8E4DA] flex items-center justify-between bg-[#FAF8F3]">
                <h2 class="font-display text-lg font-bold text-forest-900">Room Performance</h2>
                <span class="text-[11px] font-medium text-stone-400">All-time</span>
            </div>
            <table class="w-full text-xs text-left">
                <thead class="bg-stone-50 text-stone-500 border-b border-[#E8E4DA]">
                    <tr>
                        <th class="px-5 py-2.5 font-semibold">Category</th>
                        <th class="px-4 py-2.5 font-semibold text-right">Bookings</th>
                        <th class="px-5 py-2.5 font-semibold text-right">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($roomBreakdown as $item)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-5 py-3 font-semibold text-forest-900">{{ $item['name'] }}</td>
                            <td class="px-4 py-3 text-right text-stone-600 tabular-nums">{{ number_format($item['bookings']) }}</td>
                            <td class="px-5 py-3 text-right font-bold text-forest-900 tabular-nums">&#8377;{{ number_format($item['revenue']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-4 text-center text-stone-400">No data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Guest Reviews Moderation -->
        <div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E8E4DA] flex items-center justify-between bg-[#FAF8F3]">
                <h2 class="font-display text-lg font-bold text-forest-900">Guest Reviews</h2>
                <a href="{{ route('admin.reviews') }}" class="text-xs font-semibold text-brand-600 hover:underline">Moderate &rarr;</a>
            </div>
            <div class="divide-y divide-stone-100">
                @forelse($recentReviews as $rev)
                    <div class="px-5 py-3.5 hover:bg-stone-50/60 transition">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-forest-900 truncate">{{ $rev->name ?: 'Guest' }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $rev->status == 1 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' : 'bg-amber-50 text-amber-700 border border-amber-200/80' }}">
                                {{ $rev->status == 1 ? 'Published' : 'Pending' }}
                            </span>
                        </div>
                        <p class="text-xs text-stone-500 mt-1 line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags((string) $rev->reviews), 85) ?: $rev->title }}</p>
                    </div>
                @empty
                    <div class="px-5 py-6 text-center text-xs text-stone-400">No reviews yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    // Revenue & Bookings Trend Chart
    const trendData = @json($yearlyTrend);
    const ctx = document.getElementById('revenueTrendChart');
    let trendChart = null;

    function formatInrAxis(v) {
        if (v === 0) return '₹0';
        if (v >= 100000) {
            const l = v / 100000;
            return '₹' + (Number.isInteger(l) ? l : l.toFixed(1)) + 'L';
        }
        if (v >= 1000) {
            const k = v / 1000;
            return '₹' + (Number.isInteger(k) ? k : k.toFixed(1)) + 'k';
        }
        return '₹' + v;
    }

    if (ctx && trendData.length) {
        trendChart = new Chart(ctx, {
            data: {
                labels: trendData.map(d => d.yr),
                datasets: [
                    {
                        type: 'bar',
                        label: 'Confirmed Revenue (₹)',
                        data: trendData.map(d => Number(d.revenue)),
                        backgroundColor: 'rgba(197, 155, 69, 0.88)',
                        hoverBackgroundColor: '#B87E08',
                        borderRadius: 6,
                        maxBarThickness: 38,
                        yAxisID: 'y',
                        order: 2,
                    },
                    {
                        type: 'line',
                        label: 'Total Bookings',
                        data: trendData.map(d => Number(d.bookings)),
                        borderColor: '#4F46E5',
                        backgroundColor: 'rgba(79, 70, 229, 0.12)',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#4F46E5',
                        pointBorderWidth: 2.5,
                        tension: 0.3,
                        yAxisID: 'y1',
                        order: 1,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        onClick: () => {},
                        labels: {
                            boxWidth: 10,
                            usePointStyle: true,
                            font: { family: "'Poppins', sans-serif", size: 11, weight: '600' },
                            color: '#44403c',
                            filter: (legendItem) => !legendItem.hidden
                        }
                    },
                    tooltip: {
                        backgroundColor: '#141618',
                        titleFont: { family: "'Poppins', sans-serif", size: 12, weight: '700' },
                        bodyFont: { family: "'Poppins', sans-serif", size: 12 },
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            title: (items) => 'Year ' + items[0].label,
                            label: (item) => {
                                if (item.dataset.yAxisID === 'y') {
                                    return ' Confirmed Revenue: ₹' + Number(item.raw).toLocaleString('en-IN');
                                }
                                return ' Total Bookings: ' + Number(item.raw).toLocaleString('en-IN');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: "'Poppins', sans-serif", size: 11, weight: '600' }, color: '#57534e' }
                    },
                    y: {
                        position: 'left',
                        beginAtZero: true,
                        grid: { color: '#f1efe9' },
                        ticks: {
                            font: { family: "'Poppins', sans-serif", size: 11 },
                            color: '#78716c',
                            callback: formatInrAxis
                        }
                    },
                    y1: {
                        position: 'right',
                        beginAtZero: true,
                        grid: { drawOnChartArea: false },
                        ticks: {
                            precision: 0,
                            font: { family: "'Poppins', sans-serif", size: 11 },
                            color: '#4F46E5'
                        }
                    }
                }
            }
        });

        document.querySelectorAll('.chart-mode-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.getAttribute('data-chart-mode');
                document.querySelectorAll('.chart-mode-btn').forEach((b) => {
                    b.classList.remove('bg-[#141618]', '!text-white', 'shadow-sm');
                    b.classList.add('text-stone-600', 'hover:text-[#141618]', 'hover:bg-white');
                });
                btn.classList.add('bg-[#141618]', '!text-white', 'shadow-sm');
                btn.classList.remove('text-stone-600', 'hover:text-[#141618]', 'hover:bg-white');

                if (!trendChart) return;
                const showRev = mode === 'both' || mode === 'revenue';
                const showBook = mode === 'both' || mode === 'bookings';
                trendChart.setDatasetVisibility(0, showRev);
                trendChart.setDatasetVisibility(1, showBook);
                trendChart.options.scales.y.display = showRev;
                trendChart.options.scales.y1.display = showBook;
                trendChart.update();
            });
        });
    }

    // Combined Search + Status Tab Filter
    let activeStatus = 'all';
    const filterInput = document.getElementById('booking-quick-filter');

    function applyReservationFilters() {
        const q = (filterInput ? filterInput.value : '').trim().toLowerCase();
        document.querySelectorAll('.booking-row').forEach((row) => {
            const hay = row.getAttribute('data-search') || '';
            const status = row.getAttribute('data-status') || '';
            const matchesSearch = hay.includes(q);
            const matchesStatus = activeStatus === 'all' || status === activeStatus;
            row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
        });
    }

    if (filterInput) {
        filterInput.addEventListener('input', applyReservationFilters);
    }

    document.querySelectorAll('.status-tab').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeStatus = btn.getAttribute('data-status-filter') || 'all';
            document.querySelectorAll('.status-tab').forEach((b) => {
                b.classList.remove('bg-[#141618]', '!text-white', 'shadow-sm');
                b.classList.add('text-stone-600', 'hover:text-[#141618]', 'hover:bg-stone-100');
            });
            btn.classList.add('bg-[#141618]', '!text-white', 'shadow-sm');
            btn.classList.remove('text-stone-600', 'hover:text-[#141618]', 'hover:bg-stone-100');
            applyReservationFilters();
        });
    });
</script>
@endpush
