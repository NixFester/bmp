@extends('layouts.admin')

@section('title', 'Laporan Penyaluran')
@section('eyebrow', 'Transparansi Penyaluran')
@section('heading', 'Laporan Penyaluran Program')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[420px_1fr]">
        <!-- Create Distribution Report Form -->
        <section class="h-fit rounded-3xl border border-[#12355b]/10 bg-white p-6 shadow-sm">
            <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d62828]">Terbitkan Laporan</p>
            <h2 class="mt-1.5 font-display text-xl font-extrabold">Laporan Penyaluran Baru</h2>
            <form action="{{ route('admin.penyaluran.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-bold">Program Terkait</label>
                    <select name="campaign_id" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-semibold outline-none focus:border-[#d62828]">
                        @foreach($campaigns as $camp)
                            <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">Judul Laporan</label>
                    <input type="text" name="title" required placeholder="Contoh: Penyaluran Bantuan Tahap I" class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828] focus:bg-white" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-bold">Tanggal</label>
                        <input type="date" name="report_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Status</label>
                        <select name="status" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3 py-2.5 text-xs font-semibold outline-none focus:border-[#d62828]">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-bold">Dana Disalurkan (Rp)</label>
                        <input type="number" name="distributed_amount" min="0" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Penerima Manfaat</label>
                        <input type="text" name="beneficiaries" required placeholder="145 pasien" class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828]" />
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">Lokasi</label>
                    <input type="text" name="location" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828]" />
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold">Ringkasan Penyaluran</label>
                    <textarea name="summary" rows="3" required class="w-full rounded-xl border border-[#12355b]/15 bg-[#f8f8f7] px-3.5 py-2.5 text-xs outline-none focus:border-[#d62828]"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-bold">Foto Dokumentasi</label>
                        <input type="file" name="documentation_image" accept="image/*" class="w-full text-[11px] text-[#62758a]" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold">Lampiran PDF</label>
                        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full text-[11px] text-[#62758a]" />
                    </div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#d62828] py-3 text-xs font-bold text-white shadow hover:bg-[#b91e26]">
                    Terbitkan Laporan
                </button>
            </form>
        </section>

        <!-- Reports List -->
        <section class="space-y-4">
            <h2 class="font-display text-lg font-extrabold">Daftar Laporan Penyaluran ({{ $reports->total() }})</h2>
            @forelse($reports as $report)
                <article class="rounded-2xl border border-[#12355b]/10 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-[#12355b]/10 px-2.5 py-0.5 text-[10px] font-bold text-[#12355b]">
                                    {{ $report->campaign?->name ?? 'Program' }}
                                </span>
                                <span class="rounded-full {{ $report->status === 'published' ? 'bg-[#16a34a]/10 text-[#16813d]' : 'bg-gray-100 text-gray-600' }} px-2.5 py-0.5 text-[10px] font-bold">
                                    {{ $report->status }}
                                </span>
                                <span class="text-[11px] text-[#62758a]">{{ $report->report_date?->format('d M Y') }} · {{ $report->location }}</span>
                            </div>
                            <h3 class="mt-2 font-display text-base font-extrabold">{{ $report->title }}</h3>
                            <p class="mt-1 text-xs leading-5 text-[#62758a]">{{ $report->summary }}</p>
                            <p class="mt-2 text-xs font-bold text-[#d62828]">
                                Tersalurkan: Rp {{ number_format($report->distributed_amount, 0, ',', '.') }} · {{ $report->beneficiaries }}
                            </p>
                            @if($report->documentationUrl() || $report->attachmentUrl())
                                <div class="mt-2.5 flex flex-wrap gap-3 text-xs font-bold">
                                    @if($report->documentationUrl())
                                        <a href="{{ $report->documentationUrl() }}" target="_blank" rel="noopener" class="text-[#12355b] hover:underline">Lihat Foto →</a>
                                    @endif
                                    @if($report->attachmentUrl())
                                        <a href="{{ $report->attachmentUrl() }}" target="_blank" rel="noopener" class="text-[#d62828] hover:underline">Unduh Lampiran →</a>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <form action="{{ route('admin.penyaluran.destroy', $report) }}" method="POST" onsubmit="return confirm('Hapus laporan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-xl border border-[#d62828]/20 bg-[#fff1f1] px-3 py-1.5 text-xs font-bold text-[#d62828] transition hover:bg-[#d62828] hover:text-white">
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-[#12355b]/10 bg-white p-8 text-center text-xs text-[#62758a]">
                    Belum ada laporan penyaluran.
                </div>
            @endforelse
            @if($reports->hasPages())
                <div class="pt-2">{{ $reports->links() }}</div>
            @endif
        </section>
    </div>
@endsection
