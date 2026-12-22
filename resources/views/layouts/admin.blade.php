<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Villa Paradiso</title>
    @php
        $adminBrand = \App\Models\HotelMaster::first();
        $adminLogo = asset($adminBrand?->logo_path ?: 'images/logo.png');
        $adminFav = asset($adminBrand?->favicon_path ?: 'images/logo.png');
    @endphp
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ $adminFav }}" type="image/png" />
    <link rel="apple-touch-icon" href="{{ $adminFav }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Poppins"', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'sans-serif'],
                        display: ['"Poppins"', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'sans-serif'],
                    },
                    colors: {
                        forest: {
                            800: '#23262A',
                            900: '#111315',
                            950: '#0B0D0E',
                        },
                        brand: {
                            50: '#F9F8F5',
                            100: '#F2EFE8',
                            200: '#E5DEC9',
                            400: '#D4A642',
                            500: '#B8860B',
                            600: '#9A7009',
                            700: '#785606',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html, body, input, select, textarea, button {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        }

        /* Refined form controls, cards, tables & buttons across all admin views */
        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        main select,
        main textarea {
            background-color: #ffffff;
            border: 1px solid #d7d2c7;
            border-radius: 0.55rem;
            color: #16201d;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):hover,
        main select:hover,
        main textarea:hover {
            border-color: #b4ab9a;
        }
        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        main select:focus,
        main textarea:focus {
            outline: none;
            border-color: #b87e08;
            box-shadow: 0 0 0 3px rgba(184, 126, 8, 0.15);
        }
        main input[type="file"]::file-selector-button {
            margin-right: 0.75rem;
            padding: 0.45rem 0.9rem;
            border-radius: 0.5rem;
            border: 1px solid #d7d2c7;
            background: #faf7f0;
            color: #16201d;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        main input[type="file"]::file-selector-button:hover {
            background: #fdf8ec;
            border-color: #b87e08;
        }

        /* Upgrade all inner page cards, table headers & buttons */
        main .rounded-2xl {
            border-radius: 0.85rem;
            border-color: #e8e4da;
            box-shadow: 0 2px 10px -3px rgba(22, 32, 29, 0.06), 0 1px 3px -1px rgba(22, 32, 29, 0.04);
        }
        main thead.bg-slate-50 {
            background-color: #faf8f3;
            border-bottom: 1px solid #e8e4da;
            color: #57534e;
        }
        main button[type="submit"],
        main .btn-primary {
            border-radius: 0.6rem;
            font-weight: 600;
            font-size: 0.8125rem;
            min-height: 38px;
            padding: 0.5rem 1.1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            transition: all 0.15s ease;
        }
        main button.bg-slate-950,
        main button.bg-slate-900 {
            background-color: #111315;
            color: #ffffff;
            box-shadow: 0 1px 2px rgba(17, 19, 21, 0.14);
        }
        main button.bg-slate-950:hover,
        main button.bg-slate-900:hover {
            background-color: #B8860B;
        }
        main button.text-red-600,
        main a.text-red-600 {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            min-height: 34px;
            padding: 0.4rem 0.8rem;
            border-radius: 0.5rem;
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-weight: 600;
            font-size: 0.8125rem;
            text-decoration: none !important;
        }
        main button.text-red-600:hover,
        main a.text-red-600:hover {
            background-color: #fee2e2;
        }
        main a.text-blue-600,
        main button.text-blue-600 {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            min-height: 34px;
            padding: 0.4rem 0.85rem;
            border-radius: 0.5rem;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-weight: 600;
            font-size: 0.8125rem;
            text-decoration: none !important;
        }
        main a.text-blue-600:hover,
        main button.text-blue-600:hover {
            background-color: #dbeafe;
        }
        main button[type="submit"]:active,
        main .btn-primary:active {
            transform: translateY(0.5px);
        }

        .card-elevated {
            box-shadow: 0 2px 10px -3px rgba(22, 32, 29, 0.06), 0 1px 3px -1px rgba(22, 32, 29, 0.04);
        }

        .scroller {
            scrollbar-width: thin;
            scrollbar-color: rgba(197, 155, 69, 0.25) transparent;
        }
        .scroller::-webkit-scrollbar { width: 4px; height: 4px; }
        .scroller::-webkit-scrollbar-thumb { background: rgba(197, 155, 69, 0.28); border-radius: 9999px; }
        .scroller::-webkit-scrollbar-thumb:hover { background: rgba(197, 155, 69, 0.55); }
        .scroller::-webkit-scrollbar-track { background: transparent; }
        .scroller::-webkit-scrollbar-button { display: none; height: 0; width: 0; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F9F8F5] text-[#111315] font-sans text-[14px] antialiased">
    @php
        $adminName = session('admin_name', 'Admin');
        $initials = collect(explode(' ', preg_replace('/^(Mr\.|Mrs\.|Ms\.|Dr\.)\s*/i', '', trim($adminName))))
            ->filter()
            ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
            ->take(2)
            ->implode('') ?: 'A';
    @endphp

    <!-- Mobile Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-forest-950/60 backdrop-blur-[1px] z-40 hidden lg:hidden" aria-hidden="true"></div>

    <div class="min-h-screen flex">
        <!-- Obsidian Luxury Sidebar -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#111315] text-stone-300 flex flex-col border-r border-stone-800/80 transform -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen flex-shrink-0">
            <!-- Brand Header -->
            <div class="p-4 border-b border-white/10 flex-shrink-0">
                <div class="flex items-center justify-between bg-[#FAF7F0] rounded-xl px-3.5 py-2.5 shadow-sm border border-[#E8E4DA]">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                        <img src="{{ $adminLogo }}" alt="Villa Paradiso" class="h-9 w-auto object-contain flex-shrink-0">
                        <div class="border-l border-stone-300/80 pl-3 leading-tight min-w-0">
                            <span class="font-display font-bold text-sm text-[#111315] block truncate">Villa Paradiso</span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#9A7009] block mt-0.5">Admin Suite</span>
                        </div>
                    </a>
                    <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1 rounded text-stone-500 hover:text-stone-800" aria-label="Close navigation">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-4 space-y-5 text-[13px] overflow-y-auto scroller" aria-label="Admin Navigation">
                <div>
                    <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-[#C59B45]/80">Front Desk</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-[#C59B45]/25 via-[#C59B45]/10 to-transparent border-l-[3px] border-[#C59B45] text-white font-semibold' : 'text-stone-300/90 hover:bg-white/[0.06] hover:text-white border-l-[3px] border-transparent' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.bookings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.bookings*') ? 'bg-gradient-to-r from-[#C59B45]/25 via-[#C59B45]/10 to-transparent border-l-[3px] border-[#C59B45] text-white font-semibold' : 'text-stone-300/90 hover:bg-white/[0.06] hover:text-white border-l-[3px] border-transparent' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('admin.bookings*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Bookings &amp; Offline</span>
                        </a>
                        <a href="{{ route('admin.rooms') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.rooms*') ? 'bg-gradient-to-r from-[#C59B45]/25 via-[#C59B45]/10 to-transparent border-l-[3px] border-[#C59B45] text-white font-semibold' : 'text-stone-300/90 hover:bg-white/[0.06] hover:text-white border-l-[3px] border-transparent' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('admin.rooms*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m0-4h18m0 4v-8a2 2 0 00-2-2H5a2 2 0 00-2 2m4-2V5a2 2 0 012-2h6a2 2 0 012 2v2"/></svg>
                            <span>Rooms &amp; Tariffs</span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-[#C59B45]/80">Property Content</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.home-manager') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.home-manager*') ? 'bg-gradient-to-r from-[#C59B45]/25 via-[#C59B45]/10 to-transparent border-l-[3px] border-[#C59B45] text-white font-semibold' : 'text-stone-300/90 hover:bg-white/[0.06] hover:text-white border-l-[3px] border-transparent' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('admin.home-manager*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 10a1 1 0 011-1h6a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm12 0a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2a1 1 0 01-1-1v-4z"/></svg>
                            <span>Home Sliders</span>
                        </a>
                        <a href="{{ route('admin.gallery') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.gallery*') ? 'bg-gradient-to-r from-[#C59B45]/25 via-[#C59B45]/10 to-transparent border-l-[3px] border-[#C59B45] text-white font-semibold' : 'text-stone-300/90 hover:bg-white/[0.06] hover:text-white border-l-[3px] border-transparent' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('admin.gallery*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Photo Gallery</span>
                        </a>
                        <a href="{{ route('admin.ads') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.ads*') ? 'bg-gradient-to-r from-[#C59B45]/25 via-[#C59B45]/10 to-transparent border-l-[3px] border-[#C59B45] text-white font-semibold' : 'text-stone-300/90 hover:bg-white/[0.06] hover:text-white border-l-[3px] border-transparent' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('admin.ads*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                            <span>Ads Banner</span>
                        </a>
                        <a href="{{ route('admin.services') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.services*') ? 'bg-gradient-to-r from-[#C59B45]/25 via-[#C59B45]/10 to-transparent border-l-[3px] border-[#C59B45] text-white font-semibold' : 'text-stone-300/90 hover:bg-white/[0.06] hover:text-white border-l-[3px] border-transparent' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('admin.services*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>Services &amp; Amenities</span>
                        </a>
                        <a href="{{ route('admin.reviews') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.reviews*') ? 'bg-gradient-to-r from-[#C59B45]/25 via-[#C59B45]/10 to-transparent border-l-[3px] border-[#C59B45] text-white font-semibold' : 'text-stone-300/90 hover:bg-white/[0.06] hover:text-white border-l-[3px] border-transparent' }}">
                            <svg class="w-4 h-4 flex-shrink-0 {{ request()->routeIs('admin.reviews*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            <span>Guest Reviews</span>
                        </a>
                    </div>
                </div>

                @php
                    $isSettingsActive = request()->routeIs('admin.cms*', 'admin.users*', 'admin.seo*', 'admin.profile*');
                @endphp
                <div>
                    <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-[#C59B45]/80">Administration</div>
                    <div class="space-y-1">
                        <button type="button" id="sidebarSettingsBtn" onclick="toggleSettingsMenu()" aria-expanded="{{ $isSettingsActive ? 'true' : 'false' }}"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition cursor-pointer {{ $isSettingsActive ? 'bg-gradient-to-r from-[#C59B45]/25 via-[#C59B45]/10 to-transparent border-l-[3px] border-[#C59B45] text-white font-semibold' : 'text-stone-300/90 hover:bg-white/[0.06] hover:text-white border-l-[3px] border-transparent' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 flex-shrink-0 {{ $isSettingsActive ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Settings</span>
                            </span>
                            <svg id="sidebarSettingsChevron" class="w-3.5 h-3.5 text-stone-400 transition-transform duration-150 {{ $isSettingsActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div id="sidebarSettingsMenu" class="pl-4 ml-3 border-l border-white/10 space-y-1 {{ $isSettingsActive ? '' : 'hidden' }}">
                            <a href="{{ route('admin.cms') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[12.5px] transition {{ request()->routeIs('admin.cms*') ? 'bg-white/10 text-[#E6C782] font-semibold' : 'text-stone-300/85 hover:bg-white/[0.06] hover:text-white' }}">
                                <svg class="w-3.5 h-3.5 flex-shrink-0 {{ request()->routeIs('admin.cms*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
                                <span>CMS &amp; Hotel Info</span>
                            </a>
                            <a href="{{ route('admin.users') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[12.5px] transition {{ request()->routeIs('admin.users*') ? 'bg-white/10 text-[#E6C782] font-semibold' : 'text-stone-300/85 hover:bg-white/[0.06] hover:text-white' }}">
                                <svg class="w-3.5 h-3.5 flex-shrink-0 {{ request()->routeIs('admin.users*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>Users &amp; Admins</span>
                            </a>
                            <a href="{{ route('admin.seo') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[12.5px] transition {{ request()->routeIs('admin.seo*') ? 'bg-white/10 text-[#E6C782] font-semibold' : 'text-stone-300/85 hover:bg-white/[0.06] hover:text-white' }}">
                                <svg class="w-3.5 h-3.5 flex-shrink-0 {{ request()->routeIs('admin.seo*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                <span>SEO, Sitemap &amp; Robots</span>
                            </a>
                            <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[12.5px] transition {{ request()->routeIs('admin.profile*') ? 'bg-white/10 text-[#E6C782] font-semibold' : 'text-stone-300/85 hover:bg-white/[0.06] hover:text-white' }}">
                                <svg class="w-3.5 h-3.5 flex-shrink-0 {{ request()->routeIs('admin.profile*') ? 'text-[#E6C782]' : 'text-stone-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>My Profile</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-3.5 border-t border-white/10 space-y-2 text-xs flex-shrink-0 bg-[#0D0F10]">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center justify-center gap-2 py-2.5 rounded-lg bg-[#C59B45]/15 border border-[#C59B45]/30 text-[#E6C782] hover:bg-[#C59B45] hover:text-[#111315] font-semibold transition">
                    <span>View Live Website</span>
                    <span>&nearr;</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2 rounded-lg border border-rose-500/20 bg-rose-500/10 text-rose-300 hover:bg-rose-500/20 hover:text-rose-200 font-semibold transition cursor-pointer flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur-sm border-b border-[#E8E4DA] px-5 sm:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50" aria-label="Open navigation">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h1 class="font-display text-xl sm:text-2xl font-bold text-forest-900 leading-none">@yield('title', 'Dashboard')</h1>
                        <p class="text-[11px] text-stone-400 mt-1 hidden sm:block">{{ now()->format('l, d F Y') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.bookings') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-[13px] font-semibold shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        <span>New Offline Booking</span>
                    </a>
                    <!-- Admin Profile Dropdown -->
                    <div class="relative pl-3 border-l border-stone-200" id="profile-menu-container">
                        <button type="button" id="profile-menu-btn" onclick="toggleProfileMenu()" aria-expanded="false" aria-haspopup="true" class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl border border-transparent hover:border-[#E8E4DA] hover:bg-[#FAF8F3] transition cursor-pointer">
                            <div class="relative">
                                <div class="w-9 h-9 rounded-full bg-forest-900 text-brand-400 border border-brand-400/40 flex items-center justify-center text-xs font-bold shadow-xs">{{ $initials }}</div>
                                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-white" title="Online"></span>
                            </div>
                            <div class="hidden md:block text-left leading-tight">
                                <span class="text-xs font-semibold text-forest-900 block">{{ $adminName }}</span>
                                <span class="text-[11px] text-stone-400 block">Hotel Admin</span>
                            </div>
                            <svg id="profile-menu-chevron" class="w-4 h-4 text-stone-400 transition-transform duration-150 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <!-- Dropdown Panel -->
                        <div id="profile-menu-dropdown" role="menu" aria-labelledby="profile-menu-btn" class="hidden absolute right-0 mt-2 w-60 rounded-xl bg-white border border-[#E8E4DA] shadow-lg py-1.5 z-50">
                            <div class="px-4 py-2.5 border-b border-stone-100">
                                <div class="text-xs font-bold text-forest-900 truncate">{{ $adminName }}</div>
                                <div class="flex items-center justify-between mt-0.5">
                                    <span class="text-[11px] text-stone-400">{{ '@' . session('admin_login', 'admin') }}</span>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded-full">Active</span>
                                </div>
                            </div>

                            <div class="py-1">
                                <a href="{{ route('admin.profile') }}" role="menuitem" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-stone-700 hover:bg-[#FAF8F3] hover:text-forest-900 transition">
                                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>Profile</span>
                                </a>
                                <a href="{{ route('admin.cms') }}" role="menuitem" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-stone-700 hover:bg-[#FAF8F3] hover:text-forest-900 transition">
                                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Settings</span>
                                </a>
                                <a href="{{ route('admin.users') }}" role="menuitem" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-stone-700 hover:bg-[#FAF8F3] hover:text-forest-900 transition">
                                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                    <span>Users &amp; Admins</span>
                                </a>
                                <a href="{{ route('home') }}" target="_blank" rel="noopener" role="menuitem" class="flex items-center justify-between px-4 py-2 text-xs font-medium text-stone-700 hover:bg-[#FAF8F3] hover:text-forest-900 transition">
                                    <span class="flex items-center gap-2.5">
                                        <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        <span>View Live Website</span>
                                    </span>
                                    <span class="text-brand-600">&nearr;</span>
                                </a>
                            </div>

                            <div class="pt-1 border-t border-stone-100">
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" role="menuitem" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        <span>Sign Out</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-5 sm:p-7 flex-1 max-w-[1440px] w-full mx-auto">
                @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('success') }}
                </div>
                @endif
                @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm space-y-1">
                    @foreach($errors->all() as $err)
                        <div>&bull; {{ $err }}</div>
                    @endforeach
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar(open) {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
        }

        function toggleSettingsMenu() {
            const menu = document.getElementById('sidebarSettingsMenu');
            const btn = document.getElementById('sidebarSettingsBtn');
            const chevron = document.getElementById('sidebarSettingsChevron');
            if (!menu || !btn) return;
            const willOpen = menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !willOpen);
            btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            if (chevron) chevron.classList.toggle('rotate-180', willOpen);
        }

        function toggleProfileMenu(forceState) {
            const btn = document.getElementById('profile-menu-btn');
            const menu = document.getElementById('profile-menu-dropdown');
            const chevron = document.getElementById('profile-menu-chevron');
            if (!btn || !menu) return;
            const isOpen = typeof forceState === 'boolean' ? forceState : menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !isOpen);
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (chevron) chevron.classList.toggle('rotate-180', isOpen);
        }

        document.addEventListener('click', (e) => {
            const container = document.getElementById('profile-menu-container');
            if (container && !container.contains(e.target)) {
                toggleProfileMenu(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                toggleProfileMenu(false);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
