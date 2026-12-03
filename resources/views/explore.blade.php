@extends('layouts.donor', ['activeNav' => 'explore'])

@section('title', 'Jelajah Program — Bakti Merah Putih')

@section('content')
@php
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
    <div>
        <h2 class="font-display text-2xl font-extrabold text-[#12355B]">Jelajah Program Donasi</h2>
        <p class="mt-1 text-xs text-[#62758A]">
            Cari berdasarkan kata kunci atau pilih dari 5 kategori utama Bakti Merah Putih.
        </p>
    </div>

    <label class="relative block">
        <svg aria-hidden="true" class="absolute left-4 top-1/2 -translate-y-1/2 text-[#8192A3]" fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="18">
            <circle cx="11" cy="11" r="7" />
            <path d="m16 16 5 5" />
        </svg>
        <input
            class="w-full rounded-2xl border border-[#12355B]/15 bg-white py-3.5 pl-11 pr-4 text-sm outline-none shadow-sm focus:border-[#D62828]"
            id="exploreSearchInput"
            oninput="window.setExploreSearch(this.value)"
            placeholder="Cari program (contoh: terapi, air bersih, guru, takjil, sajadah)..."
            type="text"
            value=""
        />
    </label>

    <!-- 5 Category Tile Grid -->
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-5" id="exploreCategoryTiles">
        <button
            type="button"
            data-category="kesehatan"
            onclick="window.toggleExploreCategory('kesehatan')"
            class="explore-tile-btn flex min-h-24 flex-col items-center justify-center rounded-2xl border border-[#12355B]/10 bg-white p-3 text-center text-[#12355B] transition hover:border-[#12355B]/30"
        >
            <svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="22">
                <path d="M9 4v16M4 9h10" />
                <path d="M16 7c2.8 0 5 2.2 5 5s-2.2 5-5 5" />
            </svg>
            <span class="mt-2 text-xs font-semibold leading-tight">Kesehatan</span>
        </button>
        <button
            type="button"
            data-category="pendidikan"
            onclick="window.toggleExploreCategory('pendidikan')"
            class="explore-tile-btn flex min-h-24 flex-col items-center justify-center rounded-2xl border border-[#12355B]/10 bg-white p-3 text-center text-[#12355B] transition hover:border-[#12355B]/30"
        >
            <svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="22">
                <path d="m2 9 10-5 10 5-10 5L2 9Z" />
                <path d="M6 11v5c3 2 9 2 12 0v-5" />
            </svg>
            <span class="mt-2 text-xs font-semibold leading-tight">Pendidikan</span>
        </button>
        <button
            type="button"
            data-category="sosial"
            onclick="window.toggleExploreCategory('sosial')"
            class="explore-tile-btn flex min-h-24 flex-col items-center justify-center rounded-2xl border border-[#12355B]/10 bg-white p-3 text-center text-[#12355B] transition hover:border-[#12355B]/30"
        >
            <svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="22">
                <circle cx="8" cy="8" r="3" />
                <circle cx="17" cy="9" r="2.5" />
                <path d="M2 20c0-4 2.5-6 6-6s6 2 6 6M14 15c4-1 7 1 7 5" />
            </svg>
            <span class="mt-2 text-xs font-semibold leading-tight">Sosial &amp; Kemanusiaan</span>
        </button>
        <button
            type="button"
            data-category="lingkungan"
            onclick="window.toggleExploreCategory('lingkungan')"
            class="explore-tile-btn flex min-h-24 flex-col items-center justify-center rounded-2xl border border-[#12355B]/10 bg-white p-3 text-center text-[#12355B] transition hover:border-[#12355B]/30"
        >
            <svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="22">
                <path d="M12 2S5 10 5 15a7 7 0 0 0 14 0c0-5-7-13-7-13Z" />
            </svg>
            <span class="mt-2 text-xs font-semibold leading-tight">Lingkungan</span>
        </button>
        <button
            type="button"
            data-category="ibadah"
            onclick="window.toggleExploreCategory('ibadah')"
            class="explore-tile-btn flex min-h-24 flex-col items-center justify-center rounded-2xl border border-[#12355B]/10 bg-white p-3 text-center text-[#12355B] transition hover:border-[#12355B]/30"
        >
            <svg aria-hidden="true" fill="none" height="22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="22">
                <path d="M5 21V10h14v11M3 21h18M8 10V7h8v3" />
                <path d="M12 3c2 1 3 2 3 4H9c0-2 1-3 3-4ZM9 21v-5h6v5" />
            </svg>
            <span class="mt-2 text-xs font-semibold leading-tight">Fasilitas Ibadah</span>
        </button>
    </div>

    <p class="text-xs font-bold text-[#62758A]" id="exploreProgramCount">
        Menampilkan {{ $campaigns->count() }} Program
    </p>

    <div class="grid gap-6 sm:grid-cols-2" id="exploreProgramGrid">
        @forelse($campaigns as $campaign)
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
                class="explore-item flex flex-col justify-between overflow-hidden rounded-2xl border border-[#12355B]/10 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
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
                        @if(!empty($campaign->activity_date))
                            <div class="mt-2 flex items-center gap-1.5 text-xs font-semibold text-[#62758A]">
                                <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewBox="0 0 24 24" width="14">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                </svg>
                                {{ \Carbon\Carbon::parse($campaign->activity_date)->translatedFormat('d F Y') }}
                            </div>
                        @endif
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
                <div class="flex flex-col gap-2 p-5 pt-0">
                    <button
                        type="button"
                        onclick="openDesktopDonationModal(@js($campaign->category ?? 'Sosial & Kemanusiaan'), @js($campaign->name), {{ $campaign->id }})"
                        class="w-full rounded-xl bg-[#D62828] py-3 text-xs font-bold text-white transition hover:bg-[#b91e26]"
                    >
                        Donasi Sekarang
                    </button>

                    @if($campaign->volunteer_target > 0)
                        @php
                            $volPercentage = min(100, (int) round(($campaign->volunteers_count / $campaign->volunteer_target) * 100));
                        @endphp
                        <div class="mt-2 border-t border-[#12355B]/10 pt-3">
                            <div class="mb-1.5 flex justify-between text-xs">
                                <span class="font-bold text-[#12355B]">{{ $campaign->volunteers_count }} Relawan</span>
                                <span class="text-[#62758A]">dari {{ $campaign->volunteer_target }}</span>
                            </div>
                            <div class="mb-3 h-1.5 w-full overflow-hidden rounded-full bg-[#EEEAE4]">
                                <div class="h-full rounded-full bg-[#12355B]" style="width: {{ $volPercentage }}%"></div>
                            </div>
                            @if(in_array($campaign->id, $registeredCampaignIds ?? []))
                                <button
                                    type="button"
                                    disabled
                                    class="flex w-full cursor-not-allowed items-center justify-center gap-1.5 rounded-xl bg-[#F1EEE8] py-2.5 text-xs font-bold text-[#62758A]"
                                >
                                    <svg aria-hidden="true" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="14">
                                        <path d="m5 12 4 4L19 6" />
                                    </svg>
                                    Terdaftar sebagai Relawan
                                </button>
                            @else
                                <a
                                    href="{{ route('relawan.daftar', ['campaign_id' => $campaign->id]) }}"
                                    class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-[#12355B]/20 bg-white py-2.5 text-xs font-bold text-[#12355B] transition hover:bg-[#F1EEE8]"
                                >
                                    Daftar Relawan
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-[#12355B]/10 bg-white p-10 text-center text-sm text-[#62758A]">
                Belum ada program saat ini.
            </div>
        @endforelse
    </div>

    @if($campaigns->hasPages())
        <div class="pt-2">
            {{ $campaigns->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    (function () {
        let selectedCat = 'semua';
        let query = '';

        function renderExplore() {
            document.querySelectorAll('.explore-tile-btn').forEach(function (btn) {
                const cat = btn.getAttribute('data-category');
                if (cat === selectedCat) {
                    btn.className = 'explore-tile-btn flex min-h-24 flex-col items-center justify-center rounded-2xl border border-[#D62828] bg-[#FFF1F1] p-3 text-center text-[#D62828] transition';
                } else {
                    btn.className = 'explore-tile-btn flex min-h-24 flex-col items-center justify-center rounded-2xl border border-[#12355B]/10 bg-white p-3 text-center text-[#12355B] transition hover:border-[#12355B]/30';
                }
            });

            let count = 0;
            document.querySelectorAll('.explore-item').forEach(function (card) {
                const cardCat = card.getAttribute('data-cat');
                const text = card.textContent.toLowerCase();
                const matchesCat = selectedCat === 'semua' || cardCat === selectedCat;
                const matchesQuery = query === '' || text.includes(query);
                if (matchesCat && matchesQuery) {
                    card.style.display = 'flex';
                    count++;
                } else {
                    card.style.display = 'none';
                }
            });

            const counter = document.getElementById('exploreProgramCount');
            if (counter) {
                counter.textContent = 'Menampilkan ' + count + ' Program';
            }
        }

        window.toggleExploreCategory = function (cat) {
            selectedCat = selectedCat === cat ? 'semua' : cat;
            renderExplore();
        };

        window.setExploreSearch = function (val) {
            query = (val || '').trim().toLowerCase();
            renderExplore();
        };

        renderExplore();
    })();
</script>
@endpush
