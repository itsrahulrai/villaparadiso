@extends('layouts.frontend')

@section('content')
<!-- HERO BREADCRUMB BANNER -->
<section class="vp-ab-hero">
    <div class="vp-ab-hero-bg" style="background-image: url('{{ asset('images/places/places-sunset-hd.jpg') }}');"></div>
    <div class="vp-ab-hero-scrim"></div>
    <div class="vp-ab-inner vp-ab-hero-content">
        <div class="vp-ab-eyebrow vp-ab-anim">OUR STORY &bull; MCLEOD GANJ, DHARAMSHALA</div>
        <h1 class="vp-ab-title vp-ab-anim" style="animation-delay: 80ms;">About Villa Paradiso</h1>
        <p class="vp-ab-hero-sub vp-ab-anim" style="animation-delay: 140ms;">
            A serene mountain retreat in the Kangra Valley, overlooking the snow-capped Dhauladhar range.
        </p>
        <nav class="vp-ab-breadcrumb vp-ab-anim" style="animation-delay: 200ms;" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span class="vp-ab-sep" aria-hidden="true">/</span>
            <span class="vp-ab-current">About Us</span>
        </nav>
    </div>
</section>

<!-- EDITORIAL STORY + PHOTO COLLAGE -->
<section class="vp-ab-story-sec">
    <div class="vp-ab-inner">
        <div class="vp-ab-story-grid">
            <div class="vp-ab-copy-col vp-ab-reveal">
                <span class="vp-ab-kicker">WELCOME TO PARADISO</span>
                <h2 class="vp-ab-heading">{{ $hotel?->hotelName ?: 'Villa Paradiso' }}</h2>

                <p class="vp-ab-lead">
                    Where the stillness of the Himalayas meets warm timber interiors, attentive hospitality, and panoramic mountain light.
                </p>

                <div class="vp-ab-prose">
                    <p>
                        Villa Paradiso &mdash; located in the picturesque town of Dharamsala in the Himalayan Kangra valley, home to H.H. Dalai Lama, temple country, a property with pristine views that offers total relaxation. Paradiso promises you a different experience.
                    </p>
                    <p>
                        Villa Paradiso is a European-styled boutique property, located at nearly 6,000 ft. overlooking the lovely Kangra valley in the Himalayas. It offers every room with a view, private balconies, wooden flooring, satellite television, tea / coffee making facilities and much more.
                    </p>
                    <p>
                        Steps away from H.H. Dalai Lama&rsquo;s home, walking distance from the market square and yet still close to nature. La Terrace Paradiso offers breathtaking views of the valley and mountain peaks &mdash; a perfect place to relax and unwind in the evening, with the stars above and the sounds of soothing music.
                    </p>
                </div>

                <div class="vp-ab-cta-row">
                    <a href="{{ route('rooms') }}" class="vp-ab-btn-gold">
                        <span>Explore Rooms &amp; Suites</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ route('cafe') }}" class="vp-ab-btn-text">Visit Cafe Paradiso</a>
                </div>
            </div>

            <div class="vp-ab-collage vp-ab-reveal" data-delay="120">
                <div class="vp-ab-photo-tall">
                    <img src="{{ asset('hotel-img/gal-1.jpg') }}" alt="Villa Paradiso sunlit mountain-view lounge" loading="lazy">
                </div>
                <div class="vp-ab-photo-stack">
                    <div class="vp-ab-photo-sm vp-ab-photo-gold">
                        <img src="{{ asset('hotel-img/img/img1.jpeg') }}" alt="Cafe Paradiso sunlit dining" loading="lazy">
                    </div>
                    <div class="vp-ab-photo-sm">
                        <img src="{{ asset('images/places/places-sunset-hd.jpg') }}" alt="Dhauladhar Himalayan sunset peaks" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OBSIDIAN SIGNATURE PILLARS & GUEST AMENITIES -->
<section class="vp-ab-obsidian-band">
    <div class="vp-ab-inner">
        <div class="vp-ab-obs-head vp-ab-reveal">
            <div>
                <span class="vp-ab-kicker-gold">THE PARADISO EXPERIENCE</span>
                <h2 class="vp-ab-obs-title">Crafted for Calm Mountain Living</h2>
            </div>
            <p class="vp-ab-obs-sub">Every detail is designed around comfort, scenic views, and unhurried Himalayan hospitality.</p>
        </div>

        <div class="vp-ab-pillars-grid">
            <article class="vp-pillar-card vp-ab-reveal" data-delay="0">
                <div class="vp-pillar-icon"><i class="fa-solid fa-book-open"></i></div>
                <h3>Reading Lounge</h3>
                <p>The Reading Lounge offers a casual yet elegant way to enjoy books and international magazines over tea or coffee accompanied by soothing lounge music and charming mountain views.</p>
                <a href="{{ route('rooms') }}" class="vp-pillar-link">Explore Stays &rarr;</a>
            </article>
            <article class="vp-pillar-card vp-ab-reveal" data-delay="120">
                <div class="vp-pillar-icon"><i class="fa-solid fa-mug-hot"></i></div>
                <h3>Cafe Paradiso</h3>
                <p>Our menu offers special recipes sourced from refined ingredients. Whenever you are tired from long travel or a hectic schedule, Cafe Paradiso is waiting to lift up your spirits.</p>
                <a href="{{ route('cafe') }}" class="vp-pillar-link">Discover Cafe &rarr;</a>
            </article>
            <article class="vp-pillar-card vp-ab-reveal" data-delay="240">
                <div class="vp-pillar-icon"><i class="fa-solid fa-users"></i></div>
                <h3>Meeting Hall</h3>
                <p>Well equipped with modern amenities to make business a pleasure &mdash; featuring a state-of-the-art hall for 80&ndash;90 guests plus an intimate room for 10&ndash;15.</p>
                <a href="{{ route('contact') }}" class="vp-pillar-link">Inquire Now &rarr;</a>
            </article>
        </div>

        @if(isset($services) && $services->count() > 0)
        <div class="vp-ab-amenities-wrap vp-ab-reveal">
            <div class="vp-ab-amen-head">
                <span class="vp-ab-amen-title">Included Comforts &amp; Services</span>
            </div>
            <ul class="vp-ab-amenity-grid">
                @foreach($services as $svc)
                @php
                    $sLow = strtolower((string) $svc->service_name);
                    $sIcon = match (true) {
                        str_contains($sLow, 'newspaper') => 'fa-newspaper',
                        str_contains($sLow, 'room service') => 'fa-bell-concierge',
                        str_contains($sLow, 'tv') => 'fa-tv',
                        str_contains($sLow, 'intercom') || str_contains($sLow, 'phone') => 'fa-phone-volume',
                        str_contains($sLow, 'wifi') || str_contains($sLow, 'wi-fi') => 'fa-wifi',
                        str_contains($sLow, 'dryer') => 'fa-wind',
                        str_contains($sLow, 'iron') => 'fa-shirt',
                        str_contains($sLow, 'book') || str_contains($sLow, 'lounge') => 'fa-book-open',
                        str_contains($sLow, 'parking') => 'fa-square-parking',
                        str_contains($sLow, 'restaurant') || str_contains($sLow, 'dining') => 'fa-utensils',
                        str_contains($sLow, 'bath') => 'fa-bath',
                        str_contains($sLow, 'coffee') || str_contains($sLow, 'tea') => 'fa-mug-hot',
                        str_contains($sLow, 'fridge') || str_contains($sLow, 'refrigerator') => 'fa-snowflake',
                        str_contains($sLow, 'yoga') || str_contains($sLow, 'massage') || str_contains($sLow, 'spa') => 'fa-spa',
                        str_contains($sLow, 'card') || str_contains($sLow, 'credit') => 'fa-credit-card',
                        str_contains($sLow, 'airport') || str_contains($sLow, 'car') || str_contains($sLow, 'transport') => 'fa-car-side',
                        default => 'fa-check',
                    };
                @endphp
                <li>
                    <span class="vp-amen-ico"><i class="fa-solid {{ $sIcon }}"></i></span>
                    <span class="vp-amen-lbl">{{ \Illuminate\Support\Str::title($sLow) }}</span>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</section>

<!-- GETTING HERE (BY AIR, BY RAIL, BY ROAD + MAP) -->
<section class="vp-ab-getting-here">
    <div class="vp-ab-inner">
        <div class="vp-ab-gh-head vp-ab-reveal">
            <div>
                <span class="vp-ab-kicker">DIRECTIONS &amp; ARRIVAL</span>
                <h2 class="vp-ab-sec-title mb-0">Getting Here &mdash; How to Reach Villa Paradiso</h2>
            </div>
            <a href="https://maps.google.com/?q=Villa+Paradiso+Mcleodganj+Dharamsala" target="_blank" rel="noopener" class="vp-ab-btn-text">
                Open in Google Maps &rarr;
            </a>
        </div>

        <div class="vp-ab-gh-grid">
            <div class="vp-ab-gh-map vp-ab-reveal" data-delay="0">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3374.922910377116!2d76.32514191453153!3d32.233242118820215!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391b56d4dc504ce3%3A0xc66a42d69861ffac!2sVilla+Paradiso!5e0!3m2!1sen!2sin!4v1455887933539"
                    width="100%"
                    height="100%"
                    style="border:0; display:block; min-height: 360px;"
                    allowfullscreen=""
                    loading="lazy"
                    title="How to Reach Villa Paradiso McLeod Ganj"
                ></iframe>
            </div>

            <div class="vp-ab-gh-cards">
                <article class="vp-gh-card vp-ab-reveal" data-delay="60">
                    <div class="vp-gh-ico"><i class="fa-solid fa-plane-departure"></i></div>
                    <div>
                        <h3>By Air</h3>
                        <p>The nearest airport is Gaggal Airport, 15 km south of Dharamsala, with regular flights operating to and from Dharamshala.</p>
                    </div>
                </article>
                <article class="vp-gh-card vp-ab-reveal" data-delay="120">
                    <div class="vp-gh-ico"><i class="fa-solid fa-train"></i></div>
                    <div>
                        <h3>By Rail</h3>
                        <p>The nearest stations on the picturesque narrow-gauge mountain railway are at Kangra and Nagrota (about 20 km south of Dharamsala). The nearest broad-gauge railhead connecting Dharamsala to Delhi and Jammu is at Pathankot.</p>
                    </div>
                </article>
                <article class="vp-gh-card vp-ab-reveal" data-delay="180">
                    <div class="vp-gh-ico"><i class="fa-solid fa-bus"></i></div>
                    <div>
                        <h3>By Road</h3>
                        <p>McLeod Ganj has a good network of roads connecting to Delhi and major cities of Himachal Pradesh. State transport runs deluxe as well as semi-deluxe buses on routes to Manali, Mandi, Kangra, Pathankot, and Delhi.</p>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- GUESTBOOK & REVIEW SUBMISSION -->
<section class="vp-ab-guestbook-sec">
    <div class="vp-ab-inner">
        <div class="vp-ab-bottom-grid">
            <div class="vp-ab-reviews-col vp-ab-reveal">
                <div class="vp-ab-gb-head">
                    <div>
                        <span class="vp-ab-kicker">GUESTBOOK</span>
                        <h2 class="vp-ab-sec-title mb-0">Words From Our Guests</h2>
                    </div>
                    @if(isset($reviews) && $reviews->count() > 1)
                    <div class="vp-ab-sl-controls">
                        <span class="vp-ab-sl-counter" id="vpAbRevCounter">01 / {{ str_pad((string) $reviews->count(), 2, '0', STR_PAD_LEFT) }}</span>
                        <button type="button" class="vp-ab-sl-btn" id="vpAbRevPrev" aria-label="Previous review">&lsaquo;</button>
                        <button type="button" class="vp-ab-sl-btn" id="vpAbRevNext" aria-label="Next review">&rsaquo;</button>
                    </div>
                    @endif
                </div>

                @if(isset($reviews) && $reviews->count() > 0)
                <div class="vp-ab-slider-viewport" id="vpAbRevViewport">
                    <div class="vp-ab-slider-track" id="vpAbRevTrack">
                        @foreach($reviews as $rev)
                    @php
                        $cleanMojibake = static function (string $str): string {
                            $str = html_entity_decode(strip_tags($str), ENT_QUOTES, 'UTF-8');
                            $map = [
                                'â€œ' => '"', 'â€' => '"', 'â€˜' => "'", 'â€™' => "'",
                                'â€“' => '-', 'â€”' => '-', 'â€¦' => '...', 'Â ' => ' ', 'Â' => '',
                            ];
                            $str = strtr($str, $map);
                            $str = preg_replace('/[^\x20-\x7E]/u', '', $str) ?? $str;
                            return trim(preg_replace('/\s+/', ' ', $str) ?? $str, " \t\n\r\0\x0B\"'");
                        };
                        $revTitle = $cleanMojibake((string) ($rev->title ?? ''));
                        $revText = $cleanMojibake((string) ($rev->reviews ?? ''));
                        $revName = $cleanMojibake((string) ($rev->name ?? 'Guest')) ?: 'Guest';
                        $revInit = strtoupper(substr(preg_replace('/^(mr|mrs|ms|dr)\.?\s+/i', '', $revName), 0, 1) ?: 'G');
                    @endphp
                    <div class="vp-ab-slide">
                        <article class="vp-ab-rev-card">
                            <div class="vp-rev-top">
                                <div class="vp-rev-stars" aria-label="5 out of 5 stars">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                                <span class="vp-rev-verified">Verified Stay</span>
                            </div>
                            @if($revTitle !== '')
                                <h3>{{ $revTitle }}</h3>
                            @endif
                            <p>&ldquo;{{ \Illuminate\Support\Str::limit($revText, 240) }}&rdquo;</p>
                            <div class="vp-rev-author-row">
                                <span class="vp-rev-avatar">{{ $revInit }}</span>
                                <span class="vp-ab-rev-author">{{ $revName }}</span>
                            </div>
                        </article>
                    </div>
                    @endforeach
                    </div>
                </div>
                @if($reviews->count() > 1)
                <div class="vp-ab-sl-dots" id="vpAbRevDots">
                    @foreach($reviews as $idx => $rev)
                        <button type="button" class="vp-ab-dot {{ $idx === 0 ? 'is-active' : '' }}" data-slide="{{ $idx }}" aria-label="Go to review {{ $idx + 1 }}"></button>
                    @endforeach
                </div>
                @endif

                <div class="vp-ab-trust-bar">
                    <div class="vp-ab-trust-item">
                        <span class="vp-trust-val">4.9 <i class="fa-solid fa-star"></i></span>
                        <span class="vp-trust-lbl">Guest Satisfaction</span>
                    </div>
                    <div class="vp-ab-trust-item">
                        <span class="vp-trust-val">100%</span>
                        <span class="vp-trust-lbl">Verified Hotel Stays</span>
                    </div>
                    <div class="vp-ab-trust-item">
                        <span class="vp-trust-val">24/7</span>
                        <span class="vp-trust-lbl">Front Desk &amp; Cafe</span>
                    </div>
                </div>
                @else
                <div class="vp-ab-rev-card">
                    <p>&ldquo;Peaceful Himalayan views, warm staff, and memorable meals at Cafe Paradiso.&rdquo;</p>
                    <span class="vp-ab-rev-author">&mdash; Villa Paradiso Guest</span>
                </div>
                @endif
            </div>

            <div class="vp-ab-form-col vp-ab-reveal" data-delay="120">
                <div class="vp-ab-form-card">
                    <div class="vp-ab-form-head">
                        <span class="vp-ab-form-eyebrow">GUEST REFLECTIONS</span>
                        <h3>Share Your Experience</h3>
                        <p>Stayed with us recently? Leave a note for future travelers.</p>
                    </div>
                    <div class="vp-ab-form-body">
                        @if(session('success'))
                            <div class="vp-ab-alert-ok">{{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="vp-ab-alert-err">
                                @foreach($errors->all() as $err)
                                    <div>&bull; {{ $err }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('reviews.store') }}" method="POST" class="vp-ab-form">
                            @csrf
                            <div class="vp-ab-form-grid-2">
                                <div class="vp-ab-field">
                                    <label for="abName">Your Name</label>
                                    <input id="abName" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Ananya Verma" required>
                                </div>
                                <div class="vp-ab-field">
                                    <label for="abEmail">Your Email</label>
                                    <input id="abEmail" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                                </div>
                            </div>
                            <div class="vp-ab-field">
                                <label for="abTitle">Review Headline</label>
                                <input id="abTitle" type="text" name="title" value="{{ old('title') }}" placeholder="Memorable Himalayan Stay" required>
                            </div>
                            <div class="vp-ab-field">
                                <label for="abReview">Your Experience</label>
                                <textarea id="abReview" name="reviews" rows="3" placeholder="Tell us about your stay..." required>{{ old('reviews') }}</textarea>
                            </div>
                            <button type="submit" class="vp-ab-submit">
                                <span>Submit Review</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </form>
                    </div>
                </div>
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
    .vp-ab-inner {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 28px;
    }

    @keyframes vpAbFadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .vp-ab-anim {
        opacity: 0;
        animation: vpAbFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    /* HERO BREADCRUMB */
    .vp-ab-hero {
        position: relative;
        background: #141618;
        color: #FFFFFF;
        padding: 58px 0 50px;
        border-bottom: 1px solid rgba(226, 189, 107, 0.45);
        overflow: hidden;
    }
    .vp-ab-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center 42%;
        opacity: 0.40;
    }
    .vp-ab-hero-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(20, 22, 24, 0.56) 0%, rgba(20, 22, 24, 0.88) 100%);
    }
    .vp-ab-hero-content {
        position: relative;
        z-index: 2;
    }
    .vp-ab-eyebrow {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.2em;
        color: #E2BD6B;
        margin-bottom: 10px;
    }
    .vp-ab-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(32px, 3.6vw, 48px) !important;
        line-height: 1.08 !important;
        letter-spacing: -0.028em !important;
        color: #FFFFFF !important;
        margin: 0 0 10px !important;
    }
    .vp-ab-hero-sub {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        color: rgba(255, 255, 255, 0.86);
        margin: 0 0 16px;
        max-width: 600px;
    }
    .vp-ab-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.72);
    }
    .vp-ab-breadcrumb a {
        color: rgba(255, 255, 255, 0.86) !important;
        font-weight: 500;
        text-decoration: none !important;
    }
    .vp-ab-breadcrumb a:hover {
        color: #E2BD6B !important;
    }
    .vp-ab-sep {
        color: rgba(226, 189, 107, 0.65);
    }
    .vp-ab-current {
        color: #E2BD6B;
        font-weight: 600;
    }

    /* STATURE BAR */
    .vp-ab-stature {
        background: #FFFFFF;
        border-bottom: 1px solid #E6DFD3;
        padding: 24px 0;
    }
    .vp-ab-stature-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }
    .vp-st-item {
        padding-right: 20px;
        border-right: 1px solid #ECE6DC;
    }
    .vp-st-item:last-child {
        padding-right: 0;
        border-right: none;
    }
    .vp-st-val {
        display: block;
        font-family: 'Geist', sans-serif;
        font-size: 24px;
        font-weight: 600;
        letter-spacing: -0.02em;
        color: #141618;
        line-height: 1.15;
    }
    .vp-st-lbl {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        color: #6B635B;
        margin-top: 3px;
    }

    /* STORY & COLLAGE SECTION */
    .vp-ab-story-sec {
        background: #FAF8F4;
        padding: 68px 0;
    }
    .vp-ab-story-grid {
        display: grid;
        grid-template-columns: 1fr 1.05fr;
        gap: 54px;
        align-items: center;
    }
    .vp-ab-kicker {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.18em;
        color: #9C6D07;
        margin-bottom: 10px;
    }
    .vp-ab-heading {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(28px, 2.8vw, 38px) !important;
        line-height: 1.12 !important;
        letter-spacing: -0.028em !important;
        color: #141618 !important;
        margin: 0 0 18px !important;
    }
    .vp-ab-lead {
        font-family: 'Geist', sans-serif;
        font-size: 18px;
        font-weight: 500;
        line-height: 1.5;
        color: #141618;
        padding-left: 16px;
        border-left: 2px solid #C59B45;
        margin: 0 0 22px;
    }
    .vp-ab-prose p {
        font-family: 'Inter', sans-serif;
        font-size: 14.5px;
        line-height: 1.78;
        color: #1E2022;
        margin: 0 0 16px;
    }
    .vp-ab-prose a {
        color: #9C6D07;
        font-weight: 600;
        text-decoration: none;
    }
    .vp-ab-cta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 26px;
    }
    .vp-ab-btn-gold {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 24px;
        background: #E2BD6B;
        color: #141618 !important;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: background .2s ease, color .2s ease;
    }
    .vp-ab-btn-gold:hover {
        background: #141618;
        color: #FFFFFF !important;
    }
    .vp-ab-btn-text {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #141618 !important;
        text-decoration: none !important;
        border-bottom: 1px solid #C59B45;
        padding-bottom: 2px;
    }
    .vp-ab-btn-text:hover {
        color: #9C6D07 !important;
    }

    /* 3-PHOTO COLLAGE */
    .vp-ab-collage {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 16px;
        align-items: stretch;
    }
    .vp-ab-photo-tall,
    .vp-ab-photo-sm {
        background: #FFFFFF;
        border: 1px solid #DFD7CA;
        border-radius: 12px;
        padding: 6px;
        overflow: hidden;
    }
    .vp-ab-photo-tall img,
    .vp-ab-photo-sm img {
        border-radius: 8px;
    }
    .vp-ab-photo-gold {
        border-color: #C59B45;
    }
    .vp-ab-photo-tall img {
        width: 100%;
        height: 416px;
        object-fit: cover;
        display: block;
        clip-path: inset(0 0 8% 0);
        transition: clip-path 0.9s cubic-bezier(0.22, 1, 0.36, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-ab-collage.is-visible .vp-ab-photo-tall img {
        clip-path: inset(0 0 0 0);
    }
    .vp-ab-photo-stack {
        display: grid;
        grid-template-rows: 1fr 1fr;
        gap: 16px;
    }
    .vp-ab-photo-sm img {
        width: 100%;
        height: 193px;
        object-fit: cover;
        display: block;
        transition: transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-ab-photo-tall:hover img,
    .vp-ab-photo-sm:hover img {
        transform: scale(1.04);
    }

    /* WARM LIMESTONE EXPERIENCE BAND */
    .vp-ab-obsidian-band {
        background: #F1EAE0;
        color: #141618;
        padding: 76px 0;
        border-top: 1px solid #E2D9CB;
        border-bottom: 1px solid #E2D9CB;
    }
    .vp-ab-obs-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 38px;
    }
    .vp-ab-kicker-gold {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.2em;
        color: #9C6D07;
        margin-bottom: 8px;
    }
    .vp-ab-obs-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(26px, 2.5vw, 36px) !important;
        letter-spacing: -0.025em !important;
        color: #141618 !important;
        margin: 0 !important;
    }
    .vp-ab-obs-sub {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: #3F3934;
        max-width: 420px;
        margin: 0;
    }
    .vp-ab-pillars-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }
    .vp-pillar-card {
        background: #FFFFFF;
        border: 1px solid #E5DDD0;
        border-radius: 14px;
        padding: 28px 28px 26px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 10px 30px rgba(20, 22, 24, 0.04);
        transition: border-color .25s ease, transform .25s ease, box-shadow .25s ease;
    }
    .vp-pillar-card:hover {
        border-color: #C59B45;
        transform: translateY(-4px);
        box-shadow: 0 20px 44px rgba(20, 22, 24, 0.08);
    }
    .vp-pillar-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #FAF5EA;
        border: 1px solid #EADDC2;
        color: #9C6D07;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        margin-bottom: 18px;
    }
    .vp-pillar-card h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 20px !important;
        font-weight: 600 !important;
        color: #141618 !important;
        margin: 0 0 10px !important;
    }
    .vp-pillar-card p {
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        line-height: 1.68;
        color: #2A2724;
        margin: 0 0 20px;
    }
    .vp-pillar-link {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #9C6D07 !important;
        text-decoration: none !important;
        align-self: flex-start;
        transition: color .2s ease;
    }
    .vp-pillar-link:hover {
        color: #141618 !important;
    }

    .vp-ab-amenities-wrap {
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid #DFD5C6;
    }
    .vp-ab-amen-head {
        margin-bottom: 16px;
    }
    .vp-ab-amen-title {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #9C6D07;
    }
    .vp-ab-amenity-grid {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }
    .vp-ab-amenity-grid li {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #141618;
        background: #FFFFFF;
        border: 1px solid #E5DDD0;
        border-radius: 12px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 11px;
        transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
    }
    .vp-amen-ico {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #FAF5EA;
        border: 1px solid #EADDC2;
        color: #9C6D07;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }
    .vp-amen-lbl {
        line-height: 1.3;
    }
    .vp-ab-amenity-grid li:hover {
        border-color: #C59B45;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(20, 22, 24, 0.05);
    }

    /* GETTING HERE */
    .vp-ab-getting-here {
        background: #FFFFFF;
        padding: 68px 0;
        border-bottom: 1px solid #E5DDD0;
    }
    .vp-ab-gh-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 28px;
    }
    .vp-ab-gh-grid {
        display: grid;
        grid-template-columns: 1.08fr 0.92fr;
        gap: 28px;
        align-items: stretch;
    }
    .vp-ab-gh-map {
        background: #FAF8F4;
        border: 1px solid #DFD7CA;
        border-radius: 16px;
        padding: 6px;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(20, 22, 24, 0.05);
    }
    .vp-ab-gh-map iframe {
        border-radius: 12px;
    }
    .vp-ab-gh-cards {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 14px;
    }
    .vp-gh-card {
        background: #FAF6EE;
        border: 1px solid #E5DDD0;
        border-radius: 14px;
        padding: 20px 22px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        transition: border-color .2s ease, transform .2s ease;
    }
    .vp-gh-card:hover {
        border-color: #C59B45;
        transform: translateY(-2px);
    }
    .vp-gh-ico {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #FFFFFF;
        border: 1px solid #EADDC2;
        color: #9C6D07;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .vp-gh-card h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 16.5px !important;
        font-weight: 600 !important;
        color: #141618 !important;
        margin: 0 0 5px !important;
    }
    .vp-gh-card p {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        line-height: 1.62;
        color: #2A2724;
        margin: 0;
    }

    /* GUESTBOOK & FORM */
    .vp-ab-guestbook-sec {
        background: #FAF8F4;
        padding: 68px 0 80px;
    }
    .vp-ab-sec-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(24px, 2.2vw, 30px) !important;
        letter-spacing: -0.025em !important;
        color: #141618 !important;
        margin: 0 0 24px !important;
    }
    .vp-ab-bottom-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 36px;
        align-items: start;
    }
    .vp-ab-reviews-col,
    .vp-ab-form-col {
        min-width: 0;
    }
    .vp-ab-gb-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }
    .vp-ab-sl-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .vp-ab-sl-counter {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: #6B635B;
        margin-right: 4px;
    }
    .vp-ab-sl-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid #DCD4C7;
        background: #FFFFFF;
        color: #141618;
        font-size: 18px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .2s ease;
    }
    .vp-ab-sl-btn:hover {
        background: #141618;
        color: #E2BD6B;
        border-color: #141618;
    }
    .vp-ab-slider-viewport {
        overflow: hidden;
        width: 100%;
        max-width: 100%;
    }
    .vp-ab-slider-track {
        display: flex;
        width: 100%;
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }
    .vp-ab-slide {
        flex: 0 0 100%;
        min-width: 100%;
        box-sizing: border-box;
    }
    .vp-ab-sl-dots {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
    }
    .vp-ab-dot {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        border: none;
        padding: 0;
        background: #D8CFC0;
        cursor: pointer;
        transition: width .25s ease, background .25s ease;
    }
    .vp-ab-dot.is-active {
        width: 24px;
        background: #C59B45;
    }
    .vp-ab-rev-card {
        background: #FFFFFF;
        border: 1px solid #E2D9CB;
        border-radius: 16px;
        padding: 32px 34px;
        box-shadow: 0 14px 36px rgba(20, 22, 24, 0.05);
    }
    .vp-ab-rev-card h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 20px !important;
        font-weight: 600 !important;
        color: #141618 !important;
        margin: 0 0 10px !important;
    }
    .vp-ab-rev-card p {
        font-family: 'Geist', sans-serif;
        font-size: 17px;
        font-weight: 400;
        line-height: 1.65;
        color: #1E2022;
        margin: 0 0 22px;
    }
    .vp-ab-trust-bar {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-top: 22px;
        background: #141618;
        border-radius: 14px;
        padding: 20px 24px;
        border: 1px solid #26292E;
    }
    .vp-ab-trust-item {
        padding-right: 16px;
        border-right: 1px solid rgba(255, 255, 255, 0.12);
    }
    .vp-ab-trust-item:last-child {
        padding-right: 0;
        border-right: none;
    }
    .vp-trust-val {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'Geist', sans-serif;
        font-size: 22px;
        font-weight: 600;
        color: #E2BD6B;
        line-height: 1.15;
    }
    .vp-trust-val i {
        font-size: 14px;
    }
    .vp-trust-lbl {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.76);
        margin-top: 4px;
    }
    .vp-ab-form-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .vp-rev-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }
    .vp-rev-stars {
        display: inline-flex;
        gap: 3px;
        color: #C59B45;
        font-size: 11px;
    }
    .vp-rev-verified {
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 600;
        color: #6B635B;
        background: #FAF6EE;
        border: 1px solid #EADDC2;
        border-radius: 999px;
        padding: 2px 10px;
    }
    .vp-ab-rev-card h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 17px !important;
        font-weight: 600 !important;
        color: #141618 !important;
        margin: 0 0 8px !important;
    }
    .vp-ab-rev-card p {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        line-height: 1.68;
        color: #1E2022;
        margin: 0 0 14px;
    }
    .vp-rev-author-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-top: 12px;
        border-top: 1px solid #F2EDE4;
    }
    .vp-rev-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #141618;
        color: #E2BD6B;
        font-family: 'Geist', sans-serif;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .vp-ab-rev-author {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        color: #141618;
    }

    .vp-ab-form-col {
        position: sticky;
        top: 104px;
        align-self: start;
    }
    .vp-ab-form-card {
        background: #FFFFFF;
        border: 1px solid #DCD4C7;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(20, 22, 24, 0.06);
    }
    .vp-ab-form-head {
        background: #141618;
        color: #FFFFFF;
        padding: 20px 26px;
        border-bottom: 2px solid #C59B45;
    }
    .vp-ab-form-eyebrow {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.16em;
        color: #E2BD6B;
        margin-bottom: 4px;
    }
    .vp-ab-form-head h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 21px !important;
        font-weight: 500 !important;
        color: #FFFFFF !important;
        margin: 0 0 4px !important;
    }
    .vp-ab-form-head p {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.76);
        margin: 0;
    }
    .vp-ab-form-body {
        padding: 22px 26px 26px;
    }
    .vp-ab-alert-ok {
        margin-bottom: 14px;
        padding: 10px 12px;
        background: #EDF7F1;
        border: 1px solid #CBE7D6;
        border-radius: 6px;
        color: #0F5132;
        font-size: 12.5px;
    }
    .vp-ab-alert-err {
        margin-bottom: 14px;
        padding: 10px 12px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        border-radius: 6px;
        color: #991B1B;
        font-size: 12px;
    }
    .vp-ab-form {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .vp-ab-field label {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        color: #4A443F;
        margin-bottom: 4px;
    }
    .vp-ab-field input,
    .vp-ab-field textarea {
        width: 100%;
        padding: 9px 12px;
        background: #FAF8F5;
        border: 1px solid #DFD7CA;
        border-radius: 6px;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        color: #141618;
        outline: none;
        transition: border-color .2s ease, background .2s ease;
    }
    .vp-ab-field input:focus,
    .vp-ab-field textarea:focus {
        border-color: #C59B45;
        background: #FFFFFF;
    }
    .vp-ab-submit {
        width: 100%;
        padding: 12px 22px;
        background: #E2BD6B;
        color: #141618;
        border: none;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }
    .vp-ab-submit:hover {
        background: #141618;
        color: #FFFFFF;
    }

    /* SCROLL REVEAL */
    .vp-ab-reveal {
        opacity: 0;
        transform: translateY(26px);
        transition: opacity 0.72s cubic-bezier(0.22, 1, 0.36, 1), transform 0.72s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: opacity, transform;
    }
    .vp-ab-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 1024px) {
        .vp-ab-story-grid,
        .vp-ab-gh-grid,
        .vp-ab-bottom-grid {
            grid-template-columns: 1fr;
            gap: 28px;
        }
        .vp-ab-pillars-grid {
            grid-template-columns: 1fr;
        }
        .vp-ab-amenity-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .vp-ab-form-col {
            position: static;
        }
    }
    @media (max-width: 767.98px) {
        .vp-ab-inner {
            padding: 0 16px;
        }
        .vp-ab-hero {
            padding: 38px 0 34px;
        }
        .vp-ab-stature {
            padding: 18px 0;
        }
        .vp-ab-stature-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .vp-st-item {
            padding-right: 0;
            padding-bottom: 12px;
            border-right: none;
            border-bottom: 1px solid #ECE6DC;
        }
        .vp-st-item:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }
        .vp-st-val {
            font-size: 20px;
        }
        .vp-ab-story-sec,
        .vp-ab-obsidian-band,
        .vp-ab-getting-here,
        .vp-ab-guestbook-sec {
            padding: 40px 0;
        }
        .vp-ab-gh-map iframe {
            min-height: 240px !important;
        }
        .vp-gh-card {
            padding: 18px 16px;
        }
        .vp-ab-collage {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .vp-ab-photo-tall img {
            height: 240px;
        }
        .vp-ab-photo-stack {
            grid-template-columns: 1fr 1fr;
            grid-template-rows: auto;
            gap: 12px;
        }
        .vp-ab-photo-sm img {
            height: 150px;
        }
        .vp-ab-amenity-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .vp-ab-copy-col {
            display: contents;
        }
        .vp-ab-copy-col > * {
            order: 1;
        }
        .vp-ab-collage {
            order: 2;
        }
        .vp-ab-cta-row {
            order: 3;
            margin-top: 4px;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        .vp-ab-btn-gold {
            width: 100%;
        }
        .vp-ab-btn-text {
            text-align: center;
            align-self: center;
        }
        .vp-ab-form-head,
        .vp-ab-form-body {
            padding: 18px;
        }
        .vp-ab-rev-card {
            padding: 22px 20px;
        }
        .vp-ab-trust-bar,
        .vp-ab-form-grid-2 {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .vp-ab-trust-item {
            padding-right: 0;
            padding-bottom: 10px;
            border-right: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .vp-ab-trust-item:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const els = document.querySelectorAll('.vp-ab-reveal');
    if (!('IntersectionObserver' in window)) {
        els.forEach(el => el.classList.add('is-visible'));
        return;
    }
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
    }, { threshold: 0.1, rootMargin: '0px 0px -24px 0px' });
    els.forEach(el => obs.observe(el));

    // Guestbook Slider
    const track = document.getElementById('vpAbRevTrack');
    const viewport = document.getElementById('vpAbRevViewport');
    const prevBtn = document.getElementById('vpAbRevPrev');
    const nextBtn = document.getElementById('vpAbRevNext');
    const counter = document.getElementById('vpAbRevCounter');
    const dotsWrap = document.getElementById('vpAbRevDots');
    if (track && track.children.length > 1) {
        const total = track.children.length;
        let idx = 0;
        let autoTimer = null;

        const goTo = (n) => {
            idx = (n + total) % total;
            track.style.transform = 'translate3d(-' + (idx * 100) + '%, 0, 0)';
            if (counter) {
                counter.textContent = String(idx + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
            }
            if (dotsWrap) {
                dotsWrap.querySelectorAll('.vp-ab-dot').forEach((d, i) => {
                    d.classList.toggle('is-active', i === idx);
                });
            }
        };

        const startAuto = () => {
            stopAuto();
            autoTimer = setInterval(() => goTo(idx + 1), 5000);
        };
        const stopAuto = () => {
            if (autoTimer) clearInterval(autoTimer);
        };

        prevBtn?.addEventListener('click', () => { goTo(idx - 1); startAuto(); });
        nextBtn?.addEventListener('click', () => { goTo(idx + 1); startAuto(); });
        dotsWrap?.querySelectorAll('.vp-ab-dot').forEach(dot => {
            dot.addEventListener('click', () => {
                goTo(parseInt(dot.dataset.slide || '0', 10));
                startAuto();
            });
        });

        let touchX = 0;
        viewport?.addEventListener('touchstart', (e) => { touchX = e.touches[0].clientX; stopAuto(); }, { passive: true });
        viewport?.addEventListener('touchend', (e) => {
            const dx = e.changedTouches[0].clientX - touchX;
            if (Math.abs(dx) > 40) goTo(dx < 0 ? idx + 1 : idx - 1);
            startAuto();
        }, { passive: true });

        viewport?.addEventListener('mouseenter', stopAuto);
        viewport?.addEventListener('mouseleave', startAuto);
        startAuto();
    }
});
</script>
@endpush
