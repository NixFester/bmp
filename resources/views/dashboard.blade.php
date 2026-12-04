@extends('layouts.donor', ['activeNav' => 'dashboard'])

@section('title', 'Dashboard Donatur — Bakti Merah Putih')

@section('content')
@php
    $firstName = explode(' ', trim(auth()->user()->name ?? 'Donatur'))[0];
    $resolveCampaignImage = function ($campaign) {
        if (!empty($campaign->image)) {
            if (\Illuminate\Support\Str::startsWith($campaign->image, ['http://', 'https://', '/'])) {
                return $campaign->image;
            }
            if (\Illuminate\Support\Str::startsWith($campaign->image, 'images/')) {
                return asset($campaign->image);
            }
            return asset('storage/' . $campaign->image);
        }
        $cat = strtolower((string) ($campaign->category ?? ''));
        if (str_contains($cat, 'kesehatan')) return asset('assets/program-kesehatan.png');
        if (str_contains($cat, 'pendidikan')) return asset('assets/program-pendidikan.png');
        return asset('assets/program-sosial.jpeg');
    };
@endphp

<div class="space-y-6 pb-8">
    <!-- Hero Impact Card -->
    <section class="relative overflow-hidden rounded-2xl bg-[#12355B] p-6 text-white shadow-md sm:p-8">
        <img
            alt="Kegiatan Bakti Merah Putih"
            class="absolute inset-0 h-full w-full object-cover opacity-20"
            src="{{ asset('assets/program-sosial.jpeg') }}"
        />
        <div class="absolute inset-0 bg-gradient-to-r from-[#12355B] via-[#12355B]/90 to-transparent"></div>
        <div class="relative z-10 max-w-2xl">
            <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-[#F4AAAA]">
                <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                    <path d="m12 2 1.5 5.4L19 9l-5.5 1.6L12 16l-1.5-5.4L5 9l5.5-1.6L12 2ZM5 16l.8 2.2L8 19l-2.2.8L5 22l-.8-2.2L2 19l2.2-.8L5 16Z" />
                </svg>
                Jejak Kebaikan {{ $firstName }}
            </div>
            <p class="mt-4 text-xs text-white/70">Total Kontribusi Tersalurkan</p>
            <p class="mt-1 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">
                Rp {{ number_format($totalDonasi, 0, ',', '.') }}
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-white/20 pt-4 text-xs text-white/90">
                <div class="flex items-center gap-4">
                    <span><strong>{{ $supportedProgramsCount ?? $donasiCount }}</strong> Program Didukung</span>
                    <span>•</span>
                    <span><strong>100%</strong> Tersalurkan Amanah</span>
                </div>
                <a
                    href="{{ route('sertifikat.download') }}"
                    class="flex items-center gap-1 font-bold text-[#F4AAAA] hover:underline"
                >
                    Unduh Sertifikat Kebaikan
                    <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                        <path d="M5 12h14" />
                        <path d="m14 7 5 5-5 5" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Category Filter Pills -->
    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-lg font-extrabold text-[#12355B]">
                Pilih Kategori Program
            </h2>
            <span class="text-xs text-[#62758A]">5 Kategori Resmi</span>
        </div>
        <div class="no-scrollbar flex gap-2 overflow-x-auto pb-2" id="dashboard-category-pills">
            <button
                type="button"
                data-category="semua"
                onclick="filterDashboardPrograms('semua')"
                class="dash-pill-btn shrink-0 rounded-full bg-[#12355B] px-4 py-2 text-xs font-bold text-white transition"
            >
                Semua Program
            </button>
            <button
                type="button"
                data-category="kesehatan"
                onclick="filterDashboardPrograms('kesehatan')"
                class="dash-pill-btn flex shrink-0 items-center gap-1.5 rounded-full border border-[#12355B]/10 bg-white px-4 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
            >
                <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                    <path d="M9 4v16M4 9h10" />
                    <path d="M16 7c2.8 0 5 2.2 5 5s-2.2 5-5 5" />
                </svg>
                Kesehatan
            </button>
            <button
                type="button"
                data-category="pendidikan"
                onclick="filterDashboardPrograms('pendidikan')"
                class="dash-pill-btn flex shrink-0 items-center gap-1.5 rounded-full border border-[#12355B]/10 bg-white px-4 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
            >
                <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                    <path d="m2 9 10-5 10 5-10 5L2 9Z" />
                    <path d="M6 11v5c3 2 9 2 12 0v-5" />
                </svg>
                Pendidikan
            </button>
            <button
                type="button"
                data-category="sosial"
                onclick="filterDashboardPrograms('sosial')"
                class="dash-pill-btn flex shrink-0 items-center gap-1.5 rounded-full border border-[#12355B]/10 bg-white px-4 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
            >
                <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                    <circle cx="8" cy="8" r="3" />
                    <circle cx="17" cy="9" r="2.5" />
                    <path d="M2 20c0-4 2.5-6 6-6s6 2 6 6M14 15c4-1 7 1 7 5" />
                </svg>
                Sosial &amp; Kemanusiaan
            </button>
            <button
                type="button"
                data-category="lingkungan"
                onclick="filterDashboardPrograms('lingkungan')"
                class="dash-pill-btn flex shrink-0 items-center gap-1.5 rounded-full border border-[#12355B]/10 bg-white px-4 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
            >
                <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                    <path d="M12 2S5 10 5 15a7 7 0 0 0 14 0c0-5-7-13-7-13Z" />
                </svg>
                Lingkungan
            </button>
            <button
                type="button"
                data-category="ibadah"
                onclick="filterDashboardPrograms('ibadah')"
                class="dash-pill-btn flex shrink-0 items-center gap-1.5 rounded-full border border-[#12355B]/10 bg-white px-4 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
            >
                <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                    <path d="M5 21V10h14v11M3 21h18M8 10V7h8v3" />
                    <path d="M12 3c2 1 3 2 3 4H9c0-2 1-3 3-4ZM9 21v-5h6v5" />
                </svg>
                Fasilitas Ibadah
            </button>
        </div>
    </section>

    <!-- Campaign Grid -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-xl font-extrabold text-[#12355B]">
                Program Pilihan
            </h2>
            <span class="text-xs font-semibold text-[#D62828]" id="dashboardProgramCount">
                {{ count($programTerbaru) }} Program Tersedia
            </span>
        </div>
        <div class="grid gap-6 sm:grid-cols-2" id="dashboardProgramContainer">
            @forelse($programTerbaru as $campaign)
                @php
                    $raised = (int) ($campaign->donations_sum_amount ?? 0);
                    $target = max((int) ($campaign->nominal ?? 0), 1);
                    $percentage = min(100, (int) round(($raised / $target) * 100));
                    $catLower = strtolower((string) ($campaign->category ?? ''));
                    $catKey = match (true) {
                        str_contains($catLower, 'kesehatan') => 'kesehatan',
                        str_contains($catLower, 'pendidikan') => 'pendidikan',
                        str_contains($catLower, 'sosial') => 'sosial',
                        str_contains($catLower, 'lingkungan') => 'lingkungan',
                        str_contains($catLower, 'ibadah') => 'ibadah',
                        default => 'lainnya',
                    };
                @endphp
                <article
                    class="dash-campaign-card flex flex-col justify-between overflow-hidden rounded-2xl border border-[#12355B]/10 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    data-cat="{{ $catKey }}"
                >
                    <div>
                        <div class="relative aspect-[16/9] overflow-hidden bg-[#12355B]/10">
                            <img
                                alt="{{ $campaign->name }}"
                                class="h-full w-full object-cover"
                                src="{{ $resolveCampaignImage($campaign) }}"
                            />
                            <span class="absolute left-3 top-3 flex items-center gap-1 rounded-full bg-[#12355B] px-3 py-1 text-[10px] font-bold text-white shadow">
                                {{ $campaign->category ?? 'Program' }}
                            </span>
                            @if(!empty($campaign->label))
                                <span class="absolute right-3 top-3 rounded-full bg-[#D62828] px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wider text-white">
                                    {{ $campaign->label }}
                                </span>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="line-clamp-2 font-display text-base font-extrabold leading-snug text-[#12355B]">
                                {{ $campaign->name }}
                            </h3>
                            <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-[#62758A]">
                                {{ !empty($campaign->description) ? $campaign->description : 'Mari bersama wujudkan kebaikan melalui program donasi terkurasi Bakti Merah Putih.' }}
                            </p>
                            <div class="mt-4">
                                <div class="flex justify-between text-xs font-semibold">
                                    <span class="text-[#62758A]">Terkumpul</span>
                                    <span class="font-bold text-[#D62828]">{{ $percentage }}%</span>
                                </div>
                                <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-[#EEEAE4]">
                                    <div class="h-full rounded-full bg-[#D62828]" style="width: {{ $percentage }}%"></div>
                                </div>
                                <div class="mt-2 flex justify-between gap-3 text-xs">
                                    <span class="font-extrabold text-[#12355B]">Rp {{ number_format($raised, 0, ',', '.') }}</span>
                                    <span class="text-right text-[#62758A]">dari Rp {{ number_format($campaign->nominal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 pt-0">
                        <button
                            type="button"
                            onclick="openDesktopDonationModal(@js($campaign->category ?? 'Sosial & Kemanusiaan'), @js($campaign->name), {{ $campaign->id }})"
                            class="w-full rounded-xl bg-[#D62828] py-3 text-xs font-bold text-white transition hover:bg-[#b91e26]"
                        >
                            Donasi Sekarang
                        </button>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-[#12355B]/10 bg-white p-10 text-center text-sm text-[#62758A]">
                    Belum ada program aktif saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Field Report Banner -->
    <a
        href="{{ route('laporan') }}"
        class="group block w-full overflow-hidden rounded-2xl border border-[#12355B]/10 bg-white p-5 text-left shadow-sm transition hover:border-[#D62828]/40 hover:bg-[#FFF1F1]/30 hover:shadow-md sm:p-6"
    >
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <span class="rounded-md bg-[#D62828] px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-white">
                        Update Lapangan Terkini
                    </span>
                    <span class="text-[10px] font-bold text-[#62758A]">
                        {{ $latestReport?->report_date?->translatedFormat('F Y') ?? now()->translatedFormat('F Y') }}
                    </span>
                </div>
                <p class="font-display text-base font-extrabold text-[#12355B] group-hover:text-[#D62828]">
                    {{ $latestReport?->title ?? 'Laporan Penyaluran Terbaru Telah Terbit' }}
                </p>
                <p class="text-xs leading-relaxed text-[#62758A]">
                    {{ $latestReport?->summary ?? 'Lihat pencatatan transparansi penyaluran dana donatur & laporan kegiatan lengkap di seluruh Indonesia.' }}
                </p>
            </div>
            <span class="flex shrink-0 items-center gap-1.5 self-end text-xs font-bold text-[#D62828] sm:self-center">
                Buka Laporan
                <svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="16">
                    <path d="M5 12h14" />
                    <path d="m14 7 5 5-5 5" />
                </svg>
            </span>
        </div>
    </a>
</div>
@endsection

@push('scripts')
<script>
    window.filterDashboardPrograms = function (selected) {
        document.querySelectorAll('.dash-pill-btn').forEach(function (btn) {
            const cat = btn.getAttribute('data-category');
            if (cat === selected) {
                btn.className = cat === 'semua'
                    ? 'dash-pill-btn shrink-0 rounded-full bg-[#12355B] px-4 py-2 text-xs font-bold text-white transition'
                    : 'dash-pill-btn flex shrink-0 items-center gap-1.5 rounded-full bg-[#D62828] px-4 py-2 text-xs font-bold text-white transition';
            } else {
                btn.className = cat === 'semua'
                    ? 'dash-pill-btn shrink-0 rounded-full border border-[#12355B]/10 bg-white px-4 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]'
                    : 'dash-pill-btn flex shrink-0 items-center gap-1.5 rounded-full border border-[#12355B]/10 bg-white px-4 py-2 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]';
            }
        });

        let visibleCount = 0;
        document.querySelectorAll('.dash-campaign-card').forEach(function (card) {
            const cardCat = card.getAttribute('data-cat');
            const show = selected === 'semua' || cardCat === selected;
            card.style.display = show ? 'flex' : 'none';
            if (show) visibleCount++;
        });

        const counter = document.getElementById('dashboardProgramCount');
        if (counter) {
            counter.textContent = visibleCount + ' Program Tersedia';
        }
    };
</script>
@endpush
