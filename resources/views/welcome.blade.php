@php
    $categoryMeta = function (?string $rawCategory): array {
        $lower = strtolower((string) $rawCategory);
        if (str_contains($lower, 'kesehatan')) {
            return [
                'key' => 'kesehatan',
                'label' => 'Kesehatan',
                'desc' => 'Layanan terapi laser dan akses kesehatan tanpa biaya.',
                'fallbackImg' => asset('assets/program-kesehatan.png'),
            ];
        }
        if (str_contains($lower, 'pendidikan')) {
            return [
                'key' => 'pendidikan',
                'label' => 'Pendidikan',
                'desc' => 'Mendampingi guru, murid, dan sekolah di wilayah yang membutuhkan.',
                'fallbackImg' => asset('assets/program-pendidikan.png'),
            ];
        }
        if (str_contains($lower, 'lingkungan')) {
            return [
                'key' => 'lingkungan',
                'label' => 'Lingkungan',
                'desc' => 'Membuka akses air bersih untuk wilayah rawan kekeringan.',
                'fallbackImg' => asset('images/program-lingkungan.webp'),
            ];
        }
        return [
            'key' => 'sosial',
            'label' => 'Sosial & Kemanusiaan',
            'desc' => 'Takjil, dapur umum, dan bantuan tanggap bencana.',
            'fallbackImg' => asset('assets/program-sosial.jpeg'),
        ];
    };

    $galleryDocs = ($galleries ?? collect())->map(function ($g) {
        $img = $g->image;
        $url = str_starts_with($img, '/') ? asset(ltrim($img, '/')) : asset($img);
        return [
            'id' => 'gal-' . $g->id,
            'caption' => $g->title . ($g->description ? ' — ' . \Illuminate\Support\Str::limit($g->description, 80) : ''),
            'date' => optional($g->created_at)->toIso8601String() ?? now()->toIso8601String(),
            'imageUrl' => $url,
            'imageAlt' => $g->title,
            'category' => strtolower((string) $g->category),
        ];
    });

    $publicPrograms = ($campaigns ?? collect())->map(function ($campaign) use ($categoryMeta, $galleryDocs) {
        $meta = $categoryMeta($campaign->category);
        $raised = (int) ($campaign->donations_sum_amount ?? $campaign->donations->where('status', 'Berhasil')->sum('amount'));
        $target = max((int) ($campaign->nominal ?? 0), 1);
        $progress = min(100, (int) round(($raised / $target) * 100));

        $imageUrl = $meta['fallbackImg'];
        if (!empty($campaign->image)) {
            $imageUrl = \Illuminate\Support\Str::startsWith($campaign->image, ['http://', 'https://', '/'])
                ? $campaign->image
                : (\Illuminate\Support\Str::startsWith($campaign->image, 'images/')
                    ? asset($campaign->image)
                    : asset('storage/' . $campaign->image));
        }

        $matchedDocs = $galleryDocs->filter(function ($doc) use ($meta) {
            return str_contains($doc['category'], $meta['key']);
        })->values();

        if ($matchedDocs->isEmpty()) {
            $matchedDocs = collect([[
                'id' => $campaign->id . '-cover',
                'caption' => 'Dokumentasi utama kegiatan program ' . $campaign->name . '.',
                'date' => optional($campaign->updated_at ?? $campaign->created_at)->toIso8601String() ?? now()->toIso8601String(),
                'imageUrl' => $imageUrl,
                'imageAlt' => $campaign->name,
            ]]);
        }

        $donors = $campaign->donations->take(5)->map(function ($donation) {
            return [
                'id' => (string) $donation->id,
                'name' => $donation->user->name ?? 'Hamba Allah',
                'amount' => (int) $donation->amount,
                'date' => optional($donation->created_at)->toIso8601String() ?? now()->toIso8601String(),
            ];
        })->values();

        return [
            'id' => (string) $campaign->id,
            'title' => $campaign->name,
            'badge' => $campaign->label ?: 'Program Utama',
            'category' => $meta['key'],
            'categoryLabel' => $campaign->category ?: $meta['label'],
            'shortDesc' => $meta['desc'],
            'description' => $campaign->description ?: $meta['desc'],
            'imageUrl' => $imageUrl,
            'raisedAmount' => $raised,
            'targetAmount' => $target,
            'progress' => $progress,
            'documentation' => $matchedDocs->all(),
            'donors' => $donors->all(),
        ];
    })->values();

    $donationCampaignMap = ($allCampaigns ?? $campaigns ?? collect())->map(function ($c) {
        return [
            'id' => $c->id,
            'name' => $c->name,
            'category' => $c->category ?? 'Sosial & Kemanusiaan',
        ];
    })->values();

    $legalDocuments = [
        [
            'title' => 'Akta & Pengesahan Kemenkumham',
            'description' => 'Legalitas pendirian Yayasan Bakti Merah Putih yang terdaftar resmi sesuai peraturan perundang-undangan.',
            'badge' => 'Dokumen Resmi',
            'status' => 'Ringkasan legal tersedia',
        ],
        [
            'title' => 'NPWP & NIB Yayasan',
            'description' => 'Identitas perpajakan dan perizinan berusaha lembaga sosial non-profit untuk akuntabilitas penuh.',
            'badge' => 'Dokumen Resmi',
            'status' => 'Ringkasan legal tersedia',
        ],
        [
            'title' => 'Laporan Transparansi & PUB',
            'description' => 'Rekap penyaluran dana dan dokumentasi berkala yang dapat ditinjau oleh seluruh donatur.',
            'badge' => 'Dokumen Resmi',
            'status' => 'Pratinjau tersedia',
            'href' => route('laporan'),
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bakti Merah Putih — Gerakan Sosial Terverifikasi</title>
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
                <div class="hidden items-center gap-7 lg:flex">
                    <nav id="public-header-nav" class="flex items-center gap-7 text-xs font-bold text-white/90">
                        <a class="transition hover:text-[#D62828]" href="#tentang">Tentang Kami</a>
                        <a class="transition hover:text-[#D62828]" href="#program">Program Donasi</a>
                        <a class="transition hover:text-[#D62828]" href="#transparansi">Dampak Transparan</a>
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
                    <a class="py-3 transition hover:text-[#D62828]" href="#tentang" onclick="closePublicMobileMenu()">Tentang Kami</a>
                    <a class="py-3 transition hover:text-[#D62828]" href="#program" onclick="closePublicMobileMenu()">Program Donasi</a>
                    <a class="py-3 transition hover:text-[#D62828]" href="#transparansi" onclick="closePublicMobileMenu()">Dampak &amp; Transparansi</a>
                    @auth
                        <a class="py-3 text-[#D62828]" href="{{ auth()->user()->is_admin ? route('admin') : route('dashboard') }}" onclick="closePublicMobileMenu()">
                            {{ auth()->user()->is_admin ? 'Control Center Admin' : 'Dashboard Donatur' }}
                        </a>
                    @else
                        <a class="py-3 text-[#D62828]" href="{{ route('login') }}" onclick="closePublicMobileMenu()">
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
                        Yayasan Bakti Merah Putih · Humanitarian Editorial
                    </div>
                    <h1 class="font-display text-[2.65rem] font-extrabold leading-[1.06] tracking-[-.04em] sm:text-6xl lg:text-7xl">
                        Kebaikan nyata
                        <br class="hidden sm:inline" /> yang
                        <span class="text-[#F4AAAA] underline decoration-[#D62828]/50 underline-offset-8">
                            langsung dirasakan
                        </span>.
                    </h1>
                    <p class="mt-7 max-w-[640px] text-base leading-8 text-white/[0.85] sm:text-xl">
                        Dari pendidikan, kesehatan gratis, aksi tanggap sosial, hingga air bersih.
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
                        <p class="mt-1 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/60 sm:text-[10px]">Swasta independen</p>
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
                    Bakti Merah Putih menjadi jembatan langsung antara donatur yang peduli dan
                    masyarakat yang membutuhkan fasilitas dasar kehidupan.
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
                        <p class="mt-2 text-xs leading-6 text-[#62758A]">Donatur terbaru, progres dana, dan legalitas tersedia sebelum Anda berdonasi.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Prinsip Independensi Banner -->
        <section class="relative z-10 mx-auto max-w-[1360px] px-4 pb-4 sm:px-8">
            <div class="flex items-start gap-3 rounded-[1.4rem] border border-[#E4B759]/40 bg-[#FFF5DE] p-4 shadow-lg shadow-[#6A4A12]/[0.05] sm:items-center sm:p-5">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#F0B64B] text-[#173047]">
                    <svg aria-hidden="true" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="20">
                        <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#8A5D0C]">Prinsip Independensi</p>
                    <p class="mt-1 text-xs font-bold leading-5 text-[#533B15] sm:text-sm">
                        100% Gerakan Sosial Murni Swasta — Independen, tidak berafiliasi dengan program pemerintah maupun koperasi mana pun.
                    </p>
                </div>
            </div>
        </section>

        <!-- Quote Section -->
        <section class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-10">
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

        <!-- Legalitas & Transparansi -->
        <section class="bg-[#173047] py-16 text-white sm:py-24" id="transparansi">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
                <div class="grid gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:items-end">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#F0B64B]">Akuntabilitas yayasan</p>
                        <h2 class="mt-3 font-display text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">
                            Legalitas &amp; Transparansi
                        </h2>
                        <p class="mt-4 max-w-md text-sm leading-7 text-white/60">
                            Kami menampilkan ringkasan dokumen kelembagaan tanpa mengarang nomor atau data sensitif. Pengelola dapat menambahkan pratinjau resmi melalui admin.
                        </p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach($legalDocuments as $doc)
                            <article class="group rounded-[1.6rem] border border-white/[0.12] bg-white/[0.07] p-5 transition hover:-translate-y-1 hover:bg-white/10">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-[#C83432]">
                                        <svg aria-hidden="true" fill="none" height="23" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="23">
                                            <path d="M7 3h7l4 4v14H7V3Z" />
                                            <path d="M14 3v5h5M10 13h5M10 17h5" />
                                        </svg>
                                    </div>
                                    <span class="rounded-full border border-white/15 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.16em] text-white/70">
                                        {{ $doc['badge'] }}
                                    </span>
                                </div>
                                <h3 class="mt-5 font-display text-lg font-extrabold text-white">{{ $doc['title'] }}</h3>
                                <p class="mt-2 text-xs leading-5 text-white/60">{{ $doc['description'] }}</p>
                                @if(!empty($doc['href']))
                                    <a href="{{ $doc['href'] }}" class="mt-5 flex items-center gap-2 border-t border-white/10 pt-4 text-xs font-bold text-white hover:text-[#F0B64B]">
                                        <svg aria-hidden="true" class="text-[#F0B64B]" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                                            <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                                            <path d="m9 12 2 2 4-4" />
                                        </svg>
                                        {{ $doc['status'] }}
                                    </a>
                                @else
                                    <div class="mt-5 flex items-center gap-2 border-t border-white/10 pt-4 text-xs font-bold text-white">
                                        <svg aria-hidden="true" class="text-[#F0B64B]" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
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
                        src="{{ asset('assets/program-sosial.jpeg') }}"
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
                            Gerakan sosial murni swasta dan independen yang menghubungkan donatur
                            dengan empat pilar bantuan terverifikasi di Indonesia.
                        </p>
                        <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-2 text-[10px] font-bold uppercase tracking-[.14em] text-white/60">
                            <svg aria-hidden="true" class="text-[#F4AAAA]" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                                <path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            Transparan · Terdokumentasi · Independen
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
                            <a class="hover:text-white" href="{{ route('login') }}">Masuk / Daftar Donatur</a>
                            <a class="hover:text-white" href="{{ route('admin.login') }}">Portal Pengelola</a>
                            <a class="hover:text-white" href="{{ route('laporan') }}">Legalitas &amp; Transparansi</a>
                            <a class="hover:text-white" href="{{ route('artikel') }}">Artikel &amp; Berita</a>
                            <a class="hover:text-white" href="{{ route('galeri') }}">Galeri Lapangan</a>
                            <a class="hover:text-white" href="{{ route('relawan') }}">Program Relawan</a>
                            <a class="hover:text-white" href="{{ route('kontak') }}">Hubungi Kami</a>
                        </div>
                    </div>
                </div>
                <div class="mt-8 flex flex-col justify-between gap-4 text-[10px] text-white/[0.45] sm:flex-row">
                    <p>© 2026 Yayasan Bakti Merah Putih. Seluruh hak cipta dilindungi.</p>
                    <p>100% gerakan sosial murni swasta, tidak berafiliasi dengan program pemerintah.</p>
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
                        ? 'flex items-center gap-7 text-xs font-bold text-[#12355B]'
                        : 'flex items-center gap-7 text-xs font-bold text-white/90';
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
