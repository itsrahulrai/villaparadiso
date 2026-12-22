@extends('layouts.admin')
@section('title', 'SEO, Sitemap & Robots.txt')

@section('content')
@php
    $staticUrlMap = [
        'home' => url('/'),
        'rooms' => url('/rooms'),
        'gallery' => url('/gallery'),
        'about' => url('/about-us'),
        'cafe' => url('/cafe-paradiso'),
        'places' => url('/places-to-visit'),
        'contact' => url('/contact-us'),
        'privacy-policy' => url('/privacy-policy'),
        'terms-and-conditions' => url('/terms-and-conditions'),
        'refund-cancellation-policy' => url('/refund-cancellation-policy'),
        'booking-delivery-policy' => url('/booking-delivery-policy'),
        'disclaimer' => url('/disclaimer'),
    ];
    $labelMap = [
        'home' => 'Home Page',
        'rooms' => 'Rooms & Suites',
        'gallery' => 'Gallery',
        'about' => 'About Us',
        'cafe' => 'Cafe Paradiso',
        'places' => 'Places to Visit',
        'contact' => 'Contact Us',
        'privacy-policy' => 'Privacy Policy',
        'terms-and-conditions' => 'Terms & Conditions',
        'refund-cancellation-policy' => 'Refund & Cancellation',
        'booking-delivery-policy' => 'Booking Delivery Policy',
        'disclaimer' => 'Disclaimer',
    ];
    $activeSlug = request('page', $seoPages->first()?->page_slug ?? 'home');
@endphp

<div class="space-y-5">
    <!-- Top Bar -->
    <div class="bg-forest-900 text-white rounded-xl px-5 py-3.5 card-elevated border border-forest-800 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-bold text-sm">Dynamic SEO, Sitemap &amp; Robots Manager</h2>
            <p class="text-xs text-stone-300/80">Select any page or room on the left to edit its meta tags &amp; sitemap settings side-by-side</p>
        </div>
        <div class="flex gap-2 text-xs font-semibold">
            <a href="{{ url('/sitemap.xml') }}" target="_blank" class="px-3.5 py-1.5 rounded-lg bg-brand-500 text-white hover:bg-brand-400 transition">sitemap.xml &nearr;</a>
            <a href="{{ url('/robots.txt') }}" target="_blank" class="px-3.5 py-1.5 rounded-lg bg-white/10 text-white hover:bg-white/20 transition">robots.txt &nearr;</a>
        </div>
    </div>

    <!-- Side-by-Side Split Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Left: Clickable Pages List (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden">
            <div class="px-4 py-3 border-b border-[#E8E4DA] bg-[#FAF8F3] flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-forest-900">Pages &amp; Rooms ({{ $seoPages->count() }})</span>
                <span class="text-[11px] text-stone-400">Click to edit</span>
            </div>
            <div class="divide-y divide-stone-100 max-h-[680px] overflow-y-auto" id="seoPageList">
                @foreach($seoPages as $seo)
                @php
                    $liveUrl = $staticUrlMap[$seo->page_slug] ?? ($roomUrlMap[$seo->page_slug] ?? url('/'));
                    $displayTitle = $labelMap[$seo->page_slug] ?? \Illuminate\Support\Str::title(str_replace('-', ' ', $seo->page_slug));
                    if (str_starts_with($seo->page_slug, 'room-') && isset($roomUrlMap[$seo->page_slug])) {
                        $pathSlug = basename(parse_url($roomUrlMap[$seo->page_slug], PHP_URL_PATH) ?: $seo->page_slug);
                        $displayTitle = 'Room: ' . \Illuminate\Support\Str::title(str_replace('-', ' ', $pathSlug));
                    }
                    $isActive = $activeSlug === $seo->page_slug;
                @endphp
                <button
                    type="button"
                    class="seo-nav-item w-full text-left px-4 py-3 flex items-center justify-between gap-3 transition cursor-pointer {{ $isActive ? 'bg-forest-900 text-white' : 'hover:bg-[#FAF8F3] text-forest-900' }}"
                    data-seo-target="seo-panel-{{ $seo->page_slug }}"
                    data-seo-slug="{{ $seo->page_slug }}"
                >
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full shrink-0 {{ $seo->include_in_sitemap ? 'bg-emerald-500' : 'bg-stone-300' }}" title="{{ $seo->include_in_sitemap ? 'In Sitemap' : 'Excluded' }}"></span>
                            <span class="text-xs font-bold truncate">{{ $displayTitle }}</span>
                        </div>
                        <span class="block text-[11px] truncate mt-0.5 {{ $isActive ? 'text-stone-300' : 'text-stone-400' }}">
                            {{ parse_url($liveUrl, PHP_URL_PATH) ?: '/' }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $isActive ? 'bg-white/15 text-brand-400' : 'bg-stone-100 text-stone-600' }}">{{ $seo->sitemap_priority }}</span>
                        <span class="text-xs {{ $isActive ? 'text-brand-400' : 'text-stone-400' }}">&rsaquo;</span>
                    </div>
                </button>
                @endforeach

                <!-- Robots.txt Selector -->
                <button
                    type="button"
                    class="seo-nav-item w-full text-left px-4 py-3 flex items-center justify-between gap-3 transition cursor-pointer {{ $activeSlug === 'robots' ? 'bg-forest-900 text-white' : 'hover:bg-[#FAF8F3] text-forest-900' }}"
                    data-seo-target="seo-panel-robots"
                    data-seo-slug="robots"
                >
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                            <span class="text-xs font-bold">robots.txt Rules</span>
                        </div>
                        <span class="block text-[11px] mt-0.5 {{ $activeSlug === 'robots' ? 'text-stone-300' : 'text-stone-400' }}">/robots.txt</span>
                    </div>
                    <span class="text-xs {{ $activeSlug === 'robots' ? 'text-brand-400' : 'text-stone-400' }}">&rsaquo;</span>
                </button>
            </div>
        </div>

        <!-- Right: Active Side-by-Side Editor (8 cols) -->
        <div class="lg:col-span-8">
            @foreach($seoPages as $seo)
            @php
                $liveUrl = $staticUrlMap[$seo->page_slug] ?? ($roomUrlMap[$seo->page_slug] ?? url('/'));
                $isActive = $activeSlug === $seo->page_slug;
            @endphp
            <div id="seo-panel-{{ $seo->page_slug }}" class="seo-editor-panel bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden {{ $isActive ? '' : 'hidden' }}">
                <div class="px-5 py-3.5 border-b border-[#E8E4DA] bg-[#FAF8F3] flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="px-2.5 py-0.5 rounded bg-brand-50 text-brand-700 border border-brand-200/80 text-[11px] font-bold uppercase">{{ $seo->page_slug }}</span>
                        <a href="{{ $liveUrl }}" target="_blank" class="text-xs text-stone-500 hover:text-brand-600 truncate">{{ $liveUrl }} &nearr;</a>
                    </div>
                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $seo->include_in_sitemap ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">
                        {{ $seo->include_in_sitemap ? 'In Sitemap' : 'Hidden from Sitemap' }}
                    </span>
                </div>

                <!-- Live Google SERP Preview -->
                <div class="px-5 pt-4">
                    <div class="p-4 rounded-xl bg-[#FAF8F4] border border-[#EAE3D8]">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1.5">Google Search Preview</span>
                        <div class="text-[11px] text-emerald-800 truncate">{{ $liveUrl }}</div>
                        <div class="seo-prev-title text-base font-semibold text-blue-700 leading-snug mt-0.5 truncate">{{ $seo->meta_title }}</div>
                        <div class="seo-prev-desc text-xs text-stone-600 mt-1 line-clamp-2">{{ $seo->meta_description }}</div>
                    </div>
                </div>

                <form action="{{ route('admin.seo.update', $seo->id) }}?page={{ $seo->page_slug }}" method="POST" class="p-5 space-y-4 text-xs">
                    @csrf
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-[11px] font-semibold text-stone-600">Meta Title</label>
                            <span class="seo-title-cnt text-[10px] text-stone-400">{{ strlen((string) $seo->meta_title) }} / 60 chars</span>
                        </div>
                        <input type="text" name="meta_title" value="{{ $seo->meta_title }}" required class="seo-input-title w-full px-3.5 py-2 text-xs rounded-lg border border-stone-200">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-[11px] font-semibold text-stone-600">Meta Description</label>
                            <span class="seo-desc-cnt text-[10px] text-stone-400">{{ strlen((string) $seo->meta_description) }} / 160 chars</span>
                        </div>
                        <textarea name="meta_description" rows="3" class="seo-input-desc w-full px-3.5 py-2 text-xs rounded-lg border border-stone-200">{{ $seo->meta_description }}</textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-stone-600 mb-1">Meta Keywords</label>
                        <input type="text" name="meta_keywords" value="{{ $seo->meta_keywords }}" class="w-full px-3.5 py-2 text-xs rounded-lg border border-stone-200">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-600 mb-1">Canonical URL (optional)</label>
                            <input type="text" name="canonical_url" value="{{ $seo->canonical_url }}" placeholder="{{ $liveUrl }}" class="w-full px-3 py-2 text-xs rounded-lg border border-stone-200">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-600 mb-1">OG Image URL (optional)</label>
                            <input type="text" name="og_image" value="{{ $seo->og_image }}" placeholder="https://..." class="w-full px-3 py-2 text-xs rounded-lg border border-stone-200">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-600 mb-1">Robots Directive</label>
                            <select name="robots_directive" class="w-full px-3 py-2 text-xs rounded-lg border border-stone-200 bg-white">
                                <option value="index, follow" {{ $seo->robots_directive === 'index, follow' ? 'selected' : '' }}>index, follow</option>
                                <option value="noindex, nofollow" {{ $seo->robots_directive === 'noindex, nofollow' ? 'selected' : '' }}>noindex, nofollow</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-600 mb-1">Sitemap Priority</label>
                            <select name="sitemap_priority" class="w-full px-3 py-2 text-xs rounded-lg border border-stone-200 bg-white">
                                @foreach(['1.0', '0.9', '0.8', '0.7', '0.5'] as $prio)
                                <option value="{{ $prio }}" {{ $seo->sitemap_priority == $prio ? 'selected' : '' }}>{{ $prio }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-stone-600 mb-1">Change Frequency</label>
                            <select name="sitemap_changefreq" class="w-full px-3 py-2 text-xs rounded-lg border border-stone-200 bg-white">
                                @foreach(['daily', 'weekly', 'monthly'] as $freq)
                                <option value="{{ $freq }}" {{ $seo->sitemap_changefreq === $freq ? 'selected' : '' }}>{{ $freq }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-stone-100">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-stone-700 cursor-pointer">
                            <input type="checkbox" name="include_in_sitemap" value="1" {{ $seo->include_in_sitemap ? 'checked' : '' }} class="rounded border-stone-300">
                            Include this page in dynamic sitemap.xml
                        </label>
                        <button type="submit" class="px-5 py-2 bg-forest-900 hover:bg-brand-500 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                            Save SEO Settings
                        </button>
                    </div>
                </form>
            </div>
            @endforeach

            <!-- Robots.txt Editor Panel -->
            <div id="seo-panel-robots" class="seo-editor-panel bg-white rounded-xl border border-[#E8E4DA] card-elevated overflow-hidden {{ $activeSlug === 'robots' ? '' : 'hidden' }}">
                <div class="px-5 py-3.5 border-b border-[#E8E4DA] bg-[#FAF8F3] flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-forest-900">robots.txt Editor</h2>
                        <p class="text-[11px] text-stone-400">Crawler allow/disallow rules served at /robots.txt</p>
                    </div>
                    <a href="{{ url('/robots.txt') }}" target="_blank" class="text-xs font-semibold text-brand-600 hover:underline">View Live &nearr;</a>
                </div>
                <form action="{{ route('admin.seo.robots') }}?page=robots" method="POST" class="p-5 space-y-4">
                    @csrf
                    <textarea name="robots_txt" rows="11" class="w-full px-3.5 py-2.5 text-xs font-mono leading-relaxed rounded-lg border border-stone-200">{{ $robots?->robots_txt }}</textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2 bg-forest-900 hover:bg-brand-500 text-white text-xs font-semibold rounded-lg transition cursor-pointer">Save robots.txt</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navItems = document.querySelectorAll('.seo-nav-item');
    const panels = document.querySelectorAll('.seo-editor-panel');

    navItems.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.seoTarget;
            const slug = btn.dataset.seoSlug;

            navItems.forEach(b => {
                b.classList.remove('bg-forest-900', 'text-white');
                b.classList.add('hover:bg-[#FAF8F3]', 'text-forest-900');
                b.querySelectorAll('.text-stone-300').forEach(el => {
                    el.classList.remove('text-stone-300');
                    el.classList.add('text-stone-400');
                });
                b.querySelectorAll('.bg-white\\/15').forEach(el => {
                    el.classList.remove('bg-white/15', 'text-brand-400');
                    el.classList.add('bg-stone-100', 'text-stone-600');
                });
            });

            btn.classList.add('bg-forest-900', 'text-white');
            btn.classList.remove('hover:bg-[#FAF8F3]', 'text-forest-900');
            btn.querySelectorAll('.text-stone-400').forEach(el => {
                el.classList.remove('text-stone-400');
                el.classList.add('text-stone-300');
            });
            btn.querySelectorAll('.bg-stone-100').forEach(el => {
                el.classList.remove('bg-stone-100', 'text-stone-600');
                el.classList.add('bg-white/15', 'text-brand-400');
            });

            panels.forEach(p => p.classList.toggle('hidden', p.id !== targetId));
            const url = new URL(window.location.href);
            url.searchParams.set('page', slug);
            window.history.replaceState({}, '', url);
        });
    });

    // Live Google SERP Preview & Character Counts
    panels.forEach(panel => {
        const titleIn = panel.querySelector('.seo-input-title');
        const descIn = panel.querySelector('.seo-input-desc');
        const prevTitle = panel.querySelector('.seo-prev-title');
        const prevDesc = panel.querySelector('.seo-prev-desc');
        const titleCnt = panel.querySelector('.seo-title-cnt');
        const descCnt = panel.querySelector('.seo-desc-cnt');

        titleIn?.addEventListener('input', () => {
            if (prevTitle) prevTitle.textContent = titleIn.value || 'Meta Title Preview';
            if (titleCnt) titleCnt.textContent = titleIn.value.length + ' / 60 chars';
        });
        descIn?.addEventListener('input', () => {
            if (prevDesc) prevDesc.textContent = descIn.value || 'Meta description preview...';
            if (descCnt) descCnt.textContent = descIn.value.length + ' / 160 chars';
        });
    });
});
</script>
@endsection
