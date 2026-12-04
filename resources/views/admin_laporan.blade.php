@extends('layouts.admin')

@section('title', 'Laporan Tahunan ' . $year)
@section('eyebrow', 'Audit & Rekapitulasi')
@section('heading', 'Laporan Tahunan ' . $year)

@section('header-actions')
    <a
        href="{{ route('admin.reports.export', ['format' => 'pdf', 'period' => 'semua']) }}"
        class="rounded-xl bg-[#d62828] px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#b91e26]"
    >
        Unduh PDF Audit
    </a>
    <a
        href="{{ route('admin.reports.export', ['format' => 'excel', 'period' => 'semua']) }}"
        class="hidden rounded-xl border border-[#12355b]/15 bg-white px-3.5 py-2 text-xs font-bold text-[#12355b] transition hover:bg-[#f1eee8] sm:inline-flex"
    >
        Ekspor CSV
    </a>
@endsection

@section('content')
    @php
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $maxMonth = max(array_merge([1], $monthlyDonations));
        $currentYear = (int) date('Y');
        $startYear = 2024;
    @endphp

    <!-- Year Filter Bar -->
    <section class="flex flex-col justify-between gap-4 rounded-3xl border border-[#12355b]/10 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#d62828]">Periode Laporan</p>
            <h2 class="mt-1 font-display text-lg font-extrabold">Rekap Performa Tahun {{ $year }}</h2>
            <p class="mt-0.5 text-xs text-[#62758a]">Angka dihitung hanya dari transaksi donasi berstatus Settled.</p>
        </div>
        <form action="{{ route('admin.laporan') }}" method="GET" class="flex items-center gap-2">
            <select
                name="year"
                aria-label="Pilih tahun laporan"
                class="rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-4 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
            >
                @for($y = $currentYear; $y >= $startYear; $y--)
                    <option value="{{ $y }}" {{ (int) $year === $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="rounded-xl bg-[#12355b] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102a47]">
                Terapkan
            </button>
        </form>
    </section>

    <!-- 4 Accent-Bar KPI Stat Cards -->
    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#16a34a]"></span>
            <p class="text-xs font-bold text-[#62758a]">Dana Terkumpul ({{ $year }})</p>
            <p class="mt-2 font-display text-2xl font-extrabold">Rp {{ number_format($totalNominal, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#8192a3]">{{ number_format($totalDonations, 0, ',', '.') }} transaksi settled</p>
        </article>
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#d62828]"></span>
            <p class="text-xs font-bold text-[#62758a]">Dana Disalurkan ({{ $year }})</p>
            <p class="mt-2 font-display text-2xl font-extrabold">Rp {{ number_format($totalDistributed, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#8192a3]">Tercatat pada laporan penyaluran</p>
        </article>
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#12355b]"></span>
            <p class="text-xs font-bold text-[#62758a]">Program Diluncurkan</p>
            <p class="mt-2 font-display text-2xl font-extrabold">{{ number_format($totalCampaigns, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#8192a3]">Program dibuat pada {{ $year }}</p>
        </article>
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#d4a017]"></span>
            <p class="text-xs font-bold text-[#62758a]">Relawan Mendaftar</p>
            <p class="mt-2 font-display text-2xl font-extrabold">{{ number_format($totalVolunteers, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-[#8192a3]">Partisipasi relawan {{ $year }}</p>
        </article>
    </section>

    <!-- Monthly Chart & Top Programs -->
    <section class="mt-6 grid gap-6 xl:grid-cols-[1.35fr_.85fr]">
        <div class="rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-lg font-extrabold">Tren Donasi Bulanan {{ $year }}</h2>
                    <p class="mt-0.5 text-xs text-[#62758a]">Distribusi pemasukan settled dari Januari hingga Desember.</p>
                </div>
            </div>

            <div class="mt-6 grid h-60 grid-cols-12 items-end gap-2 border-b border-[#12355b]/10 pb-3">
                @foreach($monthlyDonations as $idx => $amount)
                    @php
                        $pct = $amount > 0 ? max(8, (int) round(($amount / $maxMonth) * 100)) : 4;
                    @endphp
                    <div class="group flex h-full flex-col items-center justify-end gap-2">
                        <div class="relative flex w-full flex-1 items-end justify-center">
                            <div
                                title="{{ $monthNames[$idx] }}: Rp {{ number_format($amount, 0, ',', '.') }}"
                                class="w-full max-w-[28px] rounded-t-lg transition-all {{ $amount > 0 ? 'bg-[#d62828] group-hover:bg-[#12355b]' : 'bg-[#eeeae4]' }}"
                                style="height: {{ $pct }}%"
                            ></div>
                        </div>
                        <span class="text-[10px] font-bold text-[#62758a]">{{ $monthNames[$idx] }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 grid gap-2 sm:grid-cols-3 lg:grid-cols-4">
                @foreach($monthlyDonations as $idx => $amount)
                    <div class="rounded-xl bg-[#f8f8f7] px-3 py-2 text-[11px]">
                        <span class="font-bold text-[#62758a]">{{ $monthNames[$idx] }}:</span>
                        <span class="font-extrabold text-[#12355b]">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-lg font-extrabold">Program Teratas {{ $year }}</h2>
                    <p class="mt-0.5 text-xs text-[#62758a]">Berdasarkan donasi settled tahun berjalan.</p>
                </div>
                <a href="{{ route('admin.kegiatan') }}" class="text-xs font-bold text-[#d62828] hover:underline">Lihat semua →</a>
            </div>
            <div class="mt-5 space-y-4">
                @forelse($topCampaigns as $camp)
                    @php
                        $raised = (int) ($camp->donations_sum_amount ?? 0);
                        $target = max((int) ($camp->nominal ?? 0), 1);
                        $pct = min(100, (int) round(($raised / $target) * 100));
                    @endphp
                    <div class="rounded-2xl border border-[#12355b]/[0.08] bg-[#f8f8f7] p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="truncate text-xs font-extrabold text-[#12355b]">{{ $camp->name }}</p>
                            <span class="shrink-0 text-[11px] font-extrabold text-[#d62828]">{{ $pct }}%</span>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-[#eeeae4]">
                            <div class="h-full rounded-full bg-[#d62828]" style="width: {{ $pct }}%"></div>
                        </div>
                        <p class="mt-2 text-[11px] font-bold text-[#62758a]">
                            Terkumpul Rp {{ number_format($raised, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <p class="rounded-2xl bg-[#f8f8f7] p-6 text-center text-xs text-[#62758a]">
                        Belum ada data program untuk ditampilkan.
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
