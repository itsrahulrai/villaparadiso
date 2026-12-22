@extends('layouts.frontend')

@section('content')
<!-- HERO BREADCRUMB BANNER -->
<section class="vp-gal-hero">
    <div class="vp-gal-hero-bg" style="background-image: url('{{ asset('images/places/places-sunset-hd.jpg') }}');"></div>
    <div class="vp-gal-hero-scrim"></div>
    <div class="vp-gal-inner vp-gal-hero-content">
        <div class="vp-gal-eyebrow vp-gal-anim">VISUAL TOUR &bull; MCLEOD GANJ, DHARAMSHALA</div>
        <h1 class="vp-gal-title vp-gal-anim" style="animation-delay: 80ms;">Moments at Villa Paradiso</h1>
        <p class="vp-gal-hero-sub vp-gal-anim" style="animation-delay: 140ms;">
            Explore our mountain-facing suites, Cafe Paradiso dining spaces, and panoramic Dhauladhar views.
        </p>
        <nav class="vp-gal-breadcrumb vp-gal-anim" style="animation-delay: 200ms;" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span class="vp-gal-sep" aria-hidden="true">/</span>
            <span class="vp-gal-current">Gallery</span>
        </nav>
    </div>
</section>

<!-- FINE-ART BENTO GALLERY -->
<section class="vp-gal-section" id="vpGallerySection">
    <div class="vp-gal-inner">
        <div class="vp-gal-toolbar">
            <div class="vp-gal-tabs" role="tablist" aria-label="Filter Gallery">
                <button type="button" class="vp-gal-tab is-active" data-gal-filter="all">All Photos</button>
                <button type="button" class="vp-gal-tab" data-gal-filter="property">Property &amp; Suites</button>
                <button type="button" class="vp-gal-tab" data-gal-filter="cafe">Cafe Paradiso</button>
                <button type="button" class="vp-gal-tab" data-gal-filter="mountain">Mountains</button>
            </div>
            <div class="vp-gal-count" id="vpGalCount">
                Showing <strong>{{ $gallery->count() }}</strong> {{ $gallery->count() === 1 ? 'photo' : 'photos' }}
            </div>
        </div>

        <div class="vp-gal-bento" id="vpGalleryBento">
            @forelse($gallery as $gIdx => $item)
                @php
                    $gImgUrl = asset('hotel-img/' . $item->imageName);
                    $gCaption = trim(strip_tags((string) ($item->altText ?: 'Villa Paradiso')));
                    $lowerCap = strtolower($gCaption);
                    $catSlug = str_contains($lowerCap, 'cafe') ? 'cafe' : (str_contains($lowerCap, 'mountain') || str_contains($lowerCap, 'view') || str_contains($lowerCap, 'valley') ? 'mountain' : 'property');
                    $mod = $gIdx % 6;
                    $spanClass = $mod === 0 ? 'vp-bento-hero' : ($mod >= 3 ? 'vp-bento-wide' : 'vp-bento-tile');
                @endphp
                <button
                    type="button"
                    class="vp-bento-card {{ $spanClass }}"
                    data-gal-idx="{{ $gIdx }}"
                    data-gal-cat="{{ $catSlug }}"
                    data-gal-src="{{ $gImgUrl }}"
                    data-gal-caption="{{ $gCaption }}"
                    aria-label="View {{ $gCaption }}"
                >
                    <div class="vp-bento-frame">
                        <img src="{{ $gImgUrl }}" alt="{{ $gCaption }}" class="vp-bento-img" loading="lazy" decoding="async">
                        <div class="vp-bento-scrim"></div>
                        <span class="vp-bento-expand"><i class="fa-solid fa-expand"></i></span>
                        <div class="vp-bento-caption">
                            <span class="vp-bento-num">{{ str_pad((string) ($gIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <strong>{{ $gCaption }}</strong>
                        </div>
                    </div>
                </button>
            @empty
                <div class="vp-gal-empty">
                    <p>No gallery images found.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- GALLERY LIGHTBOX MODAL -->
<div class="vp-gal-lightbox" id="vpGalleryLightbox" aria-hidden="true">
    <button type="button" class="vp-lb-close" id="vpLbClose" aria-label="Close Lightbox"><i class="fa-solid fa-xmark"></i></button>
    <button type="button" class="vp-lb-nav vp-lb-prev" id="vpLbPrev" aria-label="Previous Photo"><i class="fa-solid fa-arrow-left"></i></button>
    <div class="vp-lb-stage">
        <img src="" alt="" id="vpLbImg">
        <div class="vp-lb-bar">
            <strong id="vpLbCaption"></strong>
            <span id="vpLbCounter"></span>
        </div>
    </div>
    <button type="button" class="vp-lb-nav vp-lb-next" id="vpLbNext" aria-label="Next Photo"><i class="fa-solid fa-arrow-right"></i></button>
</div>
@endsection

@push('styles')
<style>
    html, body {
        overflow-x: clip !important;
        max-width: 100% !important;
    }
    .vp-gal-inner {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 28px;
    }

    @keyframes vpGalFadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .vp-gal-anim {
        opacity: 0;
        animation: vpGalFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    /* HERO BREADCRUMB */
    .vp-gal-hero {
        position: relative;
        background: #141618;
        color: #FFFFFF;
        padding: 56px 0 48px;
        border-bottom: 1px solid rgba(226, 189, 107, 0.45);
        overflow: hidden;
    }
    .vp-gal-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center 42%;
        opacity: 0.40;
    }
    .vp-gal-hero-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(20, 22, 24, 0.56) 0%, rgba(20, 22, 24, 0.88) 100%);
    }
    .vp-gal-hero-content {
        position: relative;
        z-index: 2;
    }
    .vp-gal-eyebrow {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.2em;
        color: #E2BD6B;
        margin-bottom: 10px;
    }
    .vp-gal-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(32px, 3.6vw, 48px) !important;
        line-height: 1.08 !important;
        letter-spacing: -0.028em !important;
        color: #FFFFFF !important;
        margin: 0 0 10px !important;
    }
    .vp-gal-hero-sub {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        color: rgba(255, 255, 255, 0.86);
        margin: 0 0 16px;
        max-width: 600px;
    }
    .vp-gal-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.72);
    }
    .vp-gal-breadcrumb a {
        color: rgba(255, 255, 255, 0.86) !important;
        font-weight: 500;
        text-decoration: none !important;
    }
    .vp-gal-breadcrumb a:hover {
        color: #E2BD6B !important;
    }
    .vp-gal-sep {
        color: rgba(226, 189, 107, 0.65);
    }
    .vp-gal-current {
        color: #E2BD6B;
        font-weight: 600;
    }

    /* GALLERY SECTION */
    .vp-gal-section {
        background: #FAF8F4;
        padding: 46px 0 84px;
    }
    .vp-gal-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 28px;
    }
    .vp-gal-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 8px;
        background: #FFFFFF;
        padding: 6px;
        border-radius: 999px;
        border: 1px solid #E5DDD0;
    }
    .vp-gal-tab {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: 999px;
        border: none;
        background: transparent;
        color: #4A443F;
        cursor: pointer;
        transition: all .2s ease;
    }
    .vp-gal-tab:hover {
        color: #141618;
    }
    .vp-gal-tab.is-active {
        background: #141618;
        color: #E2BD6B;
    }
    .vp-gal-count {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: #5C554E;
    }

    /* BENTO GRID */
    .vp-gal-bento {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 18px;
    }
    .vp-bento-card {
        border: none;
        padding: 0;
        background: transparent;
        text-align: left;
        cursor: pointer;
        opacity: 0;
        filter: blur(4px);
        transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1), filter 0.65s ease;
    }
    .vp-bento-hero {
        grid-column: span 7;
        height: 410px;
    }
    .vp-bento-tile {
        grid-column: span 5;
        height: 196px;
    }
    @media (min-width: 992px) {
        .vp-bento-hero {
            grid-row: span 2;
            height: 410px;
        }
    }
    .vp-bento-wide {
        grid-column: span 4;
        height: 250px;
    }

    .vp-bento-card.is-hidden-cat {
        display: none;
    }
    .vp-gal-section.is-visible .vp-bento-card {
        opacity: 1;
        filter: blur(0);
    }
    .vp-bento-card:nth-child(odd) {
        transform: translateY(24px) rotate(-1.5deg) scale(0.95);
    }
    .vp-bento-card:nth-child(even) {
        transform: translateY(24px) rotate(1.5deg) scale(0.95);
    }
    .vp-gal-section.is-visible.is-straightened .vp-bento-card {
        transform: rotate(0deg) translateY(0) scale(1);
    }

    .vp-bento-frame {
        position: relative;
        width: 100%;
        height: 100%;
        border-radius: 14px;
        overflow: hidden;
        background: #EAE4DA;
        border: 1px solid #DFD7CA;
        box-shadow: 0 12px 30px rgba(20, 22, 24, 0.06);
        transition: border-color .25s ease, box-shadow .25s ease;
    }
    .vp-bento-card:hover .vp-bento-frame {
        border-color: #C59B45;
        box-shadow: 0 22px 46px rgba(20, 22, 24, 0.14);
    }
    .vp-bento-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-bento-card:hover .vp-bento-img {
        transform: scale(1.05);
    }
    .vp-bento-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(20, 22, 24, 0.05) 45%, rgba(20, 22, 24, 0.82) 100%);
        pointer-events: none;
    }
    .vp-bento-expand {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(20, 22, 24, 0.72);
        backdrop-filter: blur(6px);
        color: #E2BD6B;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        opacity: 0;
        transform: scale(0.88);
        transition: opacity .2s ease, transform .2s ease;
    }
    .vp-bento-card:hover .vp-bento-expand {
        opacity: 1;
        transform: scale(1);
    }
    .vp-bento-caption {
        position: absolute;
        left: 16px;
        right: 16px;
        bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #FFFFFF;
    }
    .vp-bento-num {
        font-family: 'Geist', sans-serif;
        font-size: 11px;
        font-weight: 600;
        color: #E2BD6B;
        background: rgba(20, 22, 24, 0.78);
        border: 1px solid rgba(226, 189, 107, 0.45);
        padding: 2px 7px;
        border-radius: 6px;
    }
    .vp-bento-caption strong {
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        color: #FFFFFF;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
    }

    .vp-gal-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 48px 20px;
        background: #FFFFFF;
        border: 1px solid #E2DBD0;
        border-radius: 14px;
        color: #5C554E;
    }

    /* LIGHTBOX */
    .vp-gal-lightbox {
        position: fixed;
        inset: 0;
        background: rgba(14, 16, 18, 0.94);
        backdrop-filter: blur(8px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }
    .vp-gal-lightbox.is-open {
        display: flex;
    }
    .vp-lb-stage {
        max-width: 960px;
        width: 100%;
        text-align: center;
    }
    .vp-lb-stage img {
        max-width: 100%;
        max-height: 78vh;
        border-radius: 12px;
        border: 1px solid rgba(226, 189, 107, 0.35);
        object-fit: contain;
    }
    .vp-lb-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #FFFFFF;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        margin-top: 12px;
        padding: 0 4px;
    }
    .vp-lb-bar span {
        color: #E2BD6B;
        font-weight: 600;
    }
    .vp-lb-close,
    .vp-lb-nav {
        position: fixed;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(20, 22, 24, 0.8);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .2s ease;
    }
    .vp-lb-close:hover,
    .vp-lb-nav:hover {
        background: #E2BD6B;
        color: #141618;
        border-color: #E2BD6B;
    }
    .vp-lb-close {
        top: 20px;
        right: 20px;
    }
    .vp-lb-prev {
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
    }
    .vp-lb-next {
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
    }

    @media (max-width: 991.98px) {
        .vp-bento-hero {
            grid-column: span 12;
            height: 320px;
        }
        .vp-bento-tile,
        .vp-bento-wide {
            grid-column: span 6;
            height: 220px;
        }
    }
    @media (max-width: 767.98px) {
        .vp-gal-inner {
            padding: 0 16px;
        }
        .vp-gal-hero {
            padding: 38px 0 34px;
        }
        .vp-gal-section {
            padding: 28px 0 54px;
        }
        .vp-gal-tabs {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px;
            border-radius: 12px;
            padding: 6px;
        }
        .vp-gal-tab {
            width: 100%;
            text-align: center;
            padding: 9px 10px;
            font-size: 12px;
            border-radius: 8px;
        }
        .vp-gal-bento {
            gap: 12px;
        }
        .vp-bento-hero,
        .vp-bento-tile,
        .vp-bento-wide {
            grid-column: span 12;
            height: 230px;
        }
        .vp-bento-expand {
            opacity: 1;
            transform: scale(1);
        }
        .vp-lb-prev {
            left: 10px;
        }
        .vp-lb-next {
            right: 10px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const galSection = document.getElementById('vpGallerySection');
    if (galSection) {
        if (!('IntersectionObserver' in window)) {
            galSection.classList.add('is-visible', 'is-straightened');
        } else {
            let timer = null;
            const obs = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        clearTimeout(timer);
                        galSection.classList.add('is-visible');
                        timer = setTimeout(() => galSection.classList.add('is-straightened'), 220);
                    }
                });
            }, { threshold: 0.05 });
            obs.observe(galSection);
        }
    }

    const tabs = document.querySelectorAll('.vp-gal-tab');
    const cards = Array.from(document.querySelectorAll('.vp-bento-card'));
    const countEl = document.getElementById('vpGalCount');

    function visibleCards() {
        return cards.filter(c => !c.classList.contains('is-hidden-cat'));
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('is-active'));
            tab.classList.add('is-active');
            const filter = tab.dataset.galFilter;
            cards.forEach(c => {
                const match = filter === 'all' || c.dataset.galCat === filter;
                c.classList.toggle('is-hidden-cat', !match);
            });
            const vis = visibleCards().length;
            if (countEl) {
                countEl.innerHTML = 'Showing <strong>' + vis + '</strong> ' + (vis === 1 ? 'photo' : 'photos');
            }
        });
    });

    // Lightbox
    const lb = document.getElementById('vpGalleryLightbox');
    const lbImg = document.getElementById('vpLbImg');
    const lbCap = document.getElementById('vpLbCaption');
    const lbCnt = document.getElementById('vpLbCounter');
    let activeList = [];
    let curIdx = 0;

    function showSlide(i) {
        if (!activeList.length) return;
        curIdx = (i + activeList.length) % activeList.length;
        const card = activeList[curIdx];
        lbImg.src = card.dataset.galSrc;
        lbImg.alt = card.dataset.galCaption;
        lbCap.textContent = card.dataset.galCaption;
        lbCnt.textContent = (curIdx + 1) + ' / ' + activeList.length;
    }

    cards.forEach(card => {
        card.addEventListener('click', () => {
            activeList = visibleCards();
            const pos = activeList.indexOf(card);
            showSlide(pos >= 0 ? pos : 0);
            lb.classList.add('is-open');
            lb.setAttribute('aria-hidden', 'false');
        });
    });

    function closeLb() {
        lb.classList.remove('is-open');
        lb.setAttribute('aria-hidden', 'true');
    }

    document.getElementById('vpLbClose')?.addEventListener('click', closeLb);
    document.getElementById('vpLbPrev')?.addEventListener('click', () => showSlide(curIdx - 1));
    document.getElementById('vpLbNext')?.addEventListener('click', () => showSlide(curIdx + 1));
    lb?.addEventListener('click', (e) => { if (e.target === lb) closeLb(); });
    document.addEventListener('keydown', (e) => {
        if (!lb?.classList.contains('is-open')) return;
        if (e.key === 'Escape') closeLb();
        if (e.key === 'ArrowLeft') showSlide(curIdx - 1);
        if (e.key === 'ArrowRight') showSlide(curIdx + 1);
    });
});
</script>
@endpush
