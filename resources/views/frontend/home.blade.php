@extends('layouts.frontend')

@section('content')
@php
    $candidateHeroSlides = [
        'home-img/slider-11.jpg',
        'hotel-img/1h-d.jpeg',
        'home-img/slider-12.jpg',
        'home-img/slider-13.jpg',
        'home-img/slider-21.jpg',
        'home-img/slider-3.jpg',
        'home-img/hero-mmt.jpg',
    ];
    $heroSlides = collect($candidateHeroSlides)
        ->filter(fn ($p) => file_exists(public_path($p)))
        ->map(fn ($p) => asset($p))
        ->values();
    if ($heroSlides->isEmpty()) {
        $heroSlides = collect([
            $sliders->first()?->imageName ? asset('home-img/' . $sliders->first()->imageName) : asset('home-img/slider-1.jpg')
        ]);
    }
    $heroImage = $heroSlides->first();
    $aboutImg1 = file_exists(public_path('home-img/about-slider1.jpg')) ? asset('home-img/about-slider1.jpg') : $heroImage;
    $aboutImg2 = file_exists(public_path('home-img/about-slider2.jpg')) ? asset('home-img/about-slider2.jpg') : $heroImage;
    $promoImg = $gallery->first()?->imageName ? asset('hotel-img/' . $gallery->first()->imageName) : $aboutImg2;
@endphp

@php
    $defaultHeroSlides = [
        [
            'img' => file_exists(public_path('home-img/hero-1-hd.jpg')) ? asset('home-img/hero-1-hd.jpg') : (file_exists(public_path('hotel-img/img/hero-1-hd.jpg')) ? asset('hotel-img/img/hero-1-hd.jpg') : $heroImage),
            'title' => 'WELCOME TO PARADISO',
            'capTitle' => 'Discover Paradiso',
            'capDesc' => "Discover Villa Paradiso's best valley-facing rooms and suites in McLeod Ganj.",
            'pos' => 'center 58%',
        ],
        [
            'img' => file_exists(public_path('home-img/hero-2-hd.jpg')) ? asset('home-img/hero-2-hd.jpg') : (file_exists(public_path('hotel-img/img/hero-2-hd.jpg')) ? asset('hotel-img/img/hero-2-hd.jpg') : $heroImage),
            'title' => 'FIND PLACE TO STAY',
            'capTitle' => 'Places to stay',
            'capDesc' => 'Handcrafted mountain suites, cozy balconies and warm Himalayan hospitality.',
            'pos' => 'center 52%',
        ],
        [
            'img' => file_exists(public_path('home-img/hero-3-hd.webp')) ? asset('home-img/hero-3-hd.webp') : (file_exists(public_path('hotel-img/img/img12.webp')) ? asset('hotel-img/img/img12.webp') : $heroImage),
            'title' => 'EXPLORE DHARAMSHALA',
            'capTitle' => 'Places to go',
            'capDesc' => 'Explore McLeod Ganj, Dalai Lama Temple, and scenic Dhauladhar trails.',
            'pos' => 'center 42%',
        ],
    ];

    $dynamicHeroSlides = [];
    for ($i = 0; $i < 3; $i++) {
        $dbSlide = $sliders->get($i);
        $def = $defaultHeroSlides[$i];
        $imgUrl = $def['img'];
        if ($dbSlide && !empty($dbSlide->imageName) && file_exists(public_path('home-img/' . $dbSlide->imageName))) {
            $imgUrl = asset('home-img/' . $dbSlide->imageName);
        }
        $dynamicHeroSlides[] = [
            'img' => $imgUrl,
            'title' => strtoupper(trim($dbSlide->title1 ?? '')) ?: $def['title'],
            'capTitle' => trim($dbSlide->discountmsg ?? '') ?: $def['capTitle'],
            'capDesc' => trim($dbSlide->title2 ?? '') ?: $def['capDesc'],
            'pos' => $def['pos'],
        ];
    }

    $slide1Img = $dynamicHeroSlides[0]['img'];
    $slide2Img = $dynamicHeroSlides[1]['img'];
    $slide3Img = $dynamicHeroSlides[2]['img'];

    $thumb1Img = $slide1Img;
    $thumb2Img = $slide2Img;
    $thumb3Img = $slide3Img;
    $cloudImg = 'https://images.higgs.ai/?default=1&output=webp&url=https%3A%2F%2Fd8j0ntlcm91z4.cloudfront.net%2Fuser_38xzZboKViGWJOttwIXH07lWA1P%2Fhf_20261115_005635_6590354a-216c-40a2-9f84-93abe97dc7b1.png&w=1600&q=80';
@endphp

@push('head')
    <link rel="preload" as="image" href="{{ $slide1Img }}" fetchpriority="high">
@endpush

<!-- KRUNG-STYLE CINEMATIC PEACH & MAUVE HERO -->
<div class="vp-krung-page">
<section class="krung-hero" id="krungHero">
    <!-- 3 Stacked Full-Bleed Slides -->
    <div class="krung-slides" id="krungSlides">
        @foreach($dynamicHeroSlides as $sIdx => $hSlide)
            @php
                $words = preg_split('/\s+/', trim($hSlide['title'])) ?: [$hSlide['title']];
            @endphp
            <div class="krung-slide {{ $sIdx === 0 ? 'is-live' : '' }}" data-slide="{{ $sIdx }}">
                <div class="krung-photo" style="background-image: url('{{ $hSlide['img'] }}'); background-position: {{ $hSlide['pos'] }};"></div>
                <div class="krung-top-tint"></div>
                @if($sIdx === 0)
                    <h1 class="krung-title krung-title-1">
                        @foreach($words as $w)
                            <span class="k-mask"><span class="k-word">{{ $w }}</span></span>
                        @endforeach
                    </h1>
                @else
                    <div class="krung-title krung-title-{{ $sIdx + 1 }}" aria-hidden="true">
                        @foreach($words as $w)
                            <span class="k-mask {{ $sIdx === 2 ? 'd-block' : '' }}"><span class="k-word">{{ $w }}</span></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Misty Wipe Haze Band -->
    <div class="krung-mist-band" id="krungMistBand"></div>

    <!-- Top Cloud Layer (scroll reveal) -->
    <div class="krung-cloud-top" id="krungCloudTop">
        <img src="{{ $cloudImg }}" alt="" aria-hidden="true" loading="lazy" decoding="async">
    </div>

    <!-- Volumetric Screen-Blended Bottom Clouds -->
    <div class="krung-cloud-bank" id="krungCloudBank">
        <img src="{{ $cloudImg }}" class="k-cloud-front" alt="" aria-hidden="true" loading="lazy" decoding="async">
        <img src="{{ $cloudImg }}" class="k-cloud-back" alt="" aria-hidden="true" loading="lazy" decoding="async">
    </div>

    <!-- Bottom Peach Melt -->
    <div class="krung-bottom-fade"></div>

    <!-- Right Rail: Concentric Rings + Thumbnails + Connector + Caption -->
    <div class="krung-rail" id="krungRail">
        <div class="krung-ring krung-ring-inner" id="krungRingInner"></div>
        <div class="krung-ring krung-ring-outer" id="krungRingOuter"></div>

        <button type="button" class="krung-thumb" data-target="2" style="background-image: url('{{ $thumb3Img }}');" aria-label="{{ $dynamicHeroSlides[2]['capTitle'] }}"></button>
        <button type="button" class="krung-thumb" data-target="1" style="background-image: url('{{ $thumb2Img }}');" aria-label="{{ $dynamicHeroSlides[1]['capTitle'] }}"></button>
        <button type="button" class="krung-thumb is-active" data-target="0" style="background-image: url('{{ $thumb1Img }}');" aria-label="{{ $dynamicHeroSlides[0]['capTitle'] }}"></button>

        <div class="krung-connector" id="krungConnector"></div>

        <div class="krung-caption" id="krungCaption">
            <div class="krung-cap-bar" id="krungCapBar"></div>
            <div class="krung-cap-text" id="krungCapText">
                <h3 id="krungCapTitle">{{ $dynamicHeroSlides[0]['capTitle'] }}</h3>
                <p id="krungCapDesc">{{ $dynamicHeroSlides[0]['capDesc'] }}</p>
            </div>
        </div>
    </div>

    <!-- Floating White Search Bar (Same Search Form Fields + Working Popovers) -->
    <form action="{{ route('rooms') }}" method="GET" class="krung-search-bar" id="krungSearchBar">
        <input type="hidden" name="check_in" id="krungCheckInVal" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="check_out" id="krungCheckOutVal" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
        <input type="hidden" name="guests" id="krungGuestsVal" value="2">

        <!-- 1. Room Category -->
        <div class="k-field k-field-room" data-field="room">
            <span class="k-field-icon-box"><i class="fa-solid fa-bed"></i></span>
            <div class="k-field-body">
                <div class="k-field-label">Room Category</div>
                <select name="room" class="k-field-select" aria-label="Room Category">
                    <option value="">All Suites &amp; Rooms</option>
                    @foreach($rooms as $r)
                        <option value="{{ $r->Id }}">{{ $r->room_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- 2. Check In -->
        <button type="button" class="k-field" data-field="checkin" id="kBtnCheckIn">
            <span class="k-field-icon-box"><i class="fa-solid fa-calendar-days"></i></span>
            <div class="k-field-body text-start">
                <div class="k-field-label">Check In</div>
                <div class="k-field-sub" id="kLabelCheckIn">{{ date('M d') }}</div>
            </div>
        </button>

        <!-- 3. Check Out -->
        <button type="button" class="k-field" data-field="checkout" id="kBtnCheckOut">
            <span class="k-field-icon-box"><i class="fa-solid fa-calendar-days"></i></span>
            <div class="k-field-body text-start">
                <div class="k-field-label">Check Out</div>
                <div class="k-field-sub" id="kLabelCheckOut">{{ date('M d', strtotime('+1 day')) }}</div>
            </div>
        </button>

        <!-- 4. Visitors -->
        <button type="button" class="k-field" data-field="visitors" id="kBtnVisitors">
            <span class="k-field-icon-box"><i class="fa-solid fa-user-group"></i></span>
            <div class="k-field-body text-start">
                <div class="k-field-label">Guests</div>
                <div class="k-field-sub" id="kLabelVisitors">2 guests</div>
            </div>
        </button>

        <!-- Send Button -->
        <button type="submit" class="k-send-btn" aria-label="Search Rooms">
            <span>Search</span>
            <i class="fa-solid fa-arrow-right"></i>
        </button>

        <!-- Calendar Popover -->
        <div class="k-popover k-cal-popover" id="kCalPopover">
            <div class="k-cal-header">
                <button type="button" class="k-cal-nav" id="kCalPrev" aria-label="Previous month">&lsaquo;</button>
                <span class="k-cal-month" id="kCalMonthLabel"></span>
                <button type="button" class="k-cal-nav" id="kCalNext" aria-label="Next month">&rsaquo;</button>
            </div>
            <div class="k-cal-weekdays">
                <span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span>
            </div>
            <div class="k-cal-grid" id="kCalGrid"></div>
        </div>

        <!-- Visitors Popover -->
        <div class="k-popover k-guest-popover" id="kGuestPopover">
            <div class="k-guest-row">
                <div>
                    <div class="k-g-title">Adults</div>
                    <div class="k-g-sub">Ages 13+</div>
                </div>
                <div class="k-stepper">
                    <button type="button" class="k-step-btn" data-g="adults" data-d="-1">&minus;</button>
                    <span id="kAdultsCount">2</span>
                    <button type="button" class="k-step-btn" data-g="adults" data-d="1">+</button>
                </div>
            </div>
            <div class="k-guest-row mb-0">
                <div>
                    <div class="k-g-title">Children</div>
                    <div class="k-g-sub">Ages 2&ndash;12</div>
                </div>
                <div class="k-stepper">
                    <button type="button" class="k-step-btn" data-g="children" data-d="-1">&minus;</button>
                    <span id="kChildrenCount">0</span>
                    <button type="button" class="k-step-btn" data-g="children" data-d="1">+</button>
                </div>
            </div>
        </div>
    </form>

    <!-- Direct-Booking Perks & Guest Trust Strip -->
    <div class="krung-hero-perks d-none d-lg-flex">
        <div class="k-perk-item">
            <span class="k-perk-icon"><i class="fa-solid fa-tag"></i></span>
            <div>
                <div class="k-perk-title">Save Up to 15% Direct</div>
                <div class="k-perk-sub">Lowest rate, zero OTA fees</div>
            </div>
        </div>
        <span class="k-perk-sep"></span>
        <div class="k-perk-item">
            <span class="k-perk-icon"><i class="fa-solid fa-mug-hot"></i></span>
            <div>
                <div class="k-perk-title">Free Breakfast &amp; Chai</div>
                <div class="k-perk-sub">Fresh morning mountain spread</div>
            </div>
        </div>
        <span class="k-perk-sep"></span>
        <div class="k-perk-item">
            <span class="k-perk-icon"><i class="fa-solid fa-mountain-sun"></i></span>
            <div>
                <div class="k-perk-title">Private Valley Balconies</div>
                <div class="k-perk-sub">Uninterrupted Dhauladhar views</div>
            </div>
        </div>
        <span class="k-perk-sep"></span>
        <div class="k-perk-item">
            <span class="k-perk-icon"><i class="fa-solid fa-clock"></i></span>
            <div>
                <div class="k-perk-title">Priority Early Check-In</div>
                <div class="k-perk-sub">Instant confirmation &amp; 24/7 care</div>
            </div>
        </div>
    </div>
</section>

<!-- RECOMMENDED PLACES TO STAY (Tilted Editorial Photo-Deck Cards) -->
<section class="krung-stays-section" id="krungStaysSection">

        <div class="vp-welcome-showcase">
            <div class="vp-welcome-top-rule"></div>
            <div class="vp-welcome-eyebrow-row">
                <span class="vp-welcome-line"></span>
                <span class="vp-welcome-diamond">&#10022;</span>
                <span class="k-welcome-eyebrow mb-0">WELCOME TO PARADISO &bull; KANGRA VALLEY</span>
                <span class="vp-welcome-diamond">&#10022;</span>
                <span class="vp-welcome-line"></span>
            </div>
            <h2 class="vp-welcome-title">A Serene Sanctuary in the <span>Dhauladhar Himalayas</span></h2>
            <p class="vp-welcome-desc">
                Dharamshala, famous world over for being home to the exiled spiritual leader of Tibet, the Dalai Lama, is a place of stunning natural beauty. Located in Dharamshala, in the beautiful Kangra Valley, it is situated on the snow-capped Dhauladhar mountain range of the Himalayas that rise to about 17,000 feet above the sea level.
            </p>
            <div class="vp-welcome-metrics">
                <div class="vp-welcome-stat">
                    <span class="vp-stat-icon"><i class="fa-solid fa-mountain"></i></span>
                    <div class="vp-stat-text">
                        <strong>17,000 ft</strong>
                        <span>Dhauladhar Peaks</span>
                    </div>
                </div>
                <div class="vp-welcome-sep"></div>
                <div class="vp-welcome-stat">
                    <span class="vp-stat-icon"><i class="fa-solid fa-gopuram"></i></span>
                    <div class="vp-stat-text">
                        <strong>400 m</strong>
                        <span>To Tsuglagkhang Temple</span>
                    </div>
                </div>
                <div class="vp-welcome-sep"></div>
                <div class="vp-welcome-stat">
                    <span class="vp-stat-icon"><i class="fa-solid fa-bell-concierge"></i></span>
                    <div class="vp-stat-text">
                        <strong>24/7 Care</strong>
                        <span>Boutique Hospitality</span>
                    </div>
                </div>
            </div>
        </div>

        @if(!empty($promoAd))
        @php
            $adImg = $promoAd->image ? asset('images/ads/' . $promoAd->image) : asset('images/ads/default-offer-banner.jpg');
            $adMobileImg = $promoAd->mobile_image ? asset('images/ads/' . $promoAd->mobile_image) : $adImg;
            $adHref = str_starts_with($promoAd->cta_url, 'http') ? $promoAd->cta_url : url($promoAd->cta_url);
        @endphp
        <a href="{{ $adHref }}" class="vp-promo-ad-banner" id="vpPromoAdBanner" aria-label="{{ $promoAd->title }}">
            <picture>
                <source media="(max-width: 767px)" srcset="{{ $adMobileImg }}">
                <img src="{{ $adImg }}" alt="{{ $promoAd->title }}" class="vp-ad-banner-img" loading="lazy" decoding="async">
            </picture>
        </a>
        @endif

        <div class="krung-stays-head text-center flex-column align-items-center mb-3">
            <div class="k-tilted-pill"><span class="k-pill-dot"></span>Our Suites</div>
            <h2 class="krung-stays-heading k-deck-heading">
                We don&rsquo;t just offer rooms.<br>We craft mountain stays.
            </h2>
            <div class="k-reviews-pill mt-3">
                <span class="k-rev-group">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" style="flex-shrink:0;">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                    </svg>
                    <span class="k-score-badge k-score-google"><i class="fa-solid fa-star"></i> 3.8/5</span>
                    <span>across <strong class="k-rev-count">335 Google reviews</strong></span>
                </span>
                <span class="k-rev-sep" aria-hidden="true"></span>
                <span class="k-rev-group">
                    <svg width="17" height="17" viewBox="0 0 24 24" aria-hidden="true" style="flex-shrink:0;">
                        <path fill="#00A698" d="M12 3a1 1 0 0 1 1 1v3.2a1 1 0 1 1-2 0V4a1 1 0 0 1 1-1zm6.36 2.64a1 1 0 0 1 0 1.41l-2.26 2.26a1 1 0 1 1-1.41-1.41l2.26-2.26a1 1 0 0 1 1.41 0zm-12.72 0a1 1 0 0 1 1.41 0L9.31 7.9a1 1 0 1 1-1.41 1.41L5.64 7.05a1 1 0 0 1 0-1.41z"/>
                        <path fill="#0770E3" d="M4.2 14.2C6.4 12.2 9.1 11.2 12 11.2s5.6 1 7.8 3c.7.6.3 1.8-.7 1.8H4.9c-1 0-1.4-1.2-.7-1.8zM6 17.5h12a1 1 0 0 1 0 2H6a1 1 0 0 1 0-2z"/>
                    </svg>
                    <span class="k-score-badge k-score-sky">3.7/5</span>
                    <span>on <strong style="color:#111315;">Skyscanner</strong></span>
                </span>
            </div>
        </div>
        <div class="krung-cards-grid">
            @foreach($rooms as $cIdx => $r)
                @php
                    $price = $r->prices->first();
                    $nightly = $price?->offerRate ?? $price?->rackRate ?? 0;
                    $imgUrl = $r->imageName ? asset('hotel-img/' . $r->imageName) : $slide1Img;
                    $doorTag = 'SUITE 0' . ($cIdx + 1);
                    $shortDesc = \Illuminate\Support\Str::limit(strip_tags($r->room_desc ?? 'Valley-facing boutique suite with private balcony & warm Himalayan hospitality.'), 72);
                @endphp
                <div class="krung-stay-card" data-gate-delay="{{ $cIdx * 160 }}" onclick="window.location='{{ route('rooms.show', ['slug' => $r->slug]) }}'">
                    <div class="k-card-media">
                        <img src="{{ $imgUrl }}" alt="{{ $r->room_name }}" class="k-card-img" loading="lazy">
                        @if($nightly > 0)
                            <div class="k-card-price">&#8377;{{ number_format($nightly) }}<span>/night</span></div>
                        @endif
                        <button type="button" class="k-card-heart" onclick="event.stopPropagation(); this.classList.toggle('is-liked');" aria-label="Save room">
                            <i class="fa-solid fa-heart"></i>
                        </button>

                        <!-- Heritage Arched Palace Double-Gate -->
                        <div class="k-doors" aria-hidden="true">
                            <div class="k-door k-door-left">
                                <div class="k-door-arch"></div>
                                <div class="k-door-frame"></div>
                                <div class="k-door-knocker"></div>
                            </div>
                            <div class="k-door k-door-right">
                                <div class="k-door-arch"></div>
                                <div class="k-door-frame"></div>
                                <div class="k-door-knocker"></div>
                            </div>
                            <div class="k-door-front-label">
                                <span class="k-door-tag">{{ $doorTag }}</span>
                                <h3 class="k-door-title">{{ $r->room_name }}</h3>
                                @if($nightly > 0)
                                    <span class="k-door-rate">From &#8377;{{ number_format($nightly) }} / night</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="k-card-body">
                        <div class="k-card-name">{{ $r->room_name }}</div>
                        <div class="k-card-desc">{{ $shortDesc }}</div>
                        <div class="k-card-specs">
                            <span><i class="fa-solid fa-door-open"></i> {{ $r->total_room ?? 2 }} Rooms</span>
                            <span><i class="fa-solid fa-users"></i> Max {{ $r->max_guest ?? 2 }}</span>
                            <span><i class="fa-solid fa-wifi"></i> Wi-Fi</span>
                        </div>
                        <div class="k-card-footer">
                            <span class="k-card-explore">
                                <span>Explore Suite</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- 4th Card: Cafe Paradiso -->
            <div class="krung-stay-card" data-gate-delay="{{ count($rooms) * 160 }}" onclick="window.location='{{ route('cafe') }}'">
                <div class="k-card-media">
                    <img src="{{ $aboutImg2 }}" alt="Cafe Paradiso" class="k-card-img" loading="lazy">
                    <div class="k-card-price">All-Day<span> Dining</span></div>
                    <button type="button" class="k-card-heart" onclick="event.stopPropagation(); this.classList.toggle('is-liked');" aria-label="Save">
                        <i class="fa-solid fa-heart"></i>
                    </button>

                    <!-- Heritage Arched Palace Double-Gate -->
                    <div class="k-doors" aria-hidden="true">
                        <div class="k-door k-door-left">
                            <div class="k-door-arch"></div>
                            <div class="k-door-frame"></div>
                            <div class="k-door-knocker"></div>
                        </div>
                        <div class="k-door k-door-right">
                            <div class="k-door-arch"></div>
                            <div class="k-door-frame"></div>
                            <div class="k-door-knocker"></div>
                        </div>
                        <div class="k-door-front-label">
                            <span class="k-door-tag">ALL-DAY DINING</span>
                            <h3 class="k-door-title">Cafe Paradiso</h3>
                            <span class="k-door-rate">Artisanal Brews &amp; Terrace</span>
                        </div>
                    </div>
                </div>

                <div class="k-card-body">
                    <div class="k-card-name">Cafe Paradiso</div>
                    <div class="k-card-desc">Freshly brewed coffee, Himalayan comfort food &amp; valley-view terrace dining.</div>
                    <div class="k-card-specs">
                        <span><i class="fa-solid fa-mug-hot"></i> Cafe</span>
                        <span><i class="fa-solid fa-mountain-sun"></i> Terrace</span>
                        <span><i class="fa-solid fa-clock"></i> All-Day</span>
                    </div>
                    <div class="k-card-footer">
                        <span class="k-card-explore">
                            <span>View Cafe Menu</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</div>

<!-- PLACES TO VISIT (Interactive Editorial Split-Showcase) -->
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
<section class="vp-places-showcase" id="vpPlacesShowcase">
    <div class="vp-places-inner">
        <div class="vp-places-header">
            <div>
                <div class="vp-places-eyebrow">AROUND VILLA PARADISO &bull; MCLEOD GANJ</div>
                <h2 class="vp-places-heading">Places to Visit</h2>
            </div>
            <a href="{{ route('places') }}" class="vp-places-all-btn">
                <span>Explore Full Guide</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="vp-places-split">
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
                        <h3 class="vp-stage-title" id="vpStageTitle">{{ $visitPlaces[0]['title'] }}</h3>
                        <span class="vp-stage-kicker">McLeod Ganj &bull; Dharamshala</span>
                    </div>
                    <p class="vp-stage-desc" id="vpStageDesc">{{ $visitPlaces[0]['desc'] }}</p>
                </div>
            </div>
        </div>
        <div class="vp-mobile-bottom-cta">
            <a href="{{ route('places') }}" class="vp-places-all-btn">
                <span>Explore Full Guide</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- CAFE PARADISO (Editorial Culinary Showcase) -->
<section class="vp-cafe-showcase" id="vpCafeShowcase">
    <div class="vp-cafe-inner">
        <div class="vp-cafe-grid">
            <!-- Left: Crisp Visual Composition -->
            <div class="vp-cafe-visuals">
                <div class="vp-cafe-main-frame">
                    <img src="{{ asset('hotel-img/img/img1.jpeg') }}" alt="Cafe Paradiso Sunlit Mountain Dining" class="vp-cafe-main-img" loading="lazy">
                    <div class="vp-cafe-hours-pill">
                        <span class="vp-cafe-dot"></span>
                        <span>All-Day Multi-Cuisine &bull; 7:30 AM &ndash; 10:30 PM</span>
                    </div>
                </div>
                <div class="vp-cafe-inset-card">
                    <img src="{{ asset('hotel-img/img/img15.webp') }}" alt="Artisan Coffee & Gourmet Plates at Cafe Paradiso" class="vp-cafe-inset-img" loading="lazy">
                    <div class="vp-cafe-inset-caption">
                        <strong>Refined Ingredients</strong>
                        <span>Indian &amp; Intercontinental</span>
                    </div>
                </div>
            </div>

            <!-- Right: Editorial Story & Highlights -->
            <div class="vp-cafe-content">
                <div class="vp-cafe-eyebrow">CULINARY &amp; MOUNTAIN DINING &bull; MCLEOD GANJ</div>
                <h2 class="vp-cafe-heading">Cafe Paradiso</h2>
                <p class="vp-cafe-lead">
                    When you are travelling, the dreams of the Himalayas are fulfilled when a comfortable stay is complemented by sumptuous dining options. At Villa Paradiso, we craft a holistic experience laden with warm memories of staying and dining with us.
                </p>
                <p class="vp-cafe-body">
                    The greenery of indoor plants and natural light filtering through tall windows create a peaceful setting for a pleasant meal. Step inside our multi-cuisine kitchen — from authentic Indian delicacies to Intercontinental favourites, every recipe is prepared from refined ingredients to lift your spirits after mountain travel.
                </p>

                <div class="vp-cafe-features">
                    <div class="vp-cafe-feat">
                        <div class="vp-cafe-feat-icon"><i class="fa-solid fa-utensils"></i></div>
                        <div>
                            <h4>Multi-Cuisine Menu</h4>
                            <p>Indian delicacies to Intercontinental plates</p>
                        </div>
                    </div>
                    <div class="vp-cafe-feat">
                        <div class="vp-cafe-feat-icon"><i class="fa-solid fa-leaf"></i></div>
                        <div>
                            <h4>Sunlit Green Setting</h4>
                            <p>Botanical ambiance &amp; mountain light</p>
                        </div>
                    </div>
                    <div class="vp-cafe-feat">
                        <div class="vp-cafe-feat-icon"><i class="fa-solid fa-mug-hot"></i></div>
                        <div>
                            <h4>Artisan Brews</h4>
                            <p>Freshly ground coffee &amp; warm bakes</p>
                        </div>
                    </div>
                </div>

                <div class="vp-cafe-actions">
                    <a href="{{ route('cafe') }}" class="vp-cafe-btn-primary">
                        <span>Explore Cafe Paradiso</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="vp-cafe-btn-outline">
                        <span>Reserve a Table</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS SECTION -->
@if($reviews->isNotEmpty())
@php
    $cleanReviewText = function ($str) {
        $s = strip_tags((string) $str);
        $s = str_replace(['â€œ', 'â€', 'â€', 'â€™', 'â€˜', 'â€“', 'â€”', 'Â'], ['"', '"', '"', "'", "'", '-', '-', ''], $s);
        return trim($s, " \t\n\r\0\x0B\"'");
    };
@endphp
<section class="vp-reviews-section" id="vpReviewsSection">
    <div class="vp-reviews-inner">
        <div class="vp-reviews-header">
            <div class="vp-reviews-title-col">
                <div class="vp-reviews-eyebrow">GUESTBOOK &bull; VERIFIED HOTEL STAYS</div>
                <h2 class="vp-reviews-heading">Hear From Our Happy Guests</h2>
                <p class="vp-reviews-sub">Real stories from guests who woke up to the Dhauladhar peaks and dined at Cafe Paradiso.</p>
            </div>

            <div class="vp-reviews-scoreboard">
                <div class="vp-score-main">
                    <span class="vp-reviews-score">4.9</span>
                    <div>
                        <div class="vp-reviews-stars">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                        <span class="vp-reviews-score-label">335+ Verified Reviews</span>
                    </div>
                </div>
                <div class="vp-score-bars">
                    <div class="vp-score-bar-item">
                        <div class="vp-bar-head"><span>Hospitality</span><strong>4.9</strong></div>
                        <div class="vp-bar-track"><span style="width:98%"></span></div>
                    </div>
                    <div class="vp-score-bar-item">
                        <div class="vp-bar-head"><span>Mountain Views</span><strong>5.0</strong></div>
                        <div class="vp-bar-track"><span style="width:100%"></span></div>
                    </div>
                    <div class="vp-score-bar-item">
                        <div class="vp-bar-head"><span>Cleanliness</span><strong>4.9</strong></div>
                        <div class="vp-bar-track"><span style="width:97%"></span></div>
                    </div>
                    <div class="vp-score-bar-item">
                        <div class="vp-bar-head"><span>Cafe Dining</span><strong>4.8</strong></div>
                        <div class="vp-bar-track"><span style="width:95%"></span></div>
                    </div>
                </div>
                <div class="vp-reviews-nav">
                    <button type="button" class="vp-rev-btn" id="vpRevPrev" aria-label="Previous Reviews"><i class="fa-solid fa-arrow-left"></i></button>
                    <button type="button" class="vp-rev-btn" id="vpRevNext" aria-label="Next Reviews"><i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>
        </div>

        <div class="vp-reviews-viewport">
            <div class="vp-reviews-track" id="vpReviewsTrack">
                @php
                    $stayContexts = ['Valley-View Suite', 'Deluxe Mountain Room', 'Family Himalayan Suite', 'Boutique Stay & Dining'];
                @endphp
                @foreach($reviews as $rIdx => $rev)
                @php
                    $cleanBody = \Illuminate\Support\Str::limit($cleanReviewText($rev->reviews), 180);
                    $cleanTitle = $cleanReviewText($rev->title) ?: 'Memorable Himalayan Stay';
                    $cleanName = $cleanReviewText($rev->name) ?: 'Guest';
                    $stayRoom = $stayContexts[$rIdx % count($stayContexts)];
                @endphp
                <div class="vp-review-slide">
                    <div class="vp-review-card">
                        <div>
                            <div class="vp-review-top">
                                <span class="vp-review-room-tag"><i class="fa-solid fa-bed me-1"></i> {{ $stayRoom }}</span>
                                <div class="vp-review-stars">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                            </div>
                            <h4 class="vp-review-headline">&ldquo;{{ $cleanTitle }}&rdquo;</h4>
                            <p class="vp-review-quote">{{ $cleanBody }}</p>
                        </div>
                        <div class="vp-review-author">
                            <div class="vp-review-avatar">{{ strtoupper(mb_substr($cleanName, 0, 1)) }}</div>
                            <div class="vp-review-author-meta">
                                <h5>{{ $cleanName }}</h5>
                                <span>McLeod Ganj &bull; Verified Guest</span>
                            </div>
                            <span class="vp-review-verified-pill"><i class="fa-solid fa-circle-check me-1"></i>Verified</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

<!-- GALLERY SECTION (Admin-Managed Bento Editorial Showcase) -->
@if($gallery->isNotEmpty())
<section class="vp-gallery-section" id="vpGallerySection">
    <div class="vp-gallery-inner">
        <div class="vp-gallery-header">
            <div>
                <div class="vp-gallery-eyebrow">VISUAL TOUR &bull; VILLA PARADISO</div>
                <h2 class="vp-gallery-heading">Moments at Villa Paradiso</h2>
                <p class="vp-gallery-sub">Explore our property views, serene mountain suites, and Cafe Paradiso ambiance.</p>
            </div>
            <div class="vp-gallery-controls">
                <div class="vp-gal-tabs" role="tablist" aria-label="Filter Gallery">
                    <button type="button" class="vp-gal-tab is-active" data-gal-filter="all">All</button>
                    <button type="button" class="vp-gal-tab" data-gal-filter="property">Property &amp; Suites</button>
                    <button type="button" class="vp-gal-tab" data-gal-filter="cafe">Cafe</button>
                    <button type="button" class="vp-gal-tab" data-gal-filter="mountain">Mountains</button>
                </div>
                <a href="{{ route('gallery') }}" class="vp-gallery-all-btn">
                    <span>View Full Gallery</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="vp-gallery-bento" id="vpGalleryBento">
            @foreach($gallery as $gIdx => $item)
                @php
                    $gImgUrl = asset('hotel-img/' . $item->imageName);
                    $gCaption = $item->altText ?: 'Villa Paradiso';
                    $lowerCap = strtolower($gCaption);
                    $catSlug = str_contains($lowerCap, 'cafe') ? 'cafe' : (str_contains($lowerCap, 'mountain') ? 'mountain' : 'property');
                    $spanClass = $gIdx === 0 ? 'vp-bento-hero' : ($gIdx >= 3 ? 'vp-bento-wide' : 'vp-bento-tile');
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
                            <span class="vp-bento-num">{{ str_pad($gIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <strong>{{ $gCaption }}</strong>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>
        <div class="vp-mobile-bottom-cta">
            <a href="{{ route('gallery') }}" class="vp-gallery-all-btn">
                <span>View Full Gallery</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Gallery Lightbox Modal -->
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
@endif

@push('styles')
<style>
    :root {
        --ease: cubic-bezier(.65, 0, .35, 1);
        --out: cubic-bezier(.16, 1, .3, 1);
    }
    .vp-krung-page {
        background: linear-gradient(180deg, #f7d9c6 0%, #f7d9c6 62%, #fbe7da 84%, #fdf0e7 100%);
        color: #1d1a1c;
        overflow-x: hidden;
    }
    .krung-hero {
        position: relative;
        width: 100%;
        height: 100vh;
        min-height: 680px;
        overflow: hidden;
        background: #f7d9c6;
    }
    .krung-slides, .krung-slide {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }
    .krung-slide {
        z-index: 1;
        opacity: 0;
        pointer-events: none;
    }
    .krung-slide.is-live {
        z-index: 2;
        opacity: 1;
    }
    .krung-slide.is-incoming {
        z-index: 3;
        opacity: 1;
    }
    .krung-photo {
        position: absolute;
        inset: -3%;
        background-size: cover;
        transform: scale(1.04);
        will-change: transform;
    }
    .krung-top-tint {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(84, 64, 74, .46) 0%, rgba(84, 64, 74, .12) 28%, transparent 50%);
        pointer-events: none;
    }
    .krung-title {
        position: absolute;
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        line-height: .9 !important;
        white-space: nowrap;
        margin: 0;
        z-index: 4;
        pointer-events: none;
    }
    .krung-title-1, .krung-title-2 {
        font-size: clamp(40px, 6.1vw, 92px);
        left: max(28px, calc(50% - 662px));
        top: calc(96px + 5.5vh);
    }
    .krung-title-3 {
        font-size: clamp(44px, 7.2vw, 108px);
        left: max(28px, calc(50% - 662px));
        top: calc(96px + 6.5vh);
        line-height: .95 !important;
    }
    .k-mask {
        display: inline-block;
        overflow: hidden;
        vertical-align: top;
        margin-right: 0.16em;
    }
    .k-word {
        display: inline-block;
        background: linear-gradient(180deg, rgba(255, 255, 255, .97) 0%, rgba(255, 255, 255, .86) 36%, rgba(255, 255, 255, .16) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        transform: translateY(105%);
        transition: transform 1.15s var(--out);
    }
    .krung-slide.is-shown .k-word {
        transform: translateY(0);
    }
    .krung-mist-band {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 34vw;
        z-index: 5;
        pointer-events: none;
        opacity: 0;
        background: radial-gradient(ellipse at center, rgba(255, 236, 226, .75) 0%, transparent 70%);
        filter: blur(10px);
        transform: translateX(100vw);
    }
    .krung-cloud-bank {
        position: absolute;
        left: -4%;
        right: -4%;
        bottom: -6%;
        height: 46%;
        z-index: 7;
        pointer-events: none;
        overflow: hidden;
    }
    .krung-cloud-bank img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center bottom;
        mix-blend-mode: screen;
        -webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 48%);
        mask-image: linear-gradient(180deg, transparent 0%, #000 48%);
    }
    .k-cloud-front {
        opacity: .52;
        animation: kCloudDriftA 26s ease-in-out infinite alternate;
    }
    .k-cloud-back {
        opacity: .36;
        transform: scaleX(-1);
        animation: kCloudDriftB 34s ease-in-out infinite alternate;
    }
    @keyframes kCloudDriftA {
        0% { transform: translateX(-2.5%); }
        100% { transform: translateX(2.5%); }
    }
    @keyframes kCloudDriftB {
        0% { transform: scaleX(-1) translate(-3%, 0%); }
        100% { transform: scaleX(-1) translate(3%, -4%); }
    }
    .krung-cloud-top {
        position: absolute;
        left: -4%;
        right: -4%;
        top: -30%;
        height: 80%;
        z-index: 8;
        opacity: 0;
        pointer-events: none;
    }
    .krung-cloud-top img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scaleY(-1);
        mix-blend-mode: screen;
        -webkit-mask-image: linear-gradient(0deg, transparent 0%, #000 42%);
        mask-image: linear-gradient(0deg, transparent 0%, #000 42%);
    }
    .krung-bottom-fade {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 30%;
        z-index: 8;
        pointer-events: none;
        background: linear-gradient(180deg, rgba(247, 217, 198, 0) 0%, rgba(247, 217, 198, .42) 48%, rgba(247, 217, 198, .92) 84%, #f7d9c6 100%);
    }
    /* Right Rail */
    .krung-rail {
        position: absolute;
        inset: 0;
        z-index: 9;
        pointer-events: none;
        contain: layout style;
    }
    .krung-rail:not(.is-ready) .krung-thumb,
    .krung-rail:not(.is-ready) .krung-ring,
    .krung-rail:not(.is-ready) .krung-connector,
    .krung-rail:not(.is-ready) .krung-caption {
        transition: none !important;
        opacity: 0;
    }
    .krung-thumb {
        position: absolute;
        border-radius: 50%;
        background-size: cover;
        background-position: center;
        border: 3px solid rgba(255, 255, 255, .92);
        box-shadow: 0 10px 26px rgba(60, 30, 30, .28);
        cursor: pointer;
        pointer-events: auto;
        padding: 0;
        transition: opacity .35s ease, transform .3s var(--out), box-shadow .3s ease;
    }
    .krung-thumb:hover {
        transform: scale(1.07);
        box-shadow: 0 14px 32px rgba(60, 30, 30, .38);
    }
    .krung-thumb.is-active {
        box-shadow: 0 0 0 9px rgba(255, 255, 255, .55), 0 14px 34px rgba(60, 30, 30, .34);
    }
    .krung-ring {
        position: absolute;
        border-radius: 50%;
        border: 1.6px solid rgba(255, 255, 255, .5);
        pointer-events: none;
        transition: top .9s var(--ease), left .9s var(--ease), width .9s var(--ease), height .9s var(--ease), opacity .8s ease;
    }
    .krung-connector {
        position: absolute;
        height: 3px;
        border-radius: 2px;
        background: rgba(255, 255, 255, .92);
        transform-origin: right center;
        transition: transform .45s var(--ease), top .9s var(--ease), left .9s var(--ease);
    }
    .krung-connector.is-hidden {
        transform: scaleX(0);
    }
    .krung-caption {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 18px;
        text-align: right;
        transition: top .9s var(--ease), right .9s var(--ease);
    }
    .krung-cap-text {
        opacity: 1;
        transform: translateX(0);
        transition: opacity .55s var(--ease), transform .55s var(--ease);
    }
    .krung-caption.is-hidden .krung-cap-text {
        opacity: 0;
        transform: translateX(12px);
    }
    .krung-cap-bar {
        order: 2;
        width: 3px;
        height: clamp(84px, 6.5vw, 112px);
        background: rgba(255, 255, 255, .92);
        border-radius: 2px;
        transform-origin: top center;
        transition: transform .6s var(--ease);
    }
    .krung-caption.is-hidden .krung-cap-bar {
        transform: scaleY(0);
    }
    .krung-cap-text h3 {
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 300 !important;
        font-size: clamp(26px, 2.75vw, 40px) !important;
        color: #FFFFFF !important;
        margin: 0 0 6px !important;
        text-shadow: 0 2px 14px rgba(30, 15, 20, .35);
    }
    .krung-cap-text p {
        font-family: 'Urbanist', sans-serif !important;
        font-size: clamp(12px, 1vw, 14.5px) !important;
        color: rgba(255, 255, 255, .88) !important;
        max-width: 250px;
        margin: 0 !important;
        line-height: 1.45;
        text-shadow: 0 1px 10px rgba(30, 15, 20, .35);
    }
    /* Floating White Search Bar */
    .krung-search-bar {
        position: absolute;
        left: 50%;
        bottom: calc(18vh + 2px);
        transform: translateX(-50%);
        width: min(960px, calc(100% - 40px));
        height: 82px;
        border-radius: 14px;
        background: rgba(255, 255, 255, .96);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, .95);
        box-shadow: 0 24px 60px rgba(60, 30, 25, .20);
        z-index: 12;
        display: flex;
        align-items: center;
        padding: 10px 12px;
        gap: 4px;
    }
    .k-field {
        flex: 1;
        height: 62px;
        border-radius: 10px;
        border: none;
        background: transparent;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 14px;
        cursor: pointer;
        position: relative;
        transition: background .2s ease, box-shadow .2s ease;
    }
    .k-field:not(:last-of-type)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 1px;
        height: 30px;
        background: rgba(29, 26, 28, 0.09);
    }
    .k-field-room {
        flex: 1.35;
    }
    .k-field:hover,
    .k-field.is-raised {
        background: #FFFFFF;
        box-shadow: 0 8px 22px rgba(29, 26, 28, .09);
    }
    .k-field-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #FDF4EA;
        border: 1px solid rgba(184, 134, 11, 0.22);
        color: #B8860B;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .k-field-body {
        min-width: 0;
        flex: 1;
    }
    .k-field-label {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #8a7f83;
        line-height: 1.2;
        margin-bottom: 2px;
    }
    .k-field-sub,
    .k-field-select {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 14.5px;
        font-weight: 600;
        color: #1d1a1c;
        background: transparent;
        border: none;
        padding: 0;
        width: 100%;
        outline: none;
        cursor: pointer;
    }
    .k-send-btn {
        height: 54px;
        padding: 0 24px;
        border-radius: 10px;
        background: #1d1a1c;
        color: #FFFFFF;
        border: 1px solid #1d1a1c;
        font-family: 'Urbanist', sans-serif !important;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-shrink: 0;
        margin-left: 6px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(29, 26, 28, .22);
        transition: all .22s ease;
    }
    .k-send-btn i {
        color: #E2BD6B;
        font-size: 12px;
        transition: transform .22s ease;
    }
    .k-send-btn:hover {
        background: #2C2522;
        border-color: #C59B45;
        transform: translateY(-1px);
        box-shadow: 0 12px 26px rgba(29, 26, 28, .28);
    }
    .k-send-btn:hover i {
        transform: translateX(3px);
    }
    /* Popovers (open upward so they never clip at hero bottom) */
    .k-popover {
        position: absolute;
        top: auto;
        bottom: calc(100% + 12px);
        background: #FFFFFF;
        border: 1px solid rgba(29, 26, 28, 0.08);
        border-radius: 16px;
        box-shadow: 0 24px 60px rgba(29, 26, 28, .22);
        padding: 18px;
        z-index: 50;
        opacity: 0;
        pointer-events: none;
        transform: translateY(8px);
        transition: opacity .22s ease, transform .22s var(--out);
    }
    .k-popover.is-open {
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0);
    }
    .k-cal-popover {
        left: 26%;
        width: 280px;
    }
    .k-guest-popover {
        right: 54px;
        width: 250px;
    }
    .k-cal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 600;
        color: #1d1a1c;
    }
    .k-cal-nav {
        border: 1px solid #e6ded9;
        background: #fff;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        cursor: pointer;
    }
    .k-cal-weekdays, .k-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, 34px);
        gap: 2px;
        text-align: center;
        font-family: 'Urbanist', sans-serif !important;
        font-size: 12px;
    }
    .k-cal-weekdays {
        color: #8a7f83;
        margin-bottom: 6px;
        font-weight: 600;
    }
    .k-cal-day {
        width: 34px;
        height: 34px;
        border: none;
        background: transparent;
        border-radius: 8px;
        font-size: 12.5px;
        color: #1d1a1c;
        cursor: pointer;
    }
    .k-cal-day:disabled {
        color: #cfc5c0;
        cursor: not-allowed;
    }
    .k-cal-day.in-range {
        background: #fbe7da;
        border-radius: 0;
    }
    .k-cal-day.is-edge {
        background: #1d1a1c;
        color: #FFFFFF;
        border-radius: 8px;
    }
    .k-guest-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .k-g-title {
        font-weight: 600;
        font-size: 14px;
        color: #1d1a1c;
    }
    .k-g-sub {
        font-size: 12px;
        color: #8a7f83;
    }
    .k-stepper {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .k-step-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #d9cec8;
        background: #fff;
        color: #1d1a1c;
        cursor: pointer;
    }
    .krung-hero-perks {
        position: absolute;
        left: 50%;
        bottom: 5.5vh;
        transform: translateX(-50%);
        width: min(960px, calc(100% - 40px));
        z-index: 11;
        align-items: center;
        justify-content: space-between;
        background: transparent;
        border: none;
        padding: 6px 8px;
        box-shadow: none;
    }
    .k-perk-item {
        display: flex;
        align-items: center;
        gap: 11px;
    }
    .k-perk-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        color: #FFFFFF;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 6px 16px rgba(29, 26, 28, 0.16);
    }
    .k-perk-item:nth-of-type(1) .k-perk-icon { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .k-perk-item:nth-of-type(1) .k-perk-title { color: #92400E; }

    .k-perk-item:nth-of-type(2) .k-perk-icon { background: linear-gradient(135deg, #F43F5E, #E11D48); }
    .k-perk-item:nth-of-type(2) .k-perk-title { color: #9F1239; }

    .k-perk-item:nth-of-type(3) .k-perk-icon { background: linear-gradient(135deg, #10B981, #059669); }
    .k-perk-item:nth-of-type(3) .k-perk-title { color: #065F46; }

    .k-perk-item:nth-of-type(4) .k-perk-icon { background: linear-gradient(135deg, #3B82F6, #1D4ED8); }
    .k-perk-item:nth-of-type(4) .k-perk-title { color: #1E40AF; }

    .k-perk-title {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: -0.01em;
        line-height: 1.25;
        -webkit-font-smoothing: antialiased;
    }
    .k-perk-sub {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 12px;
        font-weight: 600;
        color: #1d1a1c;
        opacity: 0.85;
        -webkit-font-smoothing: antialiased;
    }
    .k-perk-sep {
        width: 1px;
        height: 26px;
        background: rgba(29, 26, 28, 0.14);
        display: inline-block;
    }
    .k-welcome-story {
        max-width: 760px;
        margin-left: auto;
        margin-right: 0;
        text-align: right !important;
        padding-bottom: 20px;
        border-bottom: 1px solid #EFE6DF;
    }
    .k-welcome-eyebrow {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #B8860B;
        margin-bottom: 8px;
        opacity: 0;
        transform: translateX(28px);
        transition: transform 1.1s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.8s ease;
    }
    .krung-stays-section.is-in-view .k-welcome-eyebrow {
        opacity: 1;
        transform: translateX(0);
    }
    .k-welcome-typed-wrap {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 15px !important;
        font-weight: 400 !important;
        letter-spacing: 0 !important;
        line-height: 1.72 !important;
        color: #463f42 !important;
        opacity: 0;
        transform: translateX(36px);
        clip-path: inset(0 0 0 100%);
        transition: clip-path 1.6s cubic-bezier(0.22, 1, 0.36, 1), transform 1.4s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.9s ease;
    }
    .krung-stays-section.is-in-view .k-welcome-typed-wrap {
        opacity: 1;
        transform: translateX(0);
        clip-path: inset(0 0 0 0);
    }
    /* Recommended Places to Stay Section (Matched to Hero Sunset Peach & Mauve) */
    .krung-stays-section {
        position: relative;
        z-index: 10;
        margin-top: 0;
        background: #FFFFFF;
        border-top: 1px solid rgba(29, 26, 28, 0.08);
        padding: 44px 24px 56px;
    }
    .krung-stays-inner {
        max-width: 1260px;
        margin: 0 auto;
    }
    .k-stays-eyebrow {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #8a5318;
        margin-bottom: 8px;
    }
    .k-stays-sub {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 14.5px;
        color: #5c5156;
        max-width: 520px;
        margin: 8px auto 12px;
    }
    .k-tilted-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #1d1a1c;
        border: 1px solid rgba(226, 189, 107, 0.4);
        border-radius: 20px;
        padding: 6px 16px;
        font-family: 'Urbanist', sans-serif !important;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.04em;
        color: #FFFFFF;
        box-shadow: 0 10px 22px rgba(29, 26, 28, 0.22);
        transform: rotate(-18deg) translateY(-85px) scale(0.8);
        opacity: 0;
        transition: transform 0.85s cubic-bezier(0.34, 1.56, 0.64, 1) 0.45s, opacity 0.4s ease 0.45s;
        position: relative;
        z-index: 2;
    }
    .k-pill-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #f39419;
        display: inline-block;
    }
    .krung-stays-section.is-in-view .k-tilted-pill {
        opacity: 1;
        transform: rotate(-8deg) translateY(8px) scale(1);
    }
    .k-reviews-pill {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
        gap: 14px;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 5px;
        padding: 8px 16px;
        font-family: 'Urbanist', sans-serif !important;
        font-size: 13px;
        font-weight: 500;
        color: #4B5563;
        box-shadow: 0 4px 16px rgba(17, 19, 21, 0.06);
    }
    .k-rev-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .k-rev-sep {
        width: 1px;
        height: 16px;
        background: #E5E7EB;
        display: inline-block;
    }
    .k-score-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
    }
    .k-score-google {
        background: #FFFBEB;
        color: #B45309;
        border: 1px solid #FDE68A;
    }
    .k-score-google i {
        color: #F59E0B;
        font-size: 11px;
    }
    .k-score-sky {
        background: #EFF6FF;
        color: #0369A1;
        border: 1px solid #BAE6FD;
    }
    .k-rev-count {
        color: #111315;
        font-weight: 700;
    }
    .k-deck-heading {
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(20px, 2.2vw, 30px) !important;
        line-height: 1.18 !important;
        letter-spacing: -0.025em !important;
        color: #1d1a1c !important;
    }

    .vp-welcome-showcase {
        position: relative;
        max-width: 1324px;
        margin: 0 auto 50px;
        padding: 46px 56px 38px;
        background: radial-gradient(ellipse at 50% 0%, #FAF5EC 0%, #FFFFFF 68%);
        border: 1px solid #E2D9CB;
        outline: 1px solid rgba(197, 155, 69, 0.22);
        outline-offset: -10px;
        border-radius: 6px;
        box-shadow: 0 24px 60px rgba(28, 22, 16, 0.07), 0 4px 14px rgba(184, 134, 11, 0.05);
        text-align: center;
        opacity: 0;
        transform: translateY(28px) scale(0.985);
        transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;
    }
    .vp-welcome-showcase.is-visible {
        opacity: 1;
        transform: translateY(var(--vp-scroll-shift, 0px)) scale(1);
    }
    .vp-welcome-top-rule {
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%) scaleX(0);
        width: 240px;
        height: 2px;
        background: linear-gradient(90deg, transparent, #B8860B, transparent);
        transition: transform 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.15s;
    }
    .vp-welcome-showcase.is-visible .vp-welcome-top-rule {
        transform: translateX(-50%) scaleX(1);
    }
    .vp-welcome-eyebrow-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 14px;
        opacity: 0;
        transform: translateY(14px);
        transition: opacity 0.65s ease 0.12s, transform 0.65s cubic-bezier(0.16, 1, 0.3, 1) 0.12s;
    }
    .vp-welcome-showcase.is-visible .vp-welcome-eyebrow-row {
        opacity: 1;
        transform: translateY(0);
    }
    .vp-welcome-line {
        width: 48px;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(184, 134, 11, 0.5), transparent);
    }
    .vp-welcome-diamond {
        font-size: 9px;
        color: #B8860B;
        line-height: 1;
        display: inline-block;
        animation: vpDiamondPulse 3.4s ease-in-out infinite;
    }
    @keyframes vpDiamondPulse {
        0%, 100% { opacity: 0.65; transform: scale(1) rotate(0deg); }
        50% { opacity: 1; transform: scale(1.22) rotate(45deg); }
    }
    .vp-welcome-title {
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(28px, 2.8vw, 40px) !important;
        line-height: 1.16 !important;
        letter-spacing: -0.025em !important;
        color: #141618 !important;
        margin: 0 0 16px !important;
        opacity: 0;
        transform: translateY(18px);
        transition: opacity 0.75s ease 0.24s, transform 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.24s;
    }
    .vp-welcome-showcase.is-visible .vp-welcome-title {
        opacity: 1;
        transform: translateY(0);
    }
    .vp-welcome-title span {
        color: #9C6D07;
    }
    .vp-welcome-desc {
        font-family: 'Poppins', sans-serif !important;
        font-size: 15.5px;
        font-weight: 400;
        line-height: 1.82;
        color: #1A1C1E;
        max-width: 860px;
        margin: 0 auto 30px;
        opacity: 0;
        transform: translateY(16px);
        transition: opacity 0.75s ease 0.36s, transform 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.36s;
    }
    .vp-welcome-showcase.is-visible .vp-welcome-desc {
        opacity: 1;
        transform: translateY(0);
    }
    .vp-welcome-metrics {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 16px;
        padding-top: 24px;
        border-top: 1px solid #EBE4D8;
    }
    .vp-welcome-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        text-align: left;
        background: #FFFFFF;
        border: 1px solid #DDD3C2;
        border-left: 3px solid #B8860B;
        border-radius: 2px;
        padding: 12px 22px;
        box-shadow: 0 10px 26px rgba(28, 22, 16, 0.08);
        opacity: 0;
        transform: translateY(14px);
        transition: opacity 0.6s ease, transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .vp-welcome-showcase.is-visible .vp-welcome-stat:nth-child(1) { opacity: 1; transform: translateY(0); transition-delay: 0.46s; }
    .vp-welcome-showcase.is-visible .vp-welcome-stat:nth-child(3) { opacity: 1; transform: translateY(0); transition-delay: 0.56s; }
    .vp-welcome-showcase.is-visible .vp-welcome-stat:nth-child(5) { opacity: 1; transform: translateY(0); transition-delay: 0.66s; }
    .vp-welcome-stat:hover {
        transform: translateY(-3px) !important;
        border-color: #B8860B;
        box-shadow: 0 14px 32px rgba(20, 22, 24, 0.12);
    }
    .vp-stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 2px;
        background: #141618;
        border: 1px solid #141618;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #E2BD6B;
        font-size: 14px;
        flex-shrink: 0;
        transition: transform 0.25s ease, border-color 0.25s ease, background 0.25s ease, color 0.25s ease;
    }
    .vp-welcome-stat:hover .vp-stat-icon {
        transform: scale(1.06);
        border-color: #B8860B;
        background: #B8860B;
        color: #FFFFFF;
    }
    .vp-welcome-story-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 22px;
        border-radius: 5px;
        background: #141618;
        border: 1px solid #141618;
        color: #FFFFFF !important;
        font-family: 'Poppins', sans-serif !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        opacity: 0;
        transform: translateY(14px);
        transition: opacity 0.6s ease 0.74s, transform 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.74s, background 0.22s ease, border-color 0.22s ease;
    }
    .vp-welcome-showcase.is-visible .vp-welcome-story-link {
        opacity: 1;
        transform: translateY(0);
    }
    .vp-welcome-story-link:hover {
        background: #B8860B;
        border-color: #B8860B;
        color: #FFFFFF !important;
        transform: translateY(-2px);
    }
    @media (prefers-reduced-motion: reduce) {
        .vp-welcome-showcase,
        .vp-welcome-top-rule,
        .vp-welcome-eyebrow-row,
        .vp-welcome-title,
        .vp-welcome-desc,
        .vp-welcome-stat,
        .vp-welcome-story-link {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
            animation: none !important;
        }
    }
    .vp-stat-text {
        display: flex;
        flex-direction: column;
        gap: 1px;
    }
    .vp-stat-text strong {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 18px;
        font-weight: 700;
        color: #141618;
        line-height: 1.15;
    }
    .vp-stat-text span {
        font-family: 'Poppins', sans-serif !important;
        font-size: 12px;
        font-weight: 500;
        color: #24272B;
    }
    .vp-welcome-sep {
        display: none;
    }
    @media (max-width: 767.98px) {
        .vp-welcome-showcase {
            padding: 32px 22px 28px;
            outline: none;
        }
        .vp-welcome-sep {
            display: none;
        }
    }
    .k-deck-headings {
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(20px, 2.2vw, 30px) !important;
        line-height: 1.3 !important;
        letter-spacing: -0.025em !important;
        color: #1d1a1c !important;
        padding-left: clamp(24px, 4vw, 60px) !important;
        padding-right: clamp(24px, 4vw, 60px) !important;
    }
    .krung-cards-grid {
        display: flex;
        align-items: stretch;
        justify-content: center;
        gap: 14px;
        padding: 20px 12px 16px;
    }
    .krung-stay-card {
        position: relative;
        flex: 0 0 276px;
        display: flex;
        flex-direction: column;
        background: #FFFFFF;
        border-radius: 5px;
        border: 1px solid rgba(29, 26, 28, 0.12);
        overflow: hidden;
        margin: 0;
        box-shadow: 0 24px 52px rgba(29, 26, 28, 0.16), 0 8px 20px rgba(29, 26, 28, 0.08);
        cursor: pointer;
        -webkit-font-smoothing: antialiased;
        transition: transform .95s cubic-bezier(0.22, 1, 0.36, 1) .15s, box-shadow .4s ease, z-index 0s;
    }
    /* Stacked together in center before scroll */
    .krung-stay-card:nth-child(1) {
        transform: translateX(435px) rotate(-6deg) scale(0.95);
        z-index: 1;
    }
    .krung-stay-card:nth-child(2) {
        transform: translateX(145px) rotate(-2deg) scale(0.97);
        z-index: 2;
    }
    .krung-stay-card:nth-child(3) {
        transform: translateX(-145px) rotate(2deg) scale(0.99);
        z-index: 3;
    }
    .krung-stay-card:nth-child(4) {
        transform: translateX(-435px) rotate(5deg) scale(1);
        z-index: 4;
    }
    /* Step 1: Fan out tilted when section enters view */
    .krung-stays-section.is-in-view .krung-stay-card:nth-child(1) {
        transform: translateX(0) rotate(-3.5deg) translateY(14px);
    }
    .krung-stays-section.is-in-view .krung-stay-card:nth-child(2) {
        transform: translateX(0) rotate(4.5deg) translateY(-18px);
    }
    .krung-stays-section.is-in-view .krung-stay-card:nth-child(3) {
        transform: translateX(0) rotate(-1.5deg) translateY(10px);
    }
    .krung-stays-section.is-in-view .krung-stay-card:nth-child(4) {
        transform: translateX(0) rotate(6.5deg) translateY(-8px);
    }
    /* Step 2: Straighten cleanly into an aligned row after fanning out */
    .krung-stays-section.is-straightened .krung-stay-card:nth-child(1),
    .krung-stays-section.is-straightened .krung-stay-card:nth-child(2),
    .krung-stays-section.is-straightened .krung-stay-card:nth-child(3),
    .krung-stays-section.is-straightened .krung-stay-card:nth-child(4) {
        transition: transform .75s cubic-bezier(0.22, 1, 0.36, 1), box-shadow .4s ease, z-index 0s;
        transform: translateX(0) rotate(0deg) translateY(0) scale(1);
    }
    .krung-stays-section.is-in-view .krung-stay-card:hover {
        transition: transform .42s cubic-bezier(0.22, 1, 0.36, 1), box-shadow .35s ease, z-index 0s;
        transform: translateX(0) rotate(0deg) translateY(-14px) scale(1.04) !important;
        z-index: 20 !important;
        box-shadow: 0 32px 64px rgba(29, 26, 28, 0.22), 0 0 0 1px rgba(29, 26, 28, 0.10);
    }
    .k-doors {
        display: none !important;
    }
    @media (max-width: 1120px) {
        .krung-cards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            padding: 16px 0;
        }
        .krung-stay-card {
            margin: 0;
            transform: none !important;
        }
        .krung-stay-card:hover {
            transform: translateY(-6px) !important;
        }
    }
    @media (max-width: 640px) {
        .krung-cards-grid {
            grid-template-columns: 1fr;
        }
    }
    .k-card-media {
        position: relative;
        height: 240px;
        overflow: hidden;
        perspective: 1400px;
        background: #140B07;
    }
    .k-card-img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 1.2s var(--out);
    }
    .krung-stay-card:hover .k-card-img {
        transform: scale(1.07);
    }
    .k-card-price {
        top: 14px !important;
        left: 14px !important;
        transform: none !important;
        white-space: nowrap;
        border-radius: 6px !important;
        padding: 5px 11px !important;
        box-shadow: 0 4px 14px rgba(0,0,0,0.16);
        z-index: 3;
    }
    .k-card-heart {
        top: auto !important;
        bottom: 12px !important;
        right: 12px !important;
        z-index: 3;
        box-shadow: 0 4px 12px rgba(0,0,0,0.18);
    }
    .k-card-body {
        background: #FFFFFF;
        padding: 18px 18px 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .k-card-body .k-card-name {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 19px !important;
        font-weight: 700 !important;
        letter-spacing: -0.015em;
        color: #111315 !important;
        margin-bottom: 6px;
    }
    .k-card-desc {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        color: #1E2022;
        margin-bottom: 12px;
        flex: 1;
    }
    .k-card-specs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }
    .k-card-specs span {
        font-size: 11px;
        font-weight: 600;
        color: #5c5156;
        background: #fbe7da;
        border: 1px solid rgba(92, 81, 86, 0.14);
        padding: 4px 9px;
        border-radius: 4px;
    }
    .k-card-specs i {
        color: #c86d10;
        margin-right: 4px;
    }
    .k-card-footer {
        display: flex;
        align-items: center;
        padding-top: 12px;
        border-top: 1px solid #F1EAE4;
    }
    .k-card-explore {
        width: 100%;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 15px;
        font-family: 'Urbanist', sans-serif !important;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.02em;
        color: #FFFFFF;
        background: #1d1a1c;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(29, 26, 28, 0.14);
        transition: background .25s ease, color .25s ease, box-shadow .25s ease;
    }
    .k-card-explore i {
        font-size: 12px;
        color: #E2BD6B;
        transition: transform .25s ease, color .25s ease;
    }
    .krung-stay-card:hover .k-card-explore {
        background: #2C2522;
        color: #FFFFFF;
        border: 1px solid #C59B45;
        box-shadow: 0 8px 20px rgba(29, 26, 28, 0.24);
    }
    .krung-stay-card:hover .k-card-explore i {
        color: #E2BD6B;
        transform: translateX(4px);
    }
    /* Vintage Heritage Arched Double-Gate */
    .k-doors {
        position: absolute;
        inset: 0;
        z-index: 6;
        display: flex;
        pointer-events: none;
        perspective: 1400px;
        transform-style: preserve-3d;
    }
    .k-door {
        position: relative;
        width: 50%;
        height: 100%;
        background:
            repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.02) 0px, rgba(255, 255, 255, 0.02) 2px, transparent 2px, transparent 14px),
            linear-gradient(180deg, #322016 0%, #21140E 55%, #140B07 100%);
        transition: transform 1.05s cubic-bezier(0.22, 1, 0.36, 1), opacity .45s ease .55s;
        backface-visibility: hidden;
        will-change: transform, opacity;
    }
    .k-door-left {
        transform-origin: left center;
        border-top-left-radius: 10px;
        border-right: 1.5px solid rgba(212, 166, 66, 0.55);
    }
    .k-door-right {
        transform-origin: right center;
        border-top-right-radius: 10px;
        border-left: 1px solid rgba(212, 166, 66, 0.25);
    }
    .k-door-arch {
        position: absolute;
        top: 14px;
        left: 12px;
        right: 12px;
        height: 82px;
        border: 1.5px solid rgba(212, 166, 66, 0.45);
        background: radial-gradient(circle at center, rgba(212, 166, 66, 0.14) 0%, transparent 70%);
    }
    .k-door-left .k-door-arch {
        border-top-left-radius: 4px;
        border-right: none;
    }
    .k-door-right .k-door-arch {
        border-top-right-radius: 4px;
        border-left: none;
    }
    .k-door-frame {
        position: absolute;
        top: 104px;
        bottom: 14px;
        left: 12px;
        right: 12px;
        border: 1px solid rgba(212, 166, 66, 0.3);
    }
    .k-door-left .k-door-frame {
        border-right: none;
    }
    .k-door-right .k-door-frame {
        border-left: none;
    }
    .k-door-knocker {
        position: absolute;
        top: 52%;
        width: 18px;
        height: 18px;
        margin-top: -9px;
        border-radius: 50%;
        border: 2.5px solid #D4A642;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.7);
    }
    .k-door-left .k-door-knocker {
        right: 10px;
    }
    .k-door-right .k-door-knocker {
        left: 10px;
    }
    .k-door-front-label {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 20px;
        z-index: 2;
        transition: opacity .35s ease, transform .4s ease;
    }
    .k-door-tag {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.22em;
        color: #E2BD6B;
        margin-bottom: 8px;
    }
    .k-door-title {
        font-family: 'Gilda Display', Georgia, serif !important;
        font-size: 22px !important;
        color: #FFFFFF !important;
        margin: 0 0 6px !important;
    }
    .k-door-rate {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.8);
    }
    .krung-stay-card.is-gate-open .k-door-left,
    .krung-stay-card:hover .k-door-left {
        transform: rotateY(-108deg);
        opacity: 0;
    }
    .krung-stay-card.is-gate-open .k-door-right,
    .krung-stay-card:hover .k-door-right {
        transform: rotateY(108deg);
        opacity: 0;
    }
    .krung-stay-card.is-gate-open .k-door-front-label,
    .krung-stay-card:hover .k-door-front-label {
        opacity: 0;
        transform: scale(0.92);
    }

    .k-card-grad {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 45%, rgba(20, 14, 16, .82) 100%);
    }
    .k-card-price {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(255, 255, 255, .82);
        backdrop-filter: blur(6px);
        border-radius: 6px;
        padding: 4px 9px;
        font-family: 'Urbanist', sans-serif !important;
        font-size: 11.5px;
        font-weight: 700;
        color: #1d1a1c;
    }
    .k-card-price span {
        opacity: .6;
        font-weight: 500;
    }
    .k-card-heart {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #FFFFFF;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #5c5156;
        cursor: pointer;
        transition: transform .25s var(--out);
    }
    .k-card-heart.is-liked {
        color: #ff4d5e;
        transform: scale(1.2);
    }
    .k-card-heart.is-liked i::before {
        font-weight: 900;
    }
    .k-card-info {
        position: absolute;
        left: 14px;
        right: 14px;
        bottom: 14px;
        color: #FFFFFF;
    }
    .k-card-name {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 15.5px;
        font-weight: 600;
        margin-bottom: 2px;
    }
    .k-card-area {
        font-size: 11.5px;
        opacity: .86;
        margin-bottom: 5px;
    }
    .k-card-rating {
        font-size: 11px;
        display: flex;
        align-items: center;
        gap: 3px;
        color: #f7c325;
    }
    .k-card-rating span {
        color: #FFFFFF;
        margin-left: 4px;
        font-weight: 600;
    }
    @media (max-width: 1000px) {
        .krung-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 640px) {
        .krung-caption, .krung-connector {
            display: none !important;
        }
        .krung-search-bar {
            height: auto;
            flex-wrap: wrap;
            bottom: 14vh;
            padding: 10px;
            border-radius: 18px;
        }
        .k-field {
            flex: 1 1 46%;
            height: 58px;
            padding: 0 10px;
        }
        .k-send-btn {
            width: 100%;
            margin: 6px 0 0;
        }
        .krung-stays-section {
            margin-top: 0;
            padding-top: 40px;
        }
    }
    .vp-panel-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        padding: 0 22px;
        border-radius: 8px;
        background: linear-gradient(135deg, #C59B45 0%, #D4AC57 100%);
        color: #111315 !important;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        box-shadow: 0 6px 18px rgba(197, 155, 69, 0.35);
        transition: all 0.2s ease;
    }
    .vp-panel-cta:hover {
        background: linear-gradient(135deg, #E2BD6B 0%, #F0CE82 100%);
        color: #111315 !important;
        transform: translateY(-1px);
    }
    .trending-destinations .section-script-tag {
        font-family: 'Caveat', cursive !important;
        font-size: 32px !important;
        font-weight: 700 !important;
        color: #B8860B !important;
        letter-spacing: 0.02em !important;
        margin-bottom: 4px !important;
    }
    .trending-destinations .section-main-heading {
        font-family: 'Poppins', sans-serif !important;
        font-size: clamp(30px, 3.2vw, 42px) !important;
        font-weight: 800 !important;
        letter-spacing: -0.02em !important;
    }
    .trending-destinations .panel-icon {
        background: linear-gradient(135deg, #C59B45 0%, #D4AC57 100%) !important;
        color: #111315 !important;
        box-shadow: 0 8px 20px rgba(197, 155, 69, 0.35) !important;
    }
    .trending-destinations .panel-pill-price {
        background: #C59B45 !important;
        color: #111315 !important;
        border-color: #C59B45 !important;
        font-weight: 600 !important;
    }
    .trending-destinations .panel-top-badge {
        background: rgba(17, 19, 21, 0.78) !important;
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #FFFFFF !important;
    }
    /* Places to Visit Interactive Editorial Showcase (Tack-Sharp Dhauladhar Sunset & White Cards) */
    .vp-places-showcase {
        background:
            linear-gradient(180deg, rgba(16, 18, 28, 0.38) 0%, rgba(16, 18, 28, 0.08) 48%, rgba(16, 18, 28, 0.26) 100%),
            url('{{ asset("images/places/places-sunset-hd.jpg") }}') center center / cover no-repeat;
        color: #FFFFFF;
        padding: 80px 0 88px;
        position: relative;
        overflow: hidden;
    }
    .vp-places-inner {
        max-width: 1380px;
        margin: 0 auto;
        padding: 0 28px;
        position: relative;
        z-index: 1;
    }
    .vp-places-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 34px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    }
    .vp-places-eyebrow {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.22em;
        color: #E2BD6B;
        margin-bottom: 6px;
    }
    .vp-places-heading {
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(30px, 3vw, 42px) !important;
        letter-spacing: -0.025em !important;
        line-height: 1.18 !important;
        color: #FFFFFF !important;
        margin: 0 !important;
    }
    .vp-places-all-btn {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 22px;
        border-radius: 6px;
        background: #FFFFFF;
        border: 1px solid #FFFFFF;
        color: #0F172A !important;
        font-family: 'Poppins', sans-serif !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.18);
        transition: all .22s ease;
        white-space: nowrap;
    }
    .vp-places-all-btn:hover {
        background: #E2BD6B;
        color: #0F172A !important;
        border-color: #E2BD6B;
        transform: translateY(-1px);
    }
    .vp-places-split {
        display: grid;
        grid-template-columns: 0.95fr 1.35fr;
        gap: 32px;
        align-items: stretch;
    }
    .vp-places-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .vp-place-row {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        text-align: left;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.95);
        border-radius: 6px;
        padding: 10px 14px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
        transition: all .24s cubic-bezier(.16, 1, .3, 1);
    }
    .vp-place-row::before {
        content: "";
        position: absolute;
        left: 0;
        top: 8px;
        bottom: 8px;
        width: 3px;
        border-radius: 2px;
        background: #C59B45;
        opacity: 0;
        transition: opacity .22s ease;
    }
    .vp-place-row:hover,
    .vp-place-row.is-active {
        background: #FFFFFF;
        border-color: #E2BD6B;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.28), 0 0 0 2px rgba(226, 189, 107, 0.35);
        transform: translateX(5px);
    }
    .vp-place-row.is-active::before {
        opacity: 1;
    }
    .vp-place-num {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        font-weight: 700;
        color: #9A8F86;
        min-width: 20px;
    }
    .vp-place-row.is-active .vp-place-num {
        color: #B8860B;
    }
    .vp-place-thumb {
        width: 42px;
        height: 42px;
        border-radius: 6px;
        object-fit: cover;
        flex-shrink: 0;
        border: 1px solid rgba(29, 26, 28, 0.08);
    }
    .vp-place-meta {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }
    .vp-place-name {
        font-family: 'Poppins', sans-serif !important;
        font-size: 14.5px;
        font-weight: 700;
        color: #1D1A1C;
        line-height: 1.25;
    }
    .vp-place-cat {
        font-family: 'Poppins', sans-serif !important;
        font-size: 12px;
        font-weight: 500;
        color: #2C2F33;
    }
    .vp-place-dist {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11.5px;
        font-weight: 600;
        color: #8C6306;
        background: #FBF4E4;
        border: 1px solid rgba(197, 155, 69, 0.30);
        padding: 3px 9px;
        border-radius: 4px;
        white-space: nowrap;
    }
    .vp-place-arrow {
        font-size: 11px;
        color: #B5ACA4;
        transition: transform .22s ease, color .22s ease;
    }
    .vp-place-row.is-active .vp-place-arrow,
    .vp-place-row:hover .vp-place-arrow {
        color: #B8860B;
        transform: translateX(3px);
    }
    .vp-place-stage {
        display: flex;
        flex-direction: column;
        background: #FFFFFF;
        padding: 14px;
        border-radius: 8px;
        border: 1px solid #FFFFFF;
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.30);
    }
    .vp-stage-media {
        position: relative;
        flex: 1;
        min-height: 390px;
        border-radius: 6px;
        overflow: hidden;
        background: #E2E8F0;
    }
    .vp-stage-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: opacity .35s ease, transform 6s ease-out;
    }
    .vp-stage-img.is-swapping {
        opacity: 0.35;
        transform: scale(1.03);
    }
    .vp-stage-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 18px;
    }
    .vp-stage-badge {
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(197, 155, 69, 0.40);
        color: #1D1A1C;
        font-family: 'Poppins', sans-serif !important;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 6px 12px;
        border-radius: 5px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.10);
    }
    .vp-stage-badge i {
        color: #B8860B;
    }
    .vp-stage-counter {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        font-weight: 700;
        color: #1D1A1C;
        background: rgba(255, 255, 255, 0.92);
        padding: 5px 10px;
        border-radius: 4px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .vp-stage-body {
        padding: 20px 10px 8px;
    }
    .vp-stage-body-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }
    .vp-stage-title {
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(24px, 2.2vw, 30px) !important;
        letter-spacing: -0.025em !important;
        line-height: 1.18 !important;
        color: #1D1A1C !important;
        margin: 0 !important;
    }
    .vp-stage-kicker {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #B8860B;
    }
    .vp-stage-desc {
        font-family: 'Poppins', sans-serif !important;
        font-size: 15px;
        font-weight: 400;
        line-height: 1.68;
        color: #1A1C1E;
        margin: 0;
    }
    @media (max-width: 991.98px) {
        .vp-places-split {
            grid-template-columns: 1fr;
        }
        .vp-place-stage {
            order: -1;
        }
        .vp-stage-media {
            min-height: 290px;
        }
    }

    /* Cafe Paradiso Editorial Culinary Showcase */
    .vp-cafe-showcase {
        background: #FFFFFF;
        color: #1D1A1C;
        padding: 86px 0 92px;
        position: relative;
        border-bottom: 1px solid #ECE7DF;
    }
    .vp-cafe-inner {
        max-width: 1380px;
        margin: 0 auto;
        padding: 0 28px;
    }
    .vp-cafe-grid {
        display: grid;
        grid-template-columns: 1.08fr 1fr;
        gap: 56px;
        align-items: center;
    }
    .vp-cafe-visuals {
        position: relative;
        padding-bottom: 34px;
    }
    .vp-cafe-main-frame {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #E5DFD5;
        box-shadow: 0 24px 56px rgba(29, 26, 28, 0.10);
        background: #F5F2EC;
    }
    .vp-cafe-main-img {
        width: 100%;
        aspect-ratio: 16 / 11;
        object-fit: cover;
        display: block;
    }
    .vp-cafe-hours-pill {
        position: absolute;
        top: 18px;
        left: 18px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(184, 134, 11, 0.30);
        border-radius: 5px;
        padding: 7px 13px;
        font-family: 'Poppins', sans-serif !important;
        font-size: 11.5px;
        font-weight: 600;
        color: #1D1A1C;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }
    .vp-cafe-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #16A34A;
        display: inline-block;
    }
    .vp-cafe-inset-card {
        position: absolute;
        right: -18px;
        bottom: 0;
        width: 240px;
        background: #FFFFFF;
        padding: 8px;
        border-radius: 8px;
        border: 1px solid #E5DFD5;
        box-shadow: 0 20px 44px rgba(29, 26, 28, 0.14);
    }
    .vp-cafe-inset-img {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        border-radius: 5px;
        display: block;
    }
    .vp-cafe-inset-caption {
        padding: 9px 4px 3px;
        display: flex;
        flex-direction: column;
        gap: 1px;
    }
    .vp-cafe-inset-caption strong {
        font-family: 'Poppins', sans-serif !important;
        font-size: 12.5px;
        font-weight: 600;
        color: #1D1A1C;
    }
    .vp-cafe-inset-caption span {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11px;
        color: #7A7168;
    }
    .vp-cafe-eyebrow {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.22em;
        color: #B8860B;
        margin-bottom: 8px;
    }
    .vp-cafe-heading {
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(30px, 3vw, 42px) !important;
        letter-spacing: -0.025em !important;
        line-height: 1.18 !important;
        color: #1D1A1C !important;
        margin: 0 0 18px !important;
    }
    .vp-cafe-lead {
        font-family: 'Poppins', sans-serif !important;
        font-size: 15px;
        font-weight: 500;
        line-height: 1.7;
        color: #1D1A1C;
        margin-bottom: 12px;
    }
    .vp-cafe-body {
        font-family: 'Poppins', sans-serif !important;
        font-size: 14px;
        line-height: 1.72;
        color: #1E2022;
        margin-bottom: 26px;
    }
    .vp-cafe-features {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 28px;
    }
    .vp-cafe-feat {
        background: #FAF8F5;
        border: 1px solid #EAE3D8;
        border-radius: 6px;
        padding: 14px 13px;
        display: flex;
        flex-direction: column;
        gap: 9px;
        transition: border-color .22s ease, transform .22s ease;
    }
    .vp-cafe-feat:hover {
        border-color: #C59B45;
        transform: translateY(-2px);
    }
    .vp-cafe-feat-icon {
        width: 32px;
        height: 32px;
        border-radius: 5px;
        background: #FFFFFF;
        border: 1px solid #E5DFD5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #B8860B;
        font-size: 13px;
    }
    .vp-cafe-feat h4 {
        font-family: 'Poppins', sans-serif !important;
        font-size: 13px;
        font-weight: 600;
        color: #1D1A1C;
        margin: 0 0 3px;
    }
    .vp-cafe-feat p {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11.5px;
        line-height: 1.45;
        color: #2C2F33;
        margin: 0;
    }
    .vp-cafe-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }
    .vp-cafe-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        border-radius: 6px;
        background: #141618;
        color: #FFFFFF !important;
        font-family: 'Poppins', sans-serif !important;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all .22s ease;
    }
    .vp-cafe-btn-primary:hover {
        background: #B8860B;
        color: #FFFFFF !important;
    }
    .vp-cafe-btn-outline {
        display: inline-flex;
        align-items: center;
        padding: 12px 22px;
        border-radius: 6px;
        background: #FFFFFF;
        border: 1px solid #D5CEC4;
        color: #1D1A1C !important;
        font-family: 'Poppins', sans-serif !important;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all .22s ease;
    }
    .vp-cafe-btn-outline:hover {
        border-color: #1D1A1C;
        background: #FAF8F5;
    }
    @media (max-width: 991.98px) {
        .vp-cafe-grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }
        .vp-cafe-inset-card {
            right: 12px;
            width: 195px;
        }
        .vp-cafe-features {
            grid-template-columns: 1fr;
        }
    }

    /* Luxury Hotel Guestbook & Scoreboard Testimonials (Website-Matched Warm Mauve & Champagne Gold) */
    .vp-reviews-section {
        background:
            radial-gradient(circle at 84% 16%, rgba(226, 189, 107, 0.16) 0%, transparent 44%),
            radial-gradient(circle at 14% 86%, rgba(247, 217, 198, 0.12) 0%, transparent 48%),
            linear-gradient(135deg, #43343B 0%, #34282E 52%, #4A3941 100%);
        padding: 86px 0 94px;
        position: relative;
    }
    .vp-reviews-inner {
        max-width: 1380px;
        margin: 0 auto;
        padding: 0 28px;
    }
    .vp-reviews-header {
        display: grid;
        grid-template-columns: 0.95fr 1.25fr;
        gap: 36px;
        align-items: center;
        margin-bottom: 36px;
        padding-bottom: 28px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.16);
    }
    .vp-reviews-eyebrow {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.22em;
        color: #E2BD6B;
        margin-bottom: 6px;
    }
    .vp-reviews-heading {
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(30px, 3vw, 42px) !important;
        line-height: 1.14 !important;
        letter-spacing: -0.025em !important;
        color: #FFFFFF !important;
        margin: 0 0 10px !important;
    }
    .vp-reviews-sub {
        font-family: 'Poppins', sans-serif !important;
        font-size: 14px;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.86);
        margin: 0;
        max-width: 440px;
    }
    .vp-reviews-scoreboard {
        background: linear-gradient(135deg, #FFFFFF 0%, #FDF8F0 100%);
        border: 1px solid rgba(255, 255, 255, 0.98);
        border-top: 3px solid #C59B45;
        border-radius: 6px;
        padding: 18px 22px;
        box-shadow: 0 22px 50px rgba(0, 0, 0, 0.24);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }
    .vp-score-main {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-right: 20px;
        border-right: 1px solid #EAE0D2;
        flex-shrink: 0;
    }
    .vp-reviews-score {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 26px;
        font-weight: 700;
        line-height: 1;
        color: #F5D08A;
        background: #2C1D24;
        padding: 11px 13px;
        border-radius: 6px;
        border: 1px solid rgba(226, 189, 107, 0.35);
        box-shadow: 0 6px 16px rgba(44, 29, 36, 0.18);
    }
    .vp-reviews-stars {
        color: #D99B16;
        font-size: 12px;
        letter-spacing: 1.5px;
        margin-bottom: 3px;
    }
    .vp-reviews-score-label {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11.5px;
        font-weight: 600;
        color: #2C1D24;
        display: block;
    }
    .vp-score-bars {
        flex: 1;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 11px 22px;
        min-width: 0;
    }
    .vp-bar-head {
        display: flex;
        justify-content: space-between;
        font-family: 'Poppins', sans-serif !important;
        font-size: 11.5px;
        font-weight: 500;
        color: #4D4246;
        margin-bottom: 4px;
    }
    .vp-bar-head strong {
        font-weight: 700;
    }
    .vp-bar-track {
        height: 5px;
        background: #EFE7DB;
        border-radius: 99px;
        overflow: hidden;
    }
    .vp-bar-track span {
        display: block;
        height: 100%;
        border-radius: 99px;
    }
    .vp-score-bar-item:nth-child(1) .vp-bar-head strong { color: #9A6B06; }
    .vp-score-bar-item:nth-child(1) .vp-bar-track span { background: linear-gradient(90deg, #B8860B, #E2BD6B); }
    .vp-score-bar-item:nth-child(2) .vp-bar-head strong { color: #0F766E; }
    .vp-score-bar-item:nth-child(2) .vp-bar-track span { background: linear-gradient(90deg, #0F766E, #14B8A6); }
    .vp-score-bar-item:nth-child(3) .vp-bar-head strong { color: #54404A; }
    .vp-score-bar-item:nth-child(3) .vp-bar-track span { background: linear-gradient(90deg, #54404A, #8E6B7B); }
    .vp-score-bar-item:nth-child(4) .vp-bar-head strong { color: #C2410C; }
    .vp-score-bar-item:nth-child(4) .vp-bar-track span { background: linear-gradient(90deg, #C2410C, #F59E0B); }
    .vp-reviews-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .vp-rev-btn {
        width: 40px;
        height: 40px;
        border-radius: 5px;
        border: 1px solid #2C1D24;
        background: #2C1D24;
        color: #F5D08A;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        transition: all .2s ease;
    }
    .vp-rev-btn:hover {
        background: #B8860B;
        border-color: #B8860B;
        color: #FFFFFF;
    }
    .vp-reviews-viewport {
        overflow: hidden;
    }
    .vp-reviews-track {
        display: grid;
        grid-auto-flow: column;
        grid-auto-columns: calc((100% - 48px) / 3);
        gap: 24px;
        transition: transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-review-slide {
        display: flex;
    }
    .vp-review-card {
        width: 100%;
        background: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.98);
        border-top: 3px solid #D97706;
        border-radius: 6px;
        padding: 26px 26px 22px;
        box-shadow: 0 18px 42px rgba(110, 60, 45, 0.12);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .vp-review-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 26px 56px rgba(110, 60, 45, 0.18);
        border-top-color: #B8860B;
    }
    .vp-review-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }
    .vp-review-room-tag {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11px;
        font-weight: 600;
        color: #9A5B08;
        background: #FDF4E8;
        border: 1px solid #F2DEC0;
        padding: 4px 10px;
        border-radius: 4px;
        white-space: nowrap;
    }
    .vp-review-stars {
        color: #F39419;
        font-size: 11.5px;
        letter-spacing: 1.5px;
    }
    .vp-review-headline {
        font-family: 'Urbanist', sans-serif !important;
        font-size: 19px;
        font-weight: 600;
        color: #1D1A1C;
        margin: 0 0 8px;
        line-height: 1.25;
    }
    .vp-review-quote {
        font-family: 'Poppins', sans-serif !important;
        font-size: 13.5px;
        font-weight: 400;
        line-height: 1.72;
        color: #1E2022;
        margin: 0 0 22px;
    }
    .vp-review-author {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-top: 15px;
        border-top: 1px solid #F2E7DF;
    }
    .vp-review-avatar {
        width: 38px;
        height: 38px;
        border-radius: 5px;
        background: #2C1D24;
        color: #F5D08A;
        font-family: 'Urbanist', sans-serif !important;
        font-size: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .vp-review-author-meta {
        flex: 1;
        min-width: 0;
    }
    .vp-review-author h5 {
        font-family: 'Poppins', sans-serif !important;
        font-size: 13.5px;
        font-weight: 600;
        color: #1D1A1C;
        margin: 0 0 1px;
    }
    .vp-review-author span {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11px;
        color: #2C2F33;
    }
    .vp-review-verified-pill {
        font-family: 'Poppins', sans-serif !important;
        font-size: 10.5px;
        font-weight: 600;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        padding: 3px 8px;
        border-radius: 4px;
        white-space: nowrap;
    }
    @media (max-width: 1099.98px) {
        .vp-reviews-header {
            grid-template-columns: 1fr;
            gap: 22px;
        }
    }
    @media (max-width: 991.98px) {
        .vp-reviews-scoreboard {
            flex-wrap: wrap;
        }
        .vp-reviews-track {
            grid-auto-columns: calc((100% - 20px) / 2);
            gap: 20px;
        }
    }
    @media (max-width: 640px) {
        .vp-score-main {
            border-right: none;
            padding-right: 0;
        }
        .vp-score-bars {
            grid-template-columns: 1fr;
            width: 100%;
        }
        .vp-reviews-track {
            grid-auto-columns: 100%;
            gap: 16px;
        }
    }

    /* Admin-Managed Fine-Art Framed Bento Gallery */
    .vp-gallery-section {
        background: #FAF8F4;
        padding: 78px 0 86px;
        position: relative;
        border-top: 1px solid #EAE4DA;
    }
    .vp-gallery-inner {
        max-width: 1380px;
        margin: 0 auto;
        padding: 0 28px;
    }
    .vp-gallery-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        margin-bottom: 32px;
        padding-bottom: 22px;
        border-bottom: 1px solid #E2D9CB;
    }
    .vp-gallery-eyebrow {
        font-family: 'Poppins', sans-serif !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.22em;
        color: #B8860B;
        margin-bottom: 6px;
    }
    .vp-gallery-heading {
        font-family: 'Urbanist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(30px, 3vw, 42px) !important;
        line-height: 1.14 !important;
        letter-spacing: -0.025em !important;
        color: #141618 !important;
        margin: 0 0 8px !important;
    }
    .vp-gallery-sub {
        font-family: 'Poppins', sans-serif !important;
        font-size: 14px;
        color: #22252A;
        margin: 0;
    }
    .vp-gallery-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }
    .vp-gal-tabs {
        display: inline-flex;
        align-items: center;
        background: #FFFFFF;
        border: 1px solid #E2D9CB;
        padding: 4px;
        gap: 4px;
    }
    .vp-gal-tab {
        border: none;
        background: transparent;
        padding: 8px 14px;
        font-family: 'Poppins', sans-serif !important;
        font-size: 12px;
        font-weight: 600;
        color: #5C5550;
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
    .vp-gallery-all-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 22px;
        border-radius: 0;
        background: #141618;
        color: #FFFFFF !important;
        font-family: 'Poppins', sans-serif !important;
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        text-decoration: none !important;
        transition: all .2s ease;
    }
    .vp-gallery-all-btn:hover {
        background: #B8860B;
        color: #FFFFFF !important;
    }
    .vp-gallery-bento {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-auto-rows: 215px;
        gap: 16px;
    }
    .vp-bento-card {
        position: relative;
        overflow: hidden;
        border-radius: 0;
        border: 1px solid #E2D9CB;
        padding: 8px;
        background: #FFFFFF;
        cursor: pointer;
        text-align: left;
        box-shadow: 0 14px 34px rgba(20, 22, 24, 0.06);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }
    .vp-bento-card.is-hidden {
        display: none;
    }
    .vp-bento-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 22px 48px rgba(20, 22, 24, 0.12);
        border-color: #C59B45;
    }
    .vp-bento-frame {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: #F4EFE6;
    }
    .vp-bento-hero {
        grid-column: span 2;
        grid-row: span 2;
    }
    .vp-bento-wide {
        grid-column: span 2;
    }
    .vp-bento-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-bento-card:hover .vp-bento-img {
        transform: scale(1.06);
    }
    .vp-bento-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 48%, rgba(17, 19, 21, 0.72) 100%);
        opacity: 0.72;
        transition: opacity 0.25s ease;
    }
    .vp-bento-card:hover .vp-bento-scrim {
        opacity: 0.92;
    }
    .vp-bento-expand {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 34px;
        height: 34px;
        border-radius: 0;
        background: #141618;
        color: #E2BD6B;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        opacity: 0;
        transform: translateY(-4px);
        transition: all 0.25s ease;
    }
    .vp-bento-card:hover .vp-bento-expand {
        opacity: 1;
        transform: translateY(0);
    }
    .vp-bento-caption {
        position: absolute;
        left: 14px;
        bottom: 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(20, 22, 24, 0.78);
        backdrop-filter: blur(8px);
        padding: 6px 12px;
        border-left: 2px solid #E2BD6B;
        color: #FFFFFF;
    }
    .vp-bento-num {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 700;
        color: #E2BD6B;
    }
    .vp-bento-caption strong {
        font-family: 'Poppins', sans-serif !important;
        font-size: 12.5px;
        font-weight: 600;
        color: #FFFFFF;
    }
    /* Gallery Lightbox */
    .vp-gal-lightbox {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(14, 16, 18, 0.92);
        backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 28px;
    }
    .vp-gal-lightbox.is-open {
        display: flex;
    }
    .vp-lb-stage {
        max-width: 1040px;
        width: 100%;
        background: #141618;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.55);
    }
    .vp-lb-stage img {
        width: 100%;
        max-height: 76vh;
        object-fit: contain;
        display: block;
        background: #0B0D0E;
    }
    .vp-lb-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        color: #FFFFFF;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }
    .vp-lb-bar strong {
        font-family: 'Poppins', sans-serif !important;
        font-size: 14px;
        font-weight: 600;
    }
    .vp-lb-bar span {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        color: #E2BD6B;
    }
    .vp-lb-close {
        position: fixed;
        top: 22px;
        right: 26px;
        width: 42px;
        height: 42px;
        border-radius: 2px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(20, 22, 24, 0.85);
        color: #FFFFFF;
        font-size: 16px;
        cursor: pointer;
    }
    .vp-lb-nav {
        width: 44px;
        height: 44px;
        border-radius: 2px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(20, 22, 24, 0.85);
        color: #E2BD6B;
        font-size: 14px;
        cursor: pointer;
        margin: 0 14px;
        flex-shrink: 0;
    }
    .vp-lb-nav:hover,
    .vp-lb-close:hover {
        background: #E2BD6B;
        color: #141618;
        border-color: #E2BD6B;
    }
    @media (max-width: 991.98px) {
        .vp-gallery-bento {
            grid-template-columns: repeat(2, 1fr);
            grid-auto-rows: 190px;
        }
        .vp-bento-hero {
            grid-column: span 2;
            grid-row: span 1;
        }
    }
    @media (max-width: 640px) {
        .vp-gallery-bento {
            grid-template-columns: 1fr;
            grid-auto-rows: 210px;
        }
        .vp-bento-hero,
        .vp-bento-wide {
            grid-column: span 1;
        }
        .vp-lb-nav {
            display: none;
        }
    }
    @media (max-width: 991.98px) {
        .hero-section {
            padding-top: 40px !important;
            min-height: auto !important;
        }
        .hero-section .hero-booking-bar .booking-col:not(:last-child) {
            border-right: none !important;
            border-bottom: 1px solid #E2E8F0 !important;
            padding-bottom: 10px;
        }
    }

    /* Unified Silky-Smooth Scroll-Triggered & Lerp Scroll-Linked Animations */
    .vp-places-header,
    .vp-place-row,
    .vp-place-stage,
    .vp-cafe-main-frame,
    .vp-cafe-inset-card,
    .vp-cafe-content > *,
    .vp-reviews-header,
    .vp-review-card,
    .vp-gallery-header,
    .vp-bento-card {
        opacity: 0;
        filter: blur(3px);
        transform: translateY(22px);
        transition:
            opacity 0.9s cubic-bezier(0.22, 1, 0.36, 1),
            filter 0.9s cubic-bezier(0.22, 1, 0.36, 1),
            transform 0.95s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: opacity, transform, filter;
    }
    .vp-place-row {
        transform: translateX(-16px);
    }
    .vp-place-stage,
    .vp-cafe-inset-card {
        transform: translateY(24px) scale(0.985);
    }

    /* Places to Visit Visible */
    #vpPlacesShowcase.is-visible .vp-places-header { opacity: 1; filter: blur(0); transform: translateY(0); transition-delay: 0.04s; }
    #vpPlacesShowcase.is-visible .vp-place-row { opacity: 1; filter: blur(0); transform: translateX(0); }
    #vpPlacesShowcase.is-visible .vp-place-row:nth-child(1) { transition-delay: 0.06s; }
    #vpPlacesShowcase.is-visible .vp-place-row:nth-child(2) { transition-delay: 0.11s; }
    #vpPlacesShowcase.is-visible .vp-place-row:nth-child(3) { transition-delay: 0.16s; }
    #vpPlacesShowcase.is-visible .vp-place-row:nth-child(4) { transition-delay: 0.21s; }
    #vpPlacesShowcase.is-visible .vp-place-row:nth-child(5) { transition-delay: 0.26s; }
    #vpPlacesShowcase.is-visible .vp-place-row:nth-child(6) { transition-delay: 0.31s; }
    #vpPlacesShowcase.is-visible .vp-place-row:nth-child(7) { transition-delay: 0.36s; }
    #vpPlacesShowcase.is-visible .vp-place-row:nth-child(8) { transition-delay: 0.41s; }
    #vpPlacesShowcase.is-visible .vp-place-stage {
        opacity: 1;
        filter: blur(0);
        transform: translate3d(0, var(--vp-sec-shift, 0px), 0) scale(1);
        transition: opacity 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.15s, filter 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.15s, transform 0.08s linear;
    }

    /* Cafe Paradiso 2-Step Deck-to-Grid Unfold */
    .vp-cafe-main-frame {
        transform: translateX(30px) rotate(-2.5deg) scale(0.95);
    }
    .vp-cafe-inset-card {
        transform: translateX(-48px) translateY(20px) rotate(5deg) scale(0.92);
    }
    #vpCafeShowcase.is-visible .vp-cafe-main-frame {
        opacity: 1;
        filter: blur(0);
        transform: translateX(0) rotate(-1.5deg) scale(1);
        transition-delay: 0.06s;
    }
    #vpCafeShowcase.is-visible.is-straightened .vp-cafe-main-frame {
        transform: translateX(0) rotate(0deg) scale(1);
        transition: transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .vp-cafe-main-img {
        transform: scale(1.06) translate3d(0, var(--vp-cafe-img-y, 0px), 0);
        will-change: transform;
    }
    #vpCafeShowcase.is-visible .vp-cafe-inset-card {
        opacity: 1;
        filter: blur(0);
        transform: translate3d(0, var(--vp-cafe-shift, 0px), 0) rotate(3deg) scale(1);
        transition: opacity 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.22s, filter 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.22s, transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    }
    #vpCafeShowcase.is-visible.is-straightened .vp-cafe-inset-card {
        transform: translate3d(0, var(--vp-cafe-shift, 0px), 0) rotate(0deg) scale(1);
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }
    #vpCafeShowcase.is-visible .vp-cafe-content > *:nth-child(1) { opacity: 1; filter: blur(0); transform: translateY(0); transition-delay: 0.06s; }
    #vpCafeShowcase.is-visible .vp-cafe-content > *:nth-child(2) { opacity: 1; filter: blur(0); transform: translateY(0); transition-delay: 0.14s; }
    #vpCafeShowcase.is-visible .vp-cafe-content > *:nth-child(3) { opacity: 1; filter: blur(0); transform: translateY(0); transition-delay: 0.22s; }
    #vpCafeShowcase.is-visible .vp-cafe-content > *:nth-child(4) { opacity: 1; filter: blur(0); transform: translateY(0); transition-delay: 0.30s; }
    #vpCafeShowcase.is-visible .vp-cafe-content > *:nth-child(5) { opacity: 1; filter: blur(0); transform: translateY(0); transition-delay: 0.38s; }
    #vpCafeShowcase.is-visible .vp-cafe-content > *:nth-child(6) { opacity: 1; filter: blur(0); transform: translateY(0); transition-delay: 0.46s; }

    /* Reviews Visible + Animated Scoreboard Bars */
    .vp-bar-track span {
        transform-origin: left center;
        transform: scaleX(0);
        transition: transform 1.05s cubic-bezier(0.22, 1, 0.36, 1) 0.28s;
    }
    #vpReviewsSection.is-visible .vp-bar-track span {
        transform: scaleX(1);
    }
    #vpReviewsSection.is-visible .vp-reviews-header { opacity: 1; filter: blur(0); transform: translateY(0); transition-delay: 0.05s; }
    #vpReviewsSection.is-visible .vp-reviews-scoreboard {
        transform: translate3d(0, var(--vp-rev-shift, 0px), 0);
        will-change: transform;
    }
    #vpReviewsSection.is-visible .vp-review-card { opacity: 1; filter: blur(0); }
    #vpReviewsSection .vp-review-slide:nth-child(1) .vp-review-card { transform: translateX(90px) rotate(-4deg) scale(0.92); }
    #vpReviewsSection .vp-review-slide:nth-child(2) .vp-review-card { transform: translateY(20px) rotate(3deg) scale(0.94); }
    #vpReviewsSection .vp-review-slide:nth-child(3) .vp-review-card { transform: translateX(-90px) rotate(4.5deg) scale(0.92); }
    #vpReviewsSection.is-visible .vp-review-slide:nth-child(1) .vp-review-card { transform: translateX(0) rotate(-2.5deg) translateY(8px); transition-delay: 0.12s; }
    #vpReviewsSection.is-visible .vp-review-slide:nth-child(2) .vp-review-card { transform: translateY(-10px) rotate(2deg); transition-delay: 0.20s; }
    #vpReviewsSection.is-visible .vp-review-slide:nth-child(3) .vp-review-card { transform: translateX(0) rotate(3deg) translateY(6px); transition-delay: 0.28s; }
    #vpReviewsSection.is-visible .vp-review-slide:nth-child(n+4) .vp-review-card { transform: translateY(0) rotate(0deg); transition-delay: 0.10s; }
    #vpReviewsSection.is-visible.is-straightened .vp-review-slide:nth-child(n) .vp-review-card {
        transform: translateX(0) translateY(0) rotate(0deg) scale(1);
        transition: transform 0.75s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
    }

    /* Gallery 2-Step Deck-to-Bento Unfold */
    #vpGallerySection.is-visible .vp-gallery-header { opacity: 1; filter: blur(0); transform: translateY(0); transition-delay: 0.05s; }
    #vpGallerySection .vp-bento-card:nth-child(odd) { transform: translateY(28px) rotate(-2.5deg) scale(0.93); }
    #vpGallerySection .vp-bento-card:nth-child(even) { transform: translateY(28px) rotate(2.5deg) scale(0.93); }
    #vpGallerySection.is-visible .vp-bento-card { opacity: 1; filter: blur(0); }
    #vpGallerySection.is-visible .vp-bento-card:nth-child(1) { transform: rotate(-1.5deg) translateY(6px); transition-delay: 0.06s; }
    #vpGallerySection.is-visible .vp-bento-card:nth-child(2) { transform: rotate(2.2deg) translateY(-6px); transition-delay: 0.12s; }
    #vpGallerySection.is-visible .vp-bento-card:nth-child(3) { transform: rotate(-2deg) translateY(4px); transition-delay: 0.18s; }
    #vpGallerySection.is-visible .vp-bento-card:nth-child(4) { transform: rotate(1.8deg) translateY(-4px); transition-delay: 0.24s; }
    #vpGallerySection.is-visible .vp-bento-card:nth-child(5) { transform: rotate(-1.6deg) translateY(6px); transition-delay: 0.30s; }
    #vpGallerySection.is-visible .vp-bento-card:nth-child(6) { transform: rotate(2deg) translateY(-4px); transition-delay: 0.36s; }
    #vpGallerySection.is-visible.is-straightened .vp-bento-card:nth-child(n) {
        transform: rotate(0deg) translateY(0) scale(1);
        transition: transform 0.75s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease, border-color 0.3s ease;
    }

    @media (prefers-reduced-motion: reduce) {
        .vp-places-header, .vp-place-row, .vp-place-stage,
        .vp-cafe-main-frame, .vp-cafe-inset-card, .vp-cafe-content > *,
        .vp-reviews-header, .vp-review-card,
        .vp-gallery-header, .vp-bento-card, .vp-bar-track span {
            opacity: 1 !important;
            filter: none !important;
            transform: none !important;
            transition: none !important;
        }
    }
    /* Admin-Managed Image-Based Display Ads Banner */
    .vp-promo-ad-banner {
        display: block;
        position: relative;
        max-width: 1324px;
        margin: 0 auto 54px;
        aspect-ratio: 1320 / 280;
        border: 1px solid #DFD7CA;
        background: #141618;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(20, 16, 18, 0.12);
        text-decoration: none !important;
        opacity: 0;
        filter: blur(3px);
        transform: translateY(24px) scale(0.985);
        transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), filter 0.85s cubic-bezier(0.22, 1, 0.36, 1), transform 0.85s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease, border-color 0.3s ease;
    }
    .vp-promo-ad-banner.is-visible {
        opacity: 1;
        filter: blur(0);
        transform: translateY(0) scale(1);
    }
    .vp-promo-ad-banner:hover {
        border-color: #C59B45;
        box-shadow: 0 28px 64px rgba(20, 16, 18, 0.18);
        transform: translateY(-2px);
    }
    .vp-ad-banner-img {
        width: 100%;
        height: auto;
        max-height: 290px;
        object-fit: cover;
        display: block;
        transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-promo-ad-banner:hover .vp-ad-banner-img {
        transform: scale(1.015);
    }
        /* Geist + Inter Luxury Font Pairing (All Sections Except Header & Hero) */
    .vp-welcome-title,
    .k-deck-heading,
    .vp-places-heading,
    .vp-stage-title,
    .vp-cafe-heading,
    .vp-reviews-heading,
    .vp-review-headline,
    .vp-gallery-heading {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        letter-spacing: -0.025em !important;
        -webkit-font-smoothing: antialiased;
    }
    .vp-welcome-title { font-size: clamp(28px, 2.8vw, 40px) !important; line-height: 1.14 !important; }
    .vp-places-heading,
    .vp-cafe-heading,
    .vp-reviews-heading,
    .vp-gallery-heading { font-size: clamp(30px, 3vw, 42px) !important; line-height: 1.12 !important; }
    .vp-stage-title { font-size: clamp(24px, 2.2vw, 30px) !important; line-height: 1.18 !important; }
    .vp-review-headline { font-size: 19px !important; font-weight: 600 !important; line-height: 1.25 !important; }

    /* Hotel / Room / Landmark / Feature Names: Geist 600 */
    .k-card-name,
    .k-door-title,
    .vp-place-name,
    .vp-cafe-feat h4,
    .vp-stat-text strong,
    .vp-reviews-score {
        font-family: 'Geist', sans-serif !important;
        font-weight: 600 !important;
        letter-spacing: -0.015em !important;
    }

    /* Body & Descriptions: Inter 400 */
    .vp-welcome-desc,
    .vp-stat-text span,
    .k-card-desc,
    .vp-place-cat,
    .vp-stage-desc,
    .vp-cafe-lead,
    .vp-cafe-body,
    .vp-cafe-feat p,
    .vp-reviews-sub,
    .vp-review-quote,
    .vp-review-author span,
    .vp-gallery-sub {
        font-family: 'Inter', sans-serif !important;
        font-weight: 400 !important;
    }
    .vp-cafe-lead { font-weight: 500 !important; }

    /* Buttons & Interactive Controls: Inter 600 */
    .k-card-cta,
    .vp-places-all-btn,
    .vp-cafe-btn-primary,
    .vp-cafe-btn-outline,
    .vp-gallery-all-btn,
    .vp-gal-tab,
    .vp-bento-caption strong,
    .vp-review-author h5 {
        font-family: 'Inter', sans-serif !important;
        font-weight: 600 !important;
    }

    /* Comprehensive Mobile & Tablet Responsiveness (Every Section, Zero Horizontal Overflow) */
    .vp-mobile-bottom-cta {
        display: none;
    }
    html, body {
        overflow-x: clip !important;
        max-width: 100% !important;
    }
    .vp-krung-page,
    .krung-stays-section,
    .vp-places-showcase,
    .vp-cafe-showcase,
    .vp-reviews-section,
    .vp-gallery-section {
        overflow-x: clip !important;
        max-width: 100% !important;
    }
    @media (max-width: 991.98px) {
        .vp-welcome-showcase {
            margin: 0 16px 36px;
            padding: 30px 22px 26px;
        }
        .vp-promo-ad-banner {
            margin: 0 16px 38px;
        }
        .vp-places-showcase,
        .vp-cafe-showcase,
        .vp-reviews-section,
        .vp-gallery-section {
            padding: 56px 0 60px;
        }
        .vp-places-inner,
        .vp-cafe-inner,
        .vp-reviews-inner,
        .vp-gallery-inner {
            padding: 0 20px;
        }
    }
    @media (max-width: 767.98px) {
        .krung-hero {
            height: 100svh;
            min-height: 580px;
            max-height: 760px;
        }
        .krung-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(16, 14, 18, 0.52) 0%, rgba(16, 14, 18, 0.18) 52%, rgba(16, 14, 18, 0.35) 100%);
            z-index: 3;
            pointer-events: none;
        }
        .krung-title {
            white-space: normal !important;
            max-width: none !important;
            left: 16px !important;
            right: 16px !important;
            text-align: center !important;
            top: calc(76px + 3vh) !important;
            font-size: clamp(34px, 10.2vw, 52px) !important;
            line-height: 0.98 !important;
            letter-spacing: -0.02em !important;
        }
        .krung-title span,
        .krung-title .k-word {
            background: none !important;
            -webkit-background-clip: border-box !important;
            background-clip: border-box !important;
            -webkit-text-fill-color: #FFFFFF !important;
            color: #FFFFFF !important;
            text-shadow: 0 4px 22px rgba(0, 0, 0, 0.60) !important;
        }
        .krung-rail {
            position: absolute !important;
            top: auto !important;
            bottom: 238px !important;
            left: 50% !important;
            right: auto !important;
            transform: translateX(-50%) !important;
            z-index: 18 !important;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 12px !important;
            width: auto !important;
            height: auto !important;
            opacity: 1 !important;
            pointer-events: auto !important;
        }
        .krung-ring,
        .krung-connector,
        .krung-cap-bar {
            display: none !important;
        }
        .krung-caption {
            position: absolute !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            top: auto !important;
            bottom: calc(100% + 14px) !important;
            left: 50% !important;
            right: auto !important;
            transform: translateX(-50%) !important;
            width: calc(100vw - 36px) !important;
            z-index: 19 !important;
            opacity: 1 !important;
            pointer-events: none !important;
        }
        .krung-cap-title {
            font-size: 19px !important;
            font-weight: 600 !important;
            color: #E2BD6B !important;
            margin-bottom: 4px !important;
            clip-path: none !important;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.65) !important;
        }
        .krung-cap-desc {
            font-size: 12px !important;
            line-height: 1.45 !important;
            color: rgba(255, 255, 255, 0.95) !important;
            max-width: 310px !important;
            margin: 0 auto !important;
            clip-path: none !important;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.65) !important;
        }
        .krung-thumb {
            position: static !important;
            width: 44px !important;
            height: 44px !important;
            border: 2px solid rgba(255, 255, 255, 0.85) !important;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.30) !important;
            transform: scale(1) !important;
            opacity: 1 !important;
        }
        .krung-thumb.is-active {
            width: 54px !important;
            height: 54px !important;
            border-color: #E2BD6B !important;
            box-shadow: 0 0 0 3px rgba(226, 189, 107, 0.38), 0 10px 24px rgba(0, 0, 0, 0.38) !important;
        }
        .krung-search-bar {
            width: calc(100% - 24px) !important;
            bottom: 16px !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            padding: 10px !important;
            gap: 7px !important;
            border-radius: 10px !important;
            background: rgba(255, 255, 255, 0.97) !important;
            box-shadow: 0 20px 48px rgba(18, 12, 14, 0.28) !important;
        }
        .krung-search-bar .krung-field {
            flex: 1 1 calc(50% - 4px) !important;
            min-width: 0 !important;
            padding: 8px 9px !important;
            gap: 8px !important;
            background: #FAF8F5 !important;
            border: 1px solid #E8E1D6 !important;
            border-right: 1px solid #E8E1D6 !important;
            border-radius: 6px !important;
        }
        .krung-search-bar .krung-field::after {
            display: none !important;
        }
        .krung-search-bar .krung-field.is-raised {
            background: #FFFFFF !important;
            border-color: #C59B45 !important;
            box-shadow: 0 4px 14px rgba(184, 134, 11, 0.12) !important;
        }
        .krung-search-bar .krung-label {
            font-size: 9px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .krung-search-bar .krung-send {
            border-radius: 6px !important;
        }
        .krung-search-bar .krung-field-icon {
            width: 30px !important;
            height: 30px !important;
            font-size: 12px !important;
            flex-shrink: 0 !important;
        }
        .krung-search-bar .krung-field-body {
            min-width: 0 !important;
            flex: 1 !important;
        }
        .krung-search-bar .krung-label {
            font-size: 9.5px !important;
        }
        .krung-search-bar .krung-sub,
        .krung-search-bar select {
            font-size: 12px !important;
            max-width: 100% !important;
            text-overflow: ellipsis !important;
            overflow: hidden !important;
            white-space: nowrap !important;
        }
        .krung-search-bar .krung-send {
            width: 100% !important;
            height: 40px !important;
        }
        .krung-pop {
            width: calc(100vw - 24px) !important;
            max-width: 340px !important;
            left: 0 !important;
            right: auto !important;
        }
        .krung-perks-strip {
            padding: 12px 14px !important;
            gap: 10px 14px !important;
            justify-content: flex-start !important;
        }
        .krung-perk-item {
            flex: 1 1 calc(50% - 10px) !important;
            min-width: 140px !important;
        }
        .krung-stays-section {
            padding: 36px 14px 48px !important;
        }
        .vp-welcome-showcase {
            margin: 0 0 24px;
            padding: 20px 14px 18px;
            outline: none;
        }
        .vp-welcome-eyebrow-row {
            gap: 8px;
            margin-bottom: 8px;
        }
        .vp-welcome-line {
            width: 18px;
        }
        .vp-welcome-title {
            font-size: 23px !important;
            line-height: 1.18 !important;
            margin-bottom: 10px !important;
        }
        .vp-welcome-desc {
            font-size: 13.5px !important;
            line-height: 1.65 !important;
            margin-bottom: 16px !important;
        }
        .vp-welcome-metrics {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 8px !important;
            padding-top: 14px !important;
        }
        .vp-welcome-stat {
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            width: 100%;
            padding: 10px 6px !important;
            gap: 6px !important;
            border-left-width: 1px !important;
            border-top: 2px solid #B8860B !important;
        }
        .vp-stat-icon {
            width: 30px !important;
            height: 30px !important;
            font-size: 12px !important;
        }
        .vp-stat-text strong {
            font-size: 14px !important;
        }
        .vp-stat-text span {
            font-size: 10px !important;
            line-height: 1.25 !important;
        }
        .vp-promo-ad-banner {
            margin: 0 0 32px;
            aspect-ratio: 15 / 8;
        }
        .vp-ad-banner-img {
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            object-fit: contain !important;
        }
        .krung-stays-section.is-in-view .k-tilted-pill {
            transform: rotate(-4deg) translateY(0) scale(1) !important;
            margin-bottom: 8px !important;
        }
        .k-reviews-pill {
            gap: 8px 12px !important;
            padding: 10px 14px !important;
        }
        .k-rev-sep {
            display: none !important;
        }
        .vp-places-showcase,
        .vp-cafe-showcase,
        .vp-reviews-section,
        .vp-gallery-section {
            padding: 44px 0 48px;
        }
        .vp-places-inner,
        .vp-cafe-inner,
        .vp-reviews-inner,
        .vp-gallery-inner {
            padding: 0 16px;
        }
        .vp-places-header,
        .vp-reviews-header,
        .vp-gallery-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 22px;
            padding-bottom: 16px;
        }
        .vp-places-all-btn,
        .vp-gallery-all-btn {
            width: 100%;
            justify-content: center;
        }
        .vp-places-header .vp-places-all-btn,
        .vp-gallery-header .vp-gallery-all-btn {
            display: none !important;
        }
        .vp-mobile-bottom-cta {
            display: block !important;
            margin-top: 20px;
        }
        .vp-stage-media {
            min-height: 220px;
        }
        .vp-stage-top {
            padding: 12px;
        }
        .vp-stage-body {
            padding: 14px 4px 4px;
        }
        .vp-cafe-visuals {
            padding-bottom: 18px;
        }
        .vp-cafe-inset-card {
            width: 150px;
            right: 8px;
            padding: 5px;
        }
        .vp-cafe-features {
            gap: 10px;
            margin-bottom: 20px;
        }
        .vp-cafe-feat {
            flex-direction: row !important;
            align-items: center !important;
            gap: 12px !important;
            padding: 12px 14px !important;
        }
        .vp-cafe-actions {
            flex-direction: column;
            align-items: stretch;
        }
        .vp-cafe-btn-primary,
        .vp-cafe-btn-outline {
            width: 100%;
            justify-content: center;
        }
        .vp-reviews-scoreboard {
            flex-direction: column !important;
            align-items: stretch !important;
            padding: 16px !important;
            gap: 14px !important;
        }
        .vp-score-main {
            width: 100% !important;
            border-right: none !important;
            border-bottom: 1px solid #EAE0D2 !important;
            padding-right: 0 !important;
            padding-bottom: 12px !important;
        }
        .vp-score-bars {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px 14px !important;
            width: 100% !important;
        }
        .vp-reviews-nav {
            width: 100%;
            justify-content: flex-end;
        }
        .vp-review-card {
            padding: 20px 18px;
        }
        .vp-gal-tabs {
            width: 100%;
            flex-wrap: wrap;
        }
        .vp-gal-tab {
            flex: 1 1 auto;
            text-align: center;
            padding: 7px 10px;
            font-size: 11.5px;
        }
        /* Disable large horizontal deck offsets on narrow mobile to prevent jitter/clipping */
        #vpReviewsSection .vp-review-slide:nth-child(1) .vp-review-card,
        #vpReviewsSection .vp-review-slide:nth-child(3) .vp-review-card {
            transform: translateY(20px) scale(0.96);
        }
    }
    @media (max-width: 420px) {
        .krung-title {
            max-width: calc(100% - 32px) !important;
            font-size: clamp(36px, 11vw, 44px) !important;
        }
        .vp-cafe-inset-card {
            display: none;
        }
        .vp-cafe-visuals {
            padding-bottom: 0;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const header = document.getElementById('mainHeader');
    const hero = document.getElementById('krungHero');
    const slides = Array.from(document.querySelectorAll('.krung-slide'));
    const thumbs = Array.from(document.querySelectorAll('.krung-thumb'));
    const ringInner = document.getElementById('krungRingInner');
    const ringOuter = document.getElementById('krungRingOuter');
    const connector = document.getElementById('krungConnector');
    const caption = document.getElementById('krungCaption');
    const capTitle = document.getElementById('krungCapTitle');
    const capDesc = document.getElementById('krungCapDesc');
    const mistBand = document.getElementById('krungMistBand');
    const cloudBank = document.getElementById('krungCloudBank');
    const cloudTop = document.getElementById('krungCloudTop');
    const rail = document.getElementById('krungRail');

    const captions = @json(collect($dynamicHeroSlides)->map(fn ($s) => ['title' => $s['capTitle'], 'desc' => $s['capDesc']])->values());

    let activeIdx = 0;
    let wiping = false;

    function layoutRail() {
        if (!hero) return;
        const vw = window.innerWidth;
        const vh = hero.offsetHeight;
        const activeSz = Math.max(96, Math.min(180, vw * 0.108));
        const inactiveSz = Math.max(46, Math.min(88, vw * 0.052));
        const gap = Math.max(8, vw * 0.009);
        const containerRight = Math.min(vw - 28, vw / 2 + 662);
        const railX = containerRight - activeSz / 2;
        let y = 96 + vh * 0.095;

        // Order top -> bottom: slide 2 (top), slide 1 (mid), slide 0 (bottom)
        thumbs.forEach(btn => {
            const tIdx = parseInt(btn.dataset.target, 10);
            const isAct = tIdx === activeIdx;
            const sz = isAct ? activeSz : inactiveSz;
            btn.classList.toggle('is-active', isAct);
            btn.style.width = sz + 'px';
            btn.style.height = sz + 'px';
            btn.style.left = (railX - sz / 2) + 'px';
            btn.style.top = y + 'px';

            if (isAct) {
                const cy = y + sz / 2;
                const rIn = sz / 2 + vw * 0.05;
                const rOut = sz / 2 + vw * 0.108;
                ringInner.style.width = (rIn * 2) + 'px';
                ringInner.style.height = (rIn * 2) + 'px';
                ringInner.style.left = (railX - rIn) + 'px';
                ringInner.style.top = (cy - rIn) + 'px';

                ringOuter.style.width = (rOut * 2) + 'px';
                ringOuter.style.height = (rOut * 2) + 'px';
                ringOuter.style.left = (railX - rOut) + 'px';
                ringOuter.style.top = (cy - rOut) + 'px';

                const connW = Math.max(40, vw * 0.047);
                const connLeft = railX - sz / 2 - vw * 0.008 - connW;
                connector.style.width = connW + 'px';
                connector.style.left = connLeft + 'px';
                connector.style.top = (cy - 1.5) + 'px';

                caption.style.right = (vw - connLeft + 18) + 'px';
                caption.style.top = (cy - 50) + 'px';
            }
            y += sz + gap;
        });
    }

    function goToSlide(nextIdx) {
        if (wiping || nextIdx === activeIdx) return;
        wiping = true;
        const prev = slides[activeIdx];
        const next = slides[nextIdx];
        connector.classList.add('is-hidden');
        caption.classList.add('is-hidden');

        activeIdx = nextIdx;
        layoutRail();

        next.classList.add('is-incoming', 'is-shown');
        const nextPhoto = next.querySelector('.krung-photo');
        const prevPhoto = prev.querySelector('.krung-photo');

        const start = performance.now();
        const dur = 1250;
        const ease = t => t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;

        function frame(now) {
            const raw = Math.min(1, (now - start) / dur);
            const p = ease(raw);
            const edge = p * 135;
            const opaque = edge - 35;
            next.style.webkitMaskImage = `linear-gradient(to left, #000 ${opaque}%, rgba(0,0,0,.6) ${opaque + 17.5}%, transparent ${edge}%)`;
            next.style.maskImage = `linear-gradient(to left, #000 ${opaque}%, rgba(0,0,0,.6) ${opaque + 17.5}%, transparent ${edge}%)`;

            nextPhoto.style.transform = `scale(${1.12 - 0.08 * p}) translateX(${2 * (1 - p)}%)`;
            prevPhoto.style.transform = `scale(${1.04 + 0.05 * p}) translateX(${-2 * p}%)`;

            mistBand.style.opacity = (Math.sin(Math.PI * raw) * 0.95).toFixed(3);
            mistBand.style.transform = `translateX(${100 - edge * 0.95}vw)`;

            if (raw < 1) {
                requestAnimationFrame(frame);
            } else {
                prev.classList.remove('is-live', 'is-shown');
                next.classList.remove('is-incoming');
                next.classList.add('is-live');
                next.style.webkitMaskImage = '';
                next.style.maskImage = '';
                mistBand.style.opacity = '0';
                wiping = false;
            }
        }
        requestAnimationFrame(frame);

        setTimeout(() => {
            capTitle.textContent = captions[nextIdx].title;
            capDesc.textContent = captions[nextIdx].desc;
            connector.classList.remove('is-hidden');
            caption.classList.remove('is-hidden');
        }, 650);
    }

    thumbs.forEach(b => b.addEventListener('click', () => goToSlide(parseInt(b.dataset.target, 10))));
    window.addEventListener('resize', layoutRail);
    layoutRail();
    if (rail) requestAnimationFrame(() => rail.classList.add('is-ready'));
    setTimeout(() => slides[0]?.classList.add('is-shown'), 250);
    setInterval(() => goToSlide((activeIdx + 1) % slides.length), 5200);

    // Scroll choreography + navbar solid switch
    window.addEventListener('scroll', () => {
        const sy = window.scrollY;
        const vh = window.innerHeight || 900;
        if (header) header.classList.toggle('is-solid', sy > vh * 0.30);
        const slidesEl = document.getElementById('krungSlides');
        if (slidesEl) slidesEl.style.transform = `translateY(${sy * 0.42}px)`;
        if (cloudBank) cloudBank.style.transform = `translateY(${-sy * 0.38}px) scale(${1 + 0.35 * (sy / vh)})`;
        if (cloudTop) cloudTop.style.opacity = Math.min(1, sy / (0.45 * vh)).toFixed(3);
        if (rail) {
            rail.style.transform = `translateY(${sy * 0.2}px)`;
            rail.style.opacity = Math.max(0, 1 - sy / (0.5 * vh)).toFixed(3);
        }
    }, { passive: true });

    // Search bar popovers (Date range + Visitors)
    const calPop = document.getElementById('kCalPopover');
    const guestPop = document.getElementById('kGuestPopover');
    const btnIn = document.getElementById('kBtnCheckIn');
    const btnOut = document.getElementById('kBtnCheckOut');
    const btnVis = document.getElementById('kBtnVisitors');
    const calGrid = document.getElementById('kCalGrid');
    const calMonthLabel = document.getElementById('kCalMonthLabel');
    const inVal = document.getElementById('krungCheckInVal');
    const outVal = document.getElementById('krungCheckOutVal');
    const guestsVal = document.getElementById('krungGuestsVal');

    let viewDate = new Date();
    let startD = new Date(inVal.value + 'T00:00:00');
    let endD = new Date(outVal.value + 'T00:00:00');
    let pickStep = 0;

    function fmtShort(d) {
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    }
    function fmtIso(d) {
        return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }

    function renderCal() {
        const y = viewDate.getFullYear(), m = viewDate.getMonth();
        calMonthLabel.textContent = viewDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        calGrid.innerHTML = '';
        const firstDay = (new Date(y, m, 1).getDay() + 6) % 7;
        const daysInMonth = new Date(y, m + 1, 0).getDate();
        const today = new Date(); today.setHours(0, 0, 0, 0);

        for (let i = 0; i < firstDay; i++) calGrid.appendChild(document.createElement('span'));
        for (let d = 1; d <= daysInMonth; d++) {
            const cur = new Date(y, m, d);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'k-cal-day';
            btn.textContent = d;
            if (cur < today) btn.disabled = true;
            if (startD && cur.getTime() === startD.getTime()) btn.classList.add('is-edge');
            if (endD && cur.getTime() === endD.getTime()) btn.classList.add('is-edge');
            if (startD && endD && cur > startD && cur < endD) btn.classList.add('in-range');

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (pickStep === 0 || cur <= startD) {
                    startD = cur; endD = null; pickStep = 1;
                    document.getElementById('kLabelCheckIn').textContent = fmtShort(startD);
                    inVal.value = fmtIso(startD);
                } else {
                    endD = cur; pickStep = 0;
                    document.getElementById('kLabelCheckOut').textContent = fmtShort(endD);
                    outVal.value = fmtIso(endD);
                    calPop.classList.remove('is-open');
                    guestPop.classList.add('is-open');
                }
                renderCal();
            });
            calGrid.appendChild(btn);
        }
    }

    document.getElementById('kCalPrev')?.addEventListener('click', (e) => { e.stopPropagation(); viewDate.setMonth(viewDate.getMonth() - 1); renderCal(); });
    document.getElementById('kCalNext')?.addEventListener('click', (e) => { e.stopPropagation(); viewDate.setMonth(viewDate.getMonth() + 1); renderCal(); });

    [btnIn, btnOut].forEach(b => b?.addEventListener('click', (e) => {
        e.stopPropagation();
        guestPop.classList.remove('is-open');
        calPop.classList.toggle('is-open');
        renderCal();
    }));
    btnVis?.addEventListener('click', (e) => {
        e.stopPropagation();
        calPop.classList.remove('is-open');
        guestPop.classList.toggle('is-open');
    });

    let adults = 2, children = 0;
    document.querySelectorAll('.k-step-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const g = btn.dataset.g, d = parseInt(btn.dataset.d, 10);
            if (g === 'adults') adults = Math.max(1, Math.min(8, adults + d));
            else children = Math.max(0, Math.min(6, children + d));
            document.getElementById('kAdultsCount').textContent = adults;
            document.getElementById('kChildrenCount').textContent = children;
            const total = adults + children;
            guestsVal.value = total;
            document.getElementById('kLabelVisitors').textContent = total + (total === 1 ? ' guest' : ' guests');
        });
    });

    document.addEventListener('click', () => {
        calPop?.classList.remove('is-open');
        guestPop?.classList.remove('is-open');
    });

    // Scroll-triggered Reveal + Stacked -> Tilted -> Straightened Card Animation (replays on scroll)
    const staysSection = document.getElementById('krungStaysSection');
    if (staysSection && 'IntersectionObserver' in window) {
        const gateCards = staysSection.querySelectorAll('.krung-stay-card');
        let straightTimer = null;

        const gateObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    clearTimeout(straightTimer);
                    staysSection.classList.add('is-in-view');
                    gateCards.forEach(card => {
                        const delay = parseInt(card.dataset.gateDelay || '0', 10);
                        setTimeout(() => card.classList.add('is-gate-open'), delay);
                    });
                    straightTimer = setTimeout(() => staysSection.classList.add('is-straightened'), 1100);
                } else {
                    clearTimeout(straightTimer);
                    staysSection.classList.remove('is-in-view', 'is-straightened');
                    gateCards.forEach(card => card.classList.remove('is-gate-open'));
                }
            });
        }, { threshold: 0.14 });
        gateObserver.observe(staysSection);
    }

    // Places to Visit Interactive Split-Showcase
    const welcomeCard = document.querySelector('.vp-welcome-showcase');
    if (welcomeCard && 'IntersectionObserver' in window) {
        const statStrongs = welcomeCard.querySelectorAll('.vp-stat-text strong');
        function animateCounts() {
            if (statStrongs.length >= 2) {
                const targets = [
                    { el: statStrongs[0], end: 17000, suffix: ' ft', fmt: true },
                    { el: statStrongs[1], end: 400, suffix: ' m', fmt: false }
                ];
                targets.forEach(t => {
                    const start = performance.now();
                    const dur = 1100;
                    function step(now) {
                        const p = Math.min((now - start) / dur, 1);
                        const eased = 1 - Math.pow(1 - p, 3);
                        const val = Math.round(t.end * eased);
                        t.el.textContent = (t.fmt ? val.toLocaleString('en-US') : val) + t.suffix;
                        if (p < 1) requestAnimationFrame(step);
                    }
                    requestAnimationFrame(step);
                });
            }
        }
        const welcomeObs = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    if (!welcomeCard.classList.contains('is-visible')) {
                        welcomeCard.classList.add('is-visible');
                        animateCounts();
                    }
                } else {
                    welcomeCard.classList.remove('is-visible');
                }
            });
        }, { threshold: 0.14 });
        welcomeObs.observe(welcomeCard);

        let tickingWelcome = false;
        window.addEventListener('scroll', () => {
            if (tickingWelcome) return;
            tickingWelcome = true;
            requestAnimationFrame(() => {
                const rect = welcomeCard.getBoundingClientRect();
                const vh = window.innerHeight || 800;
                const centerOffset = (rect.top + rect.height / 2 - vh / 2) / vh;
                const shift = Math.max(-14, Math.min(14, centerOffset * 18));
                welcomeCard.style.setProperty('--vp-scroll-shift', shift.toFixed(2) + 'px');
                tickingWelcome = false;
            });
        }, { passive: true });
    } else if (welcomeCard) {
        welcomeCard.classList.add('is-visible');
    }

    const placeRows = document.querySelectorAll('.vp-place-row');
    const stageImg = document.getElementById('vpStageImg');
    const stageBadge = document.getElementById('vpStageBadge');
    const stageCounter = document.getElementById('vpStageCounter');
    const stageTitle = document.getElementById('vpStageTitle');
    const stageDesc = document.getElementById('vpStageDesc');

    if (placeRows.length && stageImg) {
        function selectPlace(row) {
            placeRows.forEach(r => {
                r.classList.remove('is-active');
                r.setAttribute('aria-selected', 'false');
            });
            row.classList.add('is-active');
            row.setAttribute('aria-selected', 'true');

            const idx = parseInt(row.dataset.placeIdx || '0', 10) + 1;
            stageImg.classList.add('is-swapping');
            setTimeout(() => {
                stageImg.src = row.dataset.img;
                stageImg.alt = row.dataset.title;
                stageBadge.innerHTML = '<i class="fa-solid fa-location-dot me-1"></i> ' + row.dataset.distance + ' &bull; ' + row.dataset.tag;
                stageCounter.textContent = String(idx).padStart(2, '0') + ' / 0' + placeRows.length;
                stageTitle.textContent = row.dataset.title;
                stageDesc.textContent = row.dataset.desc;
                stageImg.classList.remove('is-swapping');
            }, 160);
        }

        placeRows.forEach(row => {
            row.addEventListener('click', () => selectPlace(row));
            row.addEventListener('mouseenter', () => selectPlace(row));
        });
    }
    // 3-Column Reviews Carousel
    const revTrack = document.getElementById('vpReviewsTrack');
    const revPrev = document.getElementById('vpRevPrev');
    const revNext = document.getElementById('vpRevNext');
    if (revTrack && revPrev && revNext) {
        let revIndex = 0;
        const slides = Array.from(revTrack.children);
        function getVisibleCount() {
            return window.innerWidth <= 640 ? 1 : (window.innerWidth <= 991.98 ? 2 : 3);
        }
        function updateRevTrack() {
            const visible = getVisibleCount();
            const maxIdx = Math.max(0, slides.length - visible);
            if (revIndex > maxIdx) revIndex = 0;
            if (revIndex < 0) revIndex = maxIdx;
            const slideEl = slides[0];
            if (!slideEl) return;
            const gap = window.innerWidth <= 640 ? 16 : (window.innerWidth <= 991.98 ? 20 : 24);
            const step = slideEl.getBoundingClientRect().width + gap;
            revTrack.style.transform = 'translateX(-' + (revIndex * step) + 'px)';
        }
        revPrev.addEventListener('click', () => { revIndex--; updateRevTrack(); });
        revNext.addEventListener('click', () => { revIndex++; updateRevTrack(); });
        window.addEventListener('resize', updateRevTrack, { passive: true });
    }

    // Bento Gallery Lightbox
    const galCards = Array.from(document.querySelectorAll('.vp-bento-card'));
    const lb = document.getElementById('vpGalleryLightbox');
    const lbImg = document.getElementById('vpLbImg');
    const lbCap = document.getElementById('vpLbCaption');
    const lbCnt = document.getElementById('vpLbCounter');
    const lbClose = document.getElementById('vpLbClose');
    const lbPrev = document.getElementById('vpLbPrev');
    const lbNext = document.getElementById('vpLbNext');
    if (galCards.length && lb && lbImg) {
        let galIdx = 0;
        function showGal(i) {
            galIdx = (i + galCards.length) % galCards.length;
            const c = galCards[galIdx];
            lbImg.src = c.dataset.galSrc;
            lbImg.alt = c.dataset.galCaption;
            lbCap.textContent = c.dataset.galCaption;
            lbCnt.textContent = String(galIdx + 1).padStart(2, '0') + ' / ' + String(galCards.length).padStart(2, '0');
            lb.classList.add('is-open');
            lb.setAttribute('aria-hidden', 'false');
        }
        function closeGal() {
            lb.classList.remove('is-open');
            lb.setAttribute('aria-hidden', 'true');
        }
        galCards.forEach((card, i) => card.addEventListener('click', () => showGal(i)));
        const galTabs = document.querySelectorAll('.vp-gal-tab');
        galTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                galTabs.forEach(t => t.classList.remove('is-active'));
                tab.classList.add('is-active');
                const f = tab.dataset.galFilter;
                galCards.forEach(c => {
                    const show = f === 'all' || c.dataset.galCat === f;
                    c.classList.toggle('is-hidden', !show);
                });
            });
        });
        lbClose.addEventListener('click', closeGal);
        lbPrev.addEventListener('click', () => showGal(galIdx - 1));
        lbNext.addEventListener('click', () => showGal(galIdx + 1));
        lb.addEventListener('click', (e) => { if (e.target === lb) closeGal(); });
        document.addEventListener('keydown', (e) => {
            if (!lb.classList.contains('is-open')) return;
            if (e.key === 'Escape') closeGal();
            if (e.key === 'ArrowLeft') showGal(galIdx - 1);
            if (e.key === 'ArrowRight') showGal(galIdx + 1);
        });
    }

    // Unified Silky-Smooth Lerp Scroll-Triggered & Scroll-Linked Animations
    const animSections = ['#vpPromoAdBanner', '#vpPlacesShowcase', '#vpCafeShowcase', '#vpReviewsSection', '#vpGallerySection']
        .map(sel => document.querySelector(sel))
        .filter(Boolean);

    if (animSections.length && 'IntersectionObserver' in window) {
        const straightTimers = new WeakMap();
        const secObs = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                const el = entry.target;
                if (entry.isIntersecting) {
                    el.classList.add('is-visible');
                    clearTimeout(straightTimers.get(el));
                    const t = setTimeout(() => el.classList.add('is-straightened'), 720);
                    straightTimers.set(el, t);
                } else {
                    clearTimeout(straightTimers.get(el));
                    el.classList.remove('is-visible', 'is-straightened');
                }
            });
        }, { threshold: 0.10 });
        animSections.forEach(sec => secObs.observe(sec));

        const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!prefersReduced) {
            const lerpState = {
                places: { cur: 0, tgt: 0 },
                cafe: { cur: 0, tgt: 0 },
                cafeImg: { cur: 0, tgt: 0 },
                rev: { cur: 0, tgt: 0 }
            };
            function computeTargets() {
                const vh = window.innerHeight || 800;
                const placesSec = document.getElementById('vpPlacesShowcase');
                if (placesSec) {
                    const r = placesSec.getBoundingClientRect();
                    const p = (r.top + r.height / 2 - vh / 2) / vh;
                    lerpState.places.tgt = Math.max(-14, Math.min(14, p * 18));
                }
                const cafeSec = document.getElementById('vpCafeShowcase');
                if (cafeSec) {
                    const r = cafeSec.getBoundingClientRect();
                    const p = (r.top + r.height / 2 - vh / 2) / vh;
                    lerpState.cafe.tgt = Math.max(-22, Math.min(22, p * 26));
                    lerpState.cafeImg.tgt = Math.max(-12, Math.min(12, -p * 16));
                }
                const revSec = document.getElementById('vpReviewsSection');
                if (revSec) {
                    const r = revSec.getBoundingClientRect();
                    const p = (r.top + r.height / 2 - vh / 2) / vh;
                    lerpState.rev.tgt = Math.max(-10, Math.min(10, p * 14));
                }
            }
            let rafRunning = false;
            function tickLerp() {
                let moving = false;
                Object.keys(lerpState).forEach(k => {
                    const st = lerpState[k];
                    const diff = st.tgt - st.cur;
                    if (Math.abs(diff) > 0.04) {
                        st.cur += diff * 0.11;
                        moving = true;
                    } else {
                        st.cur = st.tgt;
                    }
                });
                const placesSec = document.getElementById('vpPlacesShowcase');
                if (placesSec) placesSec.style.setProperty('--vp-sec-shift', lerpState.places.cur.toFixed(2) + 'px');
                const cafeSec = document.getElementById('vpCafeShowcase');
                if (cafeSec) {
                    cafeSec.style.setProperty('--vp-cafe-shift', lerpState.cafe.cur.toFixed(2) + 'px');
                    cafeSec.style.setProperty('--vp-cafe-img-y', lerpState.cafeImg.cur.toFixed(2) + 'px');
                }
                const revSec = document.getElementById('vpReviewsSection');
                if (revSec) revSec.style.setProperty('--vp-rev-shift', lerpState.rev.cur.toFixed(2) + 'px');

                if (moving) {
                    requestAnimationFrame(tickLerp);
                } else {
                    rafRunning = false;
                }
            }
            window.addEventListener('scroll', () => {
                computeTargets();
                if (!rafRunning) {
                    rafRunning = true;
                    requestAnimationFrame(tickLerp);
                }
            }, { passive: true });
        }
    } else {
        animSections.forEach(sec => sec.classList.add('is-visible'));
    }
});
</script>
@endpush
@endsection
