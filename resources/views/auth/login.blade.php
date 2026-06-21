<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login — Jayusman Shop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4">

    <div class="bg-white rounded-2xl border border-gray-200 p-10 w-full max-w-md shadow-sm">

        {{-- Logo & Branding --}}
        <div class="flex flex-col items-center mb-8 gap-3">
            <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="64" height="64" rx="16" fill="#534AB7"/>
                <path d="M16 24C16 22.9 16.9 22 18 22H46C47.1 22 48 22.9 48 24V24.5C48 25.1 47.7 25.7 47.2 26.1L38 33V44C38 44.8 37.3 45.3 36.6 45.1L27.6 42.1C27.2 42 27 41.6 27 41.2V33L16.8 26.1C16.3 25.7 16 25.1 16 24.5V24Z" fill="white" opacity="0.95"/>
                <circle cx="46" cy="44" r="8" fill="#FAC775"/>
                <path d="M46 40V44L49 46" stroke="#412402" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="text-center">
                <h1 class="text-xl font-semibold text-gray-900">Jayusman Shop</h1>
                <p class="text-sm text-gray-500 mt-1">Sistem Manajemen Multi Cabang</p>
            </div>
        </div>

        <hr class="border-gray-200 mb-6">

        {{-- Error Message --}}
        @if ($errors->any())
            <div class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3 mb-5">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="/login" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-medium text-gray-600">Email</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <input
                        type="email"
                        name="email"
                        placeholder="contoh@email.com"
                        required
                        class="w-full h-10 pl-9 pr-3 rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500 transition"
                        value="{{ old('email') }}"
                    >
                </div>
            </div>

            {{-- Password --}}
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-medium text-gray-600">Password</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="w-full h-10 pl-9 pr-3 rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-500 transition"
                    >
                </div>
            </div>

            {{-- Submit --}}
            <button
                type="submit"
                class="w-full h-11 bg-violet-700 hover:bg-violet-800 active:scale-[0.98] text-white text-sm font-medium rounded-lg flex items-center justify-center gap-2 transition mt-1"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Masuk
            </button>
        </form> 

        <p class="text-center text-xs text-gray-400 mt-6">
            &copy; {{ date('Y') }} Jayusman Shop · All rights reserved
        </p>
    </div>

</body>
</html>