<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yayasan Bakti Merah Putih — Gerakan Sosial Non-Pemerintah Terverifikasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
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
            scroll-behavior: smooth;
        }
        body {
            font-family: "Inter", sans-serif;
            background: #fbfaf7;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        dialog.bmp-dialog:modal {
            overscroll-behavior: contain;
        }
        dialog.bmp-dialog::backdrop {
            background-color: rgba(16, 42, 71, 0.78);
            backdrop-filter: blur(4px);
            overflow: hidden;
            overscroll-behavior: contain;
        }
    </style>
</head>
<body class="min-h-screen bg-[#FAF7F0] text-[#173047] antialiased selection:bg-[#D62828] selection:text-white">
    <main class="min-h-screen overflow-hidden bg-[#FAF7F0] pb-20 text-[#173047] sm:pb-0">
        <!-- Sticky Header -->
        <header id="public-header" class="fixed inset-x-0 top-0 z-50 bg-transparent transition-all duration-300">
            <div class="mx-auto flex h-[76px] max-w-[1360px] items-center justify-between px-5 lg:px-8">
                <a aria-label="Bakti Merah Putih - Beranda" class="inline-flex items-center" href="{{ url('/') }}">
                    <img
                        id="public-header-logo"
                        alt="Bakti Merah Putih"
                        class="h-auto w-[108px] sm:w-[120px]"
                        src="{{ asset('assets/logo-bmp-white.png') }}"
                    />
                </a>
                <div class="hidden items-center gap-6 lg:flex">
                    <nav id="public-header-nav" class="flex items-center gap-6 text-xs font-bold text-white/90">
                        <a class="transition hover:text-[#D62828]" href="#tentang">Tentang Kami</a>
                        <a class="transition hover:text-[#D62828]" href="#struktur">Struktur</a>
                        <a class="transition hover:text-[#D62828]" href="#program">Program</a>
                        <a class="transition hover:text-[#D62828]" href="#galeri">Galeri</a>
                        <a class="transition hover:text-[#D62828]" href="#transparansi">Legalitas</a>
                        <a class="transition hover:text-[#D62828]" href="#kontak">Kolaborasi</a>
                        @auth
                            <a class="transition hover:text-[#D62828]" href="{{ auth()->user()->is_admin ? route('admin') : route('dashboard') }}">
                                {{ auth()->user()->is_admin ? 'Control Center Admin' : 'Dashboard Donatur' }}
                            </a>
                        @else
                            <a class="transition hover:text-[#D62828]" href="{{ route('login') }}">
                                Portal Masuk / Daftar
                            </a>
                        @endauth
                    </nav>
                    <button
                        type="button"
                        class="rounded-full bg-[#D62828] px-6 py-2.5 text-xs font-bold text-white shadow-md transition hover:bg-[#b91e26] hover:shadow-lg"
                        onclick="openDesktopDonationModal()"
                    >
                        Donasi Sekarang
                    </button>
                </div>
                <button
                    type="button"
                    id="mobile-menu-toggle"
                    aria-label="Buka menu"
                    class="p-2 text-white lg:hidden"
                    onclick="togglePublicMobileMenu()"
                >
                    <svg id="mobile-menu-icon-open" aria-hidden="true" fill="none" height="24" viewBox="0 0 24 24" width="24">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-linecap="round" stroke-width="2" />
                    </svg>
                    <svg id="mobile-menu-icon-close" class="hidden" aria-hidden="true" fill="none" height="24" viewBox="0 0 24 24" width="24">
                        <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-linecap="round" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Dropdown Drawer -->
            <div id="public-mobile-menu" class="hidden border-t border-[#12355B]/10 bg-[#FBFAF7] px-6 py-6 shadow-xl lg:hidden">
                <nav class="flex flex-col gap-1 text-sm font-bold text-[#12355B]">
                    <a class="py-2.5 transition hover:text-[#D62828]" href="#tentang" onclick="closePublicMobileMenu()">Tentang Kami</a>
                    <a class="py-2.5 transition hover:text-[#D62828]" href="#struktur" onclick="closePublicMobileMenu()">Struktur Yayasan</a>
                    <a class="py-2.5 transition hover:text-[#D62828]" href="#program" onclick="closePublicMobileMenu()">Program Donasi</a>
                    <a class="py-2.5 transition hover:text-[#D62828]" href="#galeri" onclick="closePublicMobileMenu()">Galeri Foto &amp; Video</a>
                    <a class="py-2.5 transition hover:text-[#D62828]" href="#transparansi" onclick="closePublicMobileMenu()">Legalitas &amp; Transparansi</a>
                    <a class="py-2.5 transition hover:text-[#D62828]" href="#kontak" onclick="closePublicMobileMenu()">Kontak &amp; Kolaborasi</a>
                    @auth
                        <a class="py-2.5 text-[#D62828]" href="{{ auth()->user()->is_admin ? route('admin') : route('dashboard') }}" onclick="closePublicMobileMenu()">
                            {{ auth()->user()->is_admin ? 'Control Center Admin' : 'Dashboard Donatur' }}
                        </a>
                    @else
                        <a class="py-2.5 text-[#D62828]" href="{{ route('login') }}" onclick="closePublicMobileMenu()">
                            Portal Masuk / Daftar
                        </a>
                    @endauth
                    <button
                        type="button"
                        class="mt-3 rounded-xl bg-[#D62828] px-5 py-3.5 text-center text-sm font-bold text-white"
                        onclick="closePublicMobileMenu(); openDesktopDonationModal();"
                    >
                        Donasi Sekarang
                    </button>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="relative isolate min-h-[740px] overflow-hidden bg-[#12355B] pt-24 text-white lg:min-h-[820px]">
            <div class="absolute inset-0">
                <img
                    alt="Anak-anak Indonesia bersama relawan Bakti Merah Putih"
                    class="h-full w-full object-cover object-center opacity-70"
                    src="{{ asset('assets/program-sosial.jpeg') }}"
                />
                <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(18,53,91,.97)_0%,rgba(18,53,91,.82)_50%,rgba(18,53,91,.35)_100%)]"></div>
                <div class="absolute inset-0 bg-[linear-gradient(0deg,rgba(18,53,91,.72),transparent_52%)]"></div>
            </div>
            <div class="relative mx-auto flex min-h-[660px] max-w-[1360px] flex-col justify-end px-5 pb-16 lg:min-h-[740px] lg:px-8 lg:pb-20">
                <div class="max-w-[800px]">
                    <div class="mb-6 inline-flex items-center gap-3 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-[10px] font-extrabold uppercase tracking-[.2em] text-[#F4AAAA] backdrop-blur-md">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-[#D62828]"></span>
                        Yayasan Bakti Merah Putih · Non-Pemerintah &amp; Independen
                    </div>
                    <h1 class="font-display text-[2.65rem] font-extrabold leading-[1.06] tracking-[-.04em] sm:text-6xl lg:text-7xl">
                        Kebaikan nyata
                        <br class="hidden sm:inline" /> yang
                        <span class="text-[#F4AAAA] underline decoration-[#D62828]/60 underline-offset-8">
                            langsung dirasakan
                        </span>
                    </h1>
                    <p class="mt-7 max-w-[640px] text-base leading-8 text-white/[0.85] sm:text-xl">
                        Yayasan sosial non-pemerintah dan independen untuk pendidikan, kesehatan gratis, aksi tanggap sosial, hingga air bersih.
                        Setiap bantuan didokumentasikan dan disalurkan tepat sasaran.
                    </p>
                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        <button
                            type="button"
                            class="group flex items-center gap-3 rounded-full bg-[#D62828] px-7 py-4 text-sm font-bold text-white shadow-lg transition hover:scale-[1.02] hover:bg-[#b91e26] sm:text-base"
                            onclick="openDesktopDonationModal()"
                        >
                            Salurkan Donasi
                            <svg aria-hidden="true" class="transition-transform group-hover:translate-x-1" fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="18">
                                <path d="M5 12h14m-5-5 5 5-5 5" />
                            </svg>
                        </button>
                        <a
                            class="flex items-center gap-3 rounded-full border border-white/30 bg-white/10 px-7 py-4 text-sm font-semibold backdrop-blur-md transition hover:bg-white/20 sm:text-base"
                            href="#program"
                        >
                            Jelajah 4 Program Utama
                        </a>
                    </div>
                </div>
                <div class="mt-16 grid max-w-[960px] grid-cols-2 gap-6 border-t border-white/20 pt-8 text-white sm:grid-cols-4">
                    <div class="border-r border-white/20 px-3 pl-0">
                        <p class="font-display text-2xl font-extrabold sm:text-3xl">4</p>
                        <p class="mt-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/60 sm:text-[10px]">Pilar utama</p>
                    </div>
                    <div class="border-r border-white/20 px-3">
                        <p class="font-display text-2xl font-extrabold sm:text-3xl">100%</p>
                        <p class="mt-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/60 sm:text-[10px]">Non-pemerintah</p>
                    </div>
                    <div class="border-r border-white/20 px-3">
                        <p class="font-display text-2xl font-extrabold sm:text-3xl">Real</p>
                        <p class="mt-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/60 sm:text-[10px]">Dokumentasi lapangan</p>
                    </div>
                    <div class="px-3">
                        <p class="font-display text-2xl font-extrabold sm:text-3xl">Terbuka</p>
                        <p class="mt-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/60 sm:text-[10px]">Transparan &amp; amanah</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Nilai & Prinsip -->
        <section class="mx-auto grid max-w-[1360px] gap-10 px-5 py-16 lg:grid-cols-[.85fr_1.15fr] lg:px-8 lg:py-24" id="tentang">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[.2em] text-[#D62828]">
                    Nilai &amp; Prinsip
                </p>
                <h2 class="mt-4 max-w-md font-display text-3xl font-extrabold leading-[1.15] tracking-[-.035em] text-[#12355B] sm:text-4xl">
                    Penyaluran terarah tanpa komersialisasi.
                </h2>
                <p class="mt-5 text-sm leading-7 text-[#62758A] sm:text-base">
                    Yayasan Bakti Merah Putih menjadi jembatan langsung antara donatur yang peduli dan
                    masyarakat yang membutuhkan fasilitas dasar kehidupan, dikelola secara independen oleh masyarakat sipil.
                </p>
            </div>
            <div class="lg:border-l lg:border-[#12355B]/15 lg:pl-12">
                <p class="text-lg leading-8 text-[#36516F] sm:text-xl">
                    Setiap program dikurasi melalui verifikasi lapangan, dokumentasi kegiatan,
                    dan pencatatan donasi yang dapat ditelusuri.
                </p>
                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <article class="rounded-2xl border border-[#12355B]/10 bg-white p-5 shadow-sm">
                        <svg aria-hidden="true" class="mb-4 text-[#D62828]" fill="none" height="28" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="28">
                            <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <h3 class="font-display text-base font-bold text-[#12355B]">Terverifikasi Lapangan</h3>
                        <p class="mt-2 text-xs leading-6 text-[#62758A]">Dokumentasi kegiatan dan penerima manfaat diperbarui berkala oleh Tim Bakti Merah Putih.</p>
                    </article>
                    <article class="rounded-2xl border border-[#12355B]/10 bg-white p-5 shadow-sm">
                        <svg aria-hidden="true" class="mb-4 text-[#D62828]" fill="none" height="28" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="28">
                            <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <h3 class="font-display text-base font-bold text-[#12355B]">Amanah &amp; Transparan</h3>
                        <p class="mt-2 text-xs leading-6 text-[#62758A]">Donatur terbaru, progres dana, dan legalitas tersedia secara terbuka sebelum Anda berdonasi.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Prinsip Independensi Banner (Tema Merah) -->
        <section class="relative z-10 mx-auto max-w-[1360px] px-4 pb-4 sm:px-8">
            <div class="flex items-start gap-3.5 rounded-[1.4rem] border border-[#D62828]/25 bg-[#FFF1F1] p-4 shadow-lg shadow-[#D62828]/[0.06] sm:items-center sm:p-5">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#D62828] text-white">
                    <svg aria-hidden="true" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="20">
                        <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#D62828]">Prinsip Independensi · Non-Pemerintah</p>
                    <p class="mt-1 text-xs font-bold leading-5 text-[#5C1A1B] sm:text-sm">
                        100% Yayasan Sosial Non-Pemerintah &amp; Independen — Murni swasta, tidak berafiliasi dengan program pemerintah maupun koperasi mana pun.
                    </p>
                </div>
            </div>
        </section>

        <!-- Struktur Yayasan -->
        <section class="mx-auto max-w-[1360px] px-5 py-14 sm:px-8 lg:py-20" id="struktur">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[.2em] text-[#D62828]">
                        Tata Kelola Lembaga
                    </p>
                    <h2 class="mt-3 font-display text-3xl font-extrabold tracking-[-.035em] text-[#12355B] sm:text-4xl">
                        Struktur Yayasan Bakti Merah Putih
                    </h2>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-[#62758A]">
                        Berakar dari inisiatif sosial <strong>International Creatives Exchange (ICE)</strong> dan dijalankan sebagai yayasan non-pemerintah yang independen dengan pemisahan organ pembina, pengurus harian, dan pengawas.
                    </p>
                </div>
                <a href="{{ route('tentang-kami') }}" class="inline-flex shrink-0 items-center gap-2 self-start rounded-full border border-[#D62828]/25 bg-white px-5 py-2.5 text-xs font-bold text-[#D62828] shadow-sm transition hover:bg-[#D62828] hover:text-white lg:self-auto">
                    Profil Lengkap Yayasan →
                </a>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                <article class="relative overflow-hidden rounded-[1.6rem] border border-[#D62828]/20 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="absolute inset-x-0 top-0 h-1 bg-[#D62828]"></span>
                    <span class="inline-block rounded-full bg-[#FFF1F1] px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#D62828]">
                        Dewan Pembina
                    </span>
                    <h3 class="mt-4 font-display text-xl font-extrabold text-[#12355B]">Atta Ul Karim</h3>
                    <p class="mt-1 text-xs font-bold text-[#D62828]">Ketua Pembina &amp; Pendiri</p>
                    <p class="mt-3 text-xs leading-6 text-[#62758A]">
                        Chairman International Creatives Exchange (ICE) sekaligus penggagas Yayasan Bakti Merah Putih. Mengarahkan visi kemanusiaan dan kemandirian lembaga.
                    </p>
                </article>

                <article class="relative overflow-hidden rounded-[1.6rem] border border-[#12355B]/15 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="absolute inset-x-0 top-0 h-1 bg-[#12355B]"></span>
                    <span class="inline-block rounded-full bg-[#12355B]/10 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#12355B]">
                        Pengurus Harian
                    </span>
                    <h3 class="mt-4 font-display text-xl font-extrabold text-[#12355B]">Rifai Akif</h3>
                    <p class="mt-1 text-xs font-bold text-[#D62828]">Ketua Yayasan</p>
                    <p class="mt-3 text-xs leading-6 text-[#62758A]">
                        Memimpin operasional harian program sosial, koordinasi tim relawan di lapangan, serta menjalin kemitraan lintas komunitas di Indonesia.
                    </p>
                </article>

                <article class="relative overflow-hidden rounded-[1.6rem] border border-[#12355B]/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="absolute inset-x-0 top-0 h-1 bg-[#D62828]/70"></span>
                    <span class="inline-block rounded-full bg-[#FFF1F1] px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#D62828]">
                        Administrasi &amp; Keuangan
                    </span>
                    <h3 class="mt-4 font-display text-xl font-extrabold text-[#12355B]">Sekretaris &amp; Bendahara</h3>
                    <p class="mt-1 text-xs font-bold text-[#62758A]">Tata Kelola &amp; Akuntabilitas</p>
                    <p class="mt-3 text-xs leading-6 text-[#62758A]">
                        Mengelola administrasi kesekretariatan, perizinan legalitas non-pemerintah, verifikasi donasi, serta penyusunan laporan keuangan berkala.
                    </p>
                </article>

                <article class="relative overflow-hidden rounded-[1.6rem] border border-[#12355B]/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="absolute inset-x-0 top-0 h-1 bg-[#12355B]/70"></span>
                    <span class="inline-block rounded-full bg-[#12355B]/10 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#12355B]">
                        Dewan Pengawas
                    </span>
                    <h3 class="mt-4 font-display text-xl font-extrabold text-[#12355B]">Pengawas Independen</h3>
                    <p class="mt-1 text-xs font-bold text-[#62758A]">Kepatuhan &amp; Audit Sosial</p>
                    <p class="mt-3 text-xs leading-6 text-[#62758A]">
                        Mengawasi kepatuhan pelaksanaan anggaran dasar yayasan, ketepatan sasaran penerima manfaat, serta independensi dari unsur politik maupun pemerintah.
                    </p>
                </article>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-[#12355B]/10 bg-white/80 px-4 py-3.5 text-xs">
                    <p class="font-extrabold text-[#12355B]">Divisi Pendidikan &amp; Guru</p>
                    <p class="mt-1 text-[#62758A]">Dukungan guru honorer pelosok &amp; perlengkapan belajar.</p>
                </div>
                <div class="rounded-2xl border border-[#12355B]/10 bg-white/80 px-4 py-3.5 text-xs">
                    <p class="font-extrabold text-[#12355B]">Divisi Kesehatan &amp; Terapi</p>
                    <p class="mt-1 text-[#62758A]">Layanan terapi gratis bagi lansia &amp; pasien prasejahtera.</p>
                </div>
                <div class="rounded-2xl border border-[#12355B]/10 bg-white/80 px-4 py-3.5 text-xs">
                    <p class="font-extrabold text-[#12355B]">Divisi Sosial &amp; Bencana</p>
                    <p class="mt-1 text-[#62758A]">Dapur umum, berbagi takjil, dan tanggap darurat bencana.</p>
                </div>
                <div class="rounded-2xl border border-[#12355B]/10 bg-white/80 px-4 py-3.5 text-xs">
                    <p class="font-extrabold text-[#12355B]">Divisi Air Bersih &amp; Kemitraan</p>
                    <p class="mt-1 text-[#62758A]">Filter air minum layak &amp; kolaborasi CSR lintas komunitas.</p>
                </div>
            </div>
        </section>

        <!-- Quote Section -->
        <section class="mx-auto max-w-7xl px-5 pb-12 sm:px-8 sm:pb-16 lg:px-10">
            <div class="relative overflow-hidden rounded-[2rem] bg-[#F1E8DA] px-6 py-8 sm:px-10 sm:py-10">
                <div class="absolute -right-10 -top-16 font-serif text-[14rem] leading-none text-[#C83432]/[0.07]">“</div>
                <div class="relative max-w-3xl">
                    <div class="mb-5 h-1 w-12 rounded-full bg-[#C83432]"></div>
                    <blockquote class="font-display text-xl font-bold leading-relaxed text-[#173047] sm:text-2xl">
                        “Harta tidak akan berkurang karena sedekah.”
                    </blockquote>
                    <p class="mt-4 text-sm leading-6 text-[#647586]">
                        Sebuah pengingat hangat bahwa setiap yang dibagikan bukan kehilangan,
                        melainkan jalan untuk menumbuhkan keberkahan dan kepedulian.
                    </p>
                    <cite class="mt-5 block text-[10px] font-extrabold uppercase not-italic tracking-[0.16em] text-[#C83432]">
                        Hadis Riwayat Muslim
                    </cite>
                </div>
            </div>
        </section>

        <!-- Empat Pilar Gerakan -->
        <section class="mx-auto max-w-7xl px-5 pb-16 sm:px-8 sm:pb-24 lg:px-10" id="program">
            <div class="flex items-end justify-between gap-6">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#C83432]">Empat pilar gerakan</p>
                    <h2 class="mt-3 max-w-xl font-display text-3xl font-extrabold tracking-[-0.03em] text-[#173047] sm:text-4xl">
                        Pilih dampak yang ingin Anda kuatkan
                    </h2>
                </div>
                <p class="hidden max-w-xs text-right text-xs leading-5 text-[#7B8793] md:block">
                    Buka setiap program untuk melihat dokumentasi lapangan dan donatur terbaru.
                </p>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @forelse($publicPrograms as $idx => $program)
                    <button
                        type="button"
                        class="group overflow-hidden rounded-[1.7rem] bg-white text-left shadow-sm ring-1 ring-[#173047]/[0.08] transition duration-300 hover:-translate-y-1.5 hover:shadow-xl"
                        onclick="openProgramDetailDrawer({{ $idx }})"
                    >
                        <div class="relative aspect-[4/3] overflow-hidden bg-[#EAE4DA]">
                            <img
                                alt="{{ $program['title'] }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                src="{{ $program['imageUrl'] }}"
                            />
                            <span class="absolute left-3 top-3 rounded-full bg-white/[0.92] px-2.5 py-1.5 text-[9px] font-extrabold uppercase tracking-wide text-[#C83432] backdrop-blur">
                                {{ $program['badge'] }}
                            </span>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.14em] text-[#C83432]">
                                @if($program['category'] === 'kesehatan')
                                    <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16"><path d="M8 4h8v16H8zM4 8h16v8H4z" /></svg>
                                @elseif($program['category'] === 'pendidikan')
                                    <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16"><path d="M4 5.5A3.5 3.5 0 0 1 7.5 2H11v18H7.5A3.5 3.5 0 0 0 4 23V5.5Z" /><path d="M20 5.5A3.5 3.5 0 0 0 16.5 2H13v18h3.5A3.5 3.5 0 0 1 20 23V5.5Z" /></svg>
                                @elseif($program['category'] === 'lingkungan')
                                    <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16"><path d="M12 2S5.5 9.5 5.5 15a6.5 6.5 0 0 0 13 0C18.5 9.5 12 2 12 2Z" /></svg>
                                @else
                                    <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16"><path d="M4 13.5V9a1.5 1.5 0 0 1 3 0v3-5a1.5 1.5 0 0 1 3 0v5-6a1.5 1.5 0 0 1 3 0v6-4a1.5 1.5 0 0 1 3 0v6.5" /><path d="M4 13.5c0 5 3.5 8.5 8 8.5s7-3 7-7v-2a1.5 1.5 0 0 0-3 0" /></svg>
                                @endif
                                {{ $program['categoryLabel'] }}
                            </div>
                            <h3 class="mt-3 line-clamp-2 font-display text-base font-extrabold leading-snug text-[#173047]">
                                {{ $program['title'] }}
                            </h3>
                            <p class="mt-2 line-clamp-2 text-xs leading-5 text-[#7B8793]">
                                {{ $program['shortDesc'] }}
                            </p>
                            <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-[#EAE4DA]">
                                <div class="h-full rounded-full bg-[#C83432]" style="width: {{ $program['progress'] }}%"></div>
                            </div>
                            <div class="mt-2 flex items-center justify-between text-[10px]">
                                <span class="font-extrabold text-[#173047]">Rp {{ number_format($program['raisedAmount'], 0, ',', '.') }}</span>
                                <span class="text-[#7B8793]">{{ $program['progress'] }}%</span>
                            </div>
                            <div class="mt-5 flex items-center justify-between border-t border-[#173047]/[0.08] pt-4 text-xs font-bold text-[#C83432]">
                                Lihat detail
                                <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                                    <path d="M5 12h14m-5-5 5 5-5 5" />
                                </svg>
                            </div>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full rounded-3xl bg-white p-10 text-center text-sm text-[#647586] shadow-sm">
                        Belum ada program aktif yang ditampilkan saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Galeri Foto & Video YouTube -->
        <section class="mx-auto max-w-[1360px] px-5 pb-16 sm:px-8 sm:pb-24" id="galeri">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[.2em] text-[#D62828]">
                        Dokumentasi Nyata
                    </p>
                    <h2 class="mt-3 font-display text-3xl font-extrabold tracking-[-.035em] text-[#12355B] sm:text-4xl">
                        Galeri Foto &amp; Video Kegiatan
                    </h2>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-[#62758A]">
                        Potret lapangan dan tayangan resmi dari kanal YouTube <strong>@yayasanbaktimerahputih</strong> serta Instagram <strong>@baktimerahputih</strong> yang disesuaikan dengan tiap kegiatan.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="https://youtube.com/@yayasanbaktimerahputih?si=2HPfET3fJpl2I-t2"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-2 rounded-full border border-[#D62828]/25 bg-white px-4 py-2.5 text-xs font-bold text-[#D62828] shadow-sm transition hover:bg-[#D62828] hover:text-white"
                    >
                        <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.3 3.6-6.3 3.6Z"/></svg>
                        YouTube Resmi
                    </a>
                    <a
                        href="https://www.instagram.com/baktimerahputih?stkn=d3JqeTlka2FzNnFv"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-2 rounded-full border border-[#12355B]/15 bg-white px-4 py-2.5 text-xs font-bold text-[#12355B] shadow-sm transition hover:border-[#D62828] hover:text-[#D62828]"
                    >
                        Instagram @baktimerahputih
                    </a>
                    <a
                        href="{{ route('galeri') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-[#12355B] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#D62828]"
                    >
                        Semua Galeri →
                    </a>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="mt-7 flex flex-wrap items-center gap-2">
                <button type="button" data-home-gallery-filter="all" onclick="filterHomeGallery('all')" class="home-gal-btn rounded-full bg-[#D62828] px-5 py-2 text-xs font-bold text-white shadow-sm transition">
                    Semua
                </button>
                <button type="button" data-home-gallery-filter="photo" onclick="filterHomeGallery('photo')" class="home-gal-btn rounded-full border border-[#12355B]/15 bg-white px-5 py-2 text-xs font-bold text-[#12355B] transition hover:border-[#D62828] hover:text-[#D62828]">
                    Foto Kegiatan
                </button>
                <button type="button" data-home-gallery-filter="video" onclick="filterHomeGallery('video')" class="home-gal-btn rounded-full border border-[#12355B]/15 bg-white px-5 py-2 text-xs font-bold text-[#12355B] transition hover:border-[#D62828] hover:text-[#D62828]">
                    Video YouTube
                </button>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" id="home-gallery-grid">
                @forelse($publicGalleries as $galIdx => $item)
                    <button
                        type="button"
                        data-media-type="{{ $item['mediaType'] }}"
                        onclick="openHomeGalleryModal({{ $galIdx }})"
                        class="home-gallery-card group overflow-hidden rounded-[1.5rem] border border-[#12355B]/10 bg-white text-left shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl"
                    >
                        <div class="relative aspect-[16/10] overflow-hidden bg-[#EAE4DA]">
                            <img
                                src="{{ $item['thumbnailUrl'] }}"
                                alt="{{ $item['title'] }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            />
                            <span class="absolute left-3 top-3 rounded-full {{ $item['isVideo'] ? 'bg-[#D62828] text-white' : 'bg-white/95 text-[#12355B]' }} px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wider shadow-sm">
                                {{ $item['isVideo'] ? 'YouTube' : 'Foto' }}
                            </span>
                            @if($item['isVideo'])
                                <span class="absolute inset-0 grid place-items-center bg-black/25 transition group-hover:bg-black/35">
                                    <span class="grid h-12 w-12 place-items-center rounded-full bg-[#D62828] text-white shadow-lg transition group-hover:scale-110">
                                        <svg aria-hidden="true" class="ml-0.5 h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                    </span>
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#D62828]">
                                {{ $item['category'] }}
                            </p>
                            <h3 class="mt-1.5 line-clamp-2 font-display text-sm font-extrabold leading-snug text-[#12355B]">
                                {{ $item['title'] }}
                            </h3>
                            @if(!empty($item['description']))
                                <p class="mt-1.5 line-clamp-2 text-[11px] leading-5 text-[#62758A]">
                                    {{ $item['description'] }}
                                </p>
                            @endif
                        </div>
                    </button>
                @empty
                    <div class="col-span-full rounded-3xl bg-white p-10 text-center text-sm text-[#647586] shadow-sm">
                        Dokumentasi foto dan video segera ditambahkan.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Legalitas & Transparansi (Tema Merah & Navy) -->
        <section class="bg-[#173047] py-16 text-white sm:py-24" id="transparansi">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
                <div class="grid gap-10 lg:grid-cols-[0.75fr_1.25fr] lg:items-start">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#F4AAAA]">Akuntabilitas Yayasan Non-Pemerintah</p>
                        <h2 class="mt-3 font-display text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">
                            Legalitas &amp; Transparansi
                        </h2>
                        <p class="mt-4 max-w-md text-sm leading-7 text-white/70">
                            Kami menampilkan ringkasan dokumen kelembagaan yayasan non-pemerintah secara jujur tanpa mengarang nomor atau data sensitif. Berkas legalitas resmi akan langsung tersedia begitu diunggah melalui portal pengelola.
                        </p>
                        <div class="mt-6 inline-flex items-center gap-2 rounded-2xl border border-[#D62828]/40 bg-[#D62828]/15 px-4 py-3 text-xs font-semibold text-[#F4AAAA]">
                            <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-[#F4AAAA]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                            Status: Berkas legal resmi menyusul &amp; segera dipublikasikan
                        </div>
                    </div>
                    <div class="grid gap-3.5 sm:grid-cols-2">
                        @foreach($legalDocuments as $doc)
                            <article class="group rounded-[1.6rem] border border-white/[0.12] bg-white/[0.07] p-5 transition hover:-translate-y-1 hover:border-[#D62828]/60 hover:bg-white/10">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-[#D62828] text-white shadow-sm">
                                        <svg aria-hidden="true" fill="none" height="23" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="23">
                                            <path d="M7 3h7l4 4v14H7V3Z" />
                                            <path d="M14 3v5h5M10 13h5M10 17h5" />
                                        </svg>
                                    </div>
                                    <span class="rounded-full border border-[#F4AAAA]/30 bg-[#D62828]/20 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.16em] text-[#F4AAAA]">
                                        {{ $doc['badge'] }}
                                    </span>
                                </div>
                                <h3 class="mt-5 font-display text-lg font-extrabold text-white">{{ $doc['title'] }}</h3>
                                <p class="mt-2 text-xs leading-5 text-white/70">{{ $doc['description'] }}</p>
                                @if(!empty($doc['href']))
                                    <a href="{{ $doc['href'] }}" class="mt-5 flex items-center gap-2 border-t border-white/10 pt-4 text-xs font-bold text-white hover:text-[#F4AAAA]">
                                        <svg aria-hidden="true" class="text-[#F4AAAA]" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                                            <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                                            <path d="m9 12 2 2 4-4" />
                                        </svg>
                                        {{ $doc['status'] }}
                                    </a>
                                @else
                                    <div class="mt-5 flex items-center gap-2 border-t border-white/10 pt-4 text-xs font-bold text-white/90">
                                        <svg aria-hidden="true" class="text-[#F4AAAA]" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                                            <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                                            <path d="m9 12 2 2 4-4" />
                                        </svg>
                                        {{ $doc['status'] }}
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- Kontak Kami & Panduan Kolaborasi -->
        <section class="mx-auto max-w-[1360px] px-5 pt-16 sm:px-8 sm:pt-24" id="kontak">
            <div class="grid gap-8 lg:grid-cols-2">
                <!-- Hubungi Kemana -->
                <div class="rounded-[2rem] border border-[#12355B]/10 bg-white p-7 shadow-sm sm:p-10">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#D62828]">
                        Kontak Kami &amp; Kolaborasi
                    </p>
                    <h2 class="mt-3 font-display text-3xl font-extrabold tracking-[-.03em] text-[#12355B]">
                        Hubungi Kemana untuk Kolaborasi?
                    </h2>
                    <p class="mt-3 text-sm leading-7 text-[#62758A]">
                        Yayasan Bakti Merah Putih terbuka untuk kerja sama CSR perusahaan, kolaborasi komunitas, kampus, sponsorship logistik, maupun liputan media sosial-kemanusiaan.
                    </p>

                    <div class="mt-7 space-y-4">
                        <div class="flex items-start gap-4 rounded-2xl border border-[#D62828]/15 bg-[#FFF1F1] p-4">
                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#D62828] text-white">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-[#D62828]">WhatsApp Tim Kolaborasi &amp; Sekretariat</p>
                                <p class="mt-1 text-sm font-bold text-[#12355B]">0856-104-2026 &amp; 0857-1804-1993</p>
                                <p class="mt-0.5 text-xs text-[#62758A]">Koordinasi cepat rencana kegiatan, survei lokasi, dan jadwal kolaborasi (Senin–Sabtu, 09.00–20.00 WIB).</p>
                                <a
                                    href="https://wa.me/628561042026?text=Halo%20Tim%20Kolaborasi%20Yayasan%20Bakti%20Merah%20Putih%2C%20saya%20ingin%20mengajukan%20kolaborasi%20program."
                                    target="_blank"
                                    rel="noopener"
                                    class="mt-2.5 inline-flex items-center gap-1.5 text-xs font-extrabold text-[#D62828] hover:underline"
                                >
                                    Chat WhatsApp Kolaborasi →
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 rounded-2xl border border-[#12355B]/10 bg-[#FBFAF7] p-4">
                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#12355B] text-white">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-[#12355B]">Email Resmi Proposal &amp; Kemitraan</p>
                                <p class="mt-1 break-all text-sm font-bold text-[#12355B]">adminbaktimerahputih@gmail.com</p>
                                <p class="mt-0.5 text-xs text-[#62758A]">Gunakan subjek: <span class="font-semibold text-[#12355B]">[KOLABORASI] Nama Instansi — Rencana Program</span>.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 rounded-2xl border border-[#12355B]/10 bg-[#FBFAF7] p-4">
                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#12355B]/10 text-[#12355B]">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-[#12355B]">Sekretariat Yayasan</p>
                                <p class="mt-1 text-xs leading-6 text-[#62758A]">
                                    Gedung Al Barkat, Jl. RS. Fatmawati Raya No.28 AA 1, RT.1/RW.5, Cipete Selatan, Kec. Cilandak, Jakarta Selatan 12420.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a
                            href="{{ route('kontak') }}"
                            class="inline-flex items-center gap-2 rounded-full bg-[#D62828] px-6 py-3 text-xs font-extrabold text-white shadow-sm transition hover:bg-[#b91e26]"
                        >
                            Kirim Pesan / Proposal Online →
                        </a>
                        <a
                            href="https://www.instagram.com/baktimerahputih?stkn=d3JqeTlka2FzNnFv"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center gap-2 rounded-full border border-[#12355B]/15 px-5 py-3 text-xs font-bold text-[#12355B] transition hover:border-[#D62828] hover:text-[#D62828]"
                        >
                            DM Instagram @baktimerahputih
                        </a>
                    </div>
                </div>

                <!-- Persyaratan Kolaborasi -->
                <div class="rounded-[2rem] border border-[#12355B]/10 bg-white p-7 shadow-sm sm:p-10">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#D62828]">
                        Persyaratan Kolaborasi
                    </p>
                    <h3 class="mt-3 font-display text-2xl font-extrabold text-[#12355B] sm:text-3xl">
                        Ketentuan &amp; Dokumen Mitra
                    </h3>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="rounded-full bg-[#FFF1F1] px-3 py-1 text-[11px] font-bold text-[#D62828]">CSR Perusahaan</span>
                        <span class="rounded-full bg-[#12355B]/10 px-3 py-1 text-[11px] font-bold text-[#12355B]">Komunitas &amp; Kampus</span>
                        <span class="rounded-full bg-[#FFF1F1] px-3 py-1 text-[11px] font-bold text-[#D62828]">Sponsorship &amp; Logistik</span>
                        <span class="rounded-full bg-[#12355B]/10 px-3 py-1 text-[11px] font-bold text-[#12355B]">Relawan &amp; Media</span>
                    </div>

                    <ol class="mt-6 space-y-4">
                        <li class="flex items-start gap-3.5">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#D62828] text-xs font-extrabold text-white">1</span>
                            <div>
                                <p class="text-sm font-bold text-[#12355B]">Identitas &amp; Profil Resmi Mitra</p>
                                <p class="mt-0.5 text-xs leading-5 text-[#62758A]">Menyertakan profil perusahaan, organisasi, atau komunitas beserta kontak penanggung jawab (PIC) yang aktif.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#D62828] text-xs font-extrabold text-white">2</span>
                            <div>
                                <p class="text-sm font-bold text-[#12355B]">Proposal / Kerangka Acuan Kegiatan</p>
                                <p class="mt-0.5 text-xs leading-5 text-[#62758A]">Menjelaskan tujuan sosial, bentuk dukungan (dana, barang, layanan medis, atau relawan), target penerima manfaat, dan estimasi jadwal.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#D62828] text-xs font-extrabold text-white">3</span>
                            <div>
                                <p class="text-sm font-bold text-[#12355B]">Murni Sosial, Non-Pemerintah &amp; Non-Politik</p>
                                <p class="mt-0.5 text-xs leading-5 text-[#62758A]">Kegiatan harus bersifat kemanusiaan, bebas kampanye politik praktis, dan tidak mengandung komersialisasi sepihak.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#D62828] text-xs font-extrabold text-white">4</span>
                            <div>
                                <p class="text-sm font-bold text-[#12355B]">Dokumentasi &amp; Transparansi Penyaluran</p>
                                <p class="mt-0.5 text-xs leading-5 text-[#62758A]">Bersedia menerbitkan laporan penyaluran dan dokumentasi lapangan bersama (dilengkapi MoU untuk program CSR atau skala besar).</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#D62828] text-xs font-extrabold text-white">5</span>
                            <div>
                                <p class="text-sm font-bold text-[#12355B]">Batas Waktu Pengajuan</p>
                                <p class="mt-0.5 text-xs leading-5 text-[#62758A]">Proposal diajukan minimal 14 hari kerja sebelum hari pelaksanaan, kecuali untuk aksi tanggap darurat bencana alam.</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- Bergabung Bersama Kami CTA -->
        <section class="mx-auto max-w-[1360px] px-5 py-16 sm:px-8 sm:py-24" id="bergabung">
            <div class="grid overflow-hidden rounded-[2rem] bg-[#D62828] text-white lg:grid-cols-2">
                <div class="p-7 sm:p-10 lg:p-14">
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-white/[0.65]">Bergabung bersama kami</p>
                    <h2 class="mt-3 font-display text-3xl font-extrabold leading-tight sm:text-4xl">
                        Satu langkah kecil Anda hari ini membawa harapan besar.
                    </h2>
                    <p class="mt-4 max-w-lg text-sm leading-7 text-white/70">
                        Pilih bidang atau paket spesifik, tentukan metode pembayaran, lalu pantau penyalurannya secara transparan.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <button
                            type="button"
                            class="flex items-center gap-2 rounded-full bg-white px-7 py-4 text-sm font-extrabold text-[#D62828] transition hover:-translate-y-0.5"
                            onclick="openDesktopDonationModal()"
                        >
                            Mulai Donasi
                            <svg aria-hidden="true" fill="none" height="17" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="17">
                                <path d="M5 12h14m-5-5 5 5-5 5" />
                            </svg>
                        </button>
                        <a
                            class="flex items-center rounded-full border border-white/30 px-7 py-4 text-sm font-bold text-white transition hover:bg-white/10"
                            href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                        >
                            {{ auth()->check() ? 'Buka Dashboard Donatur' : 'Masuk / Daftar Donatur' }}
                        </a>
                    </div>
                </div>
                <div class="relative min-h-72">
                    <img
                        alt="Kegiatan sosial Bakti Merah Putih"
                        class="h-full w-full object-cover"
                        src="{{ asset('assets/kegiatan-takjil-1.jpg') }}"
                    />
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-white/10 bg-[#102A47] px-5 py-12 text-white sm:px-8">
            <div class="mx-auto max-w-[1360px]">
                <div class="grid gap-10 border-b border-white/10 pb-10 md:grid-cols-3 lg:grid-cols-4">
                    <div class="md:col-span-2">
                        <img
                            alt="Bakti Merah Putih"
                            class="h-auto w-[120px]"
                            src="{{ asset('assets/logo-bmp-white.png') }}"
                        />
                        <p class="mt-4 max-w-md text-sm leading-6 text-white/[0.65]">
                            Yayasan Bakti Merah Putih — gerakan sosial non-pemerintah dan independen yang menghubungkan donatur
                            dengan empat pilar bantuan terverifikasi di Indonesia.
                        </p>
                        <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-2 text-[10px] font-bold uppercase tracking-[.14em] text-white/60">
                            <svg aria-hidden="true" class="text-[#F4AAAA]" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                                <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            Non-Pemerintah · Terdokumentasi · Independen
                        </div>
                        <div class="mt-5 flex items-center gap-2.5">
                            <a aria-label="YouTube Bakti Merah Putih" href="https://youtube.com/@yayasanbaktimerahputih?si=2HPfET3fJpl2I-t2" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-xl bg-white/[0.08] text-white transition hover:bg-[#D62828]">
                                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.3 3.6-6.3 3.6Z"/></svg>
                            </a>
                            <a aria-label="Instagram Bakti Merah Putih" href="https://www.instagram.com/baktimerahputih?stkn=d3JqeTlka2FzNnFv" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-xl bg-white/[0.08] text-white transition hover:bg-[#D62828]">
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                            </a>
                            <a aria-label="Facebook Bakti Merah Putih" href="https://www.facebook.com/BaktiMerahPutih/" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-xl bg-white/[0.08] text-white transition hover:bg-[#D62828]">
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                            </a>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-display text-sm font-bold uppercase tracking-wider text-[#F4AAAA]">
                            Program Utama
                        </h3>
                        <ul class="mt-4 space-y-2 text-xs text-white/[0.65]">
                            <li><a class="hover:text-white" href="{{ route('program.bakti-pendidikan') }}">Pendidikan</a></li>
                            <li><a class="hover:text-white" href="{{ route('program.bakti-kesehatan') }}">Kesehatan Gratis</a></li>
                            <li><a class="hover:text-white" href="{{ route('program.bakti-bencana') }}">Sosial &amp; Kemanusiaan</a></li>
                            <li><a class="hover:text-white" href="{{ route('program.bakti-lingkungan') }}">Air Bersih &amp; Lingkungan</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-display text-sm font-bold uppercase tracking-wider text-[#F4AAAA]">
                            Portal &amp; Informasi
                        </h3>
                        <div class="mt-4 flex flex-col gap-2 text-xs text-white/[0.65]">
                            <a class="hover:text-white" href="{{ route('tentang-kami') }}">Struktur &amp; Profil Yayasan</a>
                            <a class="hover:text-white" href="{{ route('login') }}">Masuk / Daftar Donatur</a>
                            <a class="hover:text-white" href="{{ route('admin.login') }}">Portal Pengelola</a>
                            <a class="hover:text-white" href="{{ route('laporan') }}">Legalitas &amp; Transparansi</a>
                            <a class="hover:text-white" href="{{ route('artikel') }}">Artikel &amp; Berita</a>
                            <a class="hover:text-white" href="{{ route('galeri') }}">Galeri Foto &amp; Video</a>
                            <a class="hover:text-white" href="{{ route('relawan') }}">Program Relawan</a>
                            <a class="hover:text-white" href="{{ route('kontak') }}">Kontak &amp; Kolaborasi</a>
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex flex-col justify-between gap-4 text-[10px] text-white/[0.45] sm:flex-row">
                    <p>© 2026 Yayasan Bakti Merah Putih. Seluruh hak cipta dilindungi.</p>
                    <p>100% yayasan sosial non-pemerintah, tidak berafiliasi dengan program pemerintah.</p>
                </div>
            </div>
        </footer>

        <!-- Mobile Sticky Bottom CTA -->
        <div class="fixed bottom-0 left-0 right-0 z-40 border-t border-[#173047]/10 bg-[#FFFCF7]/[0.94] p-3 backdrop-blur sm:hidden">
            <div class="grid grid-cols-[.8fr_1.2fr] gap-2">
                <a
                    class="flex items-center justify-center rounded-2xl border border-[#12355B]/[0.12] bg-white px-3 py-3.5 text-xs font-bold text-[#12355B]"
                    href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                >
                    {{ auth()->check() ? 'Dashboard' : 'Masuk / Daftar' }}
                </a>
                <button
                    type="button"
                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#D62828] px-4 py-3.5 text-xs font-extrabold text-white shadow-lg"
                    onclick="openDesktopDonationModal()"
                >
                    <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
                    </svg>
                    Donasi Sekarang
                </button>
            </div>
        </div>
    </main>

    <!-- Native Modal Dialog for Home Gallery Photo & YouTube Video -->
    <dialog
        id="bmp-media-dialog"
        closedby="any"
        aria-labelledby="bmp-media-dialog-title"
        class="bmp-dialog m-auto w-[min(94vw,860px)] overflow-hidden rounded-3xl bg-[#0D1F35] p-0 text-white shadow-2xl"
    >
        <div class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-4 sm:px-6">
            <div class="min-w-0">
                <p id="bmp-media-dialog-category" class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#F4AAAA]">Galeri Kegiatan</p>
                <h1 id="bmp-media-dialog-title" class="mt-0.5 truncate font-display text-base font-extrabold text-white sm:text-lg">Dokumentasi</h1>
            </div>
            <form method="dialog">
                <button
                    type="submit"
                    autofocus
                    aria-label="Tutup pratinjau galeri"
                    class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/10 text-white transition hover:bg-[#D62828]"
                >
                    ✕
                </button>
            </form>
        </div>
        <div class="bg-black">
            <img id="bmp-media-dialog-img" src="" alt="" class="hidden max-h-[70vh] w-full object-contain" />
            <div id="bmp-media-dialog-video-wrap" class="hidden aspect-video w-full">
                <iframe
                    id="bmp-media-dialog-iframe"
                    class="h-full w-full"
                    src=""
                    title="Video Dokumentasi Yayasan Bakti Merah Putih"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 text-xs text-white/80 sm:px-6">
            <p id="bmp-media-dialog-desc" class="max-w-xl leading-5"></p>
            <a id="bmp-media-dialog-yt-link" href="#" target="_blank" rel="noopener" class="hidden shrink-0 rounded-full bg-[#D62828] px-4 py-2 text-[11px] font-bold text-white transition hover:bg-[#b91e26]">
                Tonton di YouTube ↗
            </a>
        </div>
    </dialog>

    <!-- Program Detail Slide-Over Drawer -->
    <div
        id="program-detail-modal"
        aria-labelledby="program-detail-title"
        aria-modal="true"
        class="hidden fixed inset-0 z-[70] flex items-end justify-center bg-[#142B3D]/[0.65] backdrop-blur-sm lg:items-stretch lg:justify-end"
        onclick="closeProgramDetailDrawer()"
        role="dialog"
    >
        <article
            class="max-h-[94dvh] w-full overflow-y-auto rounded-t-[2rem] bg-[#FFFCF7] shadow-2xl lg:max-h-none lg:max-w-2xl lg:rounded-none lg:rounded-l-[2rem]"
            onclick="event.stopPropagation()"
        >
            <div class="sticky top-0 z-20 flex items-center justify-between border-b border-[#173047]/10 bg-[#FFFCF7]/[0.95] px-5 py-4 backdrop-blur sm:px-7">
                <span class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#C83432]">
                    Detail Program
                </span>
                <button
                    type="button"
                    aria-label="Tutup detail program"
                    class="grid h-10 w-10 place-items-center rounded-full bg-[#F1EDE5] text-[#173047]"
                    onclick="closeProgramDetailDrawer()"
                >
                    <svg aria-hidden="true" fill="none" height="19" viewBox="0 0 24 24" width="19">
                        <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-linecap="round" stroke-width="2" />
                    </svg>
                </button>
            </div>

            <div class="p-5 pb-28 sm:p-7 sm:pb-28">
                <div class="flex items-center gap-2 text-xs font-bold text-[#C83432]" id="pd-category-label">
                    Program Sosial
                </div>
                <h2 class="mt-3 font-display text-2xl font-extrabold leading-tight text-[#173047] sm:text-3xl" id="program-detail-title">
                    Judul Program
                </h2>

                <div class="mt-6">
                    <div class="mb-3 flex items-end justify-between gap-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#7B8793]">
                                Dokumentasi kegiatan
                            </p>
                            <p class="mt-1 text-sm font-bold text-[#173047]">Foto lapangan, bukan stok</p>
                        </div>
                        <span class="text-[10px] font-semibold text-[#7B8793]" id="pd-doc-count">
                            1 foto
                        </span>
                    </div>
                    <div class="no-scrollbar flex snap-x gap-3 overflow-x-auto pb-2" id="pd-doc-list"></div>
                </div>

                <div class="mt-6 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-[#173047]/[0.08]">
                    <p class="text-sm leading-7 text-[#536577]" id="pd-description"></p>
                    <div class="mt-5 h-2 overflow-hidden rounded-full bg-[#EAE4DA]">
                        <div class="h-full rounded-full bg-[#C83432]" id="pd-progress-bar" style="width: 0%"></div>
                    </div>
                    <div class="mt-3 flex items-center justify-between text-xs">
                        <span class="font-extrabold text-[#173047]" id="pd-raised">Rp 0</span>
                        <span class="text-[#7B8793]" id="pd-target">dari Rp 0</span>
                    </div>
                </div>

                <section class="mt-7">
                    <div class="mb-3 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#7B8793]">
                                Transparansi dukungan
                            </p>
                            <h3 class="mt-1 font-display text-lg font-extrabold text-[#173047]">
                                Donatur Terbaru
                            </h3>
                        </div>
                        <span class="flex items-center gap-1 rounded-full bg-[#EAF5EE] px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide text-[#246B45]">
                            <svg aria-hidden="true" fill="none" height="12" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="12">
                                <path d="m5 12 4 4L19 6" />
                            </svg>
                            Verified
                        </span>
                    </div>
                    <div class="overflow-hidden rounded-2xl border border-[#173047]/10 bg-white" id="pd-donors-list"></div>
                </section>
            </div>

            <div class="fixed bottom-0 left-0 right-0 z-20 border-t border-[#173047]/10 bg-[#FFFCF7]/[0.95] p-4 backdrop-blur lg:left-auto lg:w-full lg:max-w-2xl">
                <button
                    type="button"
                    id="pd-donate-btn"
                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#C83432] px-5 py-4 text-sm font-extrabold text-white shadow-lg shadow-[#C83432]/20 transition hover:bg-[#A92326]"
                >
                    <svg aria-hidden="true" fill="none" height="17" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="17">
                        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
                    </svg>
                    Donasi untuk program ini
                </button>
            </div>
        </article>
    </div>

    @include('components.desktop-donation-modal')

    <script>
        (function () {
            const programsData = @json($publicPrograms);
            const homeGalleriesData = @json($publicGalleries);
            let mobileMenuOpen = false;
            let activeProgram = null;

            const header = document.getElementById('public-header');
            const logo = document.getElementById('public-header-logo');
            const nav = document.getElementById('public-header-nav');
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const mobileDrawer = document.getElementById('public-mobile-menu');
            const iconOpen = document.getElementById('mobile-menu-icon-open');
            const iconClose = document.getElementById('mobile-menu-icon-close');

            function updateHeaderState() {
                const scrolled = window.scrollY > 24 || mobileMenuOpen;
                if (header) {
                    header.className = scrolled
                        ? 'fixed inset-x-0 top-0 z-50 border-b border-[#12355B]/10 bg-[#FBFAF7]/[0.95] shadow-[0_8px_30px_rgba(18,53,91,.08)] backdrop-blur-lg transition-all duration-300'
                        : 'fixed inset-x-0 top-0 z-50 bg-transparent transition-all duration-300';
                }
                if (logo) {
                    logo.src = scrolled ? "{{ asset('assets/logo-bmp.png') }}" : "{{ asset('assets/logo-bmp-white.png') }}";
                }
                if (nav) {
                    nav.className = scrolled
                        ? 'flex items-center gap-6 text-xs font-bold text-[#12355B]'
                        : 'flex items-center gap-6 text-xs font-bold text-white/90';
                }
                if (toggleBtn) {
                    toggleBtn.className = scrolled ? 'p-2 text-[#12355B] lg:hidden' : 'p-2 text-white lg:hidden';
                }
            }

            window.togglePublicMobileMenu = function () {
                mobileMenuOpen = !mobileMenuOpen;
                if (mobileDrawer) mobileDrawer.classList.toggle('hidden', !mobileMenuOpen);
                if (iconOpen) iconOpen.classList.toggle('hidden', mobileMenuOpen);
                if (iconClose) iconClose.classList.toggle('hidden', !mobileMenuOpen);
                updateHeaderState();
            };

            window.closePublicMobileMenu = function () {
                mobileMenuOpen = false;
                if (mobileDrawer) mobileDrawer.classList.add('hidden');
                if (iconOpen) iconOpen.classList.remove('hidden');
                if (iconClose) iconClose.classList.add('hidden');
                updateHeaderState();
            };

            window.filterHomeGallery = function (type) {
                document.querySelectorAll('.home-gal-btn').forEach(function (btn) {
                    const active = btn.getAttribute('data-home-gallery-filter') === type;
                    btn.className = active
                        ? 'home-gal-btn rounded-full bg-[#D62828] px-5 py-2 text-xs font-bold text-white shadow-sm transition'
                        : 'home-gal-btn rounded-full border border-[#12355B]/15 bg-white px-5 py-2 text-xs font-bold text-[#12355B] transition hover:border-[#D62828] hover:text-[#D62828]';
                });
                document.querySelectorAll('.home-gallery-card').forEach(function (card) {
                    const match = type === 'all' || card.getAttribute('data-media-type') === type;
                    card.classList.toggle('hidden', !match);
                });
            };

            const mediaDialog = document.getElementById('bmp-media-dialog');
            const mediaImg = document.getElementById('bmp-media-dialog-img');
            const mediaVideoWrap = document.getElementById('bmp-media-dialog-video-wrap');
            const mediaIframe = document.getElementById('bmp-media-dialog-iframe');
            const mediaTitle = document.getElementById('bmp-media-dialog-title');
            const mediaCategory = document.getElementById('bmp-media-dialog-category');
            const mediaDesc = document.getElementById('bmp-media-dialog-desc');
            const mediaYtLink = document.getElementById('bmp-media-dialog-yt-link');

            if (mediaDialog) {
                mediaDialog.addEventListener('close', function () {
                    if (mediaIframe) mediaIframe.src = '';
                    mediaDialog.returnValue = '';
                });

                if (!('closedBy' in HTMLDialogElement.prototype)) {
                    mediaDialog.addEventListener('click', function (event) {
                        if (event.target !== mediaDialog) return;
                        const rect = mediaDialog.getBoundingClientRect();
                        const inside = rect.top <= event.clientY && event.clientY <= rect.top + rect.height
                            && rect.left <= event.clientX && event.clientX <= rect.left + rect.width;
                        if (!inside) mediaDialog.close();
                    });
                }
            }

            window.openHomeGalleryModal = function (idx) {
                const item = homeGalleriesData[idx];
                if (!item || !mediaDialog) return;

                if (mediaCategory) mediaCategory.textContent = item.category || 'Galeri Kegiatan';
                if (mediaTitle) mediaTitle.textContent = item.title || 'Dokumentasi';
                if (mediaDesc) mediaDesc.textContent = item.description || '';

                if (item.isVideo && item.youtubeEmbedUrl) {
                    if (mediaImg) mediaImg.classList.add('hidden');
                    if (mediaVideoWrap) mediaVideoWrap.classList.remove('hidden');
                    if (mediaIframe) mediaIframe.src = item.youtubeEmbedUrl + '&autoplay=1';
                    if (mediaYtLink && item.youtubeUrl) {
                        mediaYtLink.href = item.youtubeUrl;
                        mediaYtLink.classList.remove('hidden');
                    }
                } else {
                    if (mediaVideoWrap) mediaVideoWrap.classList.add('hidden');
                    if (mediaIframe) mediaIframe.src = '';
                    if (mediaYtLink) mediaYtLink.classList.add('hidden');
                    if (mediaImg) {
                        mediaImg.src = item.thumbnailUrl;
                        mediaImg.alt = item.title || '';
                        mediaImg.classList.remove('hidden');
                    }
                }

                mediaDialog.showModal();
            };

            function formatRupiah(value) {
                return new Intl.NumberFormat('id-ID', {
                    currency: 'IDR',
                    maximumFractionDigits: 0,
                    style: 'currency',
                }).format(value || 0).replace('Rp', 'Rp ');
            }

            function formatDate(iso) {
                try {
                    return new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }).format(new Date(iso));
                } catch (e) {
                    return '';
                }
            }

            function formatDonationTime(iso) {
                try {
                    return new Intl.DateTimeFormat('id-ID', {
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        month: 'short',
                        timeZone: 'Asia/Jakarta',
                    }).format(new Date(iso));
                } catch (e) {
                    return '';
                }
            }

            function escapeHtml(str) {
                return String(str).replace(/[&<>"']/g, function (c) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
                });
            }

            window.openProgramDetailDrawer = function (index) {
                const program = programsData[index];
                if (!program) return;
                activeProgram = program;

                document.getElementById('pd-category-label').textContent = program.categoryLabel;
                document.getElementById('program-detail-title').textContent = program.title;
                document.getElementById('pd-doc-count').textContent = program.documentation.length + ' foto';
                document.getElementById('pd-description').textContent = program.description;
                document.getElementById('pd-progress-bar').style.width = program.progress + '%';
                document.getElementById('pd-raised').textContent = formatRupiah(program.raisedAmount);
                document.getElementById('pd-target').textContent = 'dari ' + formatRupiah(program.targetAmount);

                const docList = document.getElementById('pd-doc-list');
                docList.innerHTML = program.documentation.map(function (item) {
                    return `
                        <figure class="w-[86%] shrink-0 snap-center sm:w-[72%]">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-[1.4rem] bg-[#EAE4DA]">
                                <img alt="${escapeHtml(item.imageAlt)}" class="h-full w-full object-cover" src="${escapeHtml(item.imageUrl)}" />
                            </div>
                            <figcaption class="mt-2 flex items-start justify-between gap-3 text-[10px] leading-4 text-[#647586]">
                                <span>${escapeHtml(item.caption)}</span>
                                <span class="shrink-0 font-semibold">${escapeHtml(formatDate(item.date))}</span>
                            </figcaption>
                        </figure>
                    `;
                }).join('');

                const donorsList = document.getElementById('pd-donors-list');
                if (program.donors && program.donors.length > 0) {
                    donorsList.innerHTML = program.donors.map(function (donor) {
                        return `
                            <div class="grid grid-cols-[1fr_auto] gap-3 border-b border-[#173047]/[0.08] px-4 py-3.5 last:border-0">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold text-[#173047]">${escapeHtml(donor.name)}</p>
                                    <p class="mt-1 text-[10px] text-[#7B8793]">${escapeHtml(formatDonationTime(donor.date))} WIB</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs font-extrabold text-[#C83432]">${escapeHtml(formatRupiah(donor.amount))}</p>
                                    <p class="mt-1 text-[9px] font-bold text-[#246B45]">Verified</p>
                                </div>
                            </div>
                        `;
                    }).join('');
                } else {
                    donorsList.innerHTML = `
                        <p class="px-4 py-6 text-center text-xs leading-5 text-[#7B8793]">
                            Belum ada donasi terverifikasi yang ditampilkan untuk program ini.
                        </p>
                    `;
                }

                document.getElementById('program-detail-modal').classList.remove('hidden');
            };

            window.closeProgramDetailDrawer = function () {
                document.getElementById('program-detail-modal').classList.add('hidden');
            };

            const pdDonateBtn = document.getElementById('pd-donate-btn');
            if (pdDonateBtn) {
                pdDonateBtn.addEventListener('click', function () {
                    const program = activeProgram;
                    closeProgramDetailDrawer();
                    if (program) {
                        openDesktopDonationModal(program.categoryLabel, program.title, program.id);
                    } else {
                        openDesktopDonationModal();
                    }
                });
            }

            updateHeaderState();
            window.addEventListener('scroll', updateHeaderState, { passive: true });
        })();
    </script>
</body>
</html>
