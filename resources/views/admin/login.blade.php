<!DOCTYPE html>
<html lang="en">
<head>
    @php
        $loginBrand = \App\Models\HotelMaster::first();
        $loginLogo = asset($loginBrand?->logo_path ?: 'images/logo.png');
        $loginFav = asset($loginBrand?->favicon_path ?: 'images/logo.png');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | {{ $loginBrand?->hotelName ?: 'Villa Paradiso' }}</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ $loginFav }}" type="image/png">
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
                    },
                    colors: {
                        forest: {
                            800: '#23262A',
                            900: '#111315',
                            950: '#0B0D0E',
                        },
                        brand: {
                            50: '#F9F8F5',
                            200: '#E5DEC9',
                            400: '#D4A642',
                            500: '#B8860B',
                            600: '#9A7009',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html, body, input, button {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        }
        .login-input {
            background-color: #ffffff;
            border: 1px solid #d7d2c7;
            border-radius: 0.6rem;
            color: #16201d;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .login-input:hover {
            border-color: #b4ab9a;
        }
        .login-input:focus {
            outline: none;
            border-color: #b87e08;
            box-shadow: 0 0 0 3px rgba(184, 126, 8, 0.16);
        }
    </style>
</head>
<body style="background: radial-gradient(circle at 50% 15%, #23262A 0%, #111315 55%, #0B0D0E 100%);" class="text-[#111315] min-h-screen flex items-center justify-center p-5 antialiased">
    <div class="w-full max-w-md">
        <!-- Login Card -->
        <div class="bg-white rounded-2xl border border-white/20 border-t-4 border-t-brand-500 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.5)] px-7 py-6 sm:px-8 sm:py-7">
            <!-- Brand Header inside Card -->
            <div class="flex flex-col items-center pb-4 mb-5 border-b border-stone-100">
                <img src="{{ $loginLogo }}" alt="{{ $loginBrand?->hotelName ?: 'Villa Paradiso' }}" class="h-16 w-auto object-contain contrast-125 saturate-125 mb-2">
                <h1 class="text-sm font-bold text-[#111315]">{{ $loginBrand?->hotelName ?: 'Villa Paradiso' }}</h1>
                <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600 mt-0.5">Hotel Admin Portal</span>
            </div>

            @if(session('success'))
            <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                {{ session('error') }}
            </div>
            @endif
            @if($errors->any())
            <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="loginName" class="block text-xs font-semibold text-stone-700 mb-1.5">Username or Email</label>
                    <div class="relative">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <input id="loginName" type="text" name="loginName" value="{{ old('loginName') }}" placeholder="Enter username or email" required autofocus class="login-input w-full pl-10 pr-4 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">Password</label>
                    <div class="relative">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <input id="password" type="password" name="password" placeholder="Enter password" required class="login-input w-full pl-10 pr-11 py-2.5 text-sm">
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-stone-400 hover:text-stone-700 cursor-pointer" aria-label="Toggle password visibility">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full min-h-[44px] mt-2 rounded-xl bg-forest-900 hover:bg-brand-500 text-white font-semibold text-sm shadow-sm transition cursor-pointer flex items-center justify-center gap-2">
                    <span>Sign In to Dashboard</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-stone-100 text-center">
                <a href="{{ route('home') }}" class="text-xs text-stone-500 hover:text-brand-600 font-medium transition">&larr; Back to Public Website</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
