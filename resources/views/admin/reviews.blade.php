@extends('layouts.admin')
@section('title', 'Guest Reviews')

@section('content')
<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-[#141618] text-white rounded-xl p-4 shadow-md border border-stone-800 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#C59B45]">Total Reviews</div>
            <div class="font-display text-2xl font-bold mt-1 tabular-nums">{{ number_format($reviewSummary['all']) }}</div>
        </div>
        <span class="w-10 h-10 rounded-xl bg-white/10 text-[#E6C782] flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </span>
    </div>
    <div class="bg-gradient-to-br from-emerald-600 to-emerald-700 text-white rounded-xl p-4 shadow-md border border-emerald-700 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Approved &amp; Live</div>
            <div class="font-display text-2xl font-bold mt-1 tabular-nums">{{ number_format($reviewSummary['approved']) }}</div>
        </div>
        <span class="w-10 h-10 rounded-xl bg-white/15 text-white flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
    </div>
    <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-white rounded-xl p-4 shadow-md border border-amber-600 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-50">Pending Moderation</div>
            <div class="font-display text-2xl font-bold mt-1 tabular-nums">{{ number_format($reviewSummary['pending']) }}</div>
        </div>
        <span class="w-10 h-10 rounded-xl bg-white/15 text-white flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
    </div>
</div>

<!-- Reviews Table -->
<div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
    @php
        $keepRevParams = fn (array $extra = []) => array_filter(
            array_merge(['q' => $search], $extra),
            fn ($v) => $v !== null && $v !== ''
        );
    @endphp
    <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <div>
                <h2 class="text-base font-bold text-forest-900">Guest Reviews Moderation</h2>
                <p class="text-xs text-stone-400 tabular-nums">{{ number_format($reviews->total()) }} matching records</p>
            </div>
            <div class="inline-flex rounded-lg border border-[#D7D2C7] bg-white p-1 gap-1 text-xs">
                <a href="{{ route('admin.reviews', $keepRevParams()) }}" class="px-3 py-1.5 rounded-md font-semibold transition {{ ($status === null || $status === '') ? 'bg-[#141618] !text-white shadow-sm' : 'text-stone-600 hover:text-[#141618] hover:bg-stone-100' }}">All ({{ number_format($reviewSummary['all']) }})</a>
                <a href="{{ route('admin.reviews', $keepRevParams(['status' => '1'])) }}" class="px-3 py-1.5 rounded-md font-semibold transition {{ $status === '1' ? 'bg-emerald-600 !text-white shadow-sm' : 'text-stone-600 hover:text-emerald-700 hover:bg-emerald-50' }}">Approved ({{ number_format($reviewSummary['approved']) }})</a>
                <a href="{{ route('admin.reviews', $keepRevParams(['status' => '0'])) }}" class="px-3 py-1.5 rounded-md font-semibold transition {{ $status === '0' ? 'bg-amber-500 !text-white shadow-sm' : 'text-stone-600 hover:text-amber-700 hover:bg-amber-50' }}">Pending ({{ number_format($reviewSummary['pending']) }})</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reviews') }}" class="flex items-center gap-2">
            @if($status !== null && $status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative">
                <svg class="w-3.5 h-3.5 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" name="q" value="{{ $search }}" placeholder="Search guest, email, review..." class="pl-8 pr-3 py-1.5 text-xs w-48 sm:w-56">
            </div>
            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer">Filter</button>
            @if($search !== '')
                <a href="{{ route('admin.reviews', $status !== null && $status !== '' ? ['status' => $status] : []) }}" class="px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-semibold text-stone-600 hover:bg-stone-50">Reset</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-[13px] text-left">
            <thead class="bg-stone-50/90 text-[11px] uppercase tracking-wider text-stone-500 border-b border-[#E8E4DA]">
                <tr>
                    <th class="px-5 py-3 font-semibold">Guest</th>
                    <th class="px-4 py-3 font-semibold">Review</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($reviews as $rev)
                @php
                    $gName = trim((string) ($rev->name ?: 'Guest'));
                    $gInit = collect(explode(' ', $gName))->filter()->map(fn($p) => strtoupper(mb_substr($p, 0, 1)))->take(2)->implode('') ?: 'G';
                    $cleanReview = trim(strip_tags((string) $rev->reviews));
                @endphp
                <tr class="hover:bg-brand-50/30 transition">
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#141618] to-stone-700 text-[#E6C782] text-xs font-bold flex items-center justify-center flex-shrink-0">
                                {{ $gInit }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-forest-900">{{ $gName }}</div>
                                <div class="text-xs text-stone-400 truncate max-w-[200px]">{{ $rev->email ?: 'No email' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 max-w-md">
                        <div class="font-semibold text-forest-900">{{ $rev->title ?: 'Guest Feedback' }}</div>
                        <p class="text-xs text-stone-500 line-clamp-2 mt-0.5">{{ $cleanReview ?: '—' }}</p>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <form action="{{ route('admin.reviews.toggle', $rev->id) }}" method="POST">
                            @csrf
                            <button type="submit" title="Click to toggle status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold cursor-pointer transition {{ $rev->status ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $rev->status ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $rev->status ? 'Approved' : 'Pending' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <button type="button"
                                onclick='openReviewModal(@json($gName), @json($rev->email ?? ""), @json($rev->title ?? "Guest Feedback"), @json($cleanReview ?: "No message"), {{ $rev->status ? 1 : 0 }})'
                                class="px-3 py-1.5 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer">
                                View
                            </button>
                            <form action="{{ route('admin.reviews.delete', $rev->id) }}" method="POST" onsubmit="return confirm('Delete this review?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-10 text-center text-xs text-stone-400">No reviews match your filter.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-[#E8E4DA] bg-[#FAF8F3] flex items-center justify-between flex-wrap gap-3">
        <div class="text-xs text-stone-500 tabular-nums">
            @if($reviews->total() > 0)
                Showing {{ $reviews->firstItem() }}–{{ $reviews->lastItem() }} of {{ number_format($reviews->total()) }} reviews
            @else
                0 reviews
            @endif
        </div>
        <div>{{ $reviews->links() }}</div>
    </div>
</div>

<!-- View Review Modal -->
<div id="viewReviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-[#E8E4DA] shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 bg-[#141618] text-white flex items-center justify-between">
            <div>
                <h3 class="font-display text-base font-bold" id="modalRevGuest">Guest Review</h3>
                <p class="text-[11px] text-stone-300" id="modalRevEmail"></p>
            </div>
            <button type="button" onclick="closeReviewModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer transition">&times;</button>
        </div>
        <div class="p-6 space-y-3 text-sm">
            <div class="flex items-center justify-between gap-2">
                <h4 class="font-bold text-forest-900 text-base" id="modalRevTitle"></h4>
                <span id="modalRevBadge" class="px-2.5 py-0.5 rounded-full text-xs font-semibold"></span>
            </div>
            <p id="modalRevBody" class="text-xs text-stone-600 leading-relaxed whitespace-pre-line bg-[#FAF8F3] p-4 rounded-xl border border-[#E8E4DA]"></p>
            <div class="pt-2 flex justify-end">
                <button type="button" onclick="closeReviewModal()" class="px-4 py-2 rounded-lg bg-[#141618] text-white text-xs font-semibold cursor-pointer">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const viewReviewModal = document.getElementById('viewReviewModal');

    function openReviewModal(guest, email, title, body, status) {
        document.getElementById('modalRevGuest').textContent = guest;
        document.getElementById('modalRevEmail').textContent = email || 'No email provided';
        document.getElementById('modalRevTitle').textContent = title;
        document.getElementById('modalRevBody').textContent = body;
        const badge = document.getElementById('modalRevBadge');
        if (status === 1) {
            badge.textContent = 'Approved';
            badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
        } else {
            badge.textContent = 'Pending';
            badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200';
        }
        viewReviewModal.classList.remove('hidden');
        viewReviewModal.classList.add('flex');
    }

    function closeReviewModal() {
        viewReviewModal.classList.add('hidden');
        viewReviewModal.classList.remove('flex');
    }

    viewReviewModal.addEventListener('click', (e) => {
        if (e.target === viewReviewModal) closeReviewModal();
    });
</script>
@endpush
@endsection
