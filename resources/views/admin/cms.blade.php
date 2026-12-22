@extends('layouts.admin')
@section('title', 'CMS Pages & Hotel Info')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jodit@4/es2021/jodit.min.css">
<style>
    .jodit-container { border-color: #d7d2c7 !important; border-radius: 0.55rem !important; overflow: hidden; }
    .jodit-toolbar__box { background: #faf8f3 !important; border-bottom-color: #e8e4da !important; }
</style>
@endpush

@section('content')
<div class="space-y-6">
    @if($hotel)
    @php
        $logoUrl = asset($hotel->logo_path ?: 'images/logo.png');
        $favUrl = asset($hotel->favicon_path ?: 'images/logo.png');
    @endphp
    <div class="bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#141618] text-white flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-display text-base font-bold">Branding, Contact &amp; Social Settings</h2>
                <p class="text-[11px] text-stone-300">Manage website logo, favicon, phone, email, social media links &amp; property details</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#C59B45]/20 text-[#E6C782] border border-[#C59B45]/30">Live Site Settings</span>
        </div>
        <form action="{{ route('admin.hotel.update') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-5 text-sm">
            @csrf
            <!-- Logo & Favicon Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-xl bg-[#FAF8F3] border border-[#E8E4DA]">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl bg-white border border-[#E8E4DA] p-2 flex items-center justify-center flex-shrink-0">
                        <img id="cmsLogoPreview" src="{{ $logoUrl }}" alt="Logo" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class="min-w-0 flex-1">
                        <label class="block text-xs font-semibold text-forest-900 mb-1">Website Logo</label>
                        <input type="file" name="logo" id="cmsLogoInput" accept="image/*" class="w-full text-xs">
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl bg-white border border-[#E8E4DA] p-2 flex items-center justify-center flex-shrink-0">
                        <img id="cmsFavPreview" src="{{ $favUrl }}" alt="Favicon" class="w-10 h-10 object-contain">
                    </div>
                    <div class="min-w-0 flex-1">
                        <label class="block text-xs font-semibold text-forest-900 mb-1">Browser Favicon (PNG / ICO)</label>
                        <input type="file" name="favicon" id="cmsFavInput" accept="image/*,.ico" class="w-full text-xs">
                    </div>
                </div>
            </div>

            <!-- Property & Contact Row -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-4">
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Hotel Name</label>
                    <input type="text" name="hotelName" value="{{ $hotel->hotelName }}" required class="w-full px-3 py-2 text-xs font-semibold">
                </div>
                <div class="sm:col-span-4">
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Phone Number</label>
                    <input type="text" name="contact_phone" value="{{ $hotel->contact_phone ?: '+91 98055 23040' }}" placeholder="+91 98055 23040" class="w-full px-3 py-2 text-xs tabular-nums">
                </div>
                <div class="sm:col-span-4">
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ $hotel->contact_email ?: 'info@villaparadiso.in' }}" placeholder="info@villaparadiso.in" class="w-full px-3 py-2 text-xs">
                </div>

                <div class="sm:col-span-6">
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Full Property Address</label>
                    <input type="text" name="address" value="{{ $hotel->address }}" class="w-full px-3 py-2 text-xs">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-stone-600 mb-1">PIN Code</label>
                    <input type="text" name="zipCode" value="{{ $hotel->zipCode }}" class="w-full px-3 py-2 text-xs tabular-nums">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Check-In</label>
                    <input type="text" name="checkIn" value="{{ $hotel->checkIn }}" class="w-full px-3 py-2 text-xs">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Check-Out</label>
                    <input type="text" name="checkOut" value="{{ $hotel->checkOut }}" class="w-full px-3 py-2 text-xs">
                </div>
            </div>

            <!-- Social Links Row -->
            <div class="pt-3 border-t border-stone-100">
                <div class="text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-3">Social Media Links (Header &amp; Footer)</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Facebook URL</label>
                        <input type="url" name="facebook_url" value="{{ $hotel->facebook_url }}" placeholder="https://www.facebook.com/..." class="w-full px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Instagram URL</label>
                        <input type="url" name="instagram_url" value="{{ $hotel->instagram_url }}" placeholder="https://www.instagram.com/..." class="w-full px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">X (Twitter) URL</label>
                        <input type="url" name="twitter_url" value="{{ $hotel->twitter_url }}" placeholder="https://x.com/..." class="w-full px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">TripAdvisor URL</label>
                        <input type="url" name="tripadvisor_url" value="{{ $hotel->tripadvisor_url }}" placeholder="https://www.tripadvisor.in/..." class="w-full px-3 py-2 text-xs">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-stone-100">
                <button type="submit" class="px-5 py-2.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">Save Branding &amp; Hotel Settings</button>
            </div>
        </form>
    </div>
    @endif

    <!-- CMS Pages Selector + Focused Editor -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Page Tabs Sidebar -->
        <div class="lg:col-span-4 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden h-fit">
            <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3]">
                <h3 class="text-sm font-bold text-forest-900">Website Policy &amp; Info Pages</h3>
                <p class="text-[11px] text-stone-400">Select a page to edit its title &amp; content</p>
            </div>
            <div class="p-3 space-y-1.5">
                @foreach($pages as $pIdx => $page)
                    <button type="button"
                        data-cms-tab="{{ $page->Id }}"
                        class="cms-tab-btn w-full text-left px-3.5 py-3 rounded-xl transition cursor-pointer flex items-center justify-between gap-2 {{ $pIdx === 0 ? 'bg-[#141618] !text-white shadow-sm' : 'bg-[#FAF8F3]/60 text-forest-900 hover:bg-stone-100' }}">
                        <div class="min-w-0">
                            <div class="text-xs font-bold truncate">{{ $page->pageName ?: 'Page #' . $page->Id }}</div>
                            <div class="text-[11px] {{ $pIdx === 0 ? 'text-stone-300' : 'text-stone-400' }} cms-tab-sub truncate">
                                Page #{{ $page->Id }} &middot; {{ ($page->lastUpdate && !str_starts_with((string) $page->lastUpdate, '0000')) ? \Carbon\Carbon::parse($page->lastUpdate)->format('d M Y') : 'Saved' }}
                            </div>
                        </div>
                        <span class="text-xs opacity-70">&rarr;</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Active Page Editor -->
        <div class="lg:col-span-8">
            @foreach($pages as $pIdx => $page)
            <div id="cms-panel-{{ $page->Id }}" class="cms-panel bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden {{ $pIdx === 0 ? '' : 'hidden' }}">
                <div class="px-5 py-4 border-b border-[#E8E4DA] bg-[#FAF8F3] flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-forest-900">{{ $page->pageName ?: 'Page #' . $page->Id }}</h3>
                        <p class="text-[11px] text-stone-400">Page #{{ $page->Id }} &middot; Live legal / policy content</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Published</span>
                </div>
                <form action="{{ route('admin.cms.update', $page->Id) }}" method="POST" class="p-5 space-y-4 text-sm">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Page Title</label>
                        <input type="text" name="pageTitle" value="{{ $page->pageTitle ?: $page->pageName }}" placeholder="Enter page heading..." class="w-full px-3 py-2 text-xs font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Page Content</label>
                        <textarea name="description" rows="8" class="jodit-editor w-full">{{ $page->description }}</textarea>
                    </div>
                    <div class="flex justify-end pt-2 border-t border-stone-100">
                        <button type="submit" class="px-5 py-2.5 bg-[#141618] hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition cursor-pointer">Update {{ $page->pageName ?: 'Page' }}</button>
                    </div>
                </form>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jodit@4/es2021/jodit.min.js"></script>
<script>
    document.querySelectorAll('.jodit-editor').forEach((el) => {
        Jodit.make(el, {
            height: 280,
            toolbarAdaptive: false,
            showCharsCounter: false,
            showWordsCounter: false,
            showXPathInStatusbar: false,
            buttons: 'bold,italic,underline,|,ul,ol,|,link,|,align,|,undo,redo,source'
        });
    });

    document.querySelectorAll('.cms-tab-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-cms-tab');

            document.querySelectorAll('.cms-tab-btn').forEach((b) => {
                b.classList.remove('bg-[#141618]', '!text-white', 'shadow-sm');
                b.classList.add('bg-[#FAF8F3]/60', 'text-forest-900', 'hover:bg-stone-100');
                const sub = b.querySelector('.cms-tab-sub');
                if (sub) {
                    sub.classList.remove('text-stone-300');
                    sub.classList.add('text-stone-400');
                }
            });

            btn.classList.add('bg-[#141618]', '!text-white', 'shadow-sm');
            btn.classList.remove('bg-[#FAF8F3]/60', 'text-forest-900', 'hover:bg-stone-100');
            const activeSub = btn.querySelector('.cms-tab-sub');
            if (activeSub) {
                activeSub.classList.add('text-stone-300');
                activeSub.classList.remove('text-stone-400');
            }

            document.querySelectorAll('.cms-panel').forEach((panel) => {
                panel.classList.add('hidden');
            });
            const activePanel = document.getElementById('cms-panel-' + targetId);
            if (activePanel) {
                activePanel.classList.remove('hidden');
            }
        });
    });

    const cmsLogoInput = document.getElementById('cmsLogoInput');
    const cmsLogoPreview = document.getElementById('cmsLogoPreview');
    if (cmsLogoInput && cmsLogoPreview) {
        cmsLogoInput.addEventListener('change', (e) => {
            if (e.target.files[0]) cmsLogoPreview.src = URL.createObjectURL(e.target.files[0]);
        });
    }

    const cmsFavInput = document.getElementById('cmsFavInput');
    const cmsFavPreview = document.getElementById('cmsFavPreview');
    if (cmsFavInput && cmsFavPreview) {
        cmsFavInput.addEventListener('change', (e) => {
            if (e.target.files[0]) cmsFavPreview.src = URL.createObjectURL(e.target.files[0]);
        });
    }
</script>
@endpush
