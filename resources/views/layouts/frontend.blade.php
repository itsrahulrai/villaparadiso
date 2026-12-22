<!DOCTYPE html>
<html lang="en">
<head>
    @php
        $siteBrand = \App\Models\HotelMaster::first();
        $siteLogo = asset($siteBrand?->logo_path ?: 'images/logo.png');
        $siteFavicon = asset($siteBrand?->favicon_path ?: 'images/logo.png');
        $sitePhone = $siteBrand?->contact_phone ?: '+91 98055 23040';
        $sitePhoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $sitePhone);
        $siteEmail = $siteBrand?->contact_email ?: 'info@villaparadiso.in';
        $fbUrl = $siteBrand?->facebook_url ?? 'https://www.facebook.com/villaparadisoindia';
        $igUrl = $siteBrand?->instagram_url ?? 'https://www.instagram.com/villaparadisohotel';
        $xUrl = $siteBrand?->twitter_url ?? 'https://x.com/Villa_Paradiso';
        $taUrl = $siteBrand?->tripadvisor_url ?? 'https://www.tripadvisor.in/Hotel_Review-g319724-d3171919-Reviews-Villa_Paradiso-Dharamsala_Kangra_District_Himachal_Pradesh.html';
    @endphp
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $seo->meta_title ?? 'Villa Paradiso | Luxury Boutique Resort' }}</title>
    <meta name="description" content="{{ $seo->meta_description ?? 'Experience serene luxury, bespoke suites, fine dining at Cafe Paradiso, and curated hospitality at Villa Paradiso.' }}" />
    @if(!empty($seo->meta_keywords))
    <meta name="keywords" content="{{ $seo->meta_keywords }}" />
    @endif
    <meta name="robots" content="{{ $seo->robots_directive ?? 'index, follow' }}" />
    <link rel="canonical" href="{{ $seo->canonical_url ?: url()->current() }}" />

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $seo->meta_title ?? 'Villa Paradiso | Luxury Boutique Resort' }}" />
    <meta property="og:description" content="{{ $seo->meta_description ?? '' }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    @if(!empty($seo->og_image))
    <meta property="og:image" content="{{ $seo->og_image }}" />
    @endif

    <!-- Favicon -->
    <link rel="icon" href="{{ $siteFavicon }}" type="image/png" />
    <link rel="apple-touch-icon" href="{{ $siteFavicon }}" />

    <!-- Fonts (Standard swap load with preconnect to avoid late font-swap CLS) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @stack('head')

    <!-- Core Stylesheets (Unused AOS & Swiper CSS removed) -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" />

    @if(!request()->routeIs('home'))
    <!-- Tailwind utility support for inner pages without resetting Bootstrap -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: { preflight: false },
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#F9F8F5', 100: '#F2EFE8', 200: '#E5DEC9',
                            500: '#B8860B', 600: '#9A7009', 700: '#785606',
                            900: '#111315', 950: '#0B0D0E',
                        }
                    }
                }
            }
        }
    </script>
    @endif

    <style>
        /* Sharp Obsidian, Crisp White & Signature Gold Palette */
        :root {
            --primary: #111315;
            --primary-rgb: 17, 19, 21;
            --secondary: #3F444A;
            --secondary-rgb: 63, 68, 74;
            --accent: #B8860B;
            --accent-rgb: 184, 134, 11;
            --accent-hover: #9A7009;
            --bg-white: #FFFFFF;
            --bg-light: #F9F8F5;
            --text-primary: #111315;
            --text-secondary: #4B5563;
            --text-accent: #B8860B;
            --text-dark: #111315;
            --text-muted: #6B7280;
            --border-color: #E7E5E0;
            --font-body: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --font-heading: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --font-brush: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --shadow-sm: 0 1px 3px rgba(17, 19, 21, 0.06);
            --shadow-md: 0 6px 20px rgba(17, 19, 21, 0.08);
            --shadow-lg: 0 16px 36px rgba(17, 19, 21, 0.12);
            --shadow-accent: 0 8px 20px rgba(184, 134, 11, 0.24);
        }

        html, body, h1, h2, h3, h4, h5, h6, p, a, span, li, label, input, select, textarea, button {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        .fa, .fas, .far, .fab, .fa-solid, .fa-regular, .fa-brands {
            font-family: "Font Awesome 6 Free", "Font Awesome 6 Brands" !important;
            display: inline-block;
            min-width: 1em;
        }
        /* Skip blocking preloader so FCP & Speed Index render immediately */
        #preloader, .preloader { display: none !important; }

        body.tb-body-v2 { color: #374151; background-color: #FFFFFF; }
        h1, h2, h3, h4, h5, h6, .text-primary { color: #111315; }
        .text-secondary { color: #4B5563 !important; }
        .text-muted { color: #6B7280 !important; }
        .text-accent { color: #B8860B !important; }
        .bg-accent { background-color: #B8860B !important; }
        .text-warning { color: #D4A642 !important; }
        .bg-warning { background-color: #D4A642 !important; }
        .border-warning { border-color: #D4A642 !important; }

        .btn-primary {
            background: #111315 !important;
            border-color: #111315 !important;
            color: #FFFFFF !important;
            box-shadow: 0 4px 14px rgba(17, 19, 21, 0.18) !important;
        }
        .btn-primary:hover, .btn-primary:focus {
            background: #B8860B !important;
            border-color: #B8860B !important;
            color: #FFFFFF !important;
        }

        .tb-hero-v2::before,
        .tb-hero-v2 {
            background-color: #0B0D0E;
        }
        .tb-hero-title-v3,
        .tb-hero-v2 h1,
        .tb-promo-v2-card h2,
        .tb-footer-v3 h2,
        .tb-footer-v3 h5 {
            color: #FFFFFF !important;
        }
        .tb-packages-v2 {
            background-color: #F9F8F5 !important;
        }
        .tb-testi-v2-section {
            background-color: #FFFFFF !important;
        }
        .tb-gallery-section {
            background-color: #F9F8F5 !important;
        }
        .tb-promo-v2-card {
            background: linear-gradient(135deg, #111315 0%, #23262A 100%) !important;
        }
        .vp-footer-btn-gold,
        .vp-footer-btn-outline {
            font-family: 'Inter', sans-serif !important;
            font-weight: 600 !important;
        }
        .vp-footer-desc,
        .vp-footer-desk-row a,
        .vp-footer-desk-row strong,
        .vp-footer-copy,
        .vp-footer-legal-links a {
            font-family: 'Inter', sans-serif !important;
            font-weight: 400 !important;
        }
        .vp-footer-list a {
            font-family: 'Inter', sans-serif !important;
            font-weight: 500 !important;
        }
        .tb-footer-v3 {
            background:
                radial-gradient(ellipse at 82% 0%, rgba(226, 189, 107, 0.10) 0%, transparent 52%),
                #111315 !important;
            color: #FFFFFF;
            padding-top: 44px;
            margin: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            border-radius: 0 !important;
            border-top: 2px solid #C59B45 !important;
            border-image: linear-gradient(90deg, rgba(197,155,69,0.25), #E2BD6B, rgba(197,155,69,0.25)) 1;
        }
        .vp-footer-logo {
            background: transparent !important;
            padding: 0 !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            height: 54px;
            width: auto;
            display: block;
        }
        .vp-footer-inner {
            max-width: 1380px;
            margin: 0 auto;
            padding: 0 28px;
        }
        .vp-footer-cta {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            padding-bottom: 26px;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.10);
        }
        .vp-footer-eyebrow {
            font-family: 'Poppins', sans-serif !important;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.22em;
            color: #E2BD6B;
            margin-bottom: 8px;
        }
        .vp-footer-headline {
            font-family: 'Geist', sans-serif !important;
            font-weight: 500 !important;
            font-size: clamp(28px, 2.8vw, 40px) !important;
            line-height: 1.14 !important;
            letter-spacing: -0.025em !important;
            color: #FFFFFF !important;
            margin: 0 !important;
            -webkit-font-smoothing: antialiased;
        }
        .vp-footer-cta-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .vp-footer-btn-gold {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 26px;
            border-radius: 0;
            background: #E2BD6B;
            color: #141618 !important;
            font-family: 'Poppins', sans-serif !important;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            text-decoration: none !important;
            transition: all .2s ease;
        }
        .vp-footer-btn-gold:hover {
            background: #FFFFFF;
            color: #141618 !important;
        }
        .vp-footer-btn-outline {
            display: inline-flex;
            align-items: center;
            padding: 13px 24px;
            border-radius: 0;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #FFFFFF !important;
            font-family: 'Poppins', sans-serif !important;
            font-size: 12.5px;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            text-decoration: none !important;
            transition: all .2s ease;
        }
        .vp-footer-btn-outline:hover {
            border-color: #E2BD6B;
            color: #E2BD6B !important;
        }
        .vp-footer-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.78fr 0.78fr 1.09fr;
            gap: 0;
            padding-bottom: 32px;
        }
        .vp-footer-grid > div {
            padding-right: 24px;
        }
        .vp-footer-grid > div:not(:first-child) {
            border-left: 1px solid rgba(255, 255, 255, 0.07);
            padding-left: 24px;
        }
        .vp-footer-grid > div:last-child {
            padding-right: 0;
        }
        .vp-footer-desc {
            font-family: 'Poppins', sans-serif !important;
            font-size: 13px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.65);
            margin: 12px 0 16px;
            max-width: 340px;
        }
        .vp-footer-socials {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .vp-footer-social-btn {
            width: 36px;
            height: 36px;
            border-radius: 0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.04);
            color: rgba(255, 255, 255, 0.82) !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            text-decoration: none !important;
            transition: all .2s ease;
        }
        .vp-footer-social-btn:hover {
            background: #E2BD6B;
            border-color: #E2BD6B;
            color: #141618 !important;
        }
        .vp-footer-col-title {
            font-family: 'Poppins', sans-serif !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #E2BD6B !important;
            margin: 0 0 14px !important;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(226, 189, 107, 0.24);
        }
        .vp-footer-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .vp-footer-list a {
            font-family: 'Poppins', sans-serif !important;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.72) !important;
            text-decoration: none !important;
            transition: color .2s ease, padding-left .2s ease;
        }
        .vp-footer-list a:hover {
            color: #E2BD6B !important;
            padding-left: 5px;
        }
        .vp-footer-trust-line {
            font-family: 'Poppins', sans-serif !important;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(226, 189, 107, 0.85);
            margin: 0;
        }
        .vp-footer-desk-rows {
            display: flex;
            flex-direction: column;
        }
        .vp-footer-desk-row {
            padding: 7px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .vp-footer-desk-row:first-child {
            padding-top: 0;
        }
        .vp-footer-desk-row:last-child {
            border-bottom: none;
        }
        .vp-footer-desk-row span {
            font-family: 'Poppins', sans-serif !important;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
        }
        .vp-footer-desk-row a,
        .vp-footer-desk-row strong {
            font-family: 'Poppins', sans-serif !important;
            font-size: 13.5px;
            font-weight: 500;
            color: #FFFFFF !important;
            text-decoration: none !important;
        }
        .vp-footer-desk-row a:hover {
            color: #E2BD6B !important;
        }
        .vp-footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.09);
            background: rgba(0, 0, 0, 0.24);
            padding: 14px 0;
        }
        .vp-footer-bottom-inner {
            max-width: 1380px;
            margin: 0 auto;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .vp-footer-copy {
            font-family: 'Poppins', sans-serif !important;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.55);
            margin: 0;
        }
        .vp-footer-copy strong {
            color: #FFFFFF;
            font-weight: 600;
        }
        .vp-footer-legal-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .vp-footer-legal-links a {
            font-family: 'Poppins', sans-serif !important;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.55) !important;
            text-decoration: none !important;
            transition: color .2s ease;
        }
        .vp-footer-legal-links a:hover {
            color: #E2BD6B !important;
        }
        /* Luxury Dark Obsidian Mobile Navigation Drawer */
        #offcanvasMobileHeader {
            background: #141618 !important;
            color: #FFFFFF !important;
            border-left: 1px solid rgba(226, 189, 107, 0.22) !important;
            width: min(320px, 86vw) !important;
        }
        #offcanvasMobileHeader .offcanvas-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            width: 100% !important;
            padding: 16px 20px !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            background: rgba(255, 255, 255, 0.02);
        }
        #offcanvasMobileHeader .vp-logo-img {
            height: 44px;
            width: auto;
        }
        #offcanvasMobileHeader .vp-mob-close {
            margin-left: auto !important;
            flex-shrink: 0 !important;
            width: 36px;
            height: 36px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.04);
            color: #E2BD6B;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            cursor: pointer;
            transition: all .2s ease;
        }
        #offcanvasMobileHeader .vp-mob-close:hover {
            background: #E2BD6B;
            color: #141618;
            border-color: #E2BD6B;
        }
        #offcanvasMobileHeader .offcanvas-body {
            padding: 18px 20px 24px !important;
        }
        #offcanvasMobileHeader .offcanvas-nav .nav-link {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            padding: 13px 4px !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 14.5px !important;
            font-weight: 500 !important;
            color: rgba(255, 255, 255, 0.85) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07) !important;
            transition: color .2s ease, padding-left .2s ease;
        }
        #offcanvasMobileHeader .offcanvas-nav .nav-link i {
            font-size: 11px;
            color: rgba(226, 189, 107, 0.45);
        }
        #offcanvasMobileHeader .offcanvas-nav .nav-link.active,
        #offcanvasMobileHeader .offcanvas-nav .nav-link:hover {
            color: #E2BD6B !important;
            padding-left: 8px !important;
        }
        #offcanvasMobileHeader .offcanvas-nav .nav-link.active i,
        #offcanvasMobileHeader .offcanvas-nav .nav-link:hover i {
            color: #E2BD6B;
        }
        .vp-mob-book-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 13px 20px;
            background: #E2BD6B;
            color: #141618 !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            text-decoration: none !important;
            margin-bottom: 14px;
            transition: background .2s ease;
        }
        .vp-mob-book-btn:hover {
            background: #FFFFFF;
            color: #141618 !important;
        }
        .vp-mob-desk {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 14px;
            text-align: center;
        }
        .vp-mob-desk span {
            display: block;
            font-family: 'Inter', sans-serif !important;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 4px;
        }
        .vp-mob-desk a {
            font-family: 'Inter', sans-serif !important;
            font-size: 13.5px;
            font-weight: 600;
            color: #E2BD6B !important;
            text-decoration: none !important;
        }
        @media (max-width: 991.98px) {
            .vp-footer-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 32px;
            }
            .vp-footer-grid > div,
            .vp-footer-grid > div:not(:first-child) {
                border-left: none;
                padding-left: 0;
                padding-right: 0;
            }
        }
        @media (max-width: 640px) {
            .tb-footer-v3 {
                padding-top: 32px;
            }
            .vp-footer-inner,
            .vp-footer-bottom-inner {
                padding: 0 16px;
            }
            .vp-footer-cta {
                padding-bottom: 20px;
                margin-bottom: 24px;
            }
            .vp-footer-cta-actions {
                width: 100%;
            }
            .vp-footer-btn-gold,
            .vp-footer-btn-outline {
                width: 100%;
                justify-content: center;
            }
            .vp-footer-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px 16px;
                padding-bottom: 22px;
            }
            .vp-footer-grid > div:first-child,
            .vp-footer-grid > div:last-child {
                grid-column: 1 / -1;
            }
            .vp-footer-bottom-inner {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            #scrollToTopBtn {
                width: 38px !important;
                height: 38px !important;
                bottom: 14px !important;
                right: 14px !important;
                font-size: 13px !important;
            }
        }
        .tb-nav-link-v2.active,
        .tb-nav-link-v2:hover {
            color: #B8860B !important;
        }
        .tb-about-tag-pill {
            background: #F9F8F5 !important;
            border-color: #E7E5E0 !important;
        }
        .tb-tag-icon {
            background: #B8860B !important;
        }
        .tb-item-check {
            background: #F2EFE8 !important;
            color: #9A7009 !important;
        }
        .tb-call-icon-circle {
            background: #111315 !important;
        }
        .vp-topbar .container,
        .vp-navbar .container {
            max-width: 1380px !important;
            padding-left: 28px !important;
            padding-right: 28px !important;
        }
        .vp-topbar {
            background: linear-gradient(90deg, rgba(13, 15, 17, 0.96) 0%, rgba(20, 22, 24, 0.94) 100%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(212, 166, 66, 0.18);
            padding: 7px 0;
            font-size: 11.5px;
            font-weight: 500;
            letter-spacing: 0.01em;
            color: rgba(255, 255, 255, 0.82);
        }
        .vp-topbar a {
            color: rgba(255, 255, 255, 0.84);
            text-decoration: none;
            transition: color 0.18s ease, background-color 0.18s ease, border-color 0.18s ease;
        }
        .vp-topbar a:hover {
            color: #E2BD6B;
        }
        .vp-topbar-social {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.04);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.78) !important;
        }
        .vp-topbar-social:hover {
            color: #111315 !important;
            background: #E2BD6B;
            border-color: #E2BD6B;
        }
        .vp-topbar-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 2px 10px;
            border-radius: 999px;
            background: rgba(226, 189, 107, 0.12);
            border: 1px solid rgba(226, 189, 107, 0.28);
            color: #E2BD6B;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .vp-topbar-sep {
            width: 1px;
            height: 11px;
            background: rgba(255, 255, 255, 0.14);
            display: inline-block;
        }
        .vp-navbar {
            background: rgba(20, 22, 24, 0.90);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(212, 166, 66, 0.25);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
            position: sticky;
            top: 0;
            z-index: 1050;
            transition: background 0.25s ease, box-shadow 0.25s ease;
        }
        .vp-header-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
        }
        .vp-header-overlay .vp-navbar {
            position: relative;
        }
        .vp-home-hero-pad .vp-navbar {
            background: linear-gradient(180deg, rgba(14, 12, 16, 0.72) 0%, rgba(14, 12, 16, 0.38) 100%) !important;
            backdrop-filter: blur(8px) !important;
            -webkit-backdrop-filter: blur(8px) !important;
            box-shadow: none !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.24) !important;
            transition: background 0.5s ease, border-color 0.5s ease !important;
        }
        .vp-home-hero-pad .vp-navbar .vp-nav-link {
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.65);
        }
        .vp-home-hero-pad .vp-navbar .vp-logo-img {
            filter: brightness(1.16) contrast(1.18) drop-shadow(0 2px 8px rgba(0, 0, 0, 0.75));
        }
        .vp-home-hero-pad .vp-navbar.is-solid {
            background: rgba(18, 20, 22, 0.92) !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
            border-bottom: 1px solid rgba(212, 166, 66, 0.28) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.22) !important;
        }
        .vp-home-hero-pad .vp-navbar.is-solid .vp-nav-link,
        .vp-home-hero-pad .vp-navbar.is-solid .navbar-toggler {
            color: rgba(255, 255, 255, 0.94) !important;
        }
        .vp-home-hero-pad .vp-navbar.is-solid .vp-nav-link.active,
        .vp-home-hero-pad .vp-navbar.is-solid .vp-nav-link:hover {
            color: #E2BD6B !important;
        }
        /* Mobile Header Luxury Polish */
        .vp-mob-nav-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .vp-mob-hdr-book {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            white-space: nowrap;
            flex-shrink: 0;
            background: #E2BD6B;
            color: #141618 !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            text-decoration: none !important;
            border-radius: 2px;
            transition: background .2s ease;
        }
        .vp-mob-hdr-book:hover {
            background: #FFFFFF;
            color: #141618 !important;
        }
        .vp-mob-hamburger {
            width: 38px;
            height: 38px;
            border-radius: 2px !important;
            border: 1px solid rgba(226, 189, 107, 0.48) !important;
            background: rgba(20, 22, 24, 0.72) !important;
            color: #E2BD6B !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            padding: 0 !important;
            transition: all .2s ease;
        }
        .vp-mob-hamburger:hover {
            background: #E2BD6B !important;
            color: #141618 !important;
            border-color: #E2BD6B !important;
        }
        @media (max-width: 991.98px) {
            .vp-navbar .container {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }
            .vp-navbar {
                border-bottom: 1px solid rgba(226, 189, 107, 0.22) !important;
                backdrop-filter: blur(12px) !important;
            }
        }
        .vp-brand-title {
            font-family: 'Cormorant Garamond', Georgia, serif !important;
            font-size: 23px;
            font-weight: 700;
            color: #FFFFFF;
            letter-spacing: 0.01em;
            line-height: 1;
        }
        .vp-nav-link {
            font-size: 14.5px !important;
            font-weight: 500 !important;
            text-transform: none !important;
            letter-spacing: 0.01em !important;
            color: rgba(255, 255, 255, 0.92) !important;
            padding: 8px 12px !important;
            margin: 0 2px !important;
            border-bottom: none !important;
            position: relative;
            white-space: nowrap;
            transition: color 0.18s ease;
        }
        .vp-nav-link::after {
            content: '';
            display: block !important;
            position: absolute;
            left: 50%;
            bottom: 0;
            width: 18px;
            height: 2px;
            border-radius: 2px;
            background: #D4A642;
            transform: translateX(-50%) scaleX(0);
            transition: transform 0.2s ease;
        }
        .vp-nav-link:hover,
        .vp-nav-link.active {
            color: #D4A642 !important;
            font-weight: 600 !important;
        }
        .vp-nav-link.active::after,
        .vp-nav-link:hover::after {
            transform: translateX(-50%) scaleX(1);
        }
        .vp-search-btn {
            width: 38px;
            height: 38px;
            border-radius: 5px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.07);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .vp-search-btn:hover {
            border-color: #D4A642;
            color: #D4A642;
            background: rgba(212, 166, 66, 0.12);
        }
        .vp-crest-wrap {
            padding: 2px 8px;
        }
        .vp-reserve-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 22px;
            border-radius: 6px;
            background: linear-gradient(135deg, #C59B45 0%, #D4AC57 100%) !important;
            border: 1px solid #C59B45 !important;
            color: #111315 !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            letter-spacing: 0.02em;
            text-decoration: none !important;
            box-shadow: 0 2px 10px rgba(197, 155, 69, 0.2);
            transition: all 0.2s ease;
        }
        .vp-reserve-btn span,
        .vp-reserve-btn i {
            color: #111315 !important;
            transition: transform 0.2s ease;
        }
        .vp-reserve-btn:hover,
        .vp-reserve-btn:focus,
        .vp-reserve-btn:active {
            background: linear-gradient(135deg, #E2BD6B 0%, #F0CE82 100%) !important;
            border-color: #E2BD6B !important;
            color: #111315 !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(197, 155, 69, 0.35);
        }
        .vp-reserve-btn:hover span,
        .vp-reserve-btn:hover i,
        .vp-reserve-btn:focus span,
        .vp-reserve-btn:focus i {
            color: #111315 !important;
        }
        .vp-reserve-btn:hover .vp-btn-arrow {
            transform: translateX(3px);
        }
        .vp-reserve-btn:hover {
            background: #111315;
            color: #FFFFFF !important;
        }
        .vp-crest-wrap {
            padding: 2px 8px;
        }
        .vp-navbar .nav-item.dropdown {
            position: relative;
        }
        .vp-navbar .dropdown-home {
            display: block !important;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            pointer-events: none;
            position: absolute;
            top: 100%;
            left: -20px;
            width: 340px;
            background: #FFFFFF !important;
            border: 1px solid #E5DEC9 !important;
            box-shadow: 0 24px 55px rgba(17, 19, 21, 0.24) !important;
            border-radius: 10px !important;
            padding: 10px !important;
            margin-top: 10px !important;
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
        }
        .vp-navbar .dropdown-home::before {
            content: '';
            position: absolute;
            top: -14px;
            left: 0;
            right: 0;
            height: 14px;
        }
        .vp-navbar .nav-item.dropdown:hover > .dropdown-home,
        .vp-navbar .nav-item.dropdown:focus-within > .dropdown-home {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }
        .vp-dd-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 8px 8px;
            margin-bottom: 6px;
            border-bottom: 1px solid #F1ECE1;
        }
        .vp-dd-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: #9A7009;
        }
        .vp-dd-all {
            font-size: 11px;
            font-weight: 600;
            color: #111315;
            text-decoration: none;
        }
        .vp-dd-all:hover {
            color: #B8860B;
        }
        .vp-dd-room {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px;
            border-radius: 8px;
            text-decoration: none !important;
            transition: background-color 0.15s ease;
        }
        .vp-dd-room:hover {
            background: #FAF8F4;
        }
        .vp-dd-thumb {
            width: 52px;
            height: 42px;
            border-radius: 6px;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid #E5DEC9;
        }
        .vp-dd-name {
            font-size: 13.5px;
            font-weight: 600;
            color: #111315;
            line-height: 1.25;
        }
        .vp-dd-room:hover .vp-dd-name {
            color: #B8860B;
        }
        .vp-dd-meta {
            font-size: 11.5px;
            color: #6B7280;
            margin-top: 2px;
        }
        .vp-dd-arrow {
            margin-left: auto;
            color: #9CA3AF;
            font-size: 11px;
            transition: transform 0.15s ease, color 0.15s ease;
        }
        .vp-dd-room:hover .vp-dd-arrow {
            color: #B8860B;
            transform: translateX(3px);
        }
        .hero-section .hero-video-overlay {
            background: linear-gradient(180deg, rgba(11,13,14,0.68) 0%, rgba(17,19,21,0.58) 50%, rgba(11,13,14,0.86) 100%) !important;
        }
        .hero-main-heading {
            color: #FFFFFF !important;
            font-weight: 800 !important;
            letter-spacing: -0.025em !important;
            text-shadow: 0 4px 24px rgba(0, 0, 0, 0.55);
        }
        .hero-brush-highlight {
            color: #D4A642 !important;
        }
        .hero-desc {
            color: rgba(255, 255, 255, 0.95) !important;
            font-size: 16.5px !important;
            line-height: 1.65 !important;
            max-width: 680px !important;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
        }
        .hero-booking-bar {
            background: #FFFFFF !important;
            border: 1px solid #E7E5E0 !important;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35) !important;
        }
        .hero-booking-bar .booking-title {
            color: #111315 !important;
        }
        .hero-booking-bar .booking-sub,
        .hero-booking-bar .select-value {
            color: #4B5563 !important;
        }
        .hero-booking-bar .btn-search-hero {
            background: linear-gradient(135deg, #B8860B 0%, #D4A642 100%) !important;
            border: none !important;
            color: #FFFFFF !important;
        }
        .hero-booking-bar .btn-search-hero:hover {
            background: #111315 !important;
        }
        .main-header .dropdown-home {
            background: #FFFFFF !important;
            border: 1px solid #E7E5E0 !important;
            box-shadow: 0 16px 40px rgba(17, 19, 21, 0.14) !important;
            border-radius: 12px !important;
            padding: 8px !important;
        }
        .main-header .dropdown-home .dropdown-item {
            color: #111315 !important;
            border-radius: 8px !important;
            font-weight: 500 !important;
        }
        .main-header .dropdown-home .dropdown-item:hover,
        .main-header .dropdown-home .dropdown-item.active {
            background: #F9F8F5 !important;
            color: #B8860B !important;
        }
        .hero-floating-badge {
            background: rgba(17, 19, 21, 0.82) !important;
            border: 1px solid rgba(212, 166, 66, 0.35) !important;
        }
        .hero-badge-icon-wrap {
            background: rgba(184, 134, 11, 0.2) !important;
            color: #D4A642 !important;
        }
        .booking-icon {
            color: #B8860B !important;
        }

        .vp-logo-img {
            height: 62px;
            width: auto;
            object-fit: contain;
            image-rendering: -webkit-optimize-contrast;
            filter: brightness(1.12) contrast(1.15) drop-shadow(0 2px 6px rgba(0, 0, 0, 0.45));
            transition: transform 0.2s ease;
        }
        .vp-crest-wrap:hover .vp-logo-img {
            transform: scale(1.03);
        }
        .vp-footer-logo {
            height: 62px;
            width: auto;
            object-fit: contain;
            background: #FFFFFF;
            padding: 8px 14px;
            border-radius: 12px;
        }
    </style>

    <!-- Structured Data -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Hotel",
        "name": "Villa Paradiso",
        "url": "{{ url('/') }}",
        "description": "{{ addslashes($seo->meta_description ?? 'Luxury boutique resort & suites at Villa Paradiso.') }}"
    }
    </script>
    @stack('styles')
</head>
<body class="{{ request()->routeIs('home') ? 'vp-home-hero-pad' : '' }}">
    <!-- PRELOADER -->
    <div id="preloader" class="preloader">
        <div class="preloader-inner">
            <div class="spinner-ring"></div>
            <img src="{{ $siteLogo }}" alt="Villa Paradiso Loading" class="preloader-logo" style="object-fit: contain;">
        </div>
    </div>

    @if(request()->routeIs('home'))
    <div class="vp-header-overlay">
    @endif
    <!-- TOP UTILITY STRIP -->
    <div class="vp-topbar d-none d-lg-block">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ $sitePhoneHref }}" class="d-inline-flex align-items-center gap-1.5"><i class="fa-solid fa-phone" style="color: #E2BD6B; font-size: 11px;"></i><span>{{ $sitePhone }}</span></a>
                    <span class="vp-topbar-sep"></span>
                    <a href="mailto:{{ $siteEmail }}" class="d-inline-flex align-items-center gap-1.5"><i class="fa-solid fa-envelope" style="color: #E2BD6B; font-size: 11px;"></i><span>{{ $siteEmail }}</span></a>
                    <span class="vp-topbar-sep"></span>
                    <span class="d-inline-flex align-items-center gap-1.5 text-white-50"><i class="fa-solid fa-location-dot" style="color: #E2BD6B; font-size: 11px;"></i><span>McLeod Ganj, Dharamshala</span></span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="vp-topbar-badge">Best Rate Guarantee</span>
                    <span class="vp-topbar-sep"></span>
                    <div class="d-flex align-items-center gap-1.5">
                        @if($fbUrl)<a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" class="vp-topbar-social" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>@endif
                        @if($igUrl)<a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" class="vp-topbar-social" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>@endif
                        @if($xUrl)<a href="{{ $xUrl }}" target="_blank" rel="noopener noreferrer" class="vp-topbar-social" aria-label="X (Twitter)"><i class="fa-brands fa-x-twitter"></i></a>@endif
                        @if($taUrl)<a href="{{ $taUrl }}" target="_blank" rel="noopener noreferrer" class="vp-topbar-social" aria-label="TripAdvisor" title="TripAdvisor">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 5.2c-2.85 0-5.43.82-7.43 2.18H1.5l1.62 1.77A5.45 5.45 0 0 0 2 12.45a5.5 5.5 0 0 0 9.69 3.55L12 16.5l.31-.5A5.5 5.5 0 0 0 22 12.45c0-1.26-.43-2.41-1.12-3.3L22.5 7.38h-3.07A12.9 12.9 0 0 0 12 5.2zm0 1.45c1.73 0 3.36.36 4.74.98A5.48 5.48 0 0 0 12 10.67a5.48 5.48 0 0 0-4.74-3.04A11.4 11.4 0 0 1 12 6.65zm-4.5 1.8a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm9 0a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm-9 1.65a2.35 2.35 0 1 0 0 4.7 2.35 2.35 0 0 0 0-4.7zm9 0a2.35 2.35 0 1 0 0 4.7 2.35 2.35 0 0 0 0-4.7zm-9 1.15a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4zm9 0a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4z"/></svg>
                        </a>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SYMMETRICAL CENTER-LOGO LUXURY NAVBAR -->
    @php
        $navRooms = \App\Models\RoomCategory::with(['prices' => fn ($q) => $q->orderByDesc('Id')])->orderBy('Id')->get();
    @endphp
    <header class="vp-navbar" id="mainHeader">
        <nav class="navbar navbar-expand-lg py-0" aria-label="Main navigation">
            <div class="container py-2">
                <div class="row align-items-center w-100 g-0">
                    <!-- Left Navigation (Aligned to Left Edge) -->
                    <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-start">
                        <ul class="navbar-nav flex-row align-items-center gap-2">
                            <li class="nav-item">
                                <a class="nav-link vp-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link vp-nav-link {{ request()->routeIs('rooms*') ? 'active' : '' }}" href="{{ route('rooms') }}" id="roomsDropdown">
                                    Rooms &amp; Suites <i class="fa-solid fa-chevron-down ms-1" style="font-size: 9px;"></i>
                                </a>
                                <div class="dropdown-menu dropdown-home" aria-labelledby="roomsDropdown">
                                    <div class="vp-dd-header">
                                        <span class="vp-dd-title">Accommodations</span>
                                        <a href="{{ route('rooms') }}" class="vp-dd-all">View All &rarr;</a>
                                    </div>
                                    @foreach($navRooms as $navRoom)
                                    @php
                                        $ddPrice = $navRoom->prices->first();
                                        $ddRate = $ddPrice?->offerRate ?: $ddPrice?->rackRate ?: 3500;
                                        $ddImg = ($navRoom->imageName && file_exists(public_path('hotel-img/' . $navRoom->imageName)))
                                            ? asset('hotel-img/' . $navRoom->imageName)
                                            : asset('home-img/slider-1.jpg');
                                    @endphp
                                    <a href="{{ route('rooms.show', ['slug' => \Illuminate\Support\Str::slug($navRoom->room_name)]) }}" class="vp-dd-room">
                                        <img src="{{ $ddImg }}" alt="{{ $navRoom->room_name }}" class="vp-dd-thumb">
                                        <div>
                                            <div class="vp-dd-name">{{ $navRoom->room_name }}</div>
                                            <div class="vp-dd-meta">From <strong style="color: #B8860B;">&#8377;{{ number_format($ddRate) }}</strong>/night &middot; Max {{ $navRoom->max_guest ?: 2 }}</div>
                                        </div>
                                        <i class="fa-solid fa-arrow-right vp-dd-arrow"></i>
                                    </a>
                                    @endforeach
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link vp-nav-link {{ request()->routeIs('places') ? 'active' : '' }}" href="{{ route('places') }}">Places</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link vp-nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Center Brand Crest -->
                    <div class="col-8 col-lg-2 d-flex justify-content-start justify-content-lg-center">
                        <a class="vp-crest-wrap d-inline-flex flex-column align-items-center text-decoration-none" href="{{ route('home') }}" aria-label="Villa Paradiso Homepage">
                            <img src="{{ $siteLogo }}" alt="Villa Paradiso" class="vp-logo-img">
                        </a>
                    </div>

                    <!-- Right Navigation + Actions (Aligned to Right Edge) -->
                    <div class="col-4 col-lg-5 d-flex align-items-center justify-content-end gap-2">
                        <ul class="navbar-nav flex-row align-items-center gap-2 d-none d-lg-flex me-1">
                            <li class="nav-item">
                                <a class="nav-link vp-nav-link {{ request()->routeIs('cafe') ? 'active' : '' }}" href="{{ route('cafe') }}">Cafe Paradiso</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link vp-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link vp-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                            </li>
                        </ul>

                        <div class="d-none d-lg-flex align-items-center">
                            <a href="{{ route('rooms') }}" class="vp-reserve-btn gap-2" style="white-space: nowrap;">
                                <span>Book Your Stay</span>
                                <i class="fa-solid fa-arrow-right vp-btn-arrow" style="font-size: 11px;"></i>
                            </a>
                        </div>

                        <div class="vp-mob-nav-actions d-lg-none">
                            <a href="{{ route('rooms') }}" class="vp-mob-hdr-book">
                                <span>Book Now</span>
                                <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
                            </a>
                            <button class="navbar-toggler vp-mob-hamburger" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasMobileHeader" aria-controls="offcanvasMobileHeader" aria-label="Toggle navigation">
                                <i class="fa-solid fa-bars-staggered"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    @if(request()->routeIs('home'))
    </div>
    @endif

    <!-- FULLSCREEN SEARCH MODAL (from index.html) -->
    <div class="modal fade search-modal" id="searchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen m-0 p-0">
            <div class="modal-content border-0 rounded-0">
                <button type="button" class="search-modal-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <div class="modal-body d-flex flex-column align-items-center justify-content-center text-center px-4">
                    <div class="search-modal-content-wrap">
                        <span class="search-modal-badge mb-3 d-inline-block">
                            <i class="fa-solid fa-bed me-2 text-accent"></i>EXPLORE VILLA PARADISO
                        </span>
                        <h2 class="search-modal-title mb-4">Find your perfect stay</h2>
                        <form action="{{ route('rooms') }}" method="GET" class="search-modal-input-group">
                            <i class="fa-solid fa-magnifying-glass search-modal-icon"></i>
                            <input type="text" name="q" class="form-control search-modal-input" placeholder="Search rooms, suites, or dates..." autocomplete="off">
                            <button type="submit" class="search-modal-submit-btn">
                                <span>Search</span>
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </button>
                        </form>
                        <div class="search-modal-tags mt-4 pt-2">
                            <span class="search-tags-label">Quick Links:</span>
                            <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                                <a href="{{ route('rooms') }}" class="search-tag-chip"><i class="fa-solid fa-bed me-1 text-accent"></i> All Rooms</a>
                                <a href="{{ route('cafe') }}" class="search-tag-chip"><i class="fa-solid fa-mug-hot me-1 text-accent"></i> Cafe Paradiso</a>
                                <a href="{{ route('gallery') }}" class="search-tag-chip"><i class="fa-solid fa-images me-1 text-accent"></i> Photo Gallery</a>
                                <a href="{{ route('places') }}" class="search-tag-chip"><i class="fa-solid fa-mountain me-1 text-accent"></i> Nearby Places</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MOBILE NAVIGATION MENU -->
    <div class="offcanvas offcanvas-end offcanvas-mobile" tabindex="-1" id="offcanvasMobileHeader" aria-labelledby="offcanvasMobileHeaderLabel">
        <div class="offcanvas-header">
            <a class="brand-logo" href="{{ route('home') }}" id="offcanvasMobileHeaderLabel">
                <img src="{{ $siteLogo }}" alt="Villa Paradiso" class="vp-logo-img">
            </a>
            <button type="button" class="vp-mob-close" data-bs-dismiss="offcanvas" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <div>
                <ul class="nav flex-column offcanvas-nav">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><span>Home</span><i class="fa-solid fa-arrow-right"></i></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('rooms*') ? 'active' : '' }}" href="{{ route('rooms') }}"><span>Rooms &amp; Suites</span><i class="fa-solid fa-arrow-right"></i></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('cafe') ? 'active' : '' }}" href="{{ route('cafe') }}"><span>Cafe Paradiso</span><i class="fa-solid fa-arrow-right"></i></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}"><span>Gallery</span><i class="fa-solid fa-arrow-right"></i></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('places') ? 'active' : '' }}" href="{{ route('places') }}"><span>Explore Nearby</span><i class="fa-solid fa-arrow-right"></i></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}"><span>About Us</span><i class="fa-solid fa-arrow-right"></i></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}"><span>Contact Us</span><i class="fa-solid fa-arrow-right"></i></a></li>
                </ul>
            </div>
            <div>
                <a href="{{ route('rooms') }}" class="vp-mob-book-btn">
                    <span>Book Your Stay</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <div class="vp-mob-desk">
                    <span>24/7 Reservations Desk</span>
                    <a href="tel:+919910744466">+91 99107 44466</a>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- FOOTER SECTION -->
    <footer class="tb-footer-v3">
        <div class="vp-footer-inner">
            <div class="vp-footer-cta">
                <div>
                    <div class="vp-footer-eyebrow">RESERVATIONS &amp; CONCIERGE &bull; MCLEOD GANJ</div>
                    <h2 class="vp-footer-headline">Plan Your Stay at <span style="color:#E2BD6B;">Villa Paradiso.</span></h2>
                </div>
                <div class="vp-footer-cta-actions">
                    <a href="{{ route('rooms') }}" class="vp-footer-btn-gold">
                        <span>Check Availability</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="vp-footer-btn-outline">
                        <span>Contact Concierge</span>
                    </a>
                </div>
            </div>

            <div class="vp-footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="d-inline-block">
                        <img src="{{ $siteLogo }}" alt="Villa Paradiso" class="vp-footer-logo">
                    </a>
                    <p class="vp-footer-desc">
                        A serene Himalayan sanctuary on Potala Road, McLeod Ganj — handcrafted valley-view rooms, Cafe Paradiso dining, and 24/7 warm hospitality.
                    </p>
                    <div class="vp-footer-socials">
                        @if($fbUrl)<a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" class="vp-footer-social-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>@endif
                        @if($igUrl)<a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" class="vp-footer-social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>@endif
                        @if($xUrl)<a href="{{ $xUrl }}" target="_blank" rel="noopener noreferrer" class="vp-footer-social-btn" aria-label="X (Twitter)"><i class="fa-brands fa-x-twitter"></i></a>@endif
                        @if($taUrl)<a href="{{ $taUrl }}" target="_blank" rel="noopener noreferrer" class="vp-footer-social-btn" aria-label="TripAdvisor" title="TripAdvisor">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 5.2c-2.85 0-5.43.82-7.43 2.18H1.5l1.62 1.77A5.45 5.45 0 0 0 2 12.45a5.5 5.5 0 0 0 9.69 3.55L12 16.5l.31-.5A5.5 5.5 0 0 0 22 12.45c0-1.26-.43-2.41-1.12-3.3L22.5 7.38h-3.07A12.9 12.9 0 0 0 12 5.2zm0 1.45c1.73 0 3.36.36 4.74.98A5.48 5.48 0 0 0 12 10.67a5.48 5.48 0 0 0-4.74-3.04A11.4 11.4 0 0 1 12 6.65zm-4.5 1.8a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm9 0a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm-9 1.65a2.35 2.35 0 1 0 0 4.7 2.35 2.35 0 0 0 0-4.7zm9 0a2.35 2.35 0 1 0 0 4.7 2.35 2.35 0 0 0 0-4.7zm-9 1.15a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4zm9 0a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4z"/></svg>
                        </a>@endif
                    </div>
                </div>

                <div>
                    <h5 class="vp-footer-col-title">Accommodations</h5>
                    <ul class="vp-footer-list">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('rooms') }}">Rooms &amp; Suites</a></li>
                        <li><a href="{{ route('cafe') }}">Cafe Paradiso</a></li>
                        <li><a href="{{ route('gallery') }}">Photo Gallery</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="vp-footer-col-title">Explore</h5>
                    <ul class="vp-footer-list">
                        <li><a href="{{ route('places') }}">Places to Visit</a></li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact &amp; Directions</a></li>
                        <li><a href="{{ route('rooms') }}">Rooms &amp; Suites</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="vp-footer-col-title">Front Desk</h5>
                    <div class="vp-footer-desk-rows">
                        <div class="vp-footer-desk-row">
                            <span><i class="fa-solid fa-location-dot me-1" style="color:#E2BD6B;"></i> Address</span>
                            <strong>Potala Road, McLeod Ganj, Dharamshala 176219</strong>
                        </div>
                        <div class="vp-footer-desk-row">
                            <span><i class="fa-solid fa-phone me-1" style="color:#E2BD6B;"></i> Reservations</span>
                            <a href="{{ $sitePhoneHref }}">{{ $sitePhone }}</a>
                        </div>
                        <div class="vp-footer-desk-row">
                            <span><i class="fa-solid fa-envelope me-1" style="color:#E2BD6B;"></i> Email</span>
                            <a href="mailto:{{ $siteEmail }}">{{ $siteEmail }}</a>
                        </div>
                        <div class="vp-footer-desk-row">
                            <span><i class="fa-solid fa-clock me-1" style="color:#E2BD6B;"></i> Check-In / Out</span>
                            <strong>14:00 Check-In &middot; 11:00 Check-Out</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="vp-footer-bottom">
            <div class="vp-footer-bottom-inner">
                <p class="vp-footer-copy">
                    &copy; <span id="tbCurrentYear">{{ date('Y') }}</span> <strong>Villa Paradiso</strong>. All Rights Reserved.
                </p>
                <p class="vp-footer-trust-line d-none d-lg-block">
                    Best Rate Guarantee &bull; Instant Confirmation &bull; 24/7 Concierge
                </p>
                <div class="vp-footer-legal-links">
                    <a href="{{ route('policy.privacy') }}">Privacy Policy</a>
                    <a href="{{ route('policy.terms') }}">Terms &amp; Conditions</a>
                    <a href="{{ route('policy.refund') }}">Refund &amp; Cancellation</a>
                    <a href="{{ route('policy.delivery') }}">Booking Delivery</a>
                    <a href="{{ route('policy.disclaimer') }}">Disclaimer</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Scroll to Top -->
    <button id="scrollToTopBtn" class="scroll-to-top" aria-label="Scroll to top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <!-- Core Scripts (Deferred; ~825KB unused Three.js/GSAP/Swiper/AOS/Typed removed) -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/main.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
