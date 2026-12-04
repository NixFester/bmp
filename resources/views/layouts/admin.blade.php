<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Control Center Admin') — Bakti Merah Putih</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    spacing: {
                        18: '4.5rem',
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
    @stack('head')
</head>
<body class="min-h-screen bg-[#f5f6f8] text-[#12355b] antialiased selection:bg-[#d62828] selection:text-white">
    @php
        $adminUser = auth()->user();
        $adminName = $adminUser?->name ?? 'Administrator';
        $adminInitials = $adminUser?->initials() ?? 'A';
        $adminAvatarUrl = $adminUser?->avatarUrl();
    @endphp

    <!-- Mobile Sidebar Backdrop -->
    <div
        id="admin-sidebar-backdrop"
        onclick="closeAdminSidebar()"
        class="hidden fixed inset-0 z-40 bg-[#102a47]/50 backdrop-blur-xs lg:hidden"
    ></div>

    <div class="flex min-h-screen">
        <!-- Unified Control Center Sidebar -->
        <aside
            id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 -translate-x-full flex-col border-r border-[#12355b]/10 bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
        >
            <!-- Brand -->
            <div class="flex h-16 items-center justify-between border-b border-[#12355b]/10 px-5">
                <a href="{{ route('admin') }}" class="flex items-center gap-3">
                    <img
                        alt="Bakti Merah Putih"
                        class="h-9 w-auto"
                        src="{{ asset('assets/logo-bmp.png') }}"
                    />
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#d62828]">
                            Control Center
                        </p>
                        <p class="text-[11px] font-semibold text-[#62758a]">Admin BMP</p>
                    </div>
                </a>
                <button
                    type="button"
                    onclick="closeAdminSidebar()"
                    class="grid h-8 w-8 place-items-center rounded-lg text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b] lg:hidden"
                    aria-label="Tutup menu"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            <!-- Grouped Navigation -->
            <nav class="flex-1 space-y-5 overflow-y-auto px-3.5 py-5" aria-label="Navigasi Admin">
                <div>
                    <p class="px-3 text-[10px] font-extrabold uppercase tracking-[.16em] text-[#8192a3]">Utama</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('admin') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            Control Center
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-extrabold uppercase tracking-[.16em] text-[#8192a3]">Operasional &amp; Keuangan</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('admin.kegiatan') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin.kegiatan*') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                            Kegiatan &amp; Program
                        </a>
                        <a
                            href="{{ route('admin.transaksi') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin.transaksi*') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                            Transaksi Donasi
                        </a>
                        <a
                            href="{{ route('admin.donatur') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin.donatur*') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            Data Donatur
                        </a>
                        <a
                            href="{{ route('admin.penyaluran') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin.penyaluran*') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                            Laporan Penyaluran
                        </a>
                        <a
                            href="{{ route('admin.laporan') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin.laporan*') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                            Laporan Tahunan
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-extrabold uppercase tracking-[.16em] text-[#8192a3]">Konten &amp; Transparansi</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('admin.dokumentasi') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin.dokumentasi*') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                            Dokumentasi Lapangan
                        </a>
                        <a
                            href="{{ route('admin.legalitas') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin.legalitas*') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg>
                            Legalitas &amp; PUB
                        </a>
                        <a
                            href="{{ route('admin.galeri') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin.galeri*') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                            Galeri Foto
                        </a>
                        <a
                            href="{{ route('admin.artikel') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition {{ request()->routeIs('admin.artikel*') ? 'bg-[#12355b] text-white shadow-sm' : 'text-[#62758a] hover:bg-[#f5f6f8] hover:text-[#12355b]' }}"
                        >
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                            Kelola Artikel
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="space-y-2 border-t border-[#12355b]/10 p-3.5">
                <div class="grid grid-cols-2 gap-1.5">
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-xl border border-[#12355b]/10 px-2.5 py-2 text-center text-[11px] font-bold text-[#12355b] transition hover:bg-[#f1eee8]"
                    >
                        Portal Donatur
                    </a>
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener"
                        class="rounded-xl border border-[#12355b]/10 px-2.5 py-2 text-center text-[11px] font-bold text-[#62758a] transition hover:bg-[#f1eee8] hover:text-[#12355b]"
                    >
                        Web Publik ↗
                    </a>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#12355b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#d62828]"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Sticky Topbar -->
            <header class="sticky top-0 z-30 border-b border-[#12355b]/10 bg-white/[0.95] backdrop-blur">
                <div class="mx-auto flex h-16 max-w-[1360px] items-center justify-between gap-4 px-5 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3.5">
                        <button
                            type="button"
                            onclick="openAdminSidebar()"
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-xl border border-[#12355b]/10 text-[#12355b] hover:bg-[#f5f6f8] lg:hidden"
                            aria-label="Buka navigasi admin"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                        </button>
                        <div class="min-w-0">
                            <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#d62828]">
                                @yield('eyebrow', 'Control Center')
                            </p>
                            <h1 class="truncate font-display text-lg font-extrabold tracking-tight text-[#12355b] sm:text-xl">
                                @yield('heading', 'Dashboard Operasional')
                            </h1>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2.5">
                        @yield('header-actions')
                        <div class="hidden items-center gap-2.5 rounded-xl border border-[#12355b]/10 bg-[#f8f8f7] py-1.5 pl-2 pr-3 sm:flex">
                            <span class="grid h-7 w-7 place-items-center overflow-hidden rounded-lg bg-[#12355b] text-[10px] font-extrabold text-white">
                                @if($adminAvatarUrl)
                                    <img src="{{ $adminAvatarUrl }}" alt="{{ $adminName }}" class="h-full w-full object-cover" />
                                @else
                                    {{ $adminInitials }}
                                @endif
                            </span>
                            <div class="leading-tight">
                                <p class="max-w-[130px] truncate text-[11px] font-bold text-[#12355b]">{{ $adminName }}</p>
                                <p class="text-[10px] font-semibold text-[#16a34a]">Admin Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Workspace -->
            <main class="mx-auto w-full max-w-[1360px] flex-1 px-5 py-7 lg:px-8">
                @if(session('success'))
                    <div class="mb-6 flex items-center justify-between gap-4 rounded-2xl border border-[#16a34a]/20 bg-[#16a34a]/10 px-5 py-3.5 text-xs font-bold text-[#16813d]">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#16813d] hover:opacity-75" aria-label="Tutup pesan">✕</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 flex items-center justify-between gap-4 rounded-2xl border border-[#d62828]/20 bg-[#fff1f1] px-5 py-3.5 text-xs font-bold text-[#d62828]">
                        <span>{{ session('error') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#d62828] hover:opacity-75" aria-label="Tutup pesan">✕</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-2xl border border-[#d62828]/20 bg-[#fff1f1] px-5 py-4 text-xs text-[#d62828]">
                        <div class="flex items-center justify-between gap-4">
                            <p class="font-extrabold">Periksa kembali data yang dikirim:</p>
                            <button type="button" onclick="this.parentElement.parentElement.remove()" class="font-bold hover:opacity-75" aria-label="Tutup error">✕</button>
                        </div>
                        <ul class="mt-1.5 list-disc space-y-0.5 pl-4 font-semibold">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('modals')

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');

            window.openAdminSidebar = function () {
                if (!sidebar || !backdrop) return;
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            };

            window.closeAdminSidebar = function () {
                if (!sidebar || !backdrop) return;
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            };

            window.openAdminModal = function (id) {
                const el = document.getElementById(id);
                if (el) el.classList.remove('hidden');
            };

            window.closeAdminModal = function (id) {
                const el = document.getElementById(id);
                if (el) el.classList.add('hidden');
            };

            window.toggleAdminModal = function (id) {
                const el = document.getElementById(id);
                if (el) el.classList.toggle('hidden');
            };

            document.addEventListener('keydown', function (event) {
                if (event.key !== 'Escape') return;
                window.closeAdminSidebar();
                document.querySelectorAll('[data-admin-modal]').forEach(function (modal) {
                    modal.classList.add('hidden');
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
