@extends('layouts.frontend')

@section('content')
<!-- HERO BREADCRUMB BANNER -->
<section class="vp-ct-hero">
    <div class="vp-ct-hero-bg" style="background-image: url('{{ asset('images/places/places-sunset-hd.jpg') }}');"></div>
    <div class="vp-ct-hero-scrim"></div>
    <div class="vp-ct-inner vp-ct-hero-content">
        <div class="vp-ct-eyebrow vp-ct-anim">GET IN TOUCH &bull; MCLEOD GANJ, DHARAMSHALA</div>
        <h1 class="vp-ct-title vp-ct-anim" style="animation-delay: 80ms;">Contact Villa Paradiso</h1>
        <p class="vp-ct-hero-sub vp-ct-anim" style="animation-delay: 140ms;">
            Reach our reservations desk for room bookings, travel directions, or bespoke stay inquiries in the Himalayas.
        </p>
        <nav class="vp-ct-breadcrumb vp-ct-anim" style="animation-delay: 200ms;" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span class="vp-ct-sep" aria-hidden="true">/</span>
            <span class="vp-ct-current">Contact Us</span>
        </nav>
    </div>
</section>

<!-- CONTACT DETAILS, MAP & INQUIRY FORM -->
<section class="vp-ct-page">
    <div class="vp-ct-inner">
        <div class="vp-ct-layout">
            <!-- Left: Authentic Contact Cards -->
            <div class="vp-ct-left">
                <div class="vp-ct-card vp-ct-reveal" data-delay="0">
                    <div class="vp-ct-card-head">
                        <span class="vp-ct-ico"><i class="fa-solid fa-phone-volume"></i></span>
                        <div>
                            <span class="vp-ct-lbl">CENTRAL RESERVATIONS</span>
                            <h2>Reservations &amp; Telephone</h2>
                        </div>
                    </div>
                    <p class="vp-ct-hours">10:00 hrs &ndash; 18:00 hrs IST</p>
                    <div class="vp-ct-phones">
                        <a href="tel:+919910744466">+91 99107 44466</a>
                        <a href="tel:+911146301137">+91 11 4630 1137</a>
                    </div>
                    <div class="vp-ct-directions">
                        <span class="vp-ct-dir-lbl">Hotel Directions (Kindly Contact)</span>
                        <a href="tel:+919805523040">+91 98055 23040</a>
                    </div>
                </div>

                <div class="vp-ct-card vp-ct-reveal" data-delay="100">
                    <div class="vp-ct-card-head">
                        <span class="vp-ct-ico"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <span class="vp-ct-lbl">LOCATION</span>
                            <h2>Property Address</h2>
                        </div>
                    </div>
                    <p class="vp-ct-addr">
                        Potala Road (Old Jogiwara Rd), McLeod Ganj,<br>
                        Dharamsala, District Kangra,<br>
                        Himachal Pradesh, India &mdash; 176219
                    </p>
                </div>

                <div class="vp-ct-card vp-ct-reveal" data-delay="200">
                    <div class="vp-ct-card-head">
                        <span class="vp-ct-ico"><i class="fa-solid fa-envelope"></i></span>
                        <div>
                            <span class="vp-ct-lbl">EMAIL &amp; TIMINGS</span>
                            <h2>Direct Desk &amp; Social</h2>
                        </div>
                    </div>
                    <a href="mailto:query@villaparadiso.in" class="vp-ct-mail">query@villaparadiso.in</a>
                    <div class="vp-ct-timings">
                        <div><span>Check-In</span><strong>{{ $hotel?->checkIn ?: '1:00 PM' }}</strong></div>
                        <div><span>Check-Out</span><strong>{{ $hotel?->checkOut ?: '11:00 AM' }}</strong></div>
                    </div>
                    <div class="vp-ct-social">
                        <a href="https://www.facebook.com/Villa-Paradiso-334992121417/" target="_blank" rel="noopener" class="vp-soc-fb" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/villaparadisohotel/?ref=badge" target="_blank" rel="noopener" class="vp-soc-ig" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://twitter.com/Villa_Paradiso" target="_blank" rel="noopener" class="vp-soc-x" aria-label="Twitter">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="https://wa.me/919910744466" target="_blank" rel="noopener" class="vp-soc-wa" aria-label="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right: Direct Inquiry Form -->
            <div class="vp-ct-right vp-ct-reveal" data-delay="120">
                <div class="vp-ct-form-card">
                    <div class="vp-ct-form-head">
                        <span class="vp-ct-form-eyebrow">DIRECT INQUIRY</span>
                        <h2>Send Us a Message</h2>
                        <p>Share your travel dates or questions and our team will get back shortly.</p>
                    </div>
                    <div class="vp-ct-form-body">
                        @if(session('success'))
                            <div class="vp-ct-alert-ok">{{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="vp-ct-alert-err">
                                @foreach($errors->all() as $err)
                                    <div>&bull; {{ $err }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('reviews.store') }}" method="POST" class="vp-ct-form">
                            @csrf
                            <div class="vp-ct-grid-2">
                                <div class="vp-ct-field">
                                    <label for="ctName">Full Name</label>
                                    <input id="ctName" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Rohan Kapoor" required>
                                </div>
                                <div class="vp-ct-field">
                                    <label for="ctEmail">Email Address</label>
                                    <input id="ctEmail" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                                </div>
                            </div>
                            <div class="vp-ct-field">
                                <label for="ctSubject">Subject / Inquiry Type</label>
                                <input id="ctSubject" type="text" name="title" value="{{ old('title') }}" placeholder="Room reservation, group stay, directions..." required>
                            </div>
                            <div class="vp-ct-field vp-ct-field-grow">
                                <label for="ctMsg">Message</label>
                                <textarea id="ctMsg" name="reviews" rows="5" placeholder="How can we assist you?" required>{{ old('reviews') }}</textarea>
                            </div>
                            <button type="submit" class="vp-ct-submit">
                                <span>Send Message</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                            <div class="vp-ct-form-note">
                                <i class="fa-regular fa-clock"></i>
                                <span>Prompt desk response &bull; Urgent queries: <a href="tel:+919910744466">+91 99107 44466</a></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full-Width Location & Map Section Below -->
        <div class="vp-ct-map-section vp-ct-reveal" data-delay="140">
            <div class="vp-ct-map-head">
                <div>
                    <span class="vp-ct-lbl">FIND US IN MCLEOD GANJ</span>
                    <h3>Directions to Villa Paradiso</h3>
                    <p>Potala Road (Old Jogiwara Rd), McLeod Ganj, Dharamsala &bull; Himachal Pradesh 176219</p>
                </div>
                <a href="https://maps.google.com/?q=Villa+Paradiso+Mcleodganj+Dharamsala" target="_blank" rel="noopener" class="vp-ct-map-btn">
                    <span>Open in Google Maps</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
            <div class="vp-ct-map-card">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3374.922910377116!2d76.32514191453153!3d32.233242118820215!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391b56d4dc504ce3%3A0xc66a42d69861ffac!2sVilla+Paradiso!5e0!3m2!1sen!2sin!4v1455887933539"
                    width="100%"
                    height="380"
                    style="border:0; display:block;"
                    allowfullscreen=""
                    loading="lazy"
                    title="Villa Paradiso McLeod Ganj Map"
                ></iframe>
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
    .vp-ct-inner {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 28px;
    }

    @keyframes vpCtFadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .vp-ct-anim {
        opacity: 0;
        animation: vpCtFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    /* HERO */
    .vp-ct-hero {
        position: relative;
        background: #141618;
        color: #FFFFFF;
        padding: 56px 0 48px;
        border-bottom: 1px solid rgba(226, 189, 107, 0.45);
        overflow: hidden;
    }
    .vp-ct-hero-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center 42%;
        opacity: 0.40;
    }
    .vp-ct-hero-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(20, 22, 24, 0.56) 0%, rgba(20, 22, 24, 0.88) 100%);
    }
    .vp-ct-hero-content {
        position: relative;
        z-index: 2;
    }
    .vp-ct-eyebrow {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.2em;
        color: #E2BD6B;
        margin-bottom: 10px;
    }
    .vp-ct-title {
        font-family: 'Geist', sans-serif !important;
        font-weight: 500 !important;
        font-size: clamp(32px, 3.6vw, 48px) !important;
        line-height: 1.08 !important;
        letter-spacing: -0.028em !important;
        color: #FFFFFF !important;
        margin: 0 0 10px !important;
    }
    .vp-ct-hero-sub {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        color: rgba(255, 255, 255, 0.86);
        margin: 0 0 16px;
        max-width: 600px;
    }
    .vp-ct-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.72);
    }
    .vp-ct-breadcrumb a {
        color: rgba(255, 255, 255, 0.86) !important;
        font-weight: 500;
        text-decoration: none !important;
    }
    .vp-ct-breadcrumb a:hover {
        color: #E2BD6B !important;
    }
    .vp-ct-sep {
        color: rgba(226, 189, 107, 0.65);
    }
    .vp-ct-current {
        color: #E2BD6B;
        font-weight: 600;
    }

    /* MAIN PAGE */
    .vp-ct-page {
        background: #FAF8F4;
        padding: 50px 0 80px;
    }
    .vp-ct-layout {
        display: grid;
        grid-template-columns: 0.92fr 1.08fr;
        gap: 32px;
        align-items: stretch;
    }
    .vp-ct-left {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 20px;
    }
    .vp-ct-right {
        display: flex;
        flex-direction: column;
    }
    .vp-ct-form-card {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #FFFFFF;
        border: 1px solid #DCD4C7;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(20, 22, 24, 0.06);
    }
    .vp-ct-form-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding: 24px 28px 26px;
    }
    .vp-ct-form {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .vp-ct-field-grow {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .vp-ct-field-grow textarea {
        flex: 1;
        min-height: 150px;
        resize: vertical;
    }
    .vp-ct-form-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        color: #6B635B;
        padding-top: 6px;
    }
    .vp-ct-form-note i {
        color: #9C6D07;
    }
    .vp-ct-form-note a {
        color: #141618;
        font-weight: 600;
        text-decoration: none;
    }
    .vp-ct-card {
        background: #FFFFFF;
        border: 1px solid #E5DDD0;
        border-radius: 14px;
        padding: 24px 26px;
        box-shadow: 0 10px 28px rgba(20, 22, 24, 0.04);
        transition: border-color .25s ease, transform .25s ease;
    }
    .vp-ct-card:hover {
        border-color: #C59B45;
        transform: translateY(-2px);
    }
    .vp-ct-card-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 14px;
    }
    .vp-ct-ico {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #FAF5EA;
        border: 1px solid #EADDC2;
        color: #9C6D07;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }
    .vp-ct-lbl {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.16em;
        color: #9C6D07;
        margin-bottom: 2px;
    }
    .vp-ct-card h2 {
        font-family: 'Geist', sans-serif !important;
        font-size: 19px !important;
        font-weight: 600 !important;
        color: #141618 !important;
        margin: 0 !important;
    }
    .vp-ct-hours {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        font-weight: 500;
        color: #6B635B;
        margin: 0 0 10px;
    }
    .vp-ct-phones {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 14px;
    }
    .vp-ct-phones a {
        font-family: 'Geist', sans-serif;
        font-size: 17px;
        font-weight: 600;
        color: #141618 !important;
        text-decoration: none !important;
    }
    .vp-ct-phones a:hover {
        color: #9C6D07 !important;
    }
    .vp-ct-directions {
        padding-top: 12px;
        border-top: 1px solid #EFEAE1;
    }
    .vp-ct-dir-lbl {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        color: #6B635B;
        margin-bottom: 3px;
    }
    .vp-ct-directions a {
        font-family: 'Geist', sans-serif;
        font-size: 15.5px;
        font-weight: 600;
        color: #9C6D07 !important;
        text-decoration: none !important;
    }
    .vp-ct-addr {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        line-height: 1.7;
        color: #1E2022;
        margin: 0;
    }
    .vp-ct-mail {
        display: inline-block;
        font-family: 'Geist', sans-serif;
        font-size: 16.5px;
        font-weight: 600;
        color: #141618 !important;
        text-decoration: none !important;
        margin-bottom: 14px;
    }
    .vp-ct-mail:hover {
        color: #9C6D07 !important;
    }
    .vp-ct-timings {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        padding: 12px 0;
        border-top: 1px solid #EFEAE1;
        border-bottom: 1px solid #EFEAE1;
        margin-bottom: 14px;
    }
    .vp-ct-timings span {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        color: #6B635B;
    }
    .vp-ct-timings strong {
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        color: #141618;
    }
    .vp-ct-social {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .vp-ct-social a {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        color: #FFFFFF !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        text-decoration: none !important;
        transition: transform .2s ease, box-shadow .2s ease, opacity .2s ease;
    }
    .vp-ct-social a:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(20, 22, 24, 0.16);
        opacity: 0.94;
    }
    .vp-soc-fb { background: #1877F2; }
    .vp-soc-ig { background: linear-gradient(135deg, #F58529 0%, #DD2A7B 52%, #8134AF 100%); }
    .vp-soc-x  { background: #141618; }
    .vp-soc-wa { background: #25D366; }

    /* FULL-WIDTH MAP SECTION BELOW */
    .vp-ct-map-section {
        margin-top: 44px;
        background: #FFFFFF;
        border: 1px solid #E2D9CB;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 14px 36px rgba(20, 22, 24, 0.05);
    }
    .vp-ct-map-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 20px;
    }
    .vp-ct-map-head h3 {
        font-family: 'Geist', sans-serif !important;
        font-size: 24px !important;
        font-weight: 600 !important;
        color: #141618 !important;
        margin: 0 0 4px !important;
    }
    .vp-ct-map-head p {
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        color: #5C554E;
        margin: 0;
    }
    .vp-ct-map-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        background: #FAF5EA;
        border: 1px solid #C59B45;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #141618 !important;
        text-decoration: none !important;
        transition: all .2s ease;
    }
    .vp-ct-map-btn:hover {
        background: #141618;
        color: #E2BD6B !important;
        border-color: #141618;
    }
    .vp-ct-map-card {
        border: 1px solid #E5DDD0;
        border-radius: 12px;
        overflow: hidden;
    }
    .vp-ct-map-card iframe {
        display: block;
    }
    .vp-ct-form-head {
        background: #141618;
        color: #FFFFFF;
        padding: 20px 26px;
        border-bottom: 2px solid #C59B45;
    }
    .vp-ct-form-eyebrow {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.16em;
        color: #E2BD6B;
        margin-bottom: 4px;
    }
    .vp-ct-form-head h2 {
        font-family: 'Geist', sans-serif !important;
        font-size: 22px !important;
        font-weight: 500 !important;
        color: #FFFFFF !important;
        margin: 0 0 4px !important;
    }
    .vp-ct-form-head p {
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.76);
        margin: 0;
    }
    .vp-ct-alert-ok {
        margin-bottom: 14px;
        padding: 10px 12px;
        background: #EDF7F1;
        border: 1px solid #CBE7D6;
        border-radius: 6px;
        color: #0F5132;
        font-size: 12.5px;
    }
    .vp-ct-alert-err {
        margin-bottom: 14px;
        padding: 10px 12px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        border-radius: 6px;
        color: #991B1B;
        font-size: 12px;
    }
    .vp-ct-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    .vp-ct-field label {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        color: #4A443F;
        margin-bottom: 4px;
    }
    .vp-ct-field input,
    .vp-ct-field textarea {
        width: 100%;
        padding: 9.5px 12px;
        background: #FAF8F5;
        border: 1px solid #DFD7CA;
        border-radius: 6px;
        font-family: 'Inter', sans-serif;
        font-size: 13.5px;
        color: #141618;
        outline: none;
        transition: border-color .2s ease, background .2s ease;
    }
    .vp-ct-field input:focus,
    .vp-ct-field textarea:focus {
        border-color: #C59B45;
        background: #FFFFFF;
    }
    .vp-ct-submit {
        width: 100%;
        padding: 13px 22px;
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
    .vp-ct-submit:hover {
        background: #141618;
        color: #FFFFFF;
    }

    /* SCROLL REVEAL */
    .vp-ct-reveal {
        opacity: 0;
        transform: translateY(24px);
        transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .vp-ct-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 991.98px) {
        .vp-ct-layout {
            grid-template-columns: 1fr;
            gap: 24px;
        }
    }
    @media (max-width: 767.98px) {
        .vp-ct-inner {
            padding: 0 16px;
        }
        .vp-ct-hero {
            padding: 38px 0 34px;
        }
        .vp-ct-page {
            padding: 28px 0 54px;
        }
        .vp-ct-card,
        .vp-ct-form-head,
        .vp-ct-form-body {
            padding: 20px 18px;
        }
        .vp-ct-grid-2 {
            grid-template-columns: 1fr;
        }
        .vp-ct-map-section {
            margin-top: 28px;
            padding: 18px;
        }
        .vp-ct-map-btn {
            width: 100%;
            justify-content: center;
        }
        .vp-ct-map-card iframe {
            height: 260px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const els = document.querySelectorAll('.vp-ct-reveal');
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
