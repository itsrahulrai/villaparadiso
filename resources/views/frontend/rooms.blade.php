@extends('layouts.frontend')

@section('content')
@php
    $ciDate = $checkIn ?: date('Y-m-d');
    $coDate = $checkOut ?: date('Y-m-d', strtotime('+1 day'));
    $nights = max(1, (int) ((strtotime($coDate) - strtotime($ciDate)) / 86400));
@endphp

<!-- ARCHITECTURAL ROOMS HERO & AVAILABILITY BAR -->
<section class="vp-rooms-hero">
    <div class="vp-rooms-hero-bg" style="background-image: url('{{ asset('images/places/places-sunset-hd.jpg') }}');"></div>
    <div class="vp-rooms-hero-scrim"></div>
    <div class="vp-rooms-inner">
        <div class="vp-rooms-hero-head">
            <div class="vp-rooms-eyebrow">MCLEOD GANJ &bull; DHARAMSHALA</div>
            <h1 class="vp-rooms-title">Rooms &amp; Suites</h1>
            <p class="vp-rooms-sub">
                Mountain-facing rooms and suites overlooking the Dhauladhar range.
            </p>
        </div>

        <form action="{{ route('rooms') }}" method="GET" class="vp-rooms-filter">
            <div class="vp-rf-cell">
                <label for="rfCheckIn">Check-In</label>
                <input id="rfCheckIn" type="date" name="check_in" value="{{ $ciDate }}">
            </div>
            <div class="vp-rf-cell">
                <label for="rfCheckOut">Check-Out</label>
                <input id="rfCheckOut" type="date" name="check_out" value="{{ $coDate }}">
            </div>
            <div class="vp-rf-cell vp-rf-guests-cell" id="rfGuestsTrigger" role="button" tabindex="0" aria-expanded="false">
                <label>Guests</label>
                <div class="vp-rf-guest-display">
                    <span id="rfGuestsLabel">{{ $guests > 0 ? $guests . ($guests === 1 ? ' guest' : ' guests') : 'All guests' }}</span>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <input type="hidden" name="guests" id="rfGuestsInput" value="{{ $guests }}">
            </div>
            <button type="submit" class="vp-rf-submit">
                <span>Check Availability</span>
                <span aria-hidden="true">&rarr;</span>
            </button>

            <!-- Guests Popover (matching Home Page) -->
            <div class="vp-guest-popover" id="rfGuestPopover">
                <div class="vp-guest-row">
                    <div>
                        <div class="vp-g-title">Adults</div>
                        <div class="vp-g-sub">Ages 13+</div>
                    </div>
                    <div class="vp-stepper">
                        <button type="button" class="vp-step-btn" data-g="adults" data-d="-1">&minus;</button>
                        <span id="rfAdultsCount">{{ max(1, $guests > 0 ? $guests : 2) }}</span>
                        <button type="button" class="vp-step-btn" data-g="adults" data-d="1">+</button>
                    </div>
                </div>
                <div class="vp-guest-row mb-0">
                    <div>
                        <div class="vp-g-title">Children</div>
                        <div class="vp-g-sub">Ages 2&ndash;12</div>
                    </div>
                    <div class="vp-stepper">
                        <button type="button" class="vp-step-btn" data-g="children" data-d="-1">&minus;</button>
                        <span id="rfChildrenCount">0</span>
                        <button type="button" class="vp-step-btn" data-g="children" data-d="1">+</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- ROOMS COLLECTION -->
<section class="vp-rooms-list-sec">
    <div class="vp-rooms-inner">
        <div class="vp-rooms-meta-bar">
            <div class="vp-meta-left">
                <span>{{ $rooms->count() }} {{ $rooms->count() === 1 ? 'Room Category' : 'Room Categories' }}</span>
                <span class="vp-meta-dot">&bull;</span>
                <span>{{ date('d M', strtotime($ciDate)) }} &ndash; {{ date('d M', strtotime($coDate)) }} ({{ $nights }} {{ $nights === 1 ? 'Night' : 'Nights' }})</span>
            </div>
            @if($guests > 0)
                <a href="{{ route('rooms', ['guests' => 0, 'check_in' => $ciDate, 'check_out' => $coDate]) }}" class="vp-reset-filter">
                    View all categories
                </a>
            @endif
        </div>

        <div class="vp-rooms-stack">
            @forelse($rooms as $index => $room)
            @php
                $price = $room->prices->first();
                $rate = $price?->price ?? $price?->offerRate ?? $price?->rackRate ?? 2500;
                $rack = $price?->rackRate ?? $rate;
                $img = $room->imageName ? asset('hotel-img/' . $room->imageName) : asset('home-img/slider-11.jpg');
                $desc = trim(strip_tags((string) ($room->room_desc ?: $room->description ?: 'Thoughtfully appointed mountain-facing accommodation with warm timber finishes, plush bedding, and uninterrupted views of the surrounding pines.')));
                $availRooms = $room->total_room ?: ($room->no_of_rooms ?: 2);
                $maxGuests = $room->max_guest ?: ($room->max_guests ?: 2);
                $detailUrl = route('rooms.show', ['slug' => $room->slug]) . '?check_in=' . urlencode($ciDate) . '&check_out=' . urlencode($coDate) . '&guests=' . max(1, $guests ?: 2);
                $suiteNo = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            @endphp
            <article id="room-cat-{{ $room->Id }}" class="vp-room-card vp-reveal">
                <a href="{{ $detailUrl }}" class="vp-room-media" aria-label="{{ $room->room_name }}">
                    <div class="vp-room-frame">
                        <img src="{{ $img }}" alt="{{ $room->room_name }}" class="vp-room-img" loading="lazy">
                    </div>
                </a>

                <div class="vp-room-content">
                    <div class="vp-room-top">
                        <div class="vp-room-kicker-row">
                            <span class="vp-room-kicker">{{ $suiteNo }} &mdash; VILLA PARADISO</span>
                            <span class="vp-room-meta-right">
                                Up to {{ $maxGuests }} {{ $maxGuests == 1 ? 'Guest' : 'Guests' }} &middot; {{ $availRooms }} Available
                            </span>
                        </div>

                        <h2 class="vp-room-name">
                            <a href="{{ $detailUrl }}">{{ $room->room_name }}</a>
                        </h2>

                        <p class="vp-room-desc">{{ \Illuminate\Support\Str::limit($desc, 250) }}</p>

                        <ul class="vp-room-specs">
                            <li>Valley &amp; Pine View</li>
                            <li>High-Speed Wi-Fi</li>
                            <li>King / Twin Bedding</li>
                            <li>Cafe Paradiso Access</li>
                        </ul>
                    </div>

                    <div class="vp-room-footer">
                        <div class="vp-room-price-block">
                            <div class="vp-price-row">
                                <strong class="vp-price-val">&#8377;{{ number_format($rate) }}</strong>
                                <span class="vp-price-unit">/ night</span>
                                @if($rack > $rate)
                                    <span class="vp-price-rack">&#8377;{{ number_format($rack) }}</span>
                                @endif
                            </div>
                            <span class="vp-price-label">Direct tariff &middot; Excluding applicable taxes</span>
                        </div>

                        <div class="vp-room-actions">
                            <a href="{{ $detailUrl }}" class="vp-room-detail-link">Room Details</a>
                            <a href="{{ $detailUrl }}" class="vp-room-book-btn">
                                <span>Reserve Room</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
            @empty
            <div class="vp-rooms-empty">
                <h3>No rooms match your guest selection</h3>
                <p>Adjust your guest count or view all available room categories at Villa Paradiso.</p>
                <a href="{{ route('rooms', ['guests' => 0]) }}" class="vp-room-book-btn">View All Rooms</a>
            </div>
            @endforelse
        </div>

        <div class="vp-rooms-concierge vp-reveal">
            <div class="vp-concierge-copy">
                <span class="vp-concierge-eyebrow">RESERVATIONS DESK</span>
                <h3>Direct Assistance &amp; Group Stays</h3>
                <p>For tailored stay arrangements, early check-in, or multi-room bookings in McLeod Ganj, reach our front desk directly.</p>
            </div>
            <div class="vp-concierge-actions">
                <a href="tel:+919910744466" class="vp-concierge-call">+91 99107 44466</a>
                <a href="https://wa.me/919910744466?text=Hello%20Villa%20Paradiso%2C%20I%20would%20like%20assistance%20booking%20a%20room." target="_blank" rel="noopener" class="vp-concierge-wa">WhatsApp Concierge</a>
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
    .vp-rooms-inner {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 28px;
        position: relative;
        z-index: 2;
    }

    /* HERO */
    .vp-rooms-hero {
        position: relative;
        background: #141618;
        color: #FFFFFF;
        padding: 58px 0 52px;
        border-bottom: 1px solid rgba(226, 189, 107, 0.45);
        overflow: visible;
        z-index: 20;
    }
    .vp-rooms-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center 42%;
        opacity: 0.42;
    }
    .vp-rooms-hero-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(20, 22, 24, 0.58) 0%, rgba(20, 22, 24, 0.84) 100%);
    }
    .vp-rooms-hero-head {
        max-width: 620px;
        margin-bottom: 30px;
    }
    .vp-rooms-eyebrow {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.2em;
        color: #E2BD6B;
        margin-bottom: 10px;
    }
    .vp-rooms-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(32px, 3.6vw, 48px) !important;
        line-height: 1.08 !important;
        letter-spacing: -0.028em !important;
        color: #FFFFFF !important;
        margin: 0 0 10px !important;
    }
    .vp-rooms-sub {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        font-weight: 400;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.88);
        margin: 0;
    }

    /* ARCHITECTURAL BOOKING BAR */
    .vp-rooms-filter {
        position: relative;
        background: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        padding: 6px;
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto;
        align-items: center;
        box-shadow: 0 22px 48px rgba(0, 0, 0, 0.30);
    }
    .vp-rf-cell {
        padding: 10px 18px;
        border-right: 1px solid #EAE4DA;
        min-width: 0;
    }
    .vp-rf-cell:nth-child(3) {
        border-right: none;
    }
    .vp-rf-guests-cell {
        cursor: pointer;
        user-select: none;
    }
    .vp-rf-guest-display {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #111315;
    }
    .vp-rf-guest-display i {
        font-size: 11px;
        color: #6B635B;
        transition: transform .2s ease;
    }
    .vp-rf-guests-cell[aria-expanded="true"] .vp-rf-guest-display i {
        transform: rotate(180deg);
    }
    .vp-guest-popover {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 310px;
        background: #FFFFFF;
        border: 1px solid #E2DBD0;
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 22px 54px rgba(17, 19, 21, 0.22);
        z-index: 60;
        display: none;
    }
    .vp-guest-popover.is-open {
        display: block;
    }
    .vp-guest-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }
    .vp-guest-row.mb-0 {
        margin-bottom: 0;
    }
    .vp-g-title {
        font-family: 'Geist', sans-serif;
        font-size: 14.5px;
        font-weight: 600;
        color: #111315;
        line-height: 1.2;
    }
    .vp-g-sub {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        color: #7A7269;
        margin-top: 2px;
    }
    .vp-stepper {
        display: inline-flex;
        align-items: center;
        gap: 14px;
    }
    .vp-stepper span {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #111315;
        min-width: 14px;
        text-align: center;
    }
    .vp-step-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid #D9D2C7;
        background: #FFFFFF;
        color: #111315;
        font-size: 15px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: border-color .2s ease, background .2s ease;
    }
    .vp-step-btn:hover {
        border-color: #111315;
        background: #FAF8F4;
    }
    .vp-rf-cell label {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #6B635B;
        margin-bottom: 4px;
    }
    .vp-rf-cell input,
    .vp-rf-cell select {
        width: 100%;
        border: none;
        background: transparent;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #111315;
        outline: none;
        padding: 0;
    }
    .vp-rf-submit {
        padding: 0 26px;
        min-height: 52px;
        background: #E2BD6B;
        border: none;
        border-radius: 8px;
        color: #141618;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        letter-spacing: -0.01em;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
        white-space: nowrap;
    }
    .vp-rf-submit:hover {
        background: #141618;
        color: #FFFFFF;
    }

    /* ASSURANCE STRIP */
    .vp-rooms-perks {
        background: #FFFFFF;
        border-bottom: 1px solid #E8E1D6;
        padding: 15px 0;
    }
    .vp-perks-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px 18px;
    }
    .vp-perks-row span {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 500;
        letter-spacing: 0.03em;
        color: #1E2022;
    }
    .vp-perk-sep {
        width: 3px;
        height: 3px;
        background: #B8860B;
        border-radius: 50%;
    }

    /* LISTING SECTION */
    .vp-rooms-list-sec {
        background: #FAF8F4;
        padding: 48px 0 84px;
    }
    .vp-rooms-meta-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 28px;
        padding-bottom: 14px;
        border-bottom: 1px solid #E5DED2;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #2A2724;
    }
    .vp-meta-left {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .vp-meta-dot {
        color: #B8860B;
    }
    .vp-reset-filter {
        color: #8C6306;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        border-bottom: 1px solid #C59B45;
        padding-bottom: 1px;
    }

    /* SHARP EDITORIAL ROOM CARDS */
    .vp-rooms-stack {
        display: flex;
        flex-direction: column;
        gap: 32px;
    }
    .vp-room-card {
        background: #FFFFFF;
        border: 1px solid #E2DBD0;
        display: grid;
        grid-template-columns: 348px 1fr;
        align-items: stretch;
        transition: border-color .25s ease, box-shadow .25s ease;
    }
    .vp-room-card:hover {
        border-color: #B8860B;
        box-shadow: 0 22px 48px rgba(17, 19, 21, 0.07);
    }
    .vp-room-media {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: #F6F3ED;
        border-right: 1px solid #E8E1D6;
        text-decoration: none;
    }
    .vp-room-frame {
        position: relative;
        width: 312px;
        height: 212px;
        padding: 5px;
        background: #FFFFFF;
        border: 1.5px solid #C59B45;
        box-shadow: 0 10px 24px rgba(17, 19, 21, 0.08);
        overflow: hidden;
    }
    .vp-room-img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        border: 1px solid #E8E1D6;
        transition: transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-room-card:hover .vp-room-img {
        transform: scale(1.03);
    }

    .vp-room-content {
        padding: 28px 34px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 18px;
    }
    .vp-room-kicker-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }
    .vp-room-kicker {
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.18em;
        color: #9C6D07;
    }
    .vp-room-meta-right {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #4A443F;
    }
    .vp-room-name {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(24px, 2.2vw, 31px) !important;
        letter-spacing: -0.025em !important;
        line-height: 1.15 !important;
        margin: 0 0 14px !important;
    }
    .vp-room-name a {
        color: #111315 !important;
        text-decoration: none !important;
        transition: color .2s ease;
    }
    .vp-room-name a:hover {
        color: #9C6D07 !important;
    }
    .vp-room-desc {
        font-family: 'Inter', sans-serif;
        font-size: 14.5px;
        font-weight: 400;
        line-height: 1.72;
        color: #1F2124;
        margin: 0 0 20px;
    }

    .vp-room-specs {
        list-style: none;
        padding: 0;
        margin: 0 0 16px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px 20px;
        border-top: 1px solid #EFEAE1;
        padding-top: 16px;
    }
    .vp-room-specs li {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        font-weight: 500;
        color: #24272B;
        position: relative;
        padding-left: 14px;
    }
    .vp-room-specs li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 7px;
        width: 5px;
        height: 1px;
        background: #B8860B;
    }
    .vp-room-inclusions {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        color: #1F2124;
        background: #FAF8F4;
        border-left: 2px solid #B8860B;
        padding: 8px 12px;
    }

    .vp-room-footer {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding-top: 20px;
        border-top: 1px solid #EFEAE1;
    }
    .vp-price-row {
        display: flex;
        align-items: baseline;
        gap: 6px;
    }
    .vp-price-val {
        font-family: 'Geist', sans-serif;
        font-size: 29px;
        font-weight: 600;
        color: #111315;
        line-height: 1;
        letter-spacing: -0.02em;
    }
    .vp-price-unit {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        color: #4A443F;
    }
    .vp-price-rack {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: #8A7F78;
        text-decoration: line-through;
        margin-left: 4px;
    }
    .vp-price-label {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        color: #6B635B;
        margin-top: 5px;
    }
    .vp-room-actions {
        display: flex;
        align-items: center;
        gap: 18px;
    }
    .vp-room-detail-link {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #111315 !important;
        text-decoration: none !important;
        border-bottom: 1px solid #C59B45;
        padding-bottom: 2px;
        transition: color .2s ease;
    }
    .vp-room-detail-link:hover {
        color: #9C6D07 !important;
    }
    .vp-room-book-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 24px;
        background: #E2BD6B;
        color: #111315 !important;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        letter-spacing: -0.01em;
        text-decoration: none !important;
        border-radius: 8px;
        transition: background .2s ease, transform .2s ease;
        white-space: nowrap;
    }
    .vp-room-book-btn:hover {
        background: #111315;
        color: #FFFFFF !important;
    }

    /* SERVICES BAND */
    .vp-services-band {
        margin-top: 48px;
        background: #FFFFFF;
        border: 1px solid #E2DBD0;
        padding: 28px 34px;
    }
    .vp-services-head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }
    .vp-services-eyebrow {
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.18em;
        color: #9C6D07;
    }
    .vp-services-title {
        font-family: 'Geist', sans-serif !important;
        font-size: 20px !important;
        font-weight: 500 !important;
        color: #111315 !important;
        margin: 0 !important;
    }
    .vp-services-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }
    .vp-srv-item {
        padding: 14px 16px;
        background: #FAF8F4;
        border: 1px solid #EAE3D8;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .vp-srv-name {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #111315;
    }
    .vp-srv-price {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: #9C6D07;
    }

    /* CONCIERGE BAR */
    .vp-rooms-concierge {
        margin-top: 28px;
        background: #111315;
        color: #FFFFFF;
        border: 1px solid #26292E;
        padding: 30px 34px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }
    .vp-concierge-eyebrow {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 0.18em;
        color: #DFBE74;
        margin-bottom: 6px;
    }
    .vp-concierge-copy h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 22px !important;
        font-weight: 500 !important;
        color: #FFFFFF !important;
        margin: 0 0 6px !important;
    }
    .vp-concierge-copy p {
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        color: rgba(255, 255, 255, 0.78);
        margin: 0;
        max-width: 600px;
    }
    .vp-concierge-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .vp-concierge-call,
    .vp-concierge-wa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 22px;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        text-decoration: none !important;
        transition: all .2s ease;
        white-space: nowrap;
    }
    .vp-concierge-call {
        background: #C59B45;
        color: #111315 !important;
    }
    .vp-concierge-call:hover {
        background: #FFFFFF;
    }
    .vp-concierge-wa {
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #FFFFFF !important;
    }
    .vp-concierge-wa:hover {
        border-color: #C59B45;
        color: #DFBE74 !important;
    }

    .vp-rooms-empty {
        background: #FFFFFF;
        border: 1px solid #E2DBD0;
        padding: 56px 24px;
        text-align: center;
    }

    /* SCROLL REVEAL */
    .vp-reveal {
        opacity: 0;
        transform: translateY(16px);
        transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .vp-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 1024px) {
        .vp-services-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 991.98px) {
        .vp-rooms-filter {
            grid-template-columns: repeat(2, 1fr);
        }
        .vp-rf-cell {
            border-bottom: 1px solid #EAE4DA;
        }
        .vp-rf-submit {
            grid-column: 1 / -1;
            min-height: 50px;
        }
        .vp-room-card {
            grid-template-columns: 1fr;
        }
        .vp-room-media {
            padding: 20px;
            border-right: none;
            border-bottom: 1px solid #E8E1D6;
        }
        .vp-room-frame {
            width: 100%;
            max-width: 340px;
            height: 215px;
        }
        .vp-room-content {
            padding: 24px 24px;
        }
    }
    @media (max-width: 767.98px) {
        .vp-rooms-inner {
            padding: 0 16px;
        }
        .vp-rooms-hero {
            padding: 42px 0 36px;
        }
        .vp-rooms-filter {
            grid-template-columns: 1fr;
        }
        .vp-rf-cell {
            border-right: none;
        }
        .vp-guest-popover {
            left: 0;
            right: 0;
            width: 100%;
        }
        .vp-perks-row {
            justify-content: flex-start;
            gap: 8px 14px;
        }
        .vp-perk-sep {
            display: none;
        }
        .vp-perks-row span {
            font-size: 11.5px;
        }
        .vp-rooms-list-sec {
            padding: 28px 0 54px;
        }
        .vp-room-media {
            padding: 16px;
        }
        .vp-room-frame {
            max-width: 100%;
            height: 200px;
        }
        .vp-room-content {
            padding: 20px 18px;
            gap: 16px;
        }
        .vp-room-specs {
            grid-template-columns: 1fr;
            gap: 7px;
        }
        .vp-room-footer {
            flex-direction: column;
            align-items: stretch;
        }
        .vp-room-actions {
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 10px;
        }
        .vp-room-detail-link {
            text-align: center;
            border-bottom: none;
            padding: 6px 0;
        }
        .vp-room-book-btn {
            width: 100%;
        }
        .vp-services-band,
        .vp-rooms-concierge {
            padding: 24px 20px;
        }
        .vp-services-grid {
            grid-template-columns: 1fr;
        }
        .vp-concierge-actions {
            width: 100%;
        }
        .vp-concierge-call,
        .vp-concierge-wa {
            flex: 1;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const els = document.querySelectorAll('.vp-reveal');
    if (!('IntersectionObserver' in window)) {
        els.forEach(el => el.classList.add('is-visible'));
        return;
    }
    const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });
    els.forEach(el => obs.observe(el));

    const guestsTrigger = document.getElementById('rfGuestsTrigger');
    const guestPop = document.getElementById('rfGuestPopover');
    const guestsInput = document.getElementById('rfGuestsInput');
    const guestsLabel = document.getElementById('rfGuestsLabel');
    const adultsEl = document.getElementById('rfAdultsCount');
    const childrenEl = document.getElementById('rfChildrenCount');

    let adults = parseInt(adultsEl?.textContent || '2', 10) || 2;
    let children = parseInt(childrenEl?.textContent || '0', 10) || 0;

    if (guestsTrigger && guestPop) {
        guestsTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = guestPop.classList.toggle('is-open');
            guestsTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        guestPop.addEventListener('click', (e) => e.stopPropagation());

        document.querySelectorAll('.vp-step-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const g = btn.dataset.g;
                const d = parseInt(btn.dataset.d, 10);
                if (g === 'adults') {
                    adults = Math.max(1, Math.min(8, adults + d));
                } else {
                    children = Math.max(0, Math.min(6, children + d));
                }
                adultsEl.textContent = adults;
                childrenEl.textContent = children;
                const total = adults + children;
                guestsInput.value = total;
                guestsLabel.textContent = total + (total === 1 ? ' guest' : ' guests');
            });
        });

        document.addEventListener('click', () => {
            guestPop.classList.remove('is-open');
            guestsTrigger.setAttribute('aria-expanded', 'false');
        });
    }
});
</script>
@endpush
