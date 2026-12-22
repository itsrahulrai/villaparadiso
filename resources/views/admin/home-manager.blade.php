@extends('layouts.admin')
@section('title', 'Home Page Sliders')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Add New Hero Slider -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden h-fit lg:sticky lg:top-24">
        <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3]">
            <h2 class="text-base font-bold text-forest-900">Add Hero Slider</h2>
            <p class="text-xs text-stone-400">Upload a banner &amp; text for the homepage hero</p>
        </div>
        <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-3.5 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Main Hero Heading</label>
                <input type="text" name="title1" placeholder="e.g. WELCOME TO PARADISO" required class="w-full px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Caption Title (Right Rail)</label>
                <input type="text" name="discountmsg" placeholder="e.g. Discover Paradiso" class="w-full px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Caption Description</label>
                <textarea name="title2" rows="2" placeholder="Short description shown beside the thumbnails" class="w-full px-3 py-2 text-xs"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Link URL (optional)</label>
                <input type="text" name="linkName" placeholder="/rooms" class="w-full px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Slider Image</label>
                <input type="file" name="image" accept="image/*" required class="w-full text-xs">
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">Upload Slider</button>
        </form>
    </div>

    <!-- Existing Hero Sliders (Clean Cards + Edit Modal) -->
    <div class="lg:col-span-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @forelse($sliders as $idx => $s)
            <div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden flex flex-col group">
                <div class="relative aspect-[16/9] bg-stone-100 overflow-hidden">
                    <img src="{{ asset('home-img/' . $s->imageName) }}" alt="{{ $s->title1 }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-black/20"></div>
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#141618]/85 text-white backdrop-blur-sm">
                        Slide #{{ $idx + 1 }}
                    </span>
                    @if($idx < 3)
                        <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500 text-white shadow-xs">
                            Active on Hero
                        </span>
                    @endif
                    <div class="absolute bottom-3 left-3 right-3">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#E6C782]">{{ $s->discountmsg ?: 'Hero Slide' }}</div>
                        <h3 class="font-display font-bold text-base text-white truncate leading-tight">{{ $s->title1 }}</h3>
                    </div>
                </div>

                <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                    <div>
                        <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed">{{ $s->title2 ?: 'No description added.' }}</p>
                        @if($s->linkName)
                            <div class="mt-2 inline-flex items-center gap-1 text-[11px] font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded">
                                <span>{{ $s->linkName }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-stone-100 flex items-center justify-between gap-2">
                        <button type="button"
                            onclick='openEditSliderModal(@json($s->Id), @json($s->title1), @json($s->discountmsg ?? ""), @json($s->title2 ?? ""), @json($s->linkName ?? ""), @json(asset("home-img/" . $s->imageName)), {{ $idx + 1 }})'
                            class="flex-1 px-3.5 py-2 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Edit Slide</span>
                        </button>
                        <form action="{{ route('admin.sliders.delete', $s->Id) }}" method="POST" onsubmit="return confirm('Delete this slider?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-2 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="sm:col-span-2 bg-white rounded-xl border border-[#E8E4DA] p-8 text-center text-xs text-stone-400">No hero sliders uploaded yet.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Edit Hero Slider Modal -->
<div id="editSliderModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-[#E8E4DA] shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 bg-[#141618] text-white flex items-center justify-between">
            <div>
                <h3 class="font-display text-base font-bold" id="editModalHeading">Edit Slide #1</h3>
                <p class="text-[11px] text-stone-300">Update hero image, heading &amp; caption text</p>
            </div>
            <button type="button" onclick="closeEditSliderModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer transition">&times;</button>
        </div>

        <form id="editSliderForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-sm">
            @csrf
            @method('PUT')

            <div class="rounded-xl overflow-hidden border border-stone-200 bg-stone-100 aspect-[16/8]">
                <img id="editModalPreview" src="" alt="Slide preview" class="w-full h-full object-cover">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Main Hero Heading</label>
                    <input type="text" name="title1" id="editTitle1" required class="w-full px-3 py-2 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Caption Title (Right Rail)</label>
                    <input type="text" name="discountmsg" id="editDiscountMsg" class="w-full px-3 py-2 text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Caption Description</label>
                <textarea name="title2" id="editTitle2" rows="2" class="w-full px-3 py-2 text-xs"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Replace Image (optional)</label>
                    <input type="file" name="image" id="editImageInput" accept="image/*" class="w-full text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Link URL</label>
                    <input type="text" name="linkName" id="editLinkName" class="w-full px-3 py-2 text-xs">
                </div>
            </div>

            <div class="pt-3 border-t border-stone-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeEditSliderModal()" class="px-4 py-2 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50 text-xs font-semibold cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const editModal = document.getElementById('editSliderModal');
    const editForm = document.getElementById('editSliderForm');
    const editPreview = document.getElementById('editModalPreview');
    const editImageInput = document.getElementById('editImageInput');

    function openEditSliderModal(id, title1, discountmsg, title2, linkName, imgUrl, slideNum) {
        editForm.action = "{{ url('/admin/sliders') }}/" + id;
        document.getElementById('editModalHeading').textContent = 'Edit Slide #' + slideNum;
        document.getElementById('editTitle1').value = title1 || '';
        document.getElementById('editDiscountMsg').value = discountmsg || '';
        document.getElementById('editTitle2').value = title2 || '';
        document.getElementById('editLinkName').value = linkName || '';
        editPreview.src = imgUrl;
        editImageInput.value = '';
        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
    }

    function closeEditSliderModal() {
        editModal.classList.add('hidden');
        editModal.classList.remove('flex');
    }

    editModal.addEventListener('click', (e) => {
        if (e.target === editModal) closeEditSliderModal();
    });

    editImageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            editPreview.src = URL.createObjectURL(file);
        }
    });
</script>
@endpush
@endsection
