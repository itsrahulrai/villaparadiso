@extends('layouts.frontend')

@section('content')
@php
    $rate = $price?->price ?? $price?->offerRate ?? $price?->rackRate ?? 2500;
    $rack = $price?->rackRate ?? $rate;
    $taxPercent = $tax?->taxFee ?? 12;
    $img = $room->imageName ? asset('hotel-img/' . $room->imageName) : asset('home-img/slider-11.jpg');
    $availRooms = $room->total_room ?: ($room->no_of_rooms ?: 2);
    $maxGuests = $room->max_guest ?: ($room->max_guests ?: 2);
    $desc = trim(strip_tags((string) ($room->room_desc ?: $room->description ?: 'Designed for comfort and tranquility with warm timber interiors and mountain views.')));
    $inclusions = trim(strip_tags((string) ($room->inclusions ?? '')));

    $defaultIn = old('checkIn', request('check_in') ?: date('Y-m-d'));
    $defaultOut = old('checkOut', request('check_out') ?: date('Y-m-d', strtotime('+1 day')));
    $defaultAdults = old('totalAdult', max(1, (int) (request('guests') ?: 2)));
@endphp

<!-- HERO BREADCRUMB BANNER -->
<section class="vp-rd-hero-banner">
    <div class="vp-rd-hero-bg" style="background-image: url('{{ asset('images/places/places-sunset-hd.jpg') }}');"></div>
    <div class="vp-rd-hero-scrim"></div>
    <div class="vp-rd-inner vp-rd-hero-content">
        <div class="vp-rd-eyebrow">MCLEOD GANJ &bull; DHARAMSHALA</div>
        <h1 class="vp-rd-banner-title">{{ $room->room_name }}</h1>
        <nav class="vp-rd-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span class="vp-rd-sep" aria-hidden="true">/</span>
            <a href="{{ route('rooms') }}">Rooms &amp; Suites</a>
            <span class="vp-rd-sep" aria-hidden="true">/</span>
            <span class="vp-rd-current">{{ $room->room_name }}</span>
        </nav>
    </div>
</section>

<section class="vp-rd-page">
    <div class="vp-rd-inner">
        <div class="vp-rd-layout">
            <!-- Left: Unified Editorial Room Dossier -->
            <div class="vp-rd-main">
                <div class="vp-rd-dossier">
                    <div class="vp-rd-hero-row">
                        <div class="vp-rd-media-mat">
                            <div class="vp-rd-frame">
                                <img src="{{ $img }}" alt="{{ $room->room_name }}" class="vp-rd-img">
                            </div>
                        </div>

                        <div class="vp-rd-head-info">
                            <div class="vp-rd-kicker">VILLA PARADISO &bull; MCLEOD GANJ</div>
                            <h2 class="vp-rd-title">{{ $room->room_name }}</h2>
                            <div class="vp-rd-quick-meta">
                                <span>Up to {{ $maxGuests }} {{ $maxGuests == 1 ? 'Guest' : 'Guests' }}</span>
                                <span class="vp-dot">&middot;</span>
                                <span>{{ $availRooms }} {{ $availRooms == 1 ? 'Room' : 'Rooms' }} Available</span>
                            </div>
                            <div class="vp-rd-checkin-note">
                                <div><span class="vp-ci-lbl">Check-in</span><strong>1:00 PM</strong></div>
                                <div><span class="vp-ci-lbl">Check-out</span><strong>11:00 AM</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="vp-rd-overview-block">
                        <h2 class="vp-rd-sec-title">Suite Overview</h2>
                        <p class="vp-rd-desc">{!! nl2br(e($desc)) !!}</p>

                        <ul class="vp-rd-specs">
                            <li>Dhauladhar &amp; Valley Views</li>
                            <li>Complimentary High-Speed Wi-Fi</li>
                            <li>Plush Bedding &amp; Warm Interiors</li>
                            <li>In-Room Tea &amp; Coffee Maker</li>
                            <li>Cafe Paradiso Dining Access</li>
                            <li>24-Hour Front Desk Assistance</li>
                        </ul>

                        @if($inclusions !== '')
                        <div class="vp-rd-inclusions">
                            <strong>Included in Your Stay:</strong> {{ $inclusions }}
                        </div>
                        @endif
                    </div>
                </div>

                @if(isset($otherRooms) && $otherRooms->count() > 0)
                <div class="vp-rd-section-card">
                    <div class="vp-rd-other-head">
                        <h2 class="vp-rd-sec-title mb-0">Other Room Categories</h2>
                        <a href="{{ route('rooms') }}" class="vp-rd-all-link">View All</a>
                    </div>
                    <div class="vp-rd-other-grid">
                        @foreach($otherRooms->take(3) as $oRoom)
                        @php
                            $oPrice = $oRoom->prices->first();
                            $oRate = $oPrice?->price ?? $oPrice?->offerRate ?? $oPrice?->rackRate ?? 2500;
                            $oImg = $oRoom->imageName ? asset('hotel-img/' . $oRoom->imageName) : asset('home-img/slider-11.jpg');
                        @endphp
                        <a href="{{ route('rooms.show', ['slug' => $oRoom->slug]) }}" class="vp-rd-other-card">
                            <div class="vp-rd-other-thumb">
                                <img src="{{ $oImg }}" alt="{{ $oRoom->room_name }}" loading="lazy">
                            </div>
                            <div class="vp-rd-other-body">
                                <strong>{{ $oRoom->room_name }}</strong>
                                <span>&#8377;{{ number_format($oRate) }} / night</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Right: Sticky Reservation Card -->
            <aside class="vp-rd-aside">
                <div class="vp-rd-booking-card">
                    <div class="vp-rd-price-head">
                        <div>
                            <span class="vp-rd-rate-lbl">Direct Nightly Tariff</span>
                            <div class="vp-rd-rate-row">
                                <strong class="vp-rd-rate-val">&#8377;{{ number_format($rate) }}</strong>
                                <span class="vp-rd-rate-unit">/ night</span>
                                @if($rack > $rate)
                                    <span class="vp-rd-rate-rack">&#8377;{{ number_format($rack) }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="vp-rd-tax-badge">+ {{ $taxPercent }}% Taxes</span>
                    </div>

                    <div class="vp-rd-card-body">

                    @if($errors->any())
                    <div class="vp-rd-errors">
                        @foreach($errors->all() as $err)
                            <div>&bull; {{ $err }}</div>
                        @endforeach
                    </div>
                    @endif

                    <form action="{{ route('rooms.book') }}" method="POST" class="vp-rd-form" id="vpBookingForm">
                        @csrf
                        <input type="hidden" name="roomId" value="{{ $room->Id }}">

                        <div class="vp-rd-grid-2">
                            <div class="vp-rd-field">
                                <label for="rdCheckIn">Check-In</label>
                                <input id="rdCheckIn" type="date" name="checkIn" value="{{ $defaultIn }}" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="vp-rd-field">
                                <label for="rdCheckOut">Check-Out</label>
                                <input id="rdCheckOut" type="date" name="checkOut" value="{{ $defaultOut }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            </div>
                        </div>

                        <div class="vp-rd-grid-3">
                            <div class="vp-rd-field">
                                <label for="rdRooms">Rooms</label>
                                <input id="rdRooms" type="number" name="totalRoom" value="{{ old('totalRoom', 1) }}" min="1" max="{{ max(1, $availRooms) }}" required>
                            </div>
                            <div class="vp-rd-field">
                                <label for="rdAdults">Adults</label>
                                <input id="rdAdults" type="number" name="totalAdult" value="{{ $defaultAdults }}" min="1" max="10" required>
                            </div>
                            <div class="vp-rd-field">
                                <label for="rdKids">Kids</label>
                                <input id="rdKids" type="number" name="totalKids" value="{{ old('totalKids', 0) }}" min="0" max="6">
                            </div>
                        </div>

                        <div class="vp-rd-grid-2">
                            <div class="vp-rd-field">
                                <label for="rdFirst">First Name</label>
                                <input id="rdFirst" type="text" name="custFirstName" value="{{ old('custFirstName') }}" placeholder="e.g. Aarav" required>
                            </div>
                            <div class="vp-rd-field">
                                <label for="rdLast">Last Name</label>
                                <input id="rdLast" type="text" name="custLastName" value="{{ old('custLastName') }}" placeholder="e.g. Sharma" required>
                            </div>
                        </div>

                        <div class="vp-rd-grid-2">
                            <div class="vp-rd-field">
                                <label for="rdMobile">Mobile Number</label>
                                <input id="rdMobile" type="tel" name="CustMobileNo" value="{{ old('CustMobileNo') }}" placeholder="10-digit mobile" required>
                            </div>
                            <div class="vp-rd-field">
                                <label for="rdEmail">Email Address</label>
                                <input id="rdEmail" type="email" name="custEmail" value="{{ old('custEmail') }}" placeholder="you@example.com" required>
                            </div>
                        </div>

                        <div class="vp-rd-field">
                            <label for="rdPayment">Payment Option</label>
                            <select id="rdPayment" name="payment_mode">
                                <option value="Pay at Hotel" {{ old('payment_mode') === 'Pay at Hotel' ? 'selected' : '' }}>Pay at Hotel (Instant Confirmation)</option>
                                <option value="Bank Transfer" {{ old('payment_mode') === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer / UPI</option>
                            </select>
                        </div>

                        <!-- Live Estimate Summary -->
                        <div class="vp-rd-summary">
                            <div class="vp-rd-sum-row">
                                <span id="rdCalcLabel">&#8377;{{ number_format($rate) }} &times; 1 night &times; 1 room</span>
                                <span id="rdBaseAmt">&#8377;{{ number_format($rate) }}</span>
                            </div>
                            <div class="vp-rd-sum-row">
                                <span>Taxes &amp; GST ({{ $taxPercent }}%)</span>
                                <span id="rdTaxAmt">&#8377;{{ number_format(round($rate * $taxPercent / 100)) }}</span>
                            </div>
                            <div class="vp-rd-sum-total">
                                <span>Estimated Total</span>
                                <strong id="rdTotalAmt">&#8377;{{ number_format(round($rate * (1 + $taxPercent / 100))) }}</strong>
                            </div>
                        </div>

                        <button type="submit" class="vp-rd-submit">
                            <span>Confirm Reservation</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>

                        <div class="vp-rd-desk-help">
                            Direct booking desk: <a href="tel:+919910744466">+91 99107 44466</a>
                        </div>
                    </form>
                    </div>
                </div>
            </aside>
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
    .vp-rd-hero-banner {
        position: relative;
        background: #141618;
        color: #FFFFFF;
        padding: 48px 0 44px;
        border-bottom: 1px solid rgba(226, 189, 107, 0.45);
        overflow: hidden;
    }
    .vp-rd-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center 42%;
        opacity: 0.42;
    }
    .vp-rd-hero-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(20, 22, 24, 0.58) 0%, rgba(20, 22, 24, 0.86) 100%);
    }
    .vp-rd-hero-content {
        position: relative;
        z-index: 2;
    }
    .vp-rd-eyebrow {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.2em;
        color: #E2BD6B;
        margin-bottom: 10px;
    }
    .vp-rd-banner-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(30px, 3.4vw, 44px) !important;
        line-height: 1.08 !important;
        letter-spacing: -0.028em !important;
        color: #FFFFFF !important;
        margin: 0 0 12px !important;
    }
    .vp-rd-page {
        background: #FAF8F4;
        padding: 36px 0 76px;
    }
    .vp-rd-inner {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 28px;
    }
    .vp-rd-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.72);
    }
    .vp-rd-breadcrumb a {
        color: rgba(255, 255, 255, 0.84) !important;
        font-weight: 500;
        text-decoration: none !important;
        transition: color .2s ease;
    }
    .vp-rd-breadcrumb a:hover {
        color: #E2BD6B !important;
    }
    .vp-rd-current {
        color: #E2BD6B;
        font-weight: 600;
    }
    .vp-rd-sep {
        color: rgba(226, 189, 107, 0.65);
        font-size: 12px;
    }

    .vp-rd-layout {
        display: grid;
        grid-template-columns: 1.32fr 0.88fr;
        gap: 32px;
        align-items: start;
    }
    .vp-rd-main {
        display: flex;
        flex-direction: column;
        gap: 24px;
        min-width: 0;
    }

    /* UNIFIED EDITORIAL ROOM DOSSIER */
    .vp-rd-dossier {
        background: #FFFFFF;
        border: 1px solid #E2DBD0;
    }
    .vp-rd-hero-row {
        display: grid;
        grid-template-columns: 348px 1fr;
        align-items: stretch;
        border-bottom: 1px solid #ECE6DC;
    }
    .vp-rd-media-mat {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: #F6F3ED;
        border-right: 1px solid #E8E1D6;
    }
    .vp-rd-frame {
        width: 312px;
        height: 212px;
        padding: 5px;
        background: #FFFFFF;
        border: 1.5px solid #C59B45;
        box-shadow: 0 10px 24px rgba(17, 19, 21, 0.08);
        overflow: hidden;
    }
    .vp-rd-img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        border: 1px solid #E8E1D6;
    }
    .vp-rd-head-info {
        padding: 28px 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .vp-rd-kicker {
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.18em;
        color: #9C6D07;
        margin-bottom: 8px;
    }
    .vp-rd-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 600 !important;
        font-size: clamp(26px, 2.5vw, 34px) !important;
        line-height: 1.12 !important;
        letter-spacing: -0.025em !important;
        color: #141618 !important;
        margin: 0 0 10px !important;
    }
    .vp-rd-quick-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #2A2724;
        padding-bottom: 16px;
        border-bottom: 1px solid #EFEAE1;
    }
    .vp-dot {
        color: #B8860B;
    }
    .vp-rd-checkin-note {
        display: flex;
        gap: 28px;
        flex-wrap: wrap;
        margin-top: 14px;
    }
    .vp-rd-checkin-note > div {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .vp-ci-lbl {
        font-family: 'Inter', sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #7A7269;
    }
    .vp-rd-checkin-note strong {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #141618;
    }
    .vp-rd-overview-block {
        padding: 30px 34px;
    }

    /* OVERVIEW & SPECS CARD */
    .vp-rd-section-card {
        background: #FFFFFF;
        border: 1px solid #E2DBD0;
        padding: 30px 32px;
    }
    .vp-rd-sec-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: 22px !important;
        letter-spacing: -0.02em !important;
        color: #141618 !important;
        margin: 0 0 14px !important;
    }
    .vp-rd-desc {
        font-family: 'Inter', sans-serif;
        font-size: 14.5px;
        line-height: 1.75;
        color: #1E2022;
        margin: 0 0 22px;
    }
    .vp-rd-specs {
        list-style: none;
        padding: 18px 0 0;
        margin: 0;
        border-top: 1px solid #EFEAE1;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 24px;
    }
    .vp-rd-specs li {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #1E2022;
        position: relative;
        padding-left: 14px;
    }
    .vp-rd-specs li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 8px;
        width: 5px;
        height: 1px;
        background: #B8860B;
    }
    .vp-rd-inclusions {
        margin-top: 20px;
        padding: 12px 14px;
        background: #FAF8F4;
        border-left: 2px solid #B8860B;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: #1E2022;
    }

    /* OTHER ROOMS */
    .vp-rd-other-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .vp-rd-all-link {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #9C6D07 !important;
        text-decoration: none !important;
        border-bottom: 1px solid #C59B45;
    }
    .vp-rd-other-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }
    .vp-rd-other-card {
        display: block;
        border: 1px solid #E8E1D6;
        background: #FAF8F4;
        text-decoration: none !important;
        transition: border-color .2s ease;
    }
    .vp-rd-other-card:hover {
        border-color: #B8860B;
    }
    .vp-rd-other-thumb {
        height: 120px;
        overflow: hidden;
        background: #EAE4DA;
    }
    .vp-rd-other-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .vp-rd-other-body {
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .vp-rd-other-body strong {
        font-family: 'Geist', sans-serif;
        font-size: 14.5px;
        font-weight: 600;
        color: #141618;
    }
    .vp-rd-other-body span {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: #9C6D07;
    }

    /* RIGHT BOOKING CARD */
    .vp-rd-aside {
        position: -webkit-sticky;
        position: sticky;
        top: 104px;
        align-self: start;
        z-index: 10;
    }
    .vp-rd-booking-card {
        background: #FFFFFF;
        border: 1px solid #DCD4C7;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(20, 22, 24, 0.08);
    }
    .vp-rd-price-head {
        background: #141618;
        color: #FFFFFF;
        padding: 16px 22px;
        border-bottom: 2px solid #C59B45;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
    }
    .vp-rd-card-body {
        padding: 18px 22px 20px;
    }
    .vp-rd-rate-lbl {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #E2BD6B;
        margin-bottom: 3px;
    }
    .vp-rd-rate-row {
        display: flex;
        align-items: baseline;
        gap: 6px;
    }
    .vp-rd-rate-val {
        font-family: 'Geist', sans-serif;
        font-size: 27px;
        font-weight: 600;
        color: #FFFFFF;
        line-height: 1;
    }
    .vp-rd-rate-unit {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.78);
    }
    .vp-rd-rate-rack {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.5);
        text-decoration: line-through;
    }
    .vp-rd-tax-badge {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.8);
        white-space: nowrap;
    }

    .vp-rd-errors {
        margin-bottom: 12px;
        padding: 10px 12px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        border-radius: 6px;
        color: #991B1B;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
    }
    .vp-rd-form {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }
    .vp-rd-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .vp-rd-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }
    .vp-rd-field label {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 0.03em;
        color: #4A443F;
        margin-bottom: 4px;
    }
    .vp-rd-field input,
    .vp-rd-field select {
        width: 100%;
        padding: 8.5px 11px;
        background: #FAF8F5;
        border: 1px solid #DFD7CA;
        border-radius: 6px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #141618;
        outline: none;
        transition: border-color .2s ease, background .2s ease;
    }
    .vp-rd-field select {
        padding-right: 28px;
    }
    .vp-rd-field input:focus,
    .vp-rd-field select:focus {
        border-color: #C59B45;
        background: #FFFFFF;
    }

    .vp-rd-summary {
        background: #FAF8F4;
        border: 1px solid #EAE3D8;
        border-radius: 6px;
        padding: 11px 14px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        color: #3A3530;
    }
    .vp-rd-sum-row,
    .vp-rd-sum-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .vp-rd-sum-total {
        padding-top: 7px;
        border-top: 1px solid #E2DBD0;
        font-size: 13.5px;
        font-weight: 600;
        color: #141618;
    }
    .vp-rd-sum-total strong {
        font-family: 'Geist', sans-serif;
        font-size: 17px;
        font-weight: 600;
    }

    .vp-rd-submit {
        width: 100%;
        padding: 12px 20px;
        background: #E2BD6B;
        color: #141618;
        border: none;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }
    .vp-rd-submit:hover {
        background: #141618;
        color: #FFFFFF;
    }
    .vp-rd-desk-help {
        text-align: center;
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        color: #5C554E;
        margin-top: 2px;
    }
    .vp-rd-desk-help a {
        color: #141618;
        font-weight: 600;
        text-decoration: none;
    }

    @media (max-width: 1120px) {
        .vp-rd-hero-row {
            grid-template-columns: 1fr;
        }
        .vp-rd-media-mat {
            border-right: none;
            border-bottom: 1px solid #E8E1D6;
        }
    }
    @media (max-width: 991.98px) {
        .vp-rd-layout {
            grid-template-columns: 1fr;
            gap: 24px;
        }
        .vp-rd-aside {
            position: static;
        }
    }
    @media (max-width: 767.98px) {
        .vp-rd-hero-banner {
            padding: 34px 0 32px;
        }
        .vp-rd-page {
            padding: 22px 0 48px;
        }
        .vp-rd-inner {
            padding: 0 16px;
        }
        .vp-rd-media-mat {
            padding: 16px;
        }
        .vp-rd-frame {
            width: 100%;
            max-width: 320px;
            height: 205px;
        }
        .vp-rd-head-info,
        .vp-rd-overview-block,
        .vp-rd-section-card {
            padding: 20px 18px;
        }
        .vp-rd-price-head {
            padding: 18px 18px;
        }
        .vp-rd-card-body {
            padding: 18px;
        }
        .vp-rd-back-link {
            display: none;
        }
        .vp-rd-specs,
        .vp-rd-other-grid,
        .vp-rd-grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rate = {{ (float) $rate }};
    const taxPct = {{ (float) $taxPercent }};
    const ciEl = document.getElementById('rdCheckIn');
    const coEl = document.getElementById('rdCheckOut');
    const rmEl = document.getElementById('rdRooms');
    const calcLabel = document.getElementById('rdCalcLabel');
    const baseAmt = document.getElementById('rdBaseAmt');
    const taxAmt = document.getElementById('rdTaxAmt');
    const totalAmt = document.getElementById('rdTotalAmt');

    function fmt(n) {
        return '\u20B9' + Math.round(n).toLocaleString('en-IN');
    }

    function recalc() {
        if (!ciEl || !coEl || !rmEl) return;
        const d1 = new Date(ciEl.value);
        const d2 = new Date(coEl.value);
        let nights = Math.round((d2 - d1) / 86400000);
        if (!isFinite(nights) || nights < 1) nights = 1;
        const rooms = Math.max(1, parseInt(rmEl.value || '1', 10) || 1);
        const base = rate * nights * rooms;
        const tax = base * (taxPct / 100);
        const total = base + tax;

        calcLabel.textContent = fmt(rate) + ' \u00D7 ' + nights + (nights === 1 ? ' night' : ' nights') + ' \u00D7 ' + rooms + (rooms === 1 ? ' room' : ' rooms');
        baseAmt.textContent = fmt(base);
        taxAmt.textContent = fmt(tax);
        totalAmt.textContent = fmt(total);
    }

    [ciEl, coEl, rmEl].forEach(el => el && el.addEventListener('change', recalc));
    recalc();
});
</script>
@endpush
