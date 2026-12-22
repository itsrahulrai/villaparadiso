@extends('layouts.admin')
@section('title', 'Rooms & Pricing Manager')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jodit@4/es2021/jodit.min.css">
<style>
    .jodit-container { border-color: #DFD8CA !important; border-radius: 0.55rem !important; overflow: hidden; }
    .jodit-toolbar__box { background: #FAF8F3 !important; border-bottom-color: #E8E4DA !important; }
</style>
@endpush

@section('content')
@php
    $totalInventory = $rooms->sum('total_room');
    $minOffer = $rooms->map(fn ($r) => $r->prices->first()?->offerRate ?? 0)->filter()->min() ?? 0;
    $totalTaxPct = ($tax?->taxFee ?? 12) + ($tax?->swachhBharat ?? 0);
    $defaultTab = $rooms->first() ? 'room-' . $rooms->first()->Id : 'add-room';
    $activeTab = request('tab', $defaultTab);
@endphp

<div class="space-y-5">
    <!-- Top KPI Bar -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-[#E8E4DA] px-4 py-3.5 card-elevated">
            <span class="block text-[11px] font-semibold uppercase tracking-wider text-stone-400">Room Categories</span>
            <strong class="block text-xl font-bold text-forest-900 mt-0.5 tabular-nums">{{ $rooms->count() }}</strong>
        </div>
        <div class="bg-white rounded-xl border border-[#E8E4DA] px-4 py-3.5 card-elevated">
            <span class="block text-[11px] font-semibold uppercase tracking-wider text-stone-400">Total Inventory</span>
            <strong class="block text-xl font-bold text-forest-900 mt-0.5 tabular-nums">{{ $totalInventory }} Rooms</strong>
        </div>
        <div class="bg-white rounded-xl border border-[#E8E4DA] px-4 py-3.5 card-elevated">
            <span class="block text-[11px] font-semibold uppercase tracking-wider text-stone-400">Starting Direct Tariff</span>
            <strong class="block text-xl font-bold text-brand-600 mt-0.5 tabular-nums">&#8377;{{ number_format($minOffer) }}</strong>
        </div>
        <div class="bg-white rounded-xl border border-[#E8E4DA] px-4 py-3.5 card-elevated">
            <span class="block text-[11px] font-semibold uppercase tracking-wider text-stone-400">Active Tax &amp; Cess</span>
            <strong class="block text-xl font-bold text-forest-900 mt-0.5 tabular-nums">{{ $totalTaxPct }}%</strong>
        </div>
    </div>

    <!-- Side-by-Side Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Left Sidebar: Room Categories + Actions (4 cols) -->
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
                <div class="px-4 py-3 border-b border-[#E8E4DA] bg-[#FAF8F3] flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-forest-900">Room Categories</span>
                    <button
                        type="button"
                        class="rm-nav-btn px-3 py-1 rounded-lg text-[11px] font-semibold bg-forest-900 text-white hover:bg-brand-500 transition cursor-pointer"
                        data-rm-target="panel-add-room"
                        data-rm-tab="add-room"
                    >+ Add New</button>
                </div>

                <div class="divide-y divide-stone-100" id="rmNavList">
                    @foreach($rooms as $room)
                    @php
                        $p = $room->prices->first();
                        $img = $room->imageName ? asset('hotel-img/' . $room->imageName) : asset('images/logo.png');
                        $tabKey = 'room-' . $room->Id;
                        $isActive = $activeTab === $tabKey;
                    @endphp
                    <button
                        type="button"
                        class="rm-nav-item w-full text-left px-4 py-3 flex items-center justify-between gap-3 transition cursor-pointer {{ $isActive ? 'bg-forest-900 text-white' : 'hover:bg-[#FAF8F3] text-forest-900' }}"
                        data-rm-target="panel-{{ $tabKey }}"
                        data-rm-tab="{{ $tabKey }}"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $img }}" alt="{{ $room->room_name }}" class="w-11 h-9 rounded-lg object-cover border border-stone-200/70 bg-white shrink-0">
                            <div class="min-w-0">
                                <div class="text-xs font-bold truncate">{{ $room->room_name }}</div>
                                <div class="text-[11px] truncate {{ $isActive ? 'text-stone-300' : 'text-stone-400' }}">
                                    {{ $room->total_room }} Rooms &middot; Max {{ $room->max_guest }} Guests
                                </div>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="block text-xs font-bold tabular-nums {{ $isActive ? 'text-brand-400' : 'text-brand-700' }}">
                                &#8377;{{ number_format($p?->offerRate ?? 0) }}
                            </span>
                            <span class="block text-[10px] {{ $isActive ? 'text-stone-300' : 'text-stone-400' }}">/ night</span>
                        </div>
                    </button>
                    @endforeach

                    <!-- Tax Settings Nav Item -->
                    <button
                        type="button"
                        class="rm-nav-item w-full text-left px-4 py-3 flex items-center justify-between gap-3 transition cursor-pointer {{ $activeTab === 'tax-settings' ? 'bg-forest-900 text-white' : 'hover:bg-[#FAF8F3] text-forest-900' }}"
                        data-rm-target="panel-tax-settings"
                        data-rm-tab="tax-settings"
                    >
                        <div class="min-w-0">
                            <div class="text-xs font-bold">Tax &amp; Cess Configuration</div>
                            <div class="text-[11px] {{ $activeTab === 'tax-settings' ? 'text-stone-300' : 'text-stone-400' }}">
                                GST {{ $tax?->taxFee ?? 12 }}% &middot; Cess {{ $tax?->swachhBharat ?? 0 }}%
                            </div>
                        </div>
                        <span class="text-xs {{ $activeTab === 'tax-settings' ? 'text-brand-400' : 'text-stone-400' }}">&rsaquo;</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Panel: Active Editor (8 cols) -->
        <div class="lg:col-span-8">
            @foreach($rooms as $room)
            @php
                $p = $room->prices->first();
                $img = $room->imageName ? asset('hotel-img/' . $room->imageName) : asset('images/logo.png');
                $tabKey = 'room-' . $room->Id;
                $isActive = $activeTab === $tabKey;
                $rack = (int) ($p?->rackRate ?? 4000);
                $offer = (int) ($p?->offerRate ?? 3500);
                $discPct = $rack > $offer && $rack > 0 ? round((($rack - $offer) / $rack) * 100) : 0;
            @endphp
            <div id="panel-{{ $tabKey }}" class="rm-editor-panel bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden {{ $isActive ? '' : 'hidden' }}">
                <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3] flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ $img }}" alt="{{ $room->room_name }}" class="w-16 h-12 rounded-lg object-cover border border-stone-200 bg-white">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-base font-bold text-forest-900">{{ $room->room_name }}</h2>
                                @if($discPct > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $discPct }}% Direct Off</span>
                                @endif
                            </div>
                            <span class="text-xs text-stone-400">Category #{{ $room->Id }} &middot; <a href="{{ route('rooms.show', ['slug' => $room->slug]) }}" target="_blank" class="text-brand-600 hover:underline">View Live Page &nearr;</a></span>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-700 border border-brand-200/80 tabular-nums">
                        &#8377;{{ number_format($offer) }} / night
                    </span>
                </div>

                <form action="{{ route('admin.rooms.update', $room->Id) }}?tab={{ $tabKey }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5 text-sm">
                        <div class="sm:col-span-4">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Room Name</label>
                            <input type="text" name="room_name" value="{{ $room->room_name }}" required class="w-full px-3 py-2 text-xs font-semibold">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Total Rooms</label>
                            <input type="number" name="total_room" value="{{ $room->total_room }}" min="1" required class="w-full px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Max Guests</label>
                            <input type="number" name="max_guest" value="{{ $room->max_guest }}" min="1" required class="w-full px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Rack Rate (&#8377;)</label>
                            <input type="number" name="rackRate" value="{{ $rack }}" min="0" required class="w-full px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Offer Rate (&#8377;)</label>
                            <input type="number" name="offerRate" value="{{ $offer }}" min="0" required class="w-full px-3 py-2 text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Inclusions</label>
                        <input type="text" name="inclusions" value="{{ $room->inclusions }}" placeholder="e.g. Breakfast, High-Speed Wi-Fi, Welcome Drink" class="w-full px-3 py-2 text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Room Description</label>
                        <textarea name="room_desc" rows="4" class="jodit-editor w-full">{{ $room->room_desc }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-stone-100">
                        <button type="submit" class="px-5 py-2.5 bg-forest-900 hover:bg-brand-500 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                            Save Room Changes
                        </button>
                        <button type="submit" form="delete-room-{{ $room->Id }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition cursor-pointer">
                            Delete Room
                        </button>
                    </div>
                </form>
                <form id="delete-room-{{ $room->Id }}" action="{{ route('admin.rooms.delete', $room->Id) }}" method="POST" class="hidden" onsubmit="return confirm('Delete this room category?')">
                    @csrf @method('DELETE')
                </form>
            </div>
            @endforeach

            <!-- Add Room Category Panel -->
            <div id="panel-add-room" class="rm-editor-panel bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden {{ $activeTab === 'add-room' ? '' : 'hidden' }}">
                <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3]">
                    <h2 class="text-base font-bold text-forest-900">Add New Room Category</h2>
                    <p class="text-xs text-stone-400">Create a new room type, inventory count &amp; base tariff</p>
                </div>
                <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4 text-sm">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                        <div class="sm:col-span-4">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Room Name</label>
                            <input type="text" name="room_name" placeholder="e.g. Royal Suite" required class="w-full px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Total Rooms</label>
                            <input type="number" name="total_room" value="4" min="1" required class="w-full px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Max Guests</label>
                            <input type="number" name="max_guest" value="2" min="1" required class="w-full px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Rack Rate (&#8377;)</label>
                            <input type="number" name="rackRate" placeholder="4000" required class="w-full px-3 py-2 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Offer Rate (&#8377;)</label>
                            <input type="number" name="offerRate" placeholder="3200" required class="w-full px-3 py-2 text-xs">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Inclusions</label>
                        <input type="text" name="inclusions" placeholder="e.g. Breakfast, Wi-Fi" class="w-full px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Room Description</label>
                        <textarea name="room_desc" rows="4" placeholder="View, bed type, amenities..." class="jodit-editor w-full"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Room Photo</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-xs">
                    </div>
                    <div class="pt-2 border-t border-stone-100">
                        <button type="submit" class="px-6 py-2.5 bg-forest-900 hover:bg-brand-500 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                            Create Room Category
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tax & Cess Panel -->
            <div id="panel-tax-settings" class="rm-editor-panel bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden {{ $activeTab === 'tax-settings' ? '' : 'hidden' }}">
                <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3]">
                    <h2 class="text-base font-bold text-forest-900">Tax &amp; Cess Settings</h2>
                    <p class="text-xs text-stone-400">Applied automatically to all online &amp; front-desk room bookings</p>
                </div>
                <form action="{{ route('admin.tax.update') }}?tab=tax-settings" method="POST" class="p-5 space-y-4 text-sm">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">GST / Tax Fee (%)</label>
                            <input type="number" step="0.01" name="taxFee" value="{{ $tax?->taxFee ?? 12 }}" class="w-full px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Additional Cess (%)</label>
                            <input type="number" step="0.01" name="swachhBharat" value="{{ $tax?->swachhBharat ?? 0 }}" class="w-full px-3 py-2 text-xs">
                        </div>
                    </div>
                    <div class="pt-2 border-t border-stone-100">
                        <button type="submit" class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                            Update Tax Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jodit@4/es2021/jodit.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.jodit-editor').forEach((el) => {
        Jodit.make(el, {
            height: 200,
            toolbarAdaptive: false,
            showCharsCounter: false,
            showWordsCounter: false,
            showXPathInStatusbar: false,
            buttons: 'bold,italic,underline,|,ul,ol,|,link,|,undo,redo,source'
        });
    });

    const navItems = document.querySelectorAll('.rm-nav-item');
    const addBtns = document.querySelectorAll('.rm-nav-btn');
    const panels = document.querySelectorAll('.rm-editor-panel');

    function activateTab(targetId, tabSlug) {
        navItems.forEach(b => {
            const match = b.dataset.rmTarget === targetId;
            b.classList.toggle('bg-forest-900', match);
            b.classList.toggle('text-white', match);
            b.classList.toggle('hover:bg-[#FAF8F3]', !match);
            b.classList.toggle('text-forest-900', !match);
            b.querySelectorAll('.text-stone-300, .text-stone-400').forEach(el => {
                el.classList.toggle('text-stone-300', match);
                el.classList.toggle('text-stone-400', !match);
            });
            b.querySelectorAll('.text-brand-400, .text-brand-700').forEach(el => {
                el.classList.toggle('text-brand-400', match);
                el.classList.toggle('text-brand-700', !match);
            });
        });

        panels.forEach(p => p.classList.toggle('hidden', p.id !== targetId));
        if (tabSlug) {
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tabSlug);
            window.history.replaceState({}, '', url);
        }
    }

    [...navItems, ...addBtns].forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.dataset.rmTarget, btn.dataset.rmTab));
    });
});
</script>
@endpush
