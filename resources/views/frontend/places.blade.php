@extends('layouts.frontend')

@section('content')
@php
    $visitPlaces = [
        [
            'num' => '01',
            'title' => 'The Tsuglagkhang',
            'distance' => '400 m',
            'tag' => 'Spiritual Heritage',
            'img' => asset('images/places/tsuglagkhang-hd.jpg'),
            'desc' => 'The Tsuglagkhang Complex in McLeod Ganj is a sacred complex enclosing the residence of the Dalai Lama, overlooked by the Dhauladhar ranges. It houses a monastery, Tibetan museum, library, prayer wheels, and tranquil pine-shaded walkways.',
        ],
        [
            'num' => '02',
            'title' => 'Dal Lake',
            'distance' => '3 km',
            'tag' => 'Scenic Lake',
            'img' => asset('images/places/dal-lake-hd.jpg'),
            'desc' => 'Renowned for its scenic beauty and cool ambience, Dal Lake is surrounded by deep green Deodar forests and serves as a popular base camp for trekkers in Dharamshala and McLeod Ganj, hosting an annual September fair.',
        ],
        [
            'num' => '03',
            'title' => 'Bhagsunag Fall',
            'distance' => '3 km',
            'tag' => 'Waterfall & Temple',
            'img' => asset('images/places/bhagsunag-fall-hd.jpg'),
            'desc' => 'Known for its ancient Shiva temple, fresh water spring, cascading waterfall, and slate quarries. Approached easily by road, Bhagsunag Fall is one of McLeod Ganj\'s signature attractions and a gateway to Triund trails.',
        ],
        [
            'num' => '04',
            'title' => 'Dharamkot',
            'distance' => '3 km',
            'tag' => 'Hilltop Panorama',
            'img' => asset('images/places/dharamkot-hd.jpg'),
            'desc' => 'Situated on the crest of a hill, Dharamkot affords sweeping panoramic views of the Kangra Valley and Dhauladhar ranges. Reached via a pleasant walk from Bhagsu, lined with cozy hillside cafes.',
        ],
        [
            'num' => '05',
            'title' => "St. John's Church",
            'distance' => '2.5 km',
            'tag' => 'Colonial Architecture',
            'img' => asset('images/places/st-johns-church-hd.jpg'),
            'desc' => 'Set amidst towering Deodar trees in the wilderness of Dharamshala, this 1852 neo-Gothic stone church encloses the memorial of Lord Elgin, featuring exquisite Belgian stained-glass windows and heritage plaques.',
        ],
        [
            'num' => '06',
            'title' => 'Kangra Art Museum',
            'distance' => '4 km',
            'tag' => 'Arts & History',
            'img' => asset('images/places/kangra-museum-hd.jpg'),
            'desc' => 'A treasure trove of Kangra Valley\'s cultural past dating back to the 5th century — showcasing Pahari miniature paintings, Tibetan & Buddhist artifacts, sculptures, tribal jewelry, and embroidered costumes.',
        ],
        [
            'num' => '07',
            'title' => 'Triund Trek',
            'distance' => '11 km',
            'tag' => 'Alpine Trek',
            'img' => asset('images/places/triund-hd.jpg'),
            'desc' => 'Perched at an altitude of 2,827 meters, Triund offers breathtaking close-up views of the snow-capped Dhauladhar peaks above and the Kangra Valley below, with the snowline starting just 5 km ahead.',
        ],
        [
            'num' => '08',
            'title' => 'HPCA Stadium',
            'distance' => '9 km',
            'tag' => 'International Cricket',
            'img' => asset('images/places/hpca-stadium-hd.jpg'),
            'desc' => 'One of the highest and most picturesque international cricket stadiums in the world, framed by snow-dusted Himalayan peaks and crisp mountain breezes ideal for pace bowling.',
        ],
    ];
@endphp

<!-- HERO BREADCRUMB BANNER -->
<section class="vp-pl-hero">
    <div class="vp-pl-hero-bg" style="background-image: url('{{ asset('images/places/places-sunset-hd.jpg') }}');"></div>
    <div class="vp-pl-hero-scrim"></div>
    <div class="vp-pl-inner vp-pl-hero-content">
        <div class="vp-pl-eyebrow vp-pl-anim">AROUND VILLA PARADISO &bull; MCLEOD GANJ</div>
        <h1 class="vp-pl-title vp-pl-anim" style="animation-delay: 80ms;">Places to Visit</h1>
        <p class="vp-pl-hero-sub vp-pl-anim" style="animation-delay: 140ms;">
            Discover sacred monasteries, pine-shaded lakes, cascading waterfalls, and Himalayan trails minutes from our doorstep.
        </p>
        <nav class="vp-pl-breadcrumb vp-pl-anim" style="animation-delay: 200ms;" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span class="vp-pl-sep" aria-hidden="true">/</span>
            <span class="vp-pl-current">Places to Visit</span>
        </nav>
    </div>
</section>

<!-- HOMEPAGE-STYLE INTERACTIVE SPLIT SHOWCASE -->
<section class="vp-pl-showcase" id="vpPlacesShowcase">
    <div class="vp-pl-inner">
        <div class="vp-pl-split">
            <!-- Left: Interactive Landmark Selector -->
            <div class="vp-places-list" role="tablist" aria-label="Places to Visit around Villa Paradiso">
                @foreach($visitPlaces as $pIdx => $place)
                    <button
                        type="button"
                        class="vp-place-row {{ $pIdx === 0 ? 'is-active' : '' }}"
                        data-place-idx="{{ $pIdx }}"
                        data-title="{{ $place['title'] }}"
                        data-distance="{{ $place['distance'] }}"
                        data-tag="{{ $place['tag'] }}"
                        data-img="{{ $place['img'] }}"
                        data-desc="{{ $place['desc'] }}"
                        role="tab"
                        aria-selected="{{ $pIdx === 0 ? 'true' : 'false' }}"
                    >
                        <span class="vp-place-num">{{ $place['num'] }}</span>
                        <img src="{{ $place['img'] }}" alt="{{ $place['title'] }}" class="vp-place-thumb" loading="lazy">
                        <span class="vp-place-meta">
                            <span class="vp-place-name">{{ $place['title'] }}</span>
                            <span class="vp-place-cat">{{ $place['tag'] }}</span>
                        </span>
                        <span class="vp-place-dist">{{ $place['distance'] }}</span>
                        <i class="fa-solid fa-arrow-right vp-place-arrow"></i>
                    </button>
                @endforeach
            </div>

            <!-- Right: Light Luxury Gallery Frame -->
            <div class="vp-place-stage">
                <div class="vp-stage-media">
                    <img src="{{ $visitPlaces[0]['img'] }}" alt="{{ $visitPlaces[0]['title'] }}" class="vp-stage-img" id="vpStageImg">
                    <div class="vp-stage-top">
                        <span class="vp-stage-badge" id="vpStageBadge">
                            <i class="fa-solid fa-location-dot me-1"></i> {{ $visitPlaces[0]['distance'] }} &bull; {{ $visitPlaces[0]['tag'] }}
                        </span>
                        <span class="vp-stage-counter" id="vpStageCounter">01 / 08</span>
                    </div>
                </div>
                <div class="vp-stage-body">
                    <div class="vp-stage-body-head">
                        <h2 class="vp-stage-title" id="vpStageTitle">{{ $visitPlaces[0]['title'] }}</h2>
                        <span class="vp-stage-kicker">McLeod Ganj &bull; Dharamshala</span>
                    </div>
                    <p class="vp-stage-desc" id="vpStageDesc">{{ $visitPlaces[0]['desc'] }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ALL 8 LANDMARKS SECTION (ALPINE PINE SLATE BG) -->
<section class="vp-pl-all-sec">
    <div class="vp-pl-inner">
        <div class="vp-pl-grid-head vp-pl-reveal">
            <div>
                <span class="vp-pl-kicker-gold">COMPLETE GUIDE</span>
                <h2 class="vp-pl-grid-title">All Nearby Attractions</h2>
            </div>
            <span class="vp-pl-grid-note">8 Curated Landmarks &bull; 400 m to 11 km</span>
        </div>

        <div class="vp-pl-cards-grid">
            @foreach($visitPlaces as $idx => $place)
            <article class="vp-pl-card vp-pl-reveal" data-delay="{{ ($idx % 4) * 70 }}" data-jump-idx="{{ $idx }}">
                <div class="vp-pl-card-media">
                    <img src="{{ $place['img'] }}" alt="{{ $place['title'] }}" loading="lazy">
                    <div class="vp-pl-card-scrim"></div>
                    <span class="vp-pl-card-dist">{{ $place['distance'] }}</span>
                </div>
                <div class="vp-pl-card-body">
                    <span class="vp-pl-card-tag">{{ $place['num'] }} &bull; {{ $place['tag'] }}</span>
                    <h3>{{ $place['title'] }}</h3>
                    <p>{{ $place['desc'] }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<!-- TRAVEL ESSENTIALS & CONCIERGE -->
<section class="vp-pl-bottom-sec">
    <div class="vp-pl-inner">

        <!-- CONCIERGE CTA BAR -->
        <div class="vp-pl-cta-bar vp-pl-reveal">
            <div>
                <span class="vp-pl-cta-eyebrow">TRAVEL &amp; SIGHTSEEING DESK</span>
                <h3>Plan Guided Tours &amp; Local Transfers</h3>
                <p>Our front desk arranges private cabs, Triund trek transfers, and custom Dharamshala sightseeing.</p>
            </div>
            <div class="vp-pl-cta-actions">
                <a href="tel:+919910744466" class="vp-pl-btn-outline">Call +91 99107 44466</a>
                <a href="{{ route('rooms') }}" class="vp-pl-btn-gold">
                    <span>Book Your Stay</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    html, body {
        overflow-x: clip !important;
        max-width: 100% !important;
    }
    .vp-pl-inner {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 28px;
    }

    @keyframes vpPlFadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .vp-pl-anim {
        opacity: 0;
        animation: vpPlFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    /* HERO BREADCRUMB */
    .vp-pl-hero {
        position: relative;
        background: #141618;
        color: #FFFFFF;
        padding: 56px 0 48px;
        border-bottom: 1px solid rgba(226, 189, 107, 0.45);
        overflow: hidden;
    }
    .vp-pl-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center 42%;
        opacity: 0.42;
    }
    .vp-pl-hero-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(20, 22, 24, 0.56) 0%, rgba(20, 22, 24, 0.88) 100%);
    }
    .vp-pl-hero-content {
        position: relative;
        z-index: 2;
    }
    .vp-pl-eyebrow {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.2em;
        color: #E2BD6B;
        margin-bottom: 10px;
    }
    .vp-pl-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(32px, 3.6vw, 48px) !important;
        line-height: 1.08 !important;
        letter-spacing: -0.028em !important;
        color: #FFFFFF !important;
        margin: 0 0 10px !important;
    }
    .vp-pl-hero-sub {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        color: rgba(255, 255, 255, 0.86);
        margin: 0 0 16px;
        max-width: 620px;
    }
    .vp-pl-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.72);
    }
    .vp-pl-breadcrumb a {
        color: rgba(255, 255, 255, 0.86) !important;
        font-weight: 500;
        text-decoration: none !important;
    }
    .vp-pl-breadcrumb a:hover {
        color: #E2BD6B !important;
    }
    .vp-pl-sep {
        color: rgba(226, 189, 107, 0.65);
    }
    .vp-pl-current {
        color: #E2BD6B;
        font-weight: 600;
    }

    /* SHOWCASE SECTION */
    .vp-pl-showcase {
        background: #FFFFFF;
        padding: 48px 0 56px;
    }
    .vp-pl-split {
        display: grid;
        grid-template-columns: 0.94fr 1.06fr;
        gap: 28px;
        align-items: stretch;
    }
    .vp-places-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .vp-place-row {
        display: grid;
        grid-template-columns: 28px 54px 1fr auto 18px;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        background: #FAF6EE;
        border: 1px solid #E2D8C7;
        border-radius: 12px;
        text-align: left;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(20, 22, 24, 0.03);
        transition: all .22s ease;
    }
    .vp-place-row:hover {
        border-color: #C59B45;
        transform: translateX(3px);
    }
    .vp-place-row.is-active {
        background: #141618;
        border-color: #141618;
        box-shadow: 0 12px 26px rgba(20, 22, 24, 0.14);
    }
    .vp-place-num {
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: #9C6D07;
    }
    .vp-place-row.is-active .vp-place-num {
        color: #E2BD6B;
    }
    .vp-place-thumb {
        width: 54px;
        height: 40px;
        border-radius: 8px;
        object-fit: cover;
        display: block;
    }
    .vp-place-meta {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .vp-place-name {
        font-family: 'Geist', sans-serif;
        font-size: 14.5px;
        font-weight: 600;
        color: #141618;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .vp-place-row.is-active .vp-place-name {
        color: #FFFFFF;
    }
    .vp-place-cat {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        color: #6B635B;
    }
    .vp-place-row.is-active .vp-place-cat {
        color: rgba(255, 255, 255, 0.72);
    }
    .vp-place-dist {
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        color: #9C6D07;
        background: #FAF5EA;
        padding: 3px 9px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .vp-place-row.is-active .vp-place-dist {
        background: rgba(226, 189, 107, 0.16);
        color: #E2BD6B;
    }
    .vp-place-arrow {
        font-size: 11px;
        color: #9C6D07;
        opacity: 0;
        transition: opacity .2s ease;
    }
    .vp-place-row.is-active .vp-place-arrow {
        opacity: 1;
        color: #E2BD6B;
    }

    /* RIGHT STAGE */
    .vp-place-stage {
        background: #FAF6EE;
        border: 1px solid #DDD1BE;
        border-top: 3px solid #C59B45;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 18px 44px rgba(20, 22, 24, 0.08);
    }
    .vp-stage-media {
        position: relative;
        height: 365px;
        background: #141618;
        overflow: hidden;
    }
    .vp-stage-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: opacity .28s ease, transform .6s ease;
    }
    .vp-stage-top {
        position: absolute;
        top: 16px;
        left: 16px;
        right: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .vp-stage-badge {
        background: rgba(20, 22, 24, 0.85);
        backdrop-filter: blur(8px);
        color: #FFFFFF;
        border: 1px solid rgba(226, 189, 107, 0.45);
        border-radius: 999px;
        padding: 6px 14px;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
    }
    .vp-stage-badge i {
        color: #E2BD6B;
    }
    .vp-stage-counter {
        background: rgba(255, 255, 255, 0.94);
        color: #141618;
        border-radius: 999px;
        padding: 5px 12px;
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        font-weight: 600;
    }
    .vp-stage-body {
        padding: 26px 30px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .vp-stage-body-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
    }
    .vp-stage-title {
        font-family: 'Geist', sans-serif !important;
        font-size: 26px !important;
        font-weight: 600 !important;
        color: #141618 !important;
        margin: 0 !important;
    }
    .vp-stage-kicker {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: #9C6D07;
    }
    .vp-stage-desc {
        font-family: 'Inter', sans-serif;
        font-size: 14.5px;
        line-height: 1.72;
        color: #1E2022;
        margin: 0;
    }

    /* ALL 8 LANDMARKS SECTION (WARM VELVET MAUVE BG) */
    .vp-pl-all-sec {
        background:
            radial-gradient(ellipse 85% 55% at 50% 0%, rgba(226, 189, 107, 0.14), transparent 70%),
            linear-gradient(160deg, #47363E 0%, #34282E 100%);
        padding: 64px 0 70px;
        border-top: 2px solid #C59B45;
        border-bottom: 1px solid rgba(226, 189, 107, 0.45);
    }
    .vp-pl-grid-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 26px;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    }
    .vp-pl-kicker-gold {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.18em;
        color: #E2BD6B;
        margin-bottom: 5px;
    }
    .vp-pl-kicker {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.18em;
        color: #9C6D07;
        margin-bottom: 4px;
    }
    .vp-pl-grid-title {
        font-family: 'Geist', sans-serif !important;
        font-size: clamp(24px, 2.3vw, 30px) !important;
        font-weight: 500 !important;
        color: #FFFFFF !important;
        margin: 0 !important;
    }
    .vp-pl-grid-note {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.78);
    }
    .vp-pl-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }
    .vp-pl-card {
        background: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.92);
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        box-shadow: 0 22px 48px rgba(18, 12, 15, 0.34);
        transition: border-color .22s ease, transform .22s ease, box-shadow .22s ease;
    }
    .vp-pl-bottom-sec {
        background: #FAF8F4;
        padding: 56px 0 76px;
    }
    .vp-pl-card:hover {
        border-color: #C59B45;
        transform: translateY(-4px);
        box-shadow: 0 18px 40px rgba(20, 22, 24, 0.09);
    }
    .vp-pl-card-media {
        position: relative;
        height: 195px;
        overflow: hidden;
        background: #141618;
    }
    .vp-pl-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .7s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-pl-card:hover .vp-pl-card-media img {
        transform: scale(1.05);
    }
    .vp-pl-card-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(20, 22, 24, 0) 55%, rgba(20, 22, 24, 0.52) 100%);
        pointer-events: none;
    }
    .vp-pl-card-dist {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(20, 22, 24, 0.88);
        border: 1px solid rgba(226, 189, 107, 0.4);
        color: #E2BD6B;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
    }
    .vp-pl-card-body {
        padding: 18px 20px 20px;
    }
    .vp-pl-card-tag {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #9C6D07;
        margin-bottom: 6px;
    }
    .vp-pl-card-body h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 18px !important;
        font-weight: 600 !important;
        color: #141618 !important;
        margin: 0 0 8px !important;
    }
    .vp-pl-card-body p {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        line-height: 1.62;
        color: #2A2724;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* CONCIERGE CTA BAR */
    .vp-pl-cta-bar {
        background: #141618;
        color: #FFFFFF;
        border: 1px solid #26292E;
        border-radius: 14px;
        padding: 30px 36px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }
    .vp-pl-cta-eyebrow {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 0.18em;
        color: #E2BD6B;
        margin-bottom: 6px;
    }
    .vp-pl-cta-bar h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 22px !important;
        font-weight: 500 !important;
        color: #FFFFFF !important;
        margin: 0 0 6px !important;
    }
    .vp-pl-cta-bar p {
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        color: rgba(255, 255, 255, 0.78);
        margin: 0;
    }
    .vp-pl-cta-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .vp-pl-btn-outline,
    .vp-pl-btn-gold {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all .2s ease;
        white-space: nowrap;
    }
    .vp-pl-btn-outline {
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #FFFFFF !important;
    }
    .vp-pl-btn-outline:hover {
        border-color: #E2BD6B;
        color: #E2BD6B !important;
    }
    .vp-pl-btn-gold {
        background: #E2BD6B;
        color: #141618 !important;
    }
    .vp-pl-btn-gold:hover {
        background: #FFFFFF;
        color: #141618 !important;
    }

    /* SCROLL REVEAL */
    .vp-pl-reveal {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity 0.68s cubic-bezier(0.22, 1, 0.36, 1), transform 0.68s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .vp-pl-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 1100px) {
        .vp-pl-cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 991.98px) {
        .vp-pl-split {
            grid-template-columns: 1fr;
        }
        .vp-place-stage {
            order: -1;
        }
        .vp-stage-media {
            height: 260px;
        }
    }
    @media (max-width: 767.98px) {
        .vp-pl-inner {
            padding: 0 16px;
        }
        .vp-pl-hero {
            padding: 38px 0 34px;
        }
        .vp-pl-showcase,
        .vp-pl-all-sec,
        .vp-pl-bottom-sec {
            padding: 34px 0 46px;
        }
        .vp-place-row {
            grid-template-columns: 24px 46px 1fr auto;
            gap: 10px;
            padding: 9px 12px;
        }
        .vp-place-thumb {
            width: 46px;
            height: 36px;
        }
        .vp-place-arrow {
            display: none;
        }
        .vp-stage-media {
            height: 220px;
        }
        .vp-stage-body {
            padding: 20px 18px;
        }
        .vp-pl-cards-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .vp-pl-cta-bar {
            padding: 22px 18px;
        }
        .vp-pl-cta-actions {
            width: 100%;
        }
        .vp-pl-btn-outline,
        .vp-pl-btn-gold {
            flex: 1;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.vp-place-row');
    const stageImg = document.getElementById('vpStageImg');
    const stageBadge = document.getElementById('vpStageBadge');
    const stageCounter = document.getElementById('vpStageCounter');
    const stageTitle = document.getElementById('vpStageTitle');
    const stageDesc = document.getElementById('vpStageDesc');

    rows.forEach((row) => {
        row.addEventListener('click', () => {
            rows.forEach(r => {
                r.classList.remove('is-active');
                r.setAttribute('aria-selected', 'false');
            });
            row.classList.add('is-active');
            row.setAttribute('aria-selected', 'true');

            const idx = parseInt(row.dataset.placeIdx || '0', 10);
            if (stageImg) {
                stageImg.style.opacity = '0.6';
                stageImg.src = row.dataset.img || '';
                stageImg.alt = row.dataset.title || '';
                setTimeout(() => { stageImg.style.opacity = '1'; }, 120);
            }
            if (stageBadge) {
                stageBadge.innerHTML = '<i class="fa-solid fa-location-dot me-1"></i> ' + (row.dataset.distance || '') + ' &bull; ' + (row.dataset.tag || '');
            }
            if (stageCounter) {
                stageCounter.textContent = String(idx + 1).padStart(2, '0') + ' / ' + String(rows.length).padStart(2, '0');
            }
            if (stageTitle) stageTitle.textContent = row.dataset.title || '';
            if (stageDesc) stageDesc.textContent = row.dataset.desc || '';
        });
    });

    document.querySelectorAll('.vp-pl-card[data-jump-idx]').forEach((card) => {
        card.addEventListener('click', () => {
            const targetRow = rows[parseInt(card.dataset.jumpIdx || '0', 10)];
            if (targetRow) {
                targetRow.click();
                document.getElementById('vpPlacesShowcase')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    const els = document.querySelectorAll('.vp-pl-reveal');
    if (!('IntersectionObserver' in window)) {
        els.forEach(el => el.classList.add('is-visible'));
        return;
    }
    const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            const delay = parseInt(entry.target.dataset.delay || '0', 10);
            if (entry.isIntersecting) {
                clearTimeout(entry.target._vpTimer);
                entry.target._vpTimer = setTimeout(() => entry.target.classList.add('is-visible'), delay);
            } else {
                clearTimeout(entry.target._vpTimer);
                entry.target.classList.remove('is-visible');
            }
        });
    }, { threshold: 0.08 });
    els.forEach(el => obs.observe(el));
});
</script>
@endpush
