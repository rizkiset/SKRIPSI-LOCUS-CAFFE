<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cafeName ?? 'Locus Caffe' }} - Sistem Reservasi</title>
    @if(!empty($cafeLogo))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $cafeLogo) }}">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            600: '#059669', // Warna Utama
                            700: '#047857', // Hover
                        },
                        cream: '#FDFBF7', // Latar Belakang
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js untuk fitur interaktif -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-cream text-gray-800 antialiased font-sans min-h-screen flex items-center justify-center p-3 sm:p-6 lg:p-8">

    <!-- Container Utama yang Fleksibel -->
    <div class="w-full bg-white rounded-3xl shadow-xl overflow-hidden min-h-[85vh] flex flex-col border border-[#E8DCC4]/60">

        <!-- Header / Navbar Branding Kafe (Hijau Emerald) -->
        <header class="px-5 sm:px-10 py-4 bg-[#123F36] border-b border-[#D9B875]/30 flex items-center justify-between gap-3">
            <a href="{{ route('reservation.step1') }}" class="flex items-center gap-3 group min-w-0">
                @if(!empty($cafeLogo))
                    <img src="{{ asset('storage/' . $cafeLogo) }}"
                         alt="{{ $cafeName ?? 'Locus Caffe' }}"
                         class="w-10 h-10 object-contain shrink-0 transition-transform duration-200 group-hover:scale-105">
                @endif
                <div class="flex flex-col min-w-0">
                    <span class="text-lg sm:text-xl font-extrabold tracking-tight text-[#F9F7F2] leading-tight truncate">
                        {{ $cafeName ?? 'Locus Caffe' }}
                    </span>
                    <span class="text-[0.65rem] font-semibold uppercase tracking-widest text-[#D9B875]">
                        Reservasi &amp; Pre-Order
                    </span>
                </div>
            </a>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @if(!request()->routeIs('reservation.step1'))
                    <a href="{{ route('reservation.step1') }}"
                       class="text-xs sm:text-sm font-bold text-[#F9F7F2] hover:text-[#123F36] bg-transparent hover:bg-[#F9F7F2] border border-[#F9F7F2]/40 px-3 sm:px-4 py-2 rounded-full transition">
                        &larr; <span class="hidden sm:inline">Halaman Awal</span><span class="sm:hidden">Awal</span>
                    </a>
                @endif

                @if(!request()->routeIs('reservation.step2'))
                    <a href="{{ route('reservation.step2') }}"
                       class="inline-flex items-center text-xs sm:text-sm font-extrabold text-[#123F36] bg-[#D9B875] hover:bg-[#E8CB90] px-3 sm:px-5 py-2 rounded-full shadow-md transition whitespace-nowrap">
                        Mulai Reservasi
                        <svg class="w-4 h-4 ml-1.5 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                @endif
            </div>
        </header>

        <!-- Konten Utama -->
        <main class="flex-grow p-4 sm:p-8 lg:p-10">
            @yield('content')
        </main>
    </div>

</body>
</html>