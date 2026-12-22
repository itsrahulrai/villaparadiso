@extends('layouts.frontend')

@section('content')
<!-- HERO BREADCRUMB BANNER -->
<section class="vp-cafe-hero">
    <div class="vp-cafe-hero-bg" style="background-image: url('{{ asset('hotel-img/img/img1.jpeg') }}');"></div>
    <div class="vp-cafe-hero-scrim"></div>
    <div class="vp-cafe-inner vp-cafe-hero-content">
        <div class="vp-cafe-eyebrow vp-hero-anim">CULINARY &amp; MOUNTAIN DINING &bull; MCLEOD GANJ</div>
        <h1 class="vp-cafe-title vp-hero-anim" style="animation-delay: 80ms;">Cafe Paradiso</h1>
        <p class="vp-cafe-hero-sub vp-hero-anim" style="animation-delay: 140ms;">
            Multi-cuisine Indian &amp; Intercontinental dining in a sunlit Himalayan setting.
        </p>
        <nav class="vp-cafe-breadcrumb vp-hero-anim" style="animation-delay: 200ms;" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span class="vp-cafe-sep" aria-hidden="true">/</span>
            <span class="vp-cafe-current">Cafe Paradiso</span>
        </nav>
    </div>
</section>

<!-- EDITORIAL STORY + LAYERED VISUAL SHOWCASE -->
<section class="vp-cafe-page">
    <div class="vp-cafe-inner">
        <div class="vp-cafe-feature vp-cafe-reveal">
            <div class="vp-cafe-copy-col">
                <span class="vp-cafe-kicker">THE DINING PHILOSOPHY</span>
                <h2 class="vp-cafe-heading">Where Himalayan Warmth Meets Sumptuous Dining</h2>
                <p class="vp-cafe-text">
                    When you are travelling, the dreams of the Himalayas are fulfilled when a comfortable stay is perfectly complemented by sumptuous dining options. We at Villa Paradiso believe in providing you a holistic experience laden with warm memories of staying as well as dining with us.
                </p>
                <p class="vp-cafe-text">
                    The greenery of the plants and the natural light filtering through the windows create an attractive and peaceful setting for a pleasant meal. Step inside our multi-cuisine cafe &mdash; from Indian delicacies to Intercontinental classics, you will find everything that suits your tastes and desires.
                </p>

                <blockquote class="vp-cafe-quote">
                    &ldquo;Our menu offers special recipes crafted from refined ingredients &mdash; always waiting to lift up your spirits whenever you are tired from long mountain travel or a hectic schedule.&rdquo;
                </blockquote>

                <p class="vp-cafe-text mb-0">
                    We would love to share more about our cafe when you come over as our guest for a first-hand experience.
                </p>

                <div class="vp-cafe-meta-strip">
                    <div>
                        <span class="vp-hl-lbl">Cuisine</span>
                        <strong>Indian &amp; Intercontinental</strong>
                    </div>
                    <div>
                        <span class="vp-hl-lbl">Atmosphere</span>
                        <strong>Sunlit Plants &amp; Valley Light</strong>
                    </div>
                    <div>
                        <span class="vp-hl-lbl">Table Desk</span>
                        <strong><a href="tel:+919910744466">+91 99107 44466</a></strong>
                    </div>
                </div>
            </div>

            <div class="vp-cafe-visual-col">
                <div class="vp-cafe-main-photo">
                    <img src="{{ asset('hotel-img/img/img1.jpeg') }}" alt="Sunlit dining ambiance at Cafe Paradiso McLeod Ganj" loading="lazy">
                </div>
                <div class="vp-cafe-inset-photo">
                    <img src="{{ asset('hotel-img/img/img15.webp') }}" alt="Freshly brewed coffee and desserts at Cafe Paradiso" loading="lazy">
                </div>
            </div>
        </div>

        <!-- DINING HOURS -->
        <div class="vp-cafe-section-head vp-cafe-reveal">
            <div>
                <span class="vp-cafe-kicker">DAILY SCHEDULE</span>
                <h2 class="vp-cafe-sec-title">Dining Hours &amp; Experiences</h2>
            </div>
            <span class="vp-cafe-open-note">Open Daily &bull; In-House &amp; Walk-In Guests Welcome</span>
        </div>

        <div class="vp-cafe-hours-grid">
            <article class="vp-hour-card vp-cafe-reveal" data-delay="0">
                <div class="vp-hour-top">
                    <span class="vp-hour-no">01</span>
                    <span class="vp-hour-time">07:30 AM &ndash; 10:30 AM</span>
                </div>
                <h3>Morning Breakfast</h3>
                <p>Artisanal breads, seasonal fruits, farm-fresh eggs, and signature Indian &amp; Continental breakfast platters.</p>
            </article>

            <article class="vp-hour-card vp-cafe-reveal" data-delay="120">
                <div class="vp-hour-top">
                    <span class="vp-hour-no">02</span>
                    <span class="vp-hour-time">12:00 PM &ndash; 05:00 PM</span>
                </div>
                <h3>All-Day Cafe &amp; Brews</h3>
                <p>Freshly brewed coffee, cold brews, wood-fired flatbreads, and crisp mountain-fresh plates.</p>
            </article>

            <article class="vp-hour-card vp-cafe-reveal" data-delay="240">
                <div class="vp-hour-top">
                    <span class="vp-hour-no">03</span>
                    <span class="vp-hour-time">07:00 PM &ndash; 10:30 PM</span>
                </div>
                <h3>Evening Dinner</h3>
                <p>Chef&rsquo;s regional Indian delicacies, Intercontinental favorites, and warm hospitality in a tranquil evening setting.</p>
            </article>
        </div>

        <!-- CONCIERGE CTA BAR -->
        <div class="vp-cafe-cta-bar vp-cafe-reveal">
            <div class="vp-cafe-cta-copy">
                <span class="vp-cafe-cta-eyebrow">VILLA PARADISO &bull; MCLEOD GANJ</span>
                <h3>Planning a Stay or Private Table?</h3>
                <p>Pair your mountain getaway with our signature dining experience in the heart of Dharamshala.</p>
            </div>
            <div class="vp-cafe-cta-actions">
                <a href="tel:+919910744466" class="vp-cafe-btn-outline">Call +91 99107 44466</a>
                <a href="{{ route('rooms') }}" class="vp-cafe-btn-gold">
                    <span>Explore Rooms</span>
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
    .vp-cafe-inner {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 28px;
    }

    @keyframes vpHeroFadeUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .vp-hero-anim {
        opacity: 0;
        animation: vpHeroFadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* HERO BREADCRUMB */
    .vp-cafe-hero {
        position: relative;
        background: #141618;
        color: #FFFFFF;
        padding: 56px 0 48px;
        border-bottom: 1px solid rgba(226, 189, 107, 0.45);
        overflow: hidden;
    }
    .vp-cafe-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 0.38;
        transform: scale(1.03);
    }
    .vp-cafe-hero-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(20, 22, 24, 0.56) 0%, rgba(20, 22, 24, 0.88) 100%);
    }
    .vp-cafe-hero-content {
        position: relative;
        z-index: 2;
    }
    .vp-cafe-eyebrow {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.2em;
        color: #E2BD6B;
        margin-bottom: 10px;
    }
    .vp-cafe-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(32px, 3.6vw, 48px) !important;
        line-height: 1.08 !important;
        letter-spacing: -0.028em !important;
        color: #FFFFFF !important;
        margin: 0 0 10px !important;
    }
    .vp-cafe-hero-sub {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        color: rgba(255, 255, 255, 0.86);
        margin: 0 0 16px;
        max-width: 580px;
    }
    .vp-cafe-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.72);
    }
    .vp-cafe-breadcrumb a {
        color: rgba(255, 255, 255, 0.86) !important;
        font-weight: 500;
        text-decoration: none !important;
        transition: color .2s ease;
    }
    .vp-cafe-breadcrumb a:hover {
        color: #E2BD6B !important;
    }
    .vp-cafe-sep {
        color: rgba(226, 189, 107, 0.65);
    }
    .vp-cafe-current {
        color: #E2BD6B;
        font-weight: 600;
    }

    /* MAIN PAGE */
    .vp-cafe-page {
        background: #FAF8F4;
        padding: 52px 0 80px;
    }

    /* FEATURED STORY + LAYERED PHOTOS */
    .vp-cafe-feature {
        background: #FFFFFF;
        border: 1px solid #E2DBD0;
        padding: 44px;
        display: grid;
        grid-template-columns: 1.08fr 0.92fr;
        gap: 48px;
        align-items: center;
        margin-bottom: 52px;
    }
    .vp-cafe-kicker {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.18em;
        color: #9C6D07;
        margin-bottom: 10px;
    }
    .vp-cafe-heading {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(24px, 2.4vw, 33px) !important;
        line-height: 1.16 !important;
        letter-spacing: -0.025em !important;
        color: #141618 !important;
        margin: 0 0 18px !important;
    }
    .vp-cafe-text {
        font-family: 'Inter', sans-serif;
        font-size: 14.5px;
        line-height: 1.75;
        color: #1E2022;
        margin: 0 0 16px;
    }
    .vp-cafe-quote {
        font-family: 'Geist', sans-serif;
        font-size: 16.5px;
        font-weight: 500;
        line-height: 1.55;
        color: #141618;
        margin: 20px 0 16px;
        padding: 14px 18px;
        background: #FAF8F4;
        border-left: 2px solid #C59B45;
    }
    .vp-cafe-meta-strip {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        padding-top: 22px;
        margin-top: 22px;
        border-top: 1px solid #ECE6DC;
    }
    .vp-hl-lbl {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #7A7269;
        margin-bottom: 3px;
    }
    .vp-cafe-meta-strip strong,
    .vp-cafe-meta-strip a {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #141618;
        text-decoration: none;
    }

    .vp-cafe-visual-col {
        position: relative;
        padding-bottom: 48px;
        padding-left: 28px;
    }
    .vp-cafe-main-photo {
        border: 1px solid #DFD7CA;
        padding: 8px;
        background: #FAF8F4;
        overflow: hidden;
    }
    .vp-cafe-main-photo img {
        width: 100%;
        height: 410px;
        object-fit: cover;
        display: block;
        transition: transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-cafe-feature:hover .vp-cafe-main-photo img {
        transform: scale(1.03);
    }
    .vp-cafe-inset-photo {
        position: absolute;
        left: 0;
        bottom: 0;
        width: 230px;
        padding: 6px;
        background: #FFFFFF;
        border: 1.5px solid #C59B45;
        box-shadow: 0 18px 40px rgba(20, 22, 24, 0.16);
        overflow: hidden;
    }
    .vp-cafe-inset-photo img {
        width: 100%;
        height: 155px;
        object-fit: cover;
        display: block;
        transition: transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-cafe-feature:hover .vp-cafe-inset-photo img {
        transform: scale(1.04);
    }

    /* DINING HOURS SECTION */
    .vp-cafe-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }
    .vp-cafe-sec-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(22px, 2.1vw, 28px) !important;
        letter-spacing: -0.02em !important;
        color: #141618 !important;
        margin: 0 !important;
    }
    .vp-cafe-open-note {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        color: #5C554E;
    }
    .vp-cafe-hours-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }
    .vp-hour-card {
        background: #FFFFFF;
        border: 1px solid #E2DBD0;
        padding: 28px 30px;
        transition: border-color .25s ease, transform .25s ease, box-shadow .25s ease;
    }
    .vp-hour-card:hover {
        border-color: #C59B45;
        transform: translateY(-4px);
        box-shadow: 0 20px 42px rgba(20, 22, 24, 0.06);
    }
    .vp-hour-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 14px;
        margin-bottom: 16px;
        border-bottom: 1px solid #EFEAE1;
    }
    .vp-hour-no {
        font-family: 'Geist', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #9C6D07;
    }
    .vp-hour-time {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.12em;
        color: #5C554E;
    }
    .vp-hour-card h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 21px !important;
        font-weight: 600 !important;
        color: #141618 !important;
        margin: 0 0 10px !important;
    }
    .vp-hour-card p {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        line-height: 1.68;
        color: #2A2724;
        margin: 0;
    }

    /* CTA BAR */
    .vp-cafe-cta-bar {
        background: #141618;
        color: #FFFFFF;
        border: 1px solid #26292E;
        padding: 32px 38px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }
    .vp-cafe-cta-eyebrow {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 0.18em;
        color: #E2BD6B;
        margin-bottom: 6px;
    }
    .vp-cafe-cta-copy h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 23px !important;
        font-weight: 500 !important;
        color: #FFFFFF !important;
        margin: 0 0 6px !important;
    }
    .vp-cafe-cta-copy p {
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        color: rgba(255, 255, 255, 0.78);
        margin: 0;
    }
    .vp-cafe-cta-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .vp-cafe-btn-outline,
    .vp-cafe-btn-gold {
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
    .vp-cafe-btn-outline {
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #FFFFFF !important;
    }
    .vp-cafe-btn-outline:hover {
        border-color: #E2BD6B;
        color: #E2BD6B !important;
    }
    .vp-cafe-btn-gold {
        background: #E2BD6B;
        color: #141618 !important;
    }
    .vp-cafe-btn-gold:hover {
        background: #FFFFFF;
        color: #141618 !important;
    }

    /* SHARP EDITORIAL SCROLL REVEAL */
    .vp-cafe-reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.72s cubic-bezier(0.22, 1, 0.36, 1), transform 0.72s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: opacity, transform;
    }
    .vp-cafe-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
    .vp-cafe-main-photo img {
        clip-path: inset(0 0 8% 0);
        transition: clip-path 0.9s cubic-bezier(0.22, 1, 0.36, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-cafe-feature.is-visible .vp-cafe-main-photo img {
        clip-path: inset(0 0 0 0);
    }
    .vp-cafe-inset-photo {
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        will-change: transform;
    }

    @media (max-width: 1024px) {
        .vp-cafe-feature {
            grid-template-columns: 1fr;
            gap: 34px;
            padding: 32px;
        }
        .vp-cafe-hours-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 767.98px) {
        .vp-cafe-inner {
            padding: 0 16px;
        }
        .vp-cafe-hero {
            padding: 38px 0 34px;
        }
        .vp-cafe-page {
            padding: 28px 0 54px;
        }
        .vp-cafe-feature {
            padding: 22px 18px;
            margin-bottom: 34px;
        }
        .vp-cafe-meta-strip {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .vp-cafe-visual-col {
            padding-left: 0;
            padding-bottom: 0;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .vp-cafe-main-photo img {
            height: 240px;
        }
        .vp-cafe-inset-photo {
            position: static;
            width: 100%;
        }
        .vp-cafe-inset-photo img {
            height: 200px;
        }
        .vp-hour-card,
        .vp-cafe-cta-bar {
            padding: 22px 18px;
        }
        .vp-cafe-cta-actions {
            width: 100%;
        }
        .vp-cafe-btn-outline,
        .vp-cafe-btn-gold {
            flex: 1;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const els = document.querySelectorAll('.vp-cafe-reveal');
    if (!('IntersectionObserver' in window)) {
        els.forEach(el => el.classList.add('is-visible'));
    } else {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                const delay = parseInt(entry.target.dataset.delay || '0', 10);
                if (entry.isIntersecting) {
                    clearTimeout(entry.target._vpTimer);
                    entry.target._vpTimer = setTimeout(() => {
                        entry.target.classList.add('is-visible');
                    }, delay);
                } else {
                    clearTimeout(entry.target._vpTimer);
                    entry.target.classList.remove('is-visible');
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
        els.forEach(el => obs.observe(el));
    }

    // Subtle scroll-linked glide on the layered inset coffee photo (desktop)
    const feature = document.querySelector('.vp-cafe-feature');
    const inset = document.querySelector('.vp-cafe-inset-photo');
    if (feature && inset) {
        let ticking = false;
        const updateParallax = () => {
            ticking = false;
            if (window.innerWidth < 768) {
                inset.style.transform = '';
                return;
            }
            const rect = feature.getBoundingClientRect();
            const vh = window.innerHeight || 800;
            if (rect.bottom > 0 && rect.top < vh) {
                const progress = (vh - rect.top) / (vh + rect.height);
                const offset = Math.round((progress - 0.5) * -28);
                inset.style.transform = 'translate3d(0, ' + offset + 'px, 0)';
            }
        };
        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }, { passive: true });
        updateParallax();
    }
});
</script>
@endpush
