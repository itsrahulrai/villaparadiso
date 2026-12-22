@extends('layouts.admin')
@section('title', 'Ads & Promo Banners')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Upload Ads Banner -->
    <div class="lg:col-span-4 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden h-fit lg:sticky lg:top-24">
        <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3]">
            <h2 class="text-base font-bold text-forest-900">Upload Ads Banner</h2>
            <p class="text-xs text-stone-400">Separate Desktop &amp; Mobile banners between Welcome &amp; Suites</p>
        </div>
        <form action="{{ route('admin.ads.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-3.5 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Desktop Banner Image <span class="text-stone-400 font-normal">(1320&times;280)</span></label>
                <input type="file" name="image" accept="image/*" required class="w-full text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Mobile Banner Image <span class="text-stone-400 font-normal">(800&times;420, optional)</span></label>
                <input type="file" name="mobile_image" accept="image/*" class="w-full text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Ad Title / Alt Text</label>
                <input type="text" name="title" placeholder="e.g. Direct Booking Offer - 15% Off" class="w-full px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Badge Label</label>
                    <input type="text" name="badge" placeholder="SEASONAL OFFER" class="w-full px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Click Target URL</label>
                    <input type="text" name="cta_url" value="/rooms" required class="w-full px-3 py-2 text-xs">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">Publish Ads Banner</button>
        </form>
    </div>

    <!-- Published Banners -->
    <div class="lg:col-span-8 space-y-5 h-fit">
        @forelse($ads as $ad)
        @php
            $desktopUrl = $ad->image ? asset('images/ads/' . $ad->image) : asset('images/places/dharamkot-hd.jpg');
            $mobileUrl = $ad->mobile_image ? asset('images/ads/' . $ad->mobile_image) : null;
        @endphp
        <div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
            <div class="p-5 space-y-4">
                <!-- Header + Status -->
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">{{ $ad->badge ?: 'DISPLAY AD' }}</span>
                        <h3 class="font-display font-bold text-lg text-forest-900 mt-0.5">{{ $ad->title }}</h3>
                        @if($ad->subtitle)
                            <p class="text-xs text-stone-500 mt-0.5">{{ $ad->subtitle }}</p>
                        @endif
                    </div>
                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-full {{ $ad->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-stone-100 text-stone-500 border border-stone-200' }}">
                        {{ $ad->is_active ? 'Active on Home' : 'Paused' }}
                    </span>
                </div>

                <!-- Stacked Full-View Previews: Desktop + Mobile (No Cropping) -->
                <div class="space-y-3">
                    <div class="rounded-xl border border-stone-200 overflow-hidden bg-[#141618]">
                        <div class="px-3.5 py-1.5 bg-stone-100 border-b border-stone-200 flex items-center justify-between text-[11px] font-semibold text-stone-700">
                            <span>Desktop Banner</span>
                            <span class="text-stone-400">1320 &times; 280 (Full Preview)</span>
                        </div>
                        <div class="p-2 flex items-center justify-center bg-[#141618]">
                            <img src="{{ $desktopUrl }}" alt="{{ $ad->title }} Desktop" class="w-full h-auto max-h-48 object-contain rounded">
                        </div>
                    </div>

                    <div class="rounded-xl border border-stone-200 overflow-hidden bg-stone-50">
                        <div class="px-3.5 py-1.5 bg-stone-100 border-b border-stone-200 flex items-center justify-between text-[11px] font-semibold text-stone-700">
                            <span>Mobile Banner</span>
                            <span class="{{ $mobileUrl ? 'text-emerald-600' : 'text-stone-400' }}">{{ $mobileUrl ? 'Custom Mobile Image' : 'Uses Desktop Banner' }}</span>
                        </div>
                        <div class="p-2 flex items-center justify-center bg-[#141618]">
                            <img src="{{ $mobileUrl ?: $desktopUrl }}" alt="{{ $ad->title }} Mobile" class="w-full max-w-md h-auto max-h-48 object-contain rounded {{ $mobileUrl ? '' : 'opacity-75' }}">
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="text-xs text-stone-500">
                        Link: <span class="font-semibold text-indigo-600">{{ $ad->cta_url }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                            onclick='openEditAdModal(@json($ad->id), @json($ad->badge ?? ""), @json($ad->title ?? ""), @json($ad->subtitle ?? ""), @json($ad->cta_text ?? "Explore"), @json($ad->cta_url ?? "/rooms"), @json($desktopUrl), @json($mobileUrl ?: $desktopUrl))'
                            class="px-3.5 py-1.5 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Edit</span>
                        </button>
                        <form action="{{ route('admin.ads.toggle', $ad->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg border cursor-pointer transition {{ $ad->is_active ? 'border-amber-200 bg-amber-50 hover:bg-amber-100 text-amber-800' : 'border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }}">
                                {{ $ad->is_active ? 'Pause' : 'Activate' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.ads.delete', $ad->id) }}" method="POST" onsubmit="return confirm('Delete this ad banner?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 cursor-pointer transition">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl border border-[#E8E4DA] p-8 text-center text-xs text-stone-400">No ads banners created yet.</div>
        @endforelse
    </div>
</div>

<!-- Edit Ad Banner Modal -->
<div id="editAdModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl border border-[#E8E4DA] shadow-2xl w-full max-w-xl overflow-hidden">
        <div class="px-6 py-4 bg-[#141618] text-white flex items-center justify-between">
            <div>
                <h3 class="font-display text-base font-bold">Edit Ads Banner</h3>
                <p class="text-[11px] text-stone-300">Update Desktop &amp; Mobile banner images and details</p>
            </div>
            <button type="button" onclick="closeEditAdModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer transition">&times;</button>
        </div>

        <form id="editAdForm" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-sm">
            @csrf
            @method('PUT')

            <div class="space-y-3.5">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">Desktop Banner Preview</label>
                    <div class="rounded-lg border border-stone-200 bg-[#141618] p-1.5 mb-2">
                        <img id="editAdDesktopPreview" src="" alt="Desktop Preview" class="w-full h-24 object-contain rounded">
                    </div>
                    <input type="file" name="image" id="editAdDesktopInput" accept="image/*" class="w-full text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5">Mobile Banner Preview</label>
                    <div class="rounded-lg border border-stone-200 bg-[#141618] p-1.5 mb-2">
                        <img id="editAdMobilePreview" src="" alt="Mobile Preview" class="w-full h-24 object-contain rounded">
                    </div>
                    <input type="file" name="mobile_image" id="editAdMobileInput" accept="image/*" class="w-full text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Ad Title</label>
                    <input type="text" name="title" id="editAdTitle" required class="w-full px-3 py-2 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Badge</label>
                    <input type="text" name="badge" id="editAdBadge" class="w-full px-3 py-2 text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Subtitle (optional)</label>
                <input type="text" name="subtitle" id="editAdSubtitle" class="w-full px-3 py-2 text-xs">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">CTA Text</label>
                    <input type="text" name="cta_text" id="editAdCtaText" class="w-full px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Click Target URL</label>
                    <input type="text" name="cta_url" id="editAdCtaUrl" required class="w-full px-3 py-2 text-xs">
                </div>
            </div>

            <div class="pt-3 border-t border-stone-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeEditAdModal()" class="px-4 py-2 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50 text-xs font-semibold cursor-pointer">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold transition cursor-pointer">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const editAdModal = document.getElementById('editAdModal');
    const editAdForm = document.getElementById('editAdForm');
    const editAdDesktopPreview = document.getElementById('editAdDesktopPreview');
    const editAdMobilePreview = document.getElementById('editAdMobilePreview');
    const editAdDesktopInput = document.getElementById('editAdDesktopInput');
    const editAdMobileInput = document.getElementById('editAdMobileInput');

    function openEditAdModal(id, badge, title, subtitle, ctaText, ctaUrl, desktopUrl, mobileUrl) {
        editAdForm.action = "{{ url('/admin/ads') }}/" + id;
        document.getElementById('editAdBadge').value = badge || '';
        document.getElementById('editAdTitle').value = title || '';
        document.getElementById('editAdSubtitle').value = subtitle || '';
        document.getElementById('editAdCtaText').value = ctaText || '';
        document.getElementById('editAdCtaUrl').value = ctaUrl || '/rooms';
        editAdDesktopPreview.src = desktopUrl;
        editAdMobilePreview.src = mobileUrl;
        editAdDesktopInput.value = '';
        editAdMobileInput.value = '';
        editAdModal.classList.remove('hidden');
        editAdModal.classList.add('flex');
    }

    function closeEditAdModal() {
        editAdModal.classList.add('hidden');
        editAdModal.classList.remove('flex');
    }

    editAdModal.addEventListener('click', (e) => {
        if (e.target === editAdModal) closeEditAdModal();
    });

    editAdDesktopInput.addEventListener('change', (e) => {
        if (e.target.files[0]) editAdDesktopPreview.src = URL.createObjectURL(e.target.files[0]);
    });
    editAdMobileInput.addEventListener('change', (e) => {
        if (e.target.files[0]) editAdMobilePreview.src = URL.createObjectURL(e.target.files[0]);
    });
</script>
@endpush
@endsection
