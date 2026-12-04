@php
    $donorUser = auth()->user();
    $donorInitials = $donorUser?->initials() ?? 'D';
    $donorAvatarUrl = $donorUser?->avatarUrl();
    $activeNav = $activeNav ?? '';
    $verificationStatus = $donorUser?->verification_status ?? 'pending';
    $isVerified = $verificationStatus === 'verified';
    $isRejected = $verificationStatus === 'rejected';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Donatur — Bakti Merah Putih')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    spacing: {
                        13: '3.25rem',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        html {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background: #fbfaf7;
        }
        body {
            font-family: "Inter", sans-serif;
            background: #fbfaf7;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#FBFAF7] antialiased">
    <main class="min-h-screen bg-[#FBFAF7] pb-24 text-[#12355B] selection:bg-[#D62828] selection:text-white lg:pb-8">
        <!-- Sticky Topbar -->
        <header class="sticky top-0 z-40 border-b border-[#12355B]/10 bg-[#FBFAF7]/[0.95] backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-6">
                    <a aria-label="Beranda" href="{{ route('dashboard') }}">
                        <img
                            alt="Bakti Merah Putih"
                            class="h-9 w-auto"
                            src="{{ asset('assets/logo-bmp.png') }}"
                        />
                    </a>
                    <span class="hidden h-5 w-px bg-[#12355B]/15 sm:inline-block"></span>
                    <span class="hidden text-xs font-bold uppercase tracking-wider text-[#D62828] sm:inline-block">
                        {{ $isVerified ? 'Portal Donatur Terverifikasi' : 'Portal Donatur' }}
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    @if($donorUser?->is_admin)
                        <a
                            href="{{ route('admin') }}"
                            class="hidden rounded-xl border border-[#12355B]/15 bg-white px-3 py-1.5 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8] sm:inline-flex"
                        >
                            Control Center
                        </a>
                    @endif
                    <a
                        aria-label="Riwayat & Notifikasi"
                        href="{{ route('history') }}"
                        class="relative rounded-full bg-[#F1EEE8] p-2 transition hover:bg-[#E5E0D8]"
                    >
                        <svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="18">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                            <path d="M10 21h4" />
                        </svg>
                        <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-[#D62828]"></span>
                    </a>
                    <div class="flex items-center gap-3 border-l border-[#12355B]/10 pl-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-xs font-bold text-[#12355B]">{{ $donorUser->name }}</p>
                            <p class="text-[10px] text-[#62758A]">Donatur Dermawan</p>
                        </div>
                        <a
                            href="{{ route('account') }}"
                            class="grid h-9 w-9 place-items-center overflow-hidden rounded-full bg-[#12355B] text-xs font-bold text-white shadow transition hover:ring-2 hover:ring-[#D62828]/40"
                        >
                            @if($donorAvatarUrl)
                                <img src="{{ $donorAvatarUrl }}" alt="{{ $donorUser->name }}" class="h-full w-full object-cover" />
                            @else
                                {{ $donorInitials }}
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Layout Grid -->
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-[260px_1fr]">
                <!-- Desktop Sidebar -->
                <aside class="hidden space-y-6 lg:block">
                    <div class="rounded-2xl border border-[#12355B]/10 bg-white p-5 shadow-sm">
                        <div class="flex items-center gap-3 border-b border-[#12355B]/10 pb-4">
                            <div class="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-full bg-[#12355B] text-base font-bold text-white">
                                @if($donorAvatarUrl)
                                    <img src="{{ $donorAvatarUrl }}" alt="{{ $donorUser->name }}" class="h-full w-full object-cover" />
                                @else
                                    {{ $donorInitials }}
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="truncate font-display text-sm font-bold text-[#12355B]">{{ $donorUser->name }}</p>
                                <span class="mt-0.5 inline-block rounded-full px-2 py-0.5 text-[10px] font-bold {{ $isVerified ? 'bg-[#16A34A]/10 text-[#16A34A]' : ($isRejected ? 'bg-[#D62828]/10 text-[#D62828]' : 'bg-[#D4A017]/15 text-[#8A6910]') }}">
                                    {{ $isVerified ? '✓ Akun Terverifikasi' : ($isRejected ? 'Verifikasi Ditolak' : 'Menunggu Verifikasi') }}
                                </span>
                            </div>
                        </div>
                        <nav class="mt-4 space-y-1">
                            <a
                                href="{{ route('dashboard') }}"
                                class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-xs font-bold transition {{ $activeNav === 'dashboard' ? 'bg-[#12355B] text-white shadow-sm' : 'text-[#62758A] hover:bg-[#F1EEE8] hover:text-[#12355B]' }}"
                            >
                                <svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="18">
                                    <path d="m3 10 9-7 9 7" />
                                    <path d="M5 9v11h14V9M9 20v-7h6v7" />
                                </svg>
                                Beranda Dashboard
                            </a>
                            <a
                                href="{{ route('explore') }}"
                                class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-xs font-bold transition {{ $activeNav === 'explore' ? 'bg-[#12355B] text-white shadow-sm' : 'text-[#62758A] hover:bg-[#F1EEE8] hover:text-[#12355B]' }}"
                            >
                                <svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="18">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m16 16 5 5" />
                                </svg>
                                Jelajah 5 Kategori
                            </a>
                            <a
                                href="{{ route('history') }}"
                                class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-xs font-bold transition {{ $activeNav === 'history' ? 'bg-[#12355B] text-white shadow-sm' : 'text-[#62758A] hover:bg-[#F1EEE8] hover:text-[#12355B]' }}"
                            >
                                <svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="18">
                                    <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z" />
                                    <path d="M9 8h6M9 12h6" />
                                </svg>
                                Riwayat &amp; Bukti Donasi
                            </a>
                            <a
                                href="{{ route('user.relawan') }}"
                                class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-xs font-bold transition {{ $activeNav === 'relawan' ? 'bg-[#12355B] text-white shadow-sm' : 'text-[#62758A] hover:bg-[#F1EEE8] hover:text-[#12355B]' }}"
                            >
                                <svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="18">
                                    <circle cx="8" cy="8" r="3" />
                                    <circle cx="17" cy="9" r="2.5" />
                                    <path d="M2 20c0-4 2.5-6 6-6s6 2 6 6M14 15c4-1 7 1 7 5" />
                                </svg>
                                Riwayat Relawan
                            </a>
                            <a
                                href="{{ route('account') }}"
                                class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-xs font-bold transition {{ $activeNav === 'account' ? 'bg-[#12355B] text-white shadow-sm' : 'text-[#62758A] hover:bg-[#F1EEE8] hover:text-[#12355B]' }}"
                            >
                                <svg aria-hidden="true" fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="18">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 21a7 7 0 0 1 14 0" />
                                </svg>
                                Pengaturan Akun
                            </a>
                        </nav>

                        <div class="mt-4 grid grid-cols-2 gap-2 border-t border-[#12355B]/10 pt-4">
                            <a
                                href="{{ route('home') }}"
                                target="_blank"
                                rel="noopener"
                                class="rounded-xl border border-[#12355B]/10 px-2.5 py-2 text-center text-[11px] font-bold text-[#62758A] transition hover:bg-[#F1EEE8] hover:text-[#12355B]"
                            >
                                Web Publik ↗
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full rounded-xl border border-[#D62828]/20 bg-[#FFF1F1] px-2.5 py-2 text-[11px] font-bold text-[#D62828] transition hover:bg-[#D62828] hover:text-white"
                                >
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#D62828] p-5 text-white shadow-md">
                        <p class="text-[10px] font-extrabold uppercase tracking-widest text-white/80">
                            Donasi Cepat
                        </p>
                        <h3 class="mt-1 font-display text-lg font-bold">
                            Salurkan Kepedulian Hari Ini
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-white/80">
                            Pilih program terkurasi dan pantau perkembangan dampaknya secara transparan.
                        </p>
                        <button
                            type="button"
                            onclick="openDesktopDonationModal()"
                            class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-white py-2.5 text-xs font-bold text-[#D62828] transition hover:bg-[#fff1f1]"
                        >
                            <svg aria-hidden="true" fill="none" height="15" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="15">
                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
                            </svg>
                            Donasi Sekarang
                        </button>
                    </div>
                </aside>

                <!-- Main Content Slot -->
                <section class="min-w-0 space-y-5">
                    @if(session('success'))
                        <div class="flex items-center justify-between gap-4 rounded-2xl border border-[#16A34A]/20 bg-[#16A34A]/10 px-4 py-3 text-xs font-bold text-[#16813d]">
                            <span>{{ session('success') }}</span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-[#16813d] hover:opacity-75" aria-label="Tutup pesan">✕</button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="flex items-center justify-between gap-4 rounded-2xl border border-[#D62828]/20 bg-[#FFF1F1] px-4 py-3 text-xs font-bold text-[#D62828]">
                            <span>{{ session('error') }}</span>
                            <button type="button" onclick="this.parentElement.remove()" class="text-[#D62828] hover:opacity-75" aria-label="Tutup pesan">✕</button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="rounded-2xl border border-[#D62828]/20 bg-[#FFF1F1] px-4 py-3 text-xs text-[#D62828]">
                            <div class="flex items-center justify-between gap-4">
                                <p class="font-extrabold">Periksa kembali data yang diisi:</p>
                                <button type="button" onclick="this.parentElement.parentElement.remove()" class="font-bold hover:opacity-75" aria-label="Tutup error">✕</button>
                            </div>
                            <ul class="mt-1 list-disc space-y-0.5 pl-4 font-semibold">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </section>
            </div>
        </div>

        <!-- Mobile Bottom Nav -->
        <nav class="fixed inset-x-0 bottom-0 z-40 flex border-t border-[#12355B]/10 bg-[#FBFAF7]/[0.95] px-3 pb-2 pt-2 shadow-lg backdrop-blur lg:hidden">
            <a
                href="{{ route('dashboard') }}"
                class="flex flex-1 flex-col items-center gap-1 text-[10px] font-bold {{ $activeNav === 'dashboard' ? 'text-[#D62828]' : 'text-[#8192A3]' }}"
            >
                <svg aria-hidden="true" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="20">
                    <path d="m3 10 9-7 9 7" />
                    <path d="M5 9v11h14V9M9 20v-7h6v7" />
                </svg>
                Beranda
            </a>
            <a
                href="{{ route('explore') }}"
                class="flex flex-1 flex-col items-center gap-1 text-[10px] font-bold {{ $activeNav === 'explore' ? 'text-[#D62828]' : 'text-[#8192A3]' }}"
            >
                <svg aria-hidden="true" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="20">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m16 16 5 5" />
                </svg>
                Jelajah
            </a>
            <button
                type="button"
                aria-label="Donasi Cepat"
                onclick="openDesktopDonationModal()"
                class="-mt-5 grid h-13 w-13 place-items-center rounded-full border-4 border-[#FBFAF7] bg-[#D62828] text-white shadow-lg transition active:scale-95"
            >
                <svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="22">
                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
                </svg>
            </button>
            <a
                href="{{ route('history') }}"
                class="flex flex-1 flex-col items-center gap-1 text-[10px] font-bold {{ $activeNav === 'history' ? 'text-[#D62828]' : 'text-[#8192A3]' }}"
            >
                <svg aria-hidden="true" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="20">
                    <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z" />
                    <path d="M9 8h6M9 12h6" />
                </svg>
                Riwayat
            </a>
            <a
                href="{{ route('account') }}"
                class="flex flex-1 flex-col items-center gap-1 text-[10px] font-bold {{ $activeNav === 'account' ? 'text-[#D62828]' : 'text-[#8192A3]' }}"
            >
                <svg aria-hidden="true" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="20">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M5 21a7 7 0 0 1 14 0" />
                </svg>
                Akun
            </a>
        </nav>
    </main>

    @include('components.desktop-donation-modal')
    @stack('scripts')
</body>
</html>
