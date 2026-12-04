@extends('layouts.admin')

@php
    $formatCompactRupiah = function (int|float $value): string {
        if ($value >= 1000000000) {
            $num = rtrim(rtrim(number_format($value / 1000000000, 1, ',', '.'), '0'), ',');
            return 'Rp ' . $num . ' M';
        }
        if ($value >= 1000000) {
            $num = rtrim(rtrim(number_format($value / 1000000, 1, ',', '.'), '0'), ',');
            return 'Rp ' . $num . ' jt';
        }
        if ($value >= 1000) {
            $num = rtrim(rtrim(number_format($value / 1000, 1, ',', '.'), '0'), ',');
            return 'Rp ' . $num . ' rb';
        }
        return 'Rp ' . number_format($value, 0, ',', '.');
    };
@endphp

@section('title', 'Control Center Admin')
@section('eyebrow', 'Ringkasan Hari Ini')
@section('heading', 'Pusat Kendali Operasional')

@section('header-actions')
    <button
        type="button"
        onclick="openAdminModal('modal-add-donasi')"
        class="rounded-xl bg-[#d62828] px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#b91e26]"
    >
        + Catat Donasi
    </button>
@endsection

@section('content')
    <!-- Page Intro -->
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h2 class="font-display text-2xl font-extrabold tracking-[-.03em] sm:text-3xl">
                Selamat datang di pusat kendali
            </h2>
            <p class="mt-1.5 text-sm text-[#62758a]">
                Pantau amanah, validasi transaksi, dan kelola laporan dari satu tempat.
            </p>
        </div>
        <p class="text-xs text-[#8192a3]">
            Masuk sebagai <strong class="text-[#12355b]">{{ auth()->user()->email ?? 'admin' }}</strong>
        </p>
    </div>

    <!-- 4 Accent-Bar KPI Stat Cards -->
    <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#16a34a]"></span>
            <p class="text-xs font-bold text-[#62758a]">Dana Settled</p>
            <p class="mt-3 font-display text-3xl font-extrabold">{{ $formatCompactRupiah($settledTotal) }}</p>
            <p class="mt-2 text-[11px] text-[#8192a3]">{{ $settledCount }} transaksi masuk &amp; terverifikasi</p>
        </article>
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#d4a017]"></span>
            <p class="text-xs font-bold text-[#62758a]">Dana Unsettled</p>
            <p class="mt-3 font-display text-3xl font-extrabold">{{ $formatCompactRupiah($unsettledTotal) }}</p>
            <p class="mt-2 text-[11px] text-[#8192a3]">{{ $unsettledCount }} transaksi menunggu gateway</p>
        </article>
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#12355b]"></span>
            <p class="text-xs font-bold text-[#62758a]">Program Aktif</p>
            <p class="mt-3 font-display text-3xl font-extrabold">{{ $totalPrograms }}</p>
            <p class="mt-2 text-[11px] text-[#8192a3]">{{ $kegiatanAktif }} telah dipublikasikan</p>
        </article>
        <article class="relative overflow-hidden rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
            <span class="absolute inset-y-0 left-0 w-1 bg-[#d62828]"></span>
            <p class="text-xs font-bold text-[#62758a]">Donatur Terdaftar</p>
            <p class="mt-3 font-display text-3xl font-extrabold">{{ number_format($totalDonatur, 0, ',', '.') }}</p>
            <p class="mt-2 text-[11px] text-[#8192a3]">Data pribadi terlindungi</p>
        </article>
    </section>

    <!-- Performa Program + Aksi Cepat / Status Sistem -->
    <section class="mt-6 grid gap-6 xl:grid-cols-[1.4fr_.8fr]">
        <div class="rounded-3xl border border-[#12355b]/10 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-xl font-extrabold">Performa Program</h2>
                    <p class="mt-1 text-xs text-[#62758a]">
                        Perbandingan dana terkumpul dengan target.
                    </p>
                </div>
                <a class="text-xs font-bold text-[#d62828] hover:underline" href="{{ route('admin.kegiatan') }}">
                    Kelola program →
                </a>
            </div>
            <div class="mt-6 space-y-5">
                @forelse($allPrograms as $program)
                    @php
                        $raised = (int) ($program->donations_sum_amount ?? 0);
                        $target = max((int) ($program->nominal ?? 0), 1);
                        $percent = min(100, (int) round(($raised / $target) * 100));
                    @endphp
                    <div>
                        <div class="flex items-end justify-between gap-4">
                            <div>
                                <p class="line-clamp-1 text-sm font-extrabold">{{ $program->name }}</p>
                                <p class="mt-1 text-[11px] capitalize text-[#62758a]">
                                    {{ $program->category ?? 'Umum' }} · {{ $program->location }}
                                </p>
                            </div>
                            <p class="shrink-0 text-xs font-extrabold text-[#d62828]">
                                {{ $percent }}%
                            </p>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-[#eeeae4]">
                            <div class="h-full rounded-full bg-[#d62828]" style="width: {{ $percent }}%"></div>
                        </div>
                        <div class="mt-2 flex justify-between text-[11px] text-[#8192a3]">
                            <span>{{ $formatCompactRupiah($raised) }}</span>
                            <span>Target {{ $formatCompactRupiah($target) }}</span>
                        </div>
                    </div>
                @empty
                    <p class="rounded-2xl bg-[#f5f6f8] p-6 text-center text-sm text-[#62758a]">
                        Belum ada program. Tambahkan program pertama melalui tombol Program Baru.
                    </p>
                @endforelse
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-3xl bg-[#12355b] p-6 text-white shadow-md">
                <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#f4aaaa]">
                    Aksi cepat
                </p>
                <h2 class="mt-2 font-display text-xl font-extrabold">
                    Kelola operasional
                </h2>
                <div class="mt-5 grid gap-2">
                    <button
                        type="button"
                        onclick="openAdminModal('modal-add-kegiatan')"
                        class="flex items-center justify-between rounded-xl bg-white/[0.08] px-4 py-3 text-left text-xs font-bold transition hover:bg-white/15"
                    >
                        Program Baru <span aria-hidden="true">→</span>
                    </button>
                    <button
                        type="button"
                        onclick="openAdminModal('modal-add-donasi')"
                        class="flex items-center justify-between rounded-xl bg-white/[0.08] px-4 py-3 text-left text-xs font-bold transition hover:bg-white/15"
                    >
                        Catat Donasi <span aria-hidden="true">→</span>
                    </button>
                    <button
                        type="button"
                        onclick="openAdminModal('modal-add-donatur')"
                        class="flex items-center justify-between rounded-xl bg-white/[0.08] px-4 py-3 text-left text-xs font-bold transition hover:bg-white/15"
                    >
                        Tambah Donatur <span aria-hidden="true">→</span>
                    </button>
                    <button
                        type="button"
                        onclick="openAdminModal('modal-add-penyaluran')"
                        class="flex items-center justify-between rounded-xl bg-white/[0.08] px-4 py-3 text-left text-xs font-bold transition hover:bg-white/15"
                    >
                        Terbitkan Laporan <span aria-hidden="true">→</span>
                    </button>
                    <a
                        class="flex items-center justify-between rounded-xl bg-white/[0.08] px-4 py-3 text-xs font-bold transition hover:bg-white/15"
                        href="{{ route('admin.legalitas') }}"
                    >
                        Kelola Legalitas &amp; PUB <span aria-hidden="true">→</span>
                    </a>
                    <a
                        class="flex items-center justify-between rounded-xl bg-white/[0.08] px-4 py-3 text-xs font-bold transition hover:bg-white/15"
                        href="{{ route('admin.dokumentasi') }}"
                    >
                        Dokumentasi Lapangan <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-sm">
                <h2 class="font-display text-lg font-extrabold">Status Sistem</h2>
                <div class="mt-4 space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-[#62758a]">Database Laravel</span>
                        <span class="flex items-center gap-2 font-bold text-[#16a34a]">
                            <span class="h-2 w-2 rounded-full bg-[#16a34a]"></span> Terhubung
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#62758a]">Penyimpanan Media</span>
                        <span class="flex items-center gap-2 font-bold text-[#16a34a]">
                            <span class="h-2 w-2 rounded-full bg-[#16a34a]"></span> Aktif
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#62758a]">Panel Admin</span>
                        <span class="flex items-center gap-2 font-bold text-[#16a34a]">
                            <span class="h-2 w-2 rounded-full bg-[#16a34a]"></span> Terlindungi
                        </span>
                    </div>
                </div>
            </div>
        </aside>
    </section>

    <!-- AdminFinancePanel Section -->
    <div class="mt-6 space-y-6">
        <section class="grid gap-6 xl:grid-cols-[1.25fr_.75fr]">
            <!-- Generator Laporan Otomatis -->
            <div class="overflow-hidden rounded-3xl border border-[#12355b]/10 bg-white shadow-sm">
                <div class="border-b border-[#12355b]/10 bg-[#12355b] p-5 text-white sm:p-6">
                    <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#f4aaaa]">
                                Generator Laporan Otomatis
                            </p>
                            <h2 class="mt-2 font-display text-xl font-extrabold">
                                Rekap transaksi siap audit
                            </h2>
                            <p class="mt-1 text-xs text-white/60">
                                Buat laporan dari data transaksi terbaru dalam satu langkah.
                            </p>
                        </div>
                        <div class="grid grid-cols-2 rounded-xl bg-white/10 p-1 text-xs font-bold">
                            <button
                                type="button"
                                data-format="pdf"
                                onclick="afpSetFormat('pdf')"
                                class="afp-format-btn rounded-lg bg-white px-4 py-2.5 uppercase text-[#12355b] transition"
                            >
                                PDF
                            </button>
                            <button
                                type="button"
                                data-format="excel"
                                onclick="afpSetFormat('excel')"
                                class="afp-format-btn rounded-lg px-4 py-2.5 uppercase text-white/[0.65] transition hover:text-white"
                            >
                                CSV / Excel
                            </button>
                        </div>
                    </div>
                    <div class="mt-5 grid gap-2 sm:grid-cols-2">
                        <button
                            type="button"
                            onclick="afpGenerateReport('mingguan')"
                            class="rounded-xl bg-[#d62828] px-4 py-3.5 text-xs font-extrabold text-white transition hover:bg-[#b91e26]"
                        >
                            Generate Laporan Mingguan
                        </button>
                        <button
                            type="button"
                            onclick="afpGenerateReport('bulanan')"
                            class="rounded-xl bg-white px-4 py-3.5 text-xs font-extrabold text-[#12355b] transition hover:bg-[#f1eee8]"
                        >
                            Generate Laporan Bulanan
                        </button>
                    </div>
                </div>
                <div class="grid gap-4 p-5 sm:grid-cols-[1fr_auto] sm:items-center sm:p-6">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#8192a3]">
                            Status laporan terakhir
                        </p>
                        <p class="mt-2 text-sm font-extrabold" id="afp-report-title">Siap dibuat</p>
                        <p class="mt-1 text-xs text-[#62758a]" id="afp-report-subtitle">
                            {{ $reportCount }} laporan penyaluran tersimpan di sistem.
                        </p>
                    </div>
                    <span
                        id="afp-report-badge"
                        class="w-fit rounded-full bg-[#16a34a]/10 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wide text-[#16813d]"
                    >
                        Sistem aktif
                    </span>
                </div>
            </div>

            <!-- Kalkulator Alokasi Dana -->
            <div class="rounded-3xl border border-[#12355b]/10 bg-white p-5 shadow-sm sm:p-6">
                <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">
                    Kepatuhan Filantropi
                </p>
                <h2 class="mt-2 font-display text-xl font-extrabold">
                    Kalkulator Alokasi Dana
                </h2>
                <p class="mt-1 text-xs leading-5 text-[#62758a]">
                    Basis perhitungan: total dana Settled sebesar
                    <strong class="text-[#12355b]">Rp {{ number_format($settledTotal, 0, ',', '.') }}</strong>.
                </p>

                <div class="mt-5">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <label for="program-allocation">Penyaluran Program</label>
                        <span class="text-[#d62828]" id="afp-alloc-pct">85%</span>
                    </div>
                    <input
                        class="mt-3 w-full accent-[#d62828]"
                        id="program-allocation"
                        max="95"
                        min="50"
                        oninput="afpUpdateAllocation(this.value)"
                        type="range"
                        value="85"
                    />
                    <div class="mt-4 flex h-3 overflow-hidden rounded-full bg-[#eeeae4]">
                        <div class="h-full bg-[#d62828]" id="afp-bar-program" style="width: 85%"></div>
                        <div class="h-full bg-[#d4a017]" id="afp-bar-operating" style="width: 15%"></div>
                    </div>
                </div>

                <div class="mt-5 space-y-3">
                    <div class="rounded-2xl bg-[#d62828]/[0.06] p-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold">Program Masyarakat</span>
                            <span class="font-extrabold text-[#d62828]" id="afp-program-pct">85%</span>
                        </div>
                        <p class="mt-2 font-display text-xl font-extrabold" id="afp-program-amount">
                            Rp {{ number_format((int) round($settledTotal * 0.85), 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="rounded-2xl bg-[#d4a017]/[0.08] p-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold">Operasional Yayasan</span>
                            <span class="font-extrabold text-[#9a7410]" id="afp-operating-pct">15%</span>
                        </div>
                        <p class="mt-2 font-display text-xl font-extrabold" id="afp-operating-amount">
                            Rp {{ number_format($settledTotal - (int) round($settledTotal * 0.85), 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Riwayat Transaksi Table -->
        <section class="overflow-hidden rounded-3xl border border-[#12355b]/10 bg-white shadow-sm">
            <div class="border-b border-[#12355b]/10 p-5 sm:p-6">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">
                            Pemasukan Donasi
                        </p>
                        <h2 class="mt-2 font-display text-xl font-extrabold">
                            Riwayat Transaksi Terbaru
                        </h2>
                        <p class="mt-1 text-xs text-[#62758a]" id="afp-tx-count">
                            {{ count($financeTransactions) }} dari {{ count($financeTransactions) }} transaksi ditampilkan.
                        </p>
                    </div>
                    <div class="grid gap-2 sm:grid-cols-3">
                        <select
                            aria-label="Filter status settlement"
                            id="afp-filter-status"
                            onchange="afpRenderTable()"
                            class="rounded-xl border border-[#12355b]/[0.12] bg-[#f8f8f7] px-3 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
                        >
                            <option value="all">Semua Status</option>
                            <option value="settled">Settled</option>
                            <option value="unsettled">Unsettled</option>
                        </select>
                        <select
                            aria-label="Filter kategori program"
                            id="afp-filter-category"
                            onchange="afpRenderTable()"
                            class="rounded-xl border border-[#12355b]/[0.12] bg-[#f8f8f7] px-3 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
                        >
                            <option value="all">Semua Kategori</option>
                            <option value="kesehatan">Kesehatan</option>
                            <option value="pendidikan">Pendidikan</option>
                            <option value="sosial">Sosial &amp; Kemanusiaan</option>
                            <option value="lingkungan">Lingkungan</option>
                            <option value="ibadah">Fasilitas Ibadah</option>
                        </select>
                        <select
                            aria-label="Filter jenis donasi"
                            id="afp-filter-type"
                            onchange="afpRenderTable()"
                            class="rounded-xl border border-[#12355b]/[0.12] bg-[#f8f8f7] px-3 py-2.5 text-xs font-bold outline-none focus:border-[#d62828]"
                        >
                            <option value="all">Semua Jenis</option>
                            <option value="umum">Donasi Umum</option>
                            <option value="paket">Paket Donasi</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[960px] text-left text-xs">
                    <thead class="border-b border-[#12355b]/10 bg-[#f8f8f7] text-[10px] uppercase tracking-wider text-[#8192a3]">
                        <tr>
                            <th class="px-5 py-3 font-bold">Transaksi</th>
                            <th class="px-5 py-3 font-bold">Donatur</th>
                            <th class="px-5 py-3 font-bold">Program</th>
                            <th class="px-5 py-3 font-bold">Jenis</th>
                            <th class="px-5 py-3 font-bold">Metode</th>
                            <th class="px-5 py-3 font-bold">Nominal</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#12355b]/[0.08]" id="afp-tx-body"></tbody>
                </table>
                <div class="hidden px-5 py-12 text-center" id="afp-tx-empty">
                    <p class="text-sm font-bold">Tidak ada transaksi yang cocok.</p>
                    <p class="mt-1 text-xs text-[#8192a3]">
                        Ubah filter untuk melihat transaksi lainnya.
                    </p>
                </div>
            </div>
        </section>

        <!-- Bottom Settled / Unsettled Totals -->
        <div class="grid gap-3 sm:grid-cols-2">
            <div class="rounded-2xl border border-[#16a34a]/15 bg-[#16a34a]/[0.06] p-4">
                <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#16813d]">
                    Dana Settled
                </p>
                <p class="mt-2 font-display text-xl font-extrabold">
                    Rp {{ number_format($settledTotal, 0, ',', '.') }}
                </p>
            </div>
            <div class="rounded-2xl border border-[#d4a017]/20 bg-[#d4a017]/[0.08] p-4">
                <p class="text-[10px] font-bold uppercase tracking-[.16em] text-[#8a6910]">
                    Dana Unsettled
                </p>
                <p class="mt-2 font-display text-xl font-extrabold">
                    Rp {{ number_format($unsettledTotal, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <!-- Modal Tambah Kegiatan -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-add-kegiatan" onclick="closeAdminModal('modal-add-kegiatan')">
        <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Program Sosial</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Tambah Kegiatan Baru</h3>
                </div>
                <button
                    type="button"
                    onclick="closeAdminModal('modal-add-kegiatan')"
                    class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]"
                >
                    ✕
                </button>
            </div>
            <form action="{{ route('admin.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nama Kegiatan</label>
                        <input type="text" name="name" required placeholder="Contoh: Beasiswa Anak Pedalaman" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Kategori Kegiatan</label>
                            <select name="category" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="Pendidikan">Pendidikan</option>
                                <option value="Kesehatan">Kesehatan</option>
                                <option value="Sosial & Kemanusiaan">Sosial &amp; Kemanusiaan</option>
                                <option value="Lingkungan">Lingkungan</option>
                                <option value="Fasilitas Ibadah">Fasilitas Ibadah</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Lokasi</label>
                            <input type="text" name="location" required placeholder="Contoh: Papua Barat" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Target Nominal (Rp)</label>
                            <input type="number" name="nominal" required placeholder="100000000" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">RFM Score</label>
                            <select name="rfm_score" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="A+">A+</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status</label>
                            <select name="status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="Aktif">Aktif</option>
                                <option value="Berjalan">Berjalan</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Deskripsi Singkat</label>
                        <textarea name="description" rows="3" placeholder="Jelaskan tujuan dan sasaran penerima manfaat..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-add-kegiatan')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">
                        Simpan Kegiatan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Catat Donasi Manual -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-add-donasi" onclick="closeAdminModal('modal-add-donasi')">
        <div class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Transaksi Masuk</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Catat Donasi Manual</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-add-donasi')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form action="{{ route('admin.transaksi.store') }}" method="POST">
                @csrf
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Program Tujuan</label>
                        <select name="campaign_id" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                            @foreach($allPrograms as $prog)
                                <option value="{{ $prog->id }}">{{ $prog->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nama Donatur</label>
                            <input type="text" name="donor_name" required placeholder="Nama donatur" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Akun Donatur (Opsional)</label>
                            <select name="user_id" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="">Donasi Offline / Non-akun</option>
                                @foreach($donorsList as $donorItem)
                                    <option value="{{ $donorItem->id }}">{{ $donorItem->name }} ({{ $donorItem->email }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nominal (Rp)</label>
                            <input type="number" name="amount" min="1000" required placeholder="100000" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Metode Pembayaran</label>
                            <select name="payment_method" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="QRIS">QRIS / E-Wallet</option>
                                <option value="VA_BCA">VA BCA</option>
                                <option value="TRANSFER_BANK">Transfer Bank</option>
                                <option value="GOPAY">GoPay / OVO</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Jenis Donasi</label>
                            <select name="donation_type" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="umum">Donasi Umum</option>
                                <option value="paket">Paket Donasi</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status Settlement</label>
                            <select name="settlement_status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                <option value="settled">Settled</option>
                                <option value="unsettled">Unsettled</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-add-donasi')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Donatur -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-add-donatur" onclick="closeAdminModal('modal-add-donatur')">
        <div class="max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Manajemen Donatur</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Tambah Donatur Baru</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-add-donatur')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form action="{{ route('admin.donatur.store') }}" method="POST">
                @csrf
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Nama donatur" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Email</label>
                            <input type="email" name="email" required placeholder="donatur@email.com" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Telepon</label>
                            <input type="text" name="phone" placeholder="+62 812..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Status Verifikasi</label>
                        <select name="verification_status" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                            <option value="verified">Terverifikasi</option>
                            <option value="pending">Menunggu Verifikasi</option>
                            <option value="suspended">Ditangguhkan</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Catatan Internal</label>
                        <textarea name="notes" rows="2" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-add-donatur')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Simpan Donatur</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Terbitkan Laporan Penyaluran -->
    <div data-admin-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#102a47]/60 p-4 backdrop-blur-sm" id="modal-add-penyaluran" onclick="closeAdminModal('modal-add-penyaluran')">
        <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-[#FBFAF7] shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#12355b]/10 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Transparansi Penyaluran</p>
                    <h3 class="mt-1 font-display text-xl font-extrabold text-[#12355b]">Terbitkan Laporan Penyaluran</h3>
                </div>
                <button type="button" onclick="closeAdminModal('modal-add-penyaluran')" class="grid h-9 w-9 place-items-center rounded-full bg-[#f1eee8] text-[#12355b] hover:bg-[#e5e0d8]">✕</button>
            </div>
            <form action="{{ route('admin.penyaluran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4 p-6 sm:p-8">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Judul Laporan</label>
                        <input type="text" name="title" required placeholder="Contoh: Penyaluran Bantuan Tahap II" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Program Terkait</label>
                            <select name="campaign_id" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs font-semibold outline-none focus:border-[#d62828]">
                                @foreach($allPrograms as $prog)
                                    <option value="{{ $prog->id }}">{{ $prog->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Tanggal Laporan</label>
                            <input type="date" name="report_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Dana Tersalurkan (Rp)</label>
                            <input type="number" name="distributed_amount" min="0" required placeholder="25000000" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Penerima Manfaat</label>
                            <input type="text" name="beneficiaries" required placeholder="150 keluarga" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Lokasi</label>
                            <input type="text" name="location" required placeholder="Jawa Tengah" class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]" />
                        </div>
                    </div>
                    <input type="hidden" name="status" value="published" />
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#12355b]">Ringkasan Penyaluran</label>
                        <textarea name="summary" rows="3" required placeholder="Jelaskan dampak dan rincian penyaluran..." class="w-full rounded-xl border border-[#12355b]/15 bg-white px-4 py-3 text-xs outline-none focus:border-[#d62828]"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#12355b]/10 bg-white px-6 py-4 sm:px-8">
                    <button type="button" onclick="closeAdminModal('modal-add-penyaluran')" class="rounded-xl px-5 py-2.5 text-xs font-bold text-[#62758a] hover:bg-[#f1eee8]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#d62828] px-6 py-2.5 text-xs font-bold text-white shadow hover:bg-[#b91e26]">Terbitkan Laporan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        (function () {
            const transactions = @json($financeTransactions);
            const settledTotal = {{ (int) $settledTotal }};
            const exportBaseUrl = @json(route('admin.reports.export'));
            const csrfToken = @json(csrf_token());
            let reportFormat = 'pdf';

            function formatCurrency(value) {
                return new Intl.NumberFormat('id-ID', {
                    currency: 'IDR',
                    maximumFractionDigits: 0,
                    style: 'currency',
                }).format(value || 0).replace('Rp', 'Rp ');
            }

            function formatDate(iso) {
                try {
                    return new Intl.DateTimeFormat('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        timeZone: 'Asia/Jakarta',
                        year: 'numeric',
                    }).format(new Date(iso));
                } catch (e) {
                    return '';
                }
            }

            function categoryLabel(value) {
                const labels = {
                    ibadah: 'Fasilitas Ibadah',
                    kesehatan: 'Kesehatan',
                    lingkungan: 'Lingkungan',
                    pendidikan: 'Pendidikan',
                    sosial: 'Sosial & Kemanusiaan',
                };
                return labels[value] || value;
            }

            function paymentLabel(value) {
                const upper = String(value || '').toUpperCase();
                if (upper.includes('QRIS')) return 'QRIS / E-Wallet';
                if (upper.includes('BCA')) return 'VA BCA';
                if (upper.includes('GOPAY') || upper.includes('OVO') || upper.includes('SHOPEE')) return 'E-Wallet';
                if (upper.includes('TRANSFER')) return 'Transfer Bank';
                return value || 'QRIS / E-Wallet';
            }

            function escapeHTML(value) {
                return String(value).replace(/[&<>"']/g, function (c) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
                });
            }

            window.afpSetFormat = function (fmt) {
                reportFormat = fmt;
                document.querySelectorAll('.afp-format-btn').forEach(function (btn) {
                    const isSelected = btn.getAttribute('data-format') === fmt;
                    btn.className = isSelected
                        ? 'afp-format-btn rounded-lg bg-white px-4 py-2.5 uppercase text-[#12355b] transition'
                        : 'afp-format-btn rounded-lg px-4 py-2.5 uppercase text-white/[0.65] transition hover:text-white';
                });
            };

            window.afpUpdateAllocation = function (val) {
                const programPct = Number(val);
                const operatingPct = 100 - programPct;
                const programAmt = Math.round((settledTotal * programPct) / 100);
                const operatingAmt = settledTotal - programAmt;

                document.getElementById('afp-alloc-pct').textContent = programPct + '%';
                document.getElementById('afp-bar-program').style.width = programPct + '%';
                document.getElementById('afp-bar-operating').style.width = operatingPct + '%';
                document.getElementById('afp-program-pct').textContent = programPct + '%';
                document.getElementById('afp-operating-pct').textContent = operatingPct + '%';
                document.getElementById('afp-program-amount').textContent = formatCurrency(programAmt);
                document.getElementById('afp-operating-amount').textContent = formatCurrency(operatingAmt);
            };

            window.afpGenerateReport = function (period) {
                const statusFilter = document.getElementById('afp-filter-status').value;
                const categoryFilter = document.getElementById('afp-filter-category').value;
                const typeFilter = document.getElementById('afp-filter-type').value;

                const params = new URLSearchParams({
                    format: reportFormat,
                    period: period,
                    status: statusFilter,
                    category: categoryFilter,
                    type: typeFilter,
                });

                document.getElementById('afp-report-title').textContent = 'Laporan ' + period + ' · ' + reportFormat.toUpperCase();
                document.getElementById('afp-report-subtitle').textContent = 'Mengunduh berkas resmi · ' + new Date().toLocaleString('id-ID');
                document.getElementById('afp-report-badge').textContent = 'Berhasil dibuat';

                window.location.href = exportBaseUrl + '?' + params.toString();
            };

            window.afpRenderTable = function () {
                const statusFilter = document.getElementById('afp-filter-status').value;
                const categoryFilter = document.getElementById('afp-filter-category').value;
                const typeFilter = document.getElementById('afp-filter-type').value;

                const filtered = transactions.filter(function (item) {
                    return (statusFilter === 'all' || item.settlementStatus === statusFilter)
                        && (categoryFilter === 'all' || item.category === categoryFilter)
                        && (typeFilter === 'all' || item.donationType === typeFilter);
                });

                document.getElementById('afp-tx-count').textContent = filtered.length + ' dari ' + transactions.length + ' transaksi ditampilkan.';

                const tbody = document.getElementById('afp-tx-body');
                const emptyEl = document.getElementById('afp-tx-empty');

                if (filtered.length === 0) {
                    tbody.innerHTML = '';
                    emptyEl.classList.remove('hidden');
                    return;
                }

                emptyEl.classList.add('hidden');
                tbody.innerHTML = filtered.map(function (tx) {
                    const isSettled = tx.settlementStatus === 'settled';
                    const hasConfirmed = Boolean(tx.paymentConfirmedAt || tx.hasProof);
                    const statusBadge = isSettled
                        ? '<span class="rounded-full bg-[#16a34a]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#16813d]">Settled</span>'
                        : (hasConfirmed
                            ? '<span class="rounded-full bg-[#12355b]/10 px-2.5 py-1 text-[10px] font-extrabold text-[#12355b]">Bukti Terkirim</span>'
                            : '<span class="rounded-full bg-[#d4a017]/[0.12] px-2.5 py-1 text-[10px] font-extrabold text-[#8a6910]">Unsettled</span>');

                    const refLine = tx.paymentReference
                        ? '<p class="mt-1 text-[10px] text-[#62758a]">Ref: ' + escapeHTML(tx.paymentReference) + '</p>'
                        : '';
                    const proofLink = tx.hasProof && tx.proofUrl
                        ? '<a href="' + escapeHTML(tx.proofUrl) + '" target="_blank" rel="noopener" class="rounded-lg border border-[#12355b]/15 px-2.5 py-1 text-[10px] font-bold text-[#12355b] hover:bg-[#f1eee8]">Lihat Bukti</a>'
                        : '';

                    const nextSettlement = isSettled ? 'unsettled' : 'settled';
                    const toggleLabel = isSettled ? 'Set Unsettled' : 'Verifikasi Settle';
                    const toggleBtnClass = isSettled
                        ? 'rounded-lg border border-[#12355b]/15 px-2.5 py-1 text-[10px] font-bold text-[#62758a] hover:bg-[#f1eee8]'
                        : 'rounded-lg bg-[#16a34a] px-2.5 py-1 text-[10px] font-bold text-white hover:bg-[#15803d]';

                    return '<tr class="hover:bg-[#f8f8f7]">'
                        + '<td class="px-5 py-4"><p class="font-extrabold">' + escapeHTML(tx.transactionId) + '</p><p class="mt-1 text-[10px] text-[#8192a3]">' + escapeHTML(formatDate(tx.donatedAt)) + '</p></td>'
                        + '<td class="px-5 py-4 font-bold">' + escapeHTML(tx.donorName) + '</td>'
                        + '<td class="max-w-[240px] px-5 py-4"><p class="truncate font-bold">' + escapeHTML(tx.programTitle) + '</p><p class="mt-1 text-[10px] text-[#8192a3]">' + escapeHTML(categoryLabel(tx.category)) + '</p></td>'
                        + '<td class="px-5 py-4"><span class="rounded-full bg-[#12355b]/[0.07] px-2.5 py-1 text-[10px] font-bold">' + (tx.donationType === 'paket' ? 'Paket' : 'Umum') + '</span></td>'
                        + '<td class="px-5 py-4 text-[#62758a]">' + escapeHTML(paymentLabel(tx.paymentMethod)) + '</td>'
                        + '<td class="px-5 py-4 font-extrabold text-[#d62828]">' + escapeHTML(formatCurrency(tx.amount)) + '</td>'
                        + '<td class="px-5 py-4">' + statusBadge + refLine + '</td>'
                        + '<td class="px-5 py-4 text-right">'
                        + '<div class="flex items-center justify-end gap-1.5">'
                        + proofLink
                        + '<form method="POST" action="/admin/transaksi/' + encodeURIComponent(tx.id) + '/settlement" class="inline">'
                        + '<input type="hidden" name="_token" value="' + escapeHTML(csrfToken) + '" />'
                        + '<input type="hidden" name="_method" value="PATCH" />'
                        + '<input type="hidden" name="settlement_status" value="' + nextSettlement + '" />'
                        + '<button type="submit" class="' + toggleBtnClass + '">' + toggleLabel + '</button>'
                        + '</form>'
                        + '</div>'
                        + '</td>'
                        + '</tr>';
                }).join('');
            };

            afpRenderTable();
        })();
    </script>
@endpush
