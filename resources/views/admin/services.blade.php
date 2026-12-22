@extends('layouts.admin')
@section('title', 'Services & Amenities')

@section('content')
<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-[#141618] text-white rounded-xl p-4 shadow-md border border-stone-800 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#C59B45]">Total Amenities</div>
            <div class="font-display text-2xl font-bold mt-1 tabular-nums">{{ number_format($serviceSummary['all']) }}</div>
        </div>
        <span class="w-10 h-10 rounded-xl bg-white/10 text-[#E6C782] flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </span>
    </div>
    <div class="bg-gradient-to-br from-emerald-600 to-emerald-700 text-white rounded-xl p-4 shadow-md border border-emerald-700 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Active on Website</div>
            <div class="font-display text-2xl font-bold mt-1 tabular-nums">{{ number_format($serviceSummary['active']) }}</div>
        </div>
        <span class="w-10 h-10 rounded-xl bg-white/15 text-white flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
    </div>
    <div class="bg-gradient-to-br from-stone-600 to-stone-700 text-white rounded-xl p-4 shadow-md border border-stone-700 flex items-center justify-between">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-stone-200">Hidden / Inactive</div>
            <div class="font-display text-2xl font-bold mt-1 tabular-nums">{{ number_format($serviceSummary['inactive']) }}</div>
        </div>
        <span class="w-10 h-10 rounded-xl bg-white/15 text-white flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
        </span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Add Amenity -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden h-fit lg:sticky lg:top-24">
        <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3]">
            <h2 class="text-base font-bold text-forest-900">Add Service / Amenity</h2>
            <p class="text-xs text-stone-400">Displayed on rooms &amp; amenities pages</p>
        </div>
        <form action="{{ route('admin.services.store') }}" method="POST" class="p-5 space-y-3.5 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Service / Amenity Name</label>
                <input type="text" name="service_name" maxlength="50" placeholder="e.g. Free Wi-Fi, Valley View Balcony" required class="w-full px-3 py-2">
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">Add Amenity</button>
        </form>
    </div>

    <!-- All Amenities List -->
    <div class="lg:col-span-8 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3] flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-lg border border-[#D7D2C7] bg-white p-1 gap-1 text-xs">
                <button type="button" data-sfilter="all" class="svc-filter-btn px-3 py-1 rounded-md font-semibold bg-[#141618] !text-white shadow-sm transition cursor-pointer">All ({{ $serviceSummary['all'] }})</button>
                <button type="button" data-sfilter="1" class="svc-filter-btn px-3 py-1 rounded-md font-semibold text-stone-600 hover:text-[#141618] hover:bg-stone-100 transition cursor-pointer">Active ({{ $serviceSummary['active'] }})</button>
                <button type="button" data-sfilter="0" class="svc-filter-btn px-3 py-1 rounded-md font-semibold text-stone-600 hover:text-[#141618] hover:bg-stone-100 transition cursor-pointer">Inactive ({{ $serviceSummary['inactive'] }})</button>
            </div>
            <div class="relative">
                <svg class="w-3.5 h-3.5 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="search" id="serviceSearchInput" placeholder="Search amenity..." class="pl-8 pr-3 py-1.5 text-xs w-44 sm:w-52">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-[13px] text-left">
                <thead class="bg-stone-50/90 text-[11px] uppercase tracking-wider text-stone-500 border-b border-[#E8E4DA]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Amenity</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($services as $s)
                    <tr class="svc-row hover:bg-brand-50/30 transition" data-status="{{ $s->status ? '1' : '0' }}" data-name="{{ strtolower($s->service_name) }}">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-[#FAF8F3] border border-[#E8E4DA] text-[#9A6705] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span class="font-semibold text-forest-900">{{ $s->service_name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <form action="{{ route('admin.services.toggle', $s->ID) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold cursor-pointer transition {{ $s->status ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-stone-100 text-stone-500 border border-stone-200 hover:bg-stone-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $s->status ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                                    {{ $s->status ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <button type="button"
                                    onclick='openEditServiceModal(@json($s->ID), @json($s->service_name), {{ $s->status ? 1 : 0 }})'
                                    class="px-3 py-1.5 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.services.delete', $s->ID) }}" method="POST" onsubmit="return confirm('Delete this amenity?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition cursor-pointer">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Amenity Modal -->
<div id="editServiceModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-[#E8E4DA] shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 bg-[#141618] text-white flex items-center justify-between">
            <div>
                <h3 class="font-display text-base font-bold">Edit Amenity</h3>
                <p class="text-[11px] text-stone-300">Update service name &amp; visibility</p>
            </div>
            <button type="button" onclick="closeEditServiceModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer transition">&times;</button>
        </div>
        <form id="editServiceForm" method="POST" class="p-6 space-y-4 text-sm">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Service / Amenity Name</label>
                <input type="text" name="service_name" id="editServiceName" maxlength="50" required class="w-full px-3 py-2 text-xs font-semibold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Status</label>
                <select name="status" id="editServiceStatus" class="w-full px-3 py-2 text-xs">
                    <option value="1">Active (Shown on Website)</option>
                    <option value="0">Inactive (Hidden)</option>
                </select>
            </div>
            <div class="pt-3 border-t border-stone-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeEditServiceModal()" class="px-4 py-2 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50 text-xs font-semibold cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const editServiceModal = document.getElementById('editServiceModal');
    const editServiceForm = document.getElementById('editServiceForm');

    function openEditServiceModal(id, name, status) {
        editServiceForm.action = "{{ url('/admin/services') }}/" + id;
        document.getElementById('editServiceName').value = name || '';
        document.getElementById('editServiceStatus').value = String(status);
        editServiceModal.classList.remove('hidden');
        editServiceModal.classList.add('flex');
    }

    function closeEditServiceModal() {
        editServiceModal.classList.add('hidden');
        editServiceModal.classList.remove('flex');
    }

    editServiceModal.addEventListener('click', (e) => {
        if (e.target === editServiceModal) closeEditServiceModal();
    });

    let svcFilter = 'all';
    const svcSearch = document.getElementById('serviceSearchInput');

    function filterServices() {
        const q = (svcSearch ? svcSearch.value : '').trim().toLowerCase();
        document.querySelectorAll('.svc-row').forEach((row) => {
            const st = row.getAttribute('data-status');
            const name = row.getAttribute('data-name') || '';
            row.style.display = ((svcFilter === 'all' || st === svcFilter) && name.includes(q)) ? '' : 'none';
        });
    }

    if (svcSearch) svcSearch.addEventListener('input', filterServices);

    document.querySelectorAll('.svc-filter-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            svcFilter = btn.getAttribute('data-sfilter') || 'all';
            document.querySelectorAll('.svc-filter-btn').forEach((b) => {
                b.classList.remove('bg-[#141618]', '!text-white', 'shadow-sm');
                b.classList.add('text-stone-600', 'hover:text-[#141618]', 'hover:bg-stone-100');
            });
            btn.classList.add('bg-[#141618]', '!text-white', 'shadow-sm');
            btn.classList.remove('text-stone-600', 'hover:text-[#141618]', 'hover:bg-stone-100');
            filterServices();
        });
    });
</script>
@endpush
@endsection
