@extends('layouts.admin')
@section('title', 'Gallery Manager')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Upload Photo Sidebar -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden h-fit lg:sticky lg:top-24">
        <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3]">
            <h2 class="text-base font-bold text-forest-900">Upload Photo</h2>
            <p class="text-xs text-stone-400">Add images to the public villa gallery</p>
        </div>
        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-3.5 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Caption / Alt Text</label>
                <input type="text" name="altText" maxlength="50" placeholder="e.g. Valley View Balcony" class="w-full px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Image File</label>
                <input type="file" name="image" accept="image/*" required class="w-full text-xs">
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">Upload to Gallery</button>
        </form>
    </div>

    <!-- Gallery Grid + Filter Bar -->
    <div class="lg:col-span-8 space-y-4">
        @php
            $keepGalParams = fn (array $extra = []) => array_filter(
                array_merge(['q' => $search], $extra),
                fn ($v) => $v !== null && $v !== ''
            );
        @endphp
        <div class="bg-white rounded-xl border border-[#E8E4DA] px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-lg border border-[#D7D2C7] bg-[#FAF8F3] p-1 gap-1 text-xs">
                <a href="{{ route('admin.gallery', $keepGalParams()) }}" class="px-3 py-1 rounded-md font-semibold transition {{ ($status === null || $status === '') ? 'bg-[#141618] !text-white shadow-sm' : 'text-stone-600 hover:text-[#141618] hover:bg-white' }}">All ({{ $gallerySummary['all'] }})</a>
                <a href="{{ route('admin.gallery', $keepGalParams(['status' => '1'])) }}" class="px-3 py-1 rounded-md font-semibold transition {{ $status === '1' ? 'bg-emerald-600 !text-white shadow-sm' : 'text-stone-600 hover:text-emerald-700 hover:bg-emerald-50' }}">Active ({{ $gallerySummary['active'] }})</a>
                <a href="{{ route('admin.gallery', $keepGalParams(['status' => '0'])) }}" class="px-3 py-1 rounded-md font-semibold transition {{ $status === '0' ? 'bg-stone-700 !text-white shadow-sm' : 'text-stone-600 hover:text-[#141618] hover:bg-white' }}">Hidden ({{ $gallerySummary['hidden'] }})</a>
            </div>
            <form method="GET" action="{{ route('admin.gallery') }}" class="flex items-center gap-2">
                @if($status !== null && $status !== '')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <div class="relative">
                    <svg class="w-3.5 h-3.5 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search caption..." class="pl-8 pr-3 py-1.5 text-xs w-40 sm:w-48">
                </div>
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer">Search</button>
                @if($search !== '')
                    <a href="{{ route('admin.gallery', $status !== null && $status !== '' ? ['status' => $status] : []) }}" class="px-2.5 py-1.5 rounded-lg border border-stone-200 text-xs font-semibold text-stone-600 hover:bg-stone-50">Reset</a>
                @endif
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4" id="galleryGrid">
            @forelse($gallery as $g)
            <div class="gallery-card bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden flex flex-col group">
                <div class="relative aspect-[16/10] bg-stone-100 overflow-hidden">
                    <img src="{{ asset('hotel-img/' . $g->imageName) }}" alt="{{ $g->altText }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300">
                    <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full text-[10px] font-bold shadow-xs {{ $g->status ? 'bg-emerald-500 text-white' : 'bg-stone-700/85 text-white' }}">
                        {{ $g->status ? 'Active' : 'Hidden' }}
                    </span>
                </div>
                <div class="p-3.5 space-y-3 flex-1 flex flex-col justify-between">
                    <div class="font-semibold text-xs text-forest-900 line-clamp-2 leading-snug">{{ $g->altText ?: $g->imageName }}</div>
                    <div class="flex items-center gap-1.5 pt-2.5 border-t border-stone-100 text-xs">
                        <button type="button"
                            onclick='openEditGalleryModal(@json($g->ID), @json($g->altText ?? ""), {{ $g->status ? 1 : 0 }}, @json(asset("hotel-img/" . $g->imageName)))'
                            class="flex-1 px-2.5 py-1.5 rounded-lg bg-[#141618] hover:bg-brand-600 text-white font-semibold transition cursor-pointer inline-flex items-center justify-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Edit</span>
                        </button>
                        <form action="{{ route('admin.gallery.toggle', $g->ID) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2.5 py-1.5 rounded-lg border font-semibold cursor-pointer transition {{ $g->status ? 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-stone-200 bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                                {{ $g->status ? 'Hide' : 'Show' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.gallery.delete', $g->ID) }}" method="POST" onsubmit="return confirm('Delete this photo?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold cursor-pointer transition">Del</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white rounded-xl border border-[#E8E4DA] p-8 text-center text-xs text-stone-400">No gallery photos uploaded yet.</div>
            @endforelse
        </div>

        @if($gallery->hasPages())
            <div class="bg-white rounded-xl border border-[#E8E4DA] px-4 py-3 flex items-center justify-between flex-wrap gap-3">
                <div class="text-xs text-stone-500 tabular-nums">
                    Showing {{ $gallery->firstItem() }}–{{ $gallery->lastItem() }} of {{ $gallery->total() }} photos
                </div>
                <div>
                    {{ $gallery->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Edit Gallery Photo Modal -->
<div id="editGalleryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-[#E8E4DA] shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 bg-[#141618] text-white flex items-center justify-between">
            <div>
                <h3 class="font-display text-base font-bold">Edit Gallery Photo</h3>
                <p class="text-[11px] text-stone-300">Update caption, visibility or replace photo</p>
            </div>
            <button type="button" onclick="closeEditGalleryModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer transition">&times;</button>
        </div>

        <form id="editGalleryForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-sm">
            @csrf
            @method('PUT')

            <div class="rounded-xl overflow-hidden border border-stone-200 bg-stone-100 aspect-[16/10]">
                <img id="editGalleryPreview" src="" alt="Gallery preview" class="w-full h-full object-cover">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Caption / Alt Text</label>
                <input type="text" name="altText" id="editGalleryAlt" maxlength="50" required class="w-full px-3 py-2 text-xs font-semibold">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Visibility</label>
                    <select name="status" id="editGalleryStatus" class="w-full px-3 py-2 text-xs">
                        <option value="1">Active (Visible on Website)</option>
                        <option value="0">Hidden</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Replace Photo (optional)</label>
                    <input type="file" name="image" id="editGalleryImage" accept="image/*" class="w-full text-xs">
                </div>
            </div>

            <div class="pt-3 border-t border-stone-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeEditGalleryModal()" class="px-4 py-2 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50 text-xs font-semibold cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const editGalleryModal = document.getElementById('editGalleryModal');
    const editGalleryForm = document.getElementById('editGalleryForm');
    const editGalleryPreview = document.getElementById('editGalleryPreview');
    const editGalleryImage = document.getElementById('editGalleryImage');

    function openEditGalleryModal(id, altText, status, imgUrl) {
        editGalleryForm.action = "{{ url('/admin/gallery') }}/" + id;
        document.getElementById('editGalleryAlt').value = altText || '';
        document.getElementById('editGalleryStatus').value = String(status);
        editGalleryPreview.src = imgUrl;
        editGalleryImage.value = '';
        editGalleryModal.classList.remove('hidden');
        editGalleryModal.classList.add('flex');
    }

    function closeEditGalleryModal() {
        editGalleryModal.classList.add('hidden');
        editGalleryModal.classList.remove('flex');
    }

    editGalleryModal.addEventListener('click', (e) => {
        if (e.target === editGalleryModal) closeEditGalleryModal();
    });

    editGalleryImage.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) editGalleryPreview.src = URL.createObjectURL(file);
    });
</script>
@endpush
@endsection
